# سند | التوثيق التقني

[الرئيسية](../README.md) · [دليل المستخدم](USER_MANUAL.md) · [تقرير الأمان](../SECURITY_REPORT.md)

## بنية التطبيق ودورة الطلب

يتبع المشروع بنية MVC في Laravel 12. تُرسل الصفحات بصيغة HTML من Blade، وتستخدم نماذج الويب والجلسات.

1. يستقبل `public/index.php` الطلب ويحمّل [bootstrap/app.php](../bootstrap/app.php) الذي يربط مسارات الويب ويضبط أولوية الوسائط ومعالجة أخطاء الاستعلامات.
2. تحدد [routes/web.php](../routes/web.php) المسار والمتحكم. توفر مجموعة `web` الجلسة وحماية CSRF. يستخدم المسار المحمي `auth` و`auth.session` ثم فحص الدور. يسبق `Role` عملية `SubstituteBindings` لحجب معلومات وجود السجلات عن الدور غير المخوّل.
3. يستقبل المتحكم البيانات ويتحقق منها، ثم يقرأ أو يكتب عبر نماذج Eloquent. يستخدم Laravel الربط الضمني للنماذج في موارد الإدارة. يستعلم الكفيل عن تفاصيل اليتيم ضمن نطاقه المسموح فقط.
4. تعرض القوالب في `resources/views/` النتائج أو تعيد التوجيه مع رسائل الجلسة. تشترك نماذج الإنشاء والتعديل في ملفات `*-form.blade.php`. تُعرّف التسميات العربية في [config/sanad.php](../config/sanad.php) ورسائل التحقق في `lang/ar/validation.php`.
5. توفر `public/sanad.css` و`public/sanad.js` التنسيق والتفاعل. تشمل وظائف JavaScript القائمة المتجاوبة، وإظهار كلمة المرور، وترشيح روابط المساعدة وتأكيد الحذف. يظل التحقق من الملكية والعلاقات على الخادم.

## مخطط البيانات

المصدر المرجعي هو [الترحيلات](../database/migrations). لكل جدول أعمال مفتاح `id` وحقلا `created_at` و`updated_at`. يبيّن الجدول الحقول الأخرى الرئيسية.

| الجدول والنموذج | الحقول | القيود المهمة |
|---|---|---|
| `users` · User | `name, email, email_verified_at, password, role, remember_token` | البريد فريد. الدور `admin` أو `sponsor`. يخفي النموذج كلمة المرور ورمز التذكر عند التسلسل |
| `sponsors` · Sponsor | `user_id, phone, status` | `user_id` مفتاح أجنبي فريد إلى users. الحالة active أو inactive |
| `orphans` · Orphan | `full_name, birth_date, gender, guardian_name, guardian_phone, area, status` | الجنس male أو female. الحالة active أو inactive |
| `sponsorships` · Sponsorship | `sponsor_id, orphan_id, type, amount, start_date, end_date, status` | الطرفان مطلوبان. المبلغ decimal(10,2). تاريخ النهاية اختياري |
| `needs` · Need | `orphan_id, type, description, priority, status, reported_at` | يتيم واحد لكل احتياج. الأولوية high أو medium أو low |
| `aids` · Aid | `orphan_id, sponsorship_id, need_id, type, value, aid_date, notes` | اليتيم إلزامي. رابطا الكفالة والاحتياج اختياريان. القيمة decimal(10,2) قابلة للفراغ في الجدول ومطلوبة للنقدية في التطبيق |

تُنشئ ترحيلات Laravel أيضًا `sessions` و`password_reset_tokens` و`cache` و`cache_locks` و`jobs` و`job_batches` و`failed_jobs`. وجود جدول رموز إعادة التعيين لا يعني توفر مسار لاستعادة كلمة المرور.

```mermaid
erDiagram
    users ||--o| sponsors : user_id
    sponsors ||--o{ sponsorships : sponsor_id
    orphans ||--o{ sponsorships : orphan_id
    orphans ||--o{ needs : orphan_id
    orphans ||--o{ aids : orphan_id
    sponsorships |o--o{ aids : sponsorship_id
    needs |o--o{ aids : need_id
```

### علاقات Eloquent

- `User::sponsor()` علاقة hasOne اختيارية، و`Sponsor::user()` علاقة belongsTo. لكل كفيل عدة كفالات عبر `sponsorships()`.
- يملك `Orphan` علاقات hasMany عبر `sponsorships()` و`needs()` و`aids()`. ويمكن أن يرتبط بأكثر من كفيل عبر سجلات الكفالات.
- ينتمي `Sponsorship` إلى `sponsor()` و`orphan()`، وينتمي `Need` إلى `orphan()`. يملك كل منهما علاقة `aids()`.
- ينتمي `Aid` إلى `orphan()`، وقد ترتبط به `sponsorship()` و`need()` معًا أو إحداهما أو لا واحدة منهما.

## المتحكمات وقواعد الأعمال

راجع [المتحكمات](../app/Http/Controllers) و[النماذج](../app/Models).

