<?php

namespace App\Support;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Answers the administrator's Arabic questions from the database.
 *
 * It understands questions with local rules (word stems), so nothing about the
 * children leaves the server, and it only ever reads. Flow of answer():
 * normalise the question => people's names => specific topics => general lists.
 */
class Assistant
{
    public const SUGGESTIONS = [
        'من الأيتام بلا كفالة سارية؟',
        'ما الاحتياجات العاجلة المفتوحة؟',
        'أي كفالات تنتهي خلال شهر؟',
        'كم مجموع المساعدات هذا الشهر؟',
        'احتياجات لم تصلها مساعدة',
        'أيتام أصغر من 10 سنوات',
    ];

    private const LIMIT = 10;

    /** Stems that name a table. The first one in the question is its subject. */
    private const SUBJECTS = [
        'orphans' => 'يتيم|ايتام|طفل|اطفال',
        'sponsors' => 'كفيل|كفلاء|كافل',
        'sponsorships' => 'كفال',
        'needs' => 'احتياج|حاجات|يحتاج',
        'aids' => 'مساعد|معون',
    ];

    private const NOT = 'بلا|بدون|دون|غير|ليس|لم|لا|ما|مش';

    /** Question normalised to folded words separated by single spaces. */
    private string $q = '';

    public function answer(string $question): array
    {
        $this->q = self::normalize($question);
        $subject = $this->subject();

        return $this->person(2)
            ?? $this->uncovered($subject)
            ?? $this->ending($subject)
            ?? $this->total($subject)
            ?? match ($subject) {
                'orphans' => $this->orphans(),
                'sponsors' => $this->sponsors(),
                'sponsorships' => $this->sponsorships(),
                'needs' => $this->needs(),
                'aids' => $this->aids(),
                default => $this->person(1) ?? $this->unknown(),
            };
    }

    private static function normalize(string $text): string
    {
        $text = Arabic::digits(mb_strtolower($text));
        $text = preg_replace('/\p{Mn}+/u', '', $text);
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', Arabic::fold($text));

        return trim($text);
    }

    /** Position of the first word that starts with one of the stems (after ال, و, ب, ل...), or null. */
    private function find(string $stems): ?int
    {
        return preg_match('/(?<!\S)(?:[وفبلك]?ال|لل|[وفبلك])?(?:'.$stems.')/u', $this->q, $match, PREG_OFFSET_CAPTURE)
            ? $match[0][1] : null;
    }

    private function has(string $stems): bool
    {
        return $this->find($stems) !== null;
    }

    /** True for a whole word, so that short words such as "لا" do not match "لازم". */
    private function word(string $words): bool
    {
        return (bool) preg_match('/(?<!\S)و?(?:'.$words.')(?!\S)/u', $this->q);
    }

    private function subject(): ?string
    {
        $found = array_filter(array_map(fn ($stems) => $this->find($stems), self::SUBJECTS), fn ($at) => $at !== null);
        asort($found);

        return array_key_first($found);
    }

    /* ---------- Specific topics ---------- */

    /** Orphans or sponsors without a running sponsorship, and needs that no aid was linked to. */
    private function uncovered(?string $subject): ?array
    {
        if (! $this->word(self::NOT) || $this->has('نشط|مكتمل')) {
            return null;
        }
        if ($subject === 'needs' && $this->has('مساعد|معون|تلبي|تلب|يلب|ملبا')) {
            return $this->list('احتياجات غير مكتملة لم تُسجَّل لها مساعدة',
                Need::with('orphan')->where('status', '!=', 'completed')->doesntHave('aids')->oldest('reported_at'), 'needs');
        }
        if ($subject === 'orphans' && $this->has('كفال|كفيل|مكفول')) {
            return $this->list('الأيتام النشطون بلا كفالة سارية',
                Orphan::where('status', 'active')->whereDoesntHave('sponsorships', fn ($query) => $query->active())->orderBy('id'), 'orphans');
        }
        if ($subject === 'sponsors' && $this->has('كفالات|كفاله|ايتام|يتيم|اطفال')) {
            return $this->list('الكفلاء النشطون بلا كفالة سارية',
                Sponsor::with('user')->where('status', 'active')->whereDoesntHave('sponsorships', fn ($query) => $query->active())->orderBy('id'), 'sponsors');
        }

        return null;
    }

