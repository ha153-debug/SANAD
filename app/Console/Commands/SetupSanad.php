<?php

namespace App\Console\Commands;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/** Safe to run on every start: it creates what is missing and never changes existing records. */
class SetupSanad extends Command
{
    protected $signature = 'sanad:setup';

    protected $description = 'Create the first administrator and, when enabled, fictional demo records';

    public function handle(): int
    {
        $setup = config('sanad.setup');
        if (! User::where('role', 'admin')->exists()) {
            if (! $this->valid($setup['admin_email'], $setup['admin_password'], 'ADMIN_EMAIL / ADMIN_PASSWORD')) {
                return self::FAILURE;
            }
            $this->user('مسؤول النظام', $setup['admin_email'], $setup['admin_password'], 'admin');
            $this->info('Administrator created.');
        }
        if ($setup['demo'] && ! Orphan::exists() && ! Sponsor::exists()) {
            if (! $this->valid('sponsor@sanad.test', $setup['sponsor_password'], 'DEMO_SPONSOR_PASSWORD')) {
                return self::FAILURE;
            }
            DB::transaction(fn () => $this->demo($setup['sponsor_password']));
            $this->info('Demo records created.');
        }

        return self::SUCCESS;
    }

    private function valid(?string $email, ?string $password, string $names): bool
    {
        $validator = Validator::make(compact('email', 'password'), [
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'string', 'min:12', fn ($attribute, $value, $fail) => strlen($value) <= 72 ?: $fail('too long')],
        ]);
        if ($validator->fails()) {
            // Name the settings only: values must not reach the logs.
            $this->error("Check $names: a valid unused email and a password of 12 to 72 characters are required.");

            return false;
        }

        return true;
    }

    private function user(string $name, string $email, string $password, string $role): User
    {
        $user = new User(['name' => $name, 'email' => $email, 'password' => Hash::make($password)]);
        $user->role = $role;
        $user->save();

        return $user;
    }

    /** Fictional people only. Dates follow today so that every page has something to show. */
    private function demo(string $password): void
    {
        $day = fn (int $offset) => today()->addDays($offset)->toDateString();
        $sponsor = Sponsor::create(['user_id' => $this->user('كفيل تجريبي', 'sponsor@sanad.test', $password, 'sponsor')->id, 'phone' => '0000000000', 'status' => 'active']);
        $children = collect([
            ['طفل تجريبي أ', 'male', 8, 'خان يونس'], ['طفلة تجريبية ب', 'female', 6, 'دير البلح'],
            ['طفل تجريبي ج', 'male', 11, 'غزة'], ['طفلة تجريبية د', 'female', 14, 'رفح'],
        ])->map(fn ($row, $index) => Orphan::create([
            'full_name' => $row[0], 'gender' => $row[1], 'birth_date' => today()->subYears($row[2])->subMonths(2)->toDateString(), 'area' => $row[3],
            'guardian_name' => 'ولي أمر تجريبي', 'guardian_phone' => '000000000'.($index + 1), 'status' => 'active',
        ]));
        $monthly = Sponsorship::create(['sponsor_id' => $sponsor->id, 'orphan_id' => $children[0]->id, 'type' => 'monthly', 'amount' => 100, 'start_date' => $day(-60), 'end_date' => $day(20), 'status' => 'active']);
        Sponsorship::create(['sponsor_id' => $sponsor->id, 'orphan_id' => $children[1]->id, 'type' => 'one_time', 'amount' => 200, 'start_date' => $day(-15), 'status' => 'active']);
        $needs = collect([
            [0, 'medical', 'متابعة طبية دورية', 'high', 'in_progress'], [1, 'education', 'مستلزمات مدرسية', 'medium', 'open'],
            [2, 'food', 'طرد غذائي', 'high', 'pending'], [3, 'clothing', 'ملابس شتوية', 'low', 'completed'],
        ])->map(fn ($row, $index) => Need::create([
            'orphan_id' => $children[$row[0]]->id, 'type' => $row[1], 'description' => $row[2], 'priority' => $row[3], 'status' => $row[4], 'reported_at' => $day(-12 + $index),
        ]));
        Aid::create(['orphan_id' => $children[0]->id, 'sponsorship_id' => $monthly->id, 'type' => 'cash', 'value' => 100, 'aid_date' => $day(-3), 'notes' => 'دفعة الكفالة الشهرية']);
        Aid::create(['orphan_id' => $children[0]->id, 'need_id' => $needs[0]->id, 'type' => 'health', 'value' => 60, 'aid_date' => $day(-1)]);
        Aid::create(['orphan_id' => $children[3]->id, 'need_id' => $needs[3]->id, 'type' => 'in_kind', 'aid_date' => $day(0)]);
    }
}