| المتحكم | المسؤولية والقيود |
|---|---|
| AuthController | محاولة الدخول وتدوير الجلسة وربطها بكلمة المرور والتحويل حسب الدور. يبطل الخروج الجلسة ويجدّد رمز CSRF |
| OrphanController | بيانات الطفل وولي الأمر. يمنع تاريخ الميلاد المستقبلي والحذف عند وجود كفالات أو احتياجات أو مساعدات |
| SponsorController | حفظ User وSponsor داخل معاملة DB واحدة، وتحديد الدور على الخادم. يمنع حذف كفيل له كفالات. يحذف ملف الكفيل وحساب الدخول معًا عند السماح |
| SponsorshipController | كفالة monthly أو one_time بحالة active أو paused أو completed. المبلغ موجب والنهاية لا تسبق البداية. يمنع تبديل الأطراف أو الحذف عند وجود مساعدات |
| NeedController | وصف وأولوية وحالة وتاريخ تبليغ غير مستقبلي. يمنع تغيير اليتيم أو حذف الاحتياج المرتبط بمساعدة |
| AidController | يطابق روابط الكفالة والاحتياج مع اليتيم المحدد، ويعيد التحقق من الروابط الحالية عند إغفالها في التعديل. فك الارتباط يتطلب إرسال قيمة فارغة. تاريخ المساعدة لا يتجاوز اليوم |
| ReportController | تصفية وجلب تقارير الإدارة مع علاقات الأيتام والكفلاء اللازمة للعرض. لكل تقرير معامل صفحات مستقل |
| PortalController | إحصائيات الكفيل وقوائمه وتفاصيل اليتيم ضمن نطاق الكفالات السارية، مع تحديد الحقول المسترجعة |

تستخدم القوائم 15 سجلًا في الصفحة وترتيبًا تنازليًا بالمعرّف. يحسب مسار لوحة الإدارة أعداد الأيتام والكفلاء والكفالات النشطة والاحتياجات والمساعدات. يجلب View Composer في [AppServiceProvider](../app/Providers/AppServiceProvider.php) أحدث خمس مساعدات حسب تاريخ المساعدة ثم المعرّف.

## خريطة المسارات والصلاحيات

| الوصول | الطلب | الوجهة |
|---|---|---|
| عام | `GET /` و`GET /login` | home وlogin |
| عام مع تحديد المعدل | `POST /login` | AuthController.login |
| مستخدم مسجّل | `POST /logout` | AuthController.logout |
| مسؤول | `GET /dashboard` و`GET /reports` | لوحة الإدارة والتقارير |
| مسؤول | موارد `orphans, sponsors, sponsorships, needs, aids` | سبعة إجراءات لكل مورد |
| كفيل نشط | `GET /sponsor/{page}` | يقبل فقط dashboard وsponsorships وorphans وneeds وaids |
| كفيل نشط | `GET /sponsor/orphans/{id}` | معرّف رقمي ليتيم داخل نطاق الحساب |

تعرّف تهيئة Laravel كذلك مسار الصحة `GET /up`. لمراجعة المسارات المسجّلة استخدم `php artisan route:list`.

في الجدول التالي يمثل `R` اسم المورد بالجمع، و`{record}` معرّفه. مثال التعديل `GET /orphans/1/edit`، واسم المسار `orphans.edit`.

| HTTP | النمط | الإجراء |
|---|---|---|
| GET | `/R` | index |
| GET | `/R/create` | create |
| POST | `/R` | store |
| GET | `/R/{record}` | show |
| GET | `/R/{record}/edit` | edit |
| PUT أو PATCH | `/R/{record}` | update |
| DELETE | `/R/{record}` | destroy |

## حدود الوصول والتقارير

يعدّ `Sponsorship::active()` الكفالة سارية إذا كانت حالتها نشطة، وبدأت، ولم تنتهِ قبل اليوم، وكان اليتيم والكفيل نشطين. يشمل النطاق يوم النهاية. مصدر اليوم هو وقت التطبيق.

- يرى الكفيل احتياجات الأيتام المشمولين، وتظهر له المساعدات المرتبطة بكفالاته السارية والمتطابقة مع اليتيم. لا يكفي ارتباط المساعدة بالاحتياج وحده. رمز `OR-` متبوع بالمعرّف وسيلة عرض، ويُفرض التفويض على الاستعلام نفسه.
- تعرض التفاصيل الرمز والجنس والعمر المحسوب. لا تُعرض الأسماء أو معلومات ولي الأمر أو وصف الاحتياج أو ملاحظات المساعدة للكفيل.
- يفلتر `report_type` نوع التقرير. يجمع `report_status=active` حالات active وpending وopen وin_progress، ويجمع paused حالتي paused وinactive، ويطابق completed الحالة المكتملة. لا يطبق فلتر الحالة على المساعدات.
- يقارن `from_date` و`to_date` بتاريخ إنشاء السجل `created_at` شاملًا الطرفين. فلتر الحالة في التقرير لا يحسب سريان التواريخ بالطريقة المستخدمة في بطاقة الكفالات النشطة.

## حماية الطلبات

يحدد التطبيق ست محاولات في الدقيقة لكل IP واثنتي عشرة لكل معرّف بريد موحّد. تعيد الطلبات غير المخوّلة بحسب الدور 403، وتفاصيل اليتيم خارج نطاق الكفيل 404. تشمل الحماية كذلك ترميز Blade وCSRF وترويسات الاستجابة. راجع [نتائج الاختبارات](TESTING_REPORT.md) لمعرفة ما جرى اختباره وحدود التغطية.