    private function ending(?string $subject): ?array
    {
        if (! $this->has('تنتهي|ستنتهي|ينتهي|انتهاء|تخلص') || ! in_array($subject, ['sponsorships', 'orphans', 'sponsors'], true)) {
            return null;
        }
        [$until, $label] = match (true) {
            $this->has('اسبوع') => [today()->addWeek(), 'خلال أسبوع'],
            $this->has('السنه|العام|سنه') => [today()->endOfYear(), 'حتى نهاية السنة'],
            (bool) preg_match('/(?<!\S)(?:هذا|هاد|هالشهر|نهايه)(?:\s+الشهر)?(?!\S)/u', $this->q) => [today()->endOfMonth(), 'حتى نهاية هذا الشهر'],
            default => [today()->addDays(30), 'خلال 30 يومًا'],
        };

        return $this->list('الكفالات السارية التي تنتهي '.$label,
            Sponsorship::with('orphan', 'sponsor.user')->active()->whereNotNull('end_date')
                ->where('end_date', '<=', $until->toDateString())->orderBy('end_date'), 'sponsorships');
    }

    private function total(?string $subject): ?array
    {
        if (! $this->has('مجموع|اجمالي|قيمه|مبلغ|مبالغ') || ! in_array($subject, ['aids', 'sponsorships', null], true)) {
            return null;
        }
        if ($subject === 'sponsorships') {
            $query = Sponsorship::active()->where('type', 'monthly');

            return $this->reply('مجموع الكفالات الشهرية السارية: '.$this->money($query->sum('amount')).' شهريًا، من عدد كفالات: '.$query->count().'.');
        }
        [$query, $label] = $this->aidQuery();
        $query->whereNotNull('value');

        return $this->reply('مجموع قيمة المساعدات'.$label.': '.$this->money($query->sum('value')).'، من عدد مساعدات لها قيمة مسجلة: '.$query->count().'.');
    }

    /* ---------- Lists with optional filters ---------- */

    private function orphans(): array
    {
        $query = Orphan::query()->orderBy('id');
        $label = 'الأيتام';
        if ($this->has('بنت|بنات|انثي|اناث|طفلات|يتيمات')) {
            $query->where('gender', 'female');
            $label .= '، إناث';
        } elseif ($this->has('ولد|اولاد|ذكر|ذكور')) {
            $query->where('gender', 'male');
            $label .= '، ذكور';
        }
        if ($this->has('مكفول')) {
            $query->whereHas('sponsorships', fn ($contract) => $contract->active());
            $label .= '، لهم كفالة سارية';
        }
        if ($this->has('نشط')) {
            $inactive = $this->word('غير|مش');
            $query->where('status', $inactive ? 'inactive' : 'active');
            $label .= $inactive ? '، غير نشطين' : '، نشطون';
        }
        if (preg_match('/(اكبر|فوق|اكثر|اصغر|تحت|اقل)\s+(?:من\s+)?(\d{1,2})(?!\d)/u', $this->q, $match)) {
            $age = (int) $match[2];
            if (in_array($match[1], ['اكبر', 'فوق', 'اكثر'], true)) {
                $query->where('birth_date', '<=', today()->subYears($age + 1)->toDateString());
                $label .= '، أعمارهم أكبر من '.$age;
            } else {
                $query->where('birth_date', '>', today()->subYears($age)->toDateString());
                $label .= '، أعمارهم أصغر من '.$age;
            }
        }
        if ($area = $this->area()) {
            $query->whereRaw(Arabic::foldColumn('area')." LIKE ? ESCAPE '!'", [Arabic::pattern($area)]);
            $label .= '، منطقة '.$area;
        }

        return $this->list($label, $query, 'orphans');
    }

    private function sponsors(): array
    {
        $query = Sponsor::with('user')->orderBy('id');
        $label = 'الكفلاء';
        if ($this->has('نشط')) {
            $inactive = $this->word('غير|مش');
            $query->where('status', $inactive ? 'inactive' : 'active');
            $label .= $inactive ? '، غير نشطين' : '، نشطون';
        }

        return $this->list($label, $query, 'sponsors');
    }

    private function sponsorships(): array
    {
        $query = Sponsorship::with('orphan', 'sponsor.user')->latest('id');
        $label = 'الكفالات';
        if ($this->has('ساري|نشط|حالي')) {
            $query->active();
            $label .= ' السارية';
        } elseif ($this->has('متوقف')) {
            $query->where('status', 'paused');
            $label .= ' المتوقفة';
        } elseif ($this->has('منتهي')) {
            $query->where(fn ($group) => $group->where('status', 'completed')->orWhere('end_date', '<', today()->toDateString()));
            $label .= ' المنتهية';
        }
        if ($this->has('شهريه')) {
            $query->where('type', 'monthly');
            $label .= '، شهرية';
        } elseif ($this->has('مره واحده')) {
            $query->where('type', 'one_time');
            $label .= '، مرة واحدة';
        }

        return $this->list($label, $query, 'sponsorships');
    }

    private function needs(): array
    {
        $query = Need::with('orphan');
        $label = 'الاحتياجات';
        $priority = match (true) {
            $this->has('عالي|عاجل|مستعجل|طارئ|ضروري') => 'high',
            $this->has('متوسط') => 'medium',
            $this->has('منخفض') => 'low',
            default => null,
        };
        if ($priority) {
            $query->where('priority', $priority);
            $label .= '، أولوية '.config('sanad.need_priority')[$priority];
        }
        if ($type = $this->type('need_type')) {
            $query->where('type', $type);
            $label .= '، '.config('sanad.need_type')[$type];
        }
        if ($this->has('مكتمل') && ! $this->word('غير|مش')) {
            $query->where('status', 'completed');
            $label .= '، مكتملة';
        } elseif ($this->has('معلق')) {
            $query->where('status', 'pending');
            $label .= '، معلّقة';
        } elseif ($this->has('قيد|معالجه')) {
            $query->where('status', 'in_progress');
            $label .= '، قيد المعالجة';
        } elseif ($priority === 'high' || $this->has('مفتوح|مكتمل')) {
            $query->where('status', '!=', 'completed');
            $label .= '، غير مكتملة';
        }

        return $this->list($label, $query->oldest('reported_at'), 'needs');
    }

    private function aids(): array
    {
        [$query, $label] = $this->aidQuery();

        return $this->list('المساعدات'.$label, $query->with('orphan')->latest('aid_date')->latest('id'), 'aids');
    }

    private function aidQuery(): array
    {
        $query = Aid::query();
        $label = '';
        if ($type = $this->type('aid_type')) {
            $query->where('type', $type);
            $label .= '، '.config('sanad.aid_type')[$type];
        }
        $now = today()->toImmutable();
        [$from, $to, $period] = match (true) {
            $this->has('اليوم') => [$now, $now, 'اليوم'],
            $this->has('الشهر') && $this->has('ماضي|سابق|فايت') => [$now->subMonthNoOverflow()->startOfMonth(), $now->subMonthNoOverflow()->endOfMonth(), 'الشهر الماضي'],
            $this->has('الشهر|هالشهر') => [$now->startOfMonth(), $now->endOfMonth(), 'هذا الشهر'],
            $this->has('السنه|العام') && $this->has('ماضي|سابق|فايت') => [$now->subYear()->startOfYear(), $now->subYear()->endOfYear(), 'السنة الماضية'],
            $this->has('السنه|العام|هالسنه') => [$now->startOfYear(), $now->endOfYear(), 'هذه السنة'],
            $this->has('اسبوع') => [$now->subDays(6), $now, 'آخر 7 أيام'],
            default => [null, null, ''],
        };
        if ($from) {
            $query->whereBetween('aid_date', [$from->toDateString(), $to->toDateString()]);
            $label .= '، '.$period;
        }

        return [$query, $label];
    }

    /* ---------- People ---------- */

    /** Finds orphans and sponsors by name when at least $minimum words of the name are in the question. */
    private function person(int $minimum): ?array
    {
        $words = array_diff(explode(' ', $this->q), ['سند', 'طفل', 'طفله', 'يتيم', 'كفيل', 'اختبار', 'من', 'هو', 'هي']);
        $score = fn (string $name) => count(array_intersect(array_unique(explode(' ', self::normalize($name))), $words));
        $best = $minimum;
        $people = [];
        $keep = function (string $name, array $item) use ($score, &$best, &$people) {
            $points = $score($name);
            if ($points > $best) {
                [$best, $people] = [$points, []];
            }
            if ($points === $best) {
                $people[] = $item;
            }
        };
        foreach (Orphan::orderBy('id')->select('id', 'full_name')->cursor() as $orphan) {
            $keep($orphan->full_name, ['label' => 'يتيم: '.$orphan->full_name, 'url' => route('orphans.show', $orphan)]);
        }
        foreach (Sponsor::with('user')->orderBy('id')->lazy() as $sponsor) {
            $keep($sponsor->user->name, ['label' => 'كفيل: '.$sponsor->user->name, 'url' => route('sponsors.show', $sponsor)]);
        }
        if (! $people) {
            return null;
        }

        return $this->reply('الملفات المطابقة للاسم: '.count($people).'. يعرض الملف الكفالات والسجلات المرتبطة.', array_slice($people, 0, self::LIMIT));
    }

    /* ---------- Helpers ---------- */

    private function type(string $list): ?string
    {
        $stems = ['cash' => 'نقد', 'in_kind' => 'عيني', 'medical' => 'طبي', 'education' => 'تعليم|مدرس', 'health' => 'صحي', 'food' => 'غذائ|طعام|اكل', 'clothing' => 'ملابس|كسوه'];
        foreach (array_intersect_key($stems, config('sanad.'.$list)) as $type => $stem) {
            if ($this->has($stem)) {
                return $type;
            }
        }

        return null;
    }

    /** Longest stored area name that is written in the question. */
    private function area(): ?string
    {
        return Orphan::distinct()->pluck('area')
            ->filter(fn ($area) => self::normalize($area) !== '' && preg_match('/(?<!\S)[وفبل]?'.self::normalize($area).'(?!\S)/u', $this->q))
            ->sortByDesc(fn ($area) => mb_strlen($area))->first();
    }

    private function list(string $title, Builder $query, string $table): array
    {
        $count = (clone $query)->count();
        $items = $query->limit(self::LIMIT)->get()->map(fn ($row) => [
            'label' => $this->label($table, $row),
            'url' => route($table.'.show', $row),
        ])->all();
        $text = $title.' — العدد: '.$count.'.';
        if ($count > self::LIMIT) {
            $text .= ' هذه أول '.self::LIMIT.' سجلات.';
        }

        return $this->reply($text, $items);
    }

    private function label(string $table, $row): string
    {
        return match ($table) {
            'orphans' => $row->full_name.' · '.Arabic::years((int) today()->parse($row->birth_date)->age).' · '.$row->area,
            'sponsors' => $row->user->name,
            'sponsorships' => $row->orphan->full_name.' · '.$row->sponsor->user->name.' · '.$this->money($row->amount).($row->end_date ? ' · تنتهي '.$row->end_date : ''),
            'needs' => $row->orphan->full_name.' · '.(config('sanad.need_type')[$row->type] ?? $row->type).' · '.Str::limit($row->description, 50),
            'aids' => $row->orphan->full_name.' · '.(config('sanad.aid_type')[$row->type] ?? $row->type).($row->value === null ? '' : ' · '.$this->money($row->value)).' · '.$row->aid_date,
        };
    }

    private function money(mixed $amount): string
    {
        return number_format((float) $amount, 2).' '.config('sanad.currency');
    }

    private function unknown(): array
    {
        return $this->reply('لم أفهم السؤال. أجيب عن الأيتام والكفلاء والكفالات والاحتياجات والمساعدات المسجلة في سند. جرّب أحد هذه الأسئلة:', [], self::SUGGESTIONS);
    }

    private function reply(string $text, array $items = [], array $suggestions = []): array
    {
        return compact('text', 'items', 'suggestions');
    }
}
