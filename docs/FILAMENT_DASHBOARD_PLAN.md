# خطة إضافة لوحة تحكم Filament (بدون إزالة اللوحة الحالية)

## 1. ملخص اللوحة الحالية

تم مراجعة `routes/web` وجميع الـ Controllers والوظائف المرتبطة بلوحة التحكم، وهذا ملخصها:

### 1.1 المسارات (Admin)

| المسار | الاسم | الـ Controller | الوظيفة |
|--------|--------|----------------|----------|
| `GET /dashboard` | dashboard | Closure | عرض صفحة لوحة التحكم الرئيسية |
| `GET /contents/services` | contents.services | ContentController@indexServices | قائمة الخدمات |
| `GET /contents/about` | contents.about | ContentController@indexAbout | قائمة "من نحن" |
| `GET /contents/questions` | contents.questions | ContentController@indexQuestions | قائمة الأسئلة |
| `GET /contents/team` | contents.team | ContentController@indexTeam | قائمة الفريق |
| `GET /contents/client` | contents.clients | ContentController@indexClient | قائمة العملاء |
| `contents` (resource) | - | ContentController | create, store, show, edit, update, destroy للمحتوى |
| `subscribers` (resource) | - | SubscriberController | index, store, destroy للمشتركين |
| `setting` (resource) | - | SettingController | edit, update للإعدادات |
| `GET /contact` | contact.index | ContactController@index | قائمة رسائل التواصل |
| `GET /login` | login.show | AuthController@showLogin | صفحة تسجيل الدخول |
| `POST /login` | login | AuthController@login | تنفيذ تسجيل الدخول |
| `GET /logout` | logout | AuthController@logout | تسجيل الخروج |
| `GET /profile` | user.profile | AuthController@showProfile | الملف الشخصي |
| `PUT /update` | user.update | AuthController@update | تحديث بيانات المستخدم |

### 1.2 الـ Controllers والوظائف

- **ContentController**: إدارة المحتوى حسب النوع (Service, About, Question, Team, Client) — index لكل نوع، create/store، edit/update، destroy.
- **SettingController**: تعديل إعدادات الموقع (edit, update) — سجل واحد غالباً.
- **SubscriberController**: قائمة المشتركين (index)، إضافة من الموقع (store)، حذف (destroy).
- **ContactController**: قائمة رسائل التواصل (index)، استقبال الرسائل من الموقع (store).
- **AuthController**: تسجيل الدخول/الخروج، عرض وتحديث الملف الشخصي.

### 1.3 النماذج (Models)

- **Content** (type: service, about, question, testimonials, team, client)
- **Setting**
- **Subscriber**
- **Contact**
- **User**

### 1.4 واجهات اللوحة الحالية (Views)

- `admin.dashboard` — الصفحة الرئيسية للوحة
- `admin.login` — تسجيل الدخول
- `admin.profile` — الملف الشخصي
- `admin.service`, `admin.about`, `admin.question`, `admin.team`, `admin.client` (index + cu)
- `admin.setting.setting`
- `admin.subscribers.index`
- `admin.contacts.index`
- Layouts: `layout`, `sidebar`, `topbar`

---

## 2. الهدف من الخطة

إضافة **لوحة تحكم Filament** احترافية بمسار منفصل (مثلاً `/admin` أو `/filament`) تحتوي على نفس الوظائف الحالية وأكثر، مع **الإبقاء على اللوحة الحالية** كما هي دون حذف أو كسر.

---

## 3. المراحل المقترحة

### المرحلة 0: التحضير (قبل Filament)

- [x] التأكد من أن جدول `users` أو آلية المصادقة الحالية متوافقة مع Filament (مثلاً وجود حقل يمكن استخدامه للـ login مثل `email` أو `username`).
- [x] مراجعة أن جميع الـ Models تحتوي على `$fillable` أو `$guarded` المناسبة.
- [ ] (اختياري) توحيد استخدام إما `email` أو `username` لتسجيل الدخول في Filament لاحقاً.

**تم التنفيذ:**
- **User:** الجدول والـ Model يحتويان على `email` و`username` — اللوحة الحالية تستخدم `username` وسيتم ضبط Filament على ذلك في المرحلة 2.
- **Content:** تمت إضافة `sub_title` إلى `$fillable` (مستخدم في ContentService ولم يكن في الـ Model).
- **Setting:** تمت إضافة الحقول التالية إلى `$fillable` لتطابق جدول `settings`: `facebook_url`, `instagram_url`, `x_url`, `linkedin_url`, `google_map_url`.
- **Subscriber, Contact:** الـ `$fillable` كانت مكتملة ولا تحتاج تعديل.

---

### المرحلة 1: تثبيت وإعداد Filament

1. **التثبيت**
   - [x] تثبيت Filament v4 (أحدث إصدار مستقر) عبر Composer:
     ```bash
     composer require filament/filament:"^4.0"
     ```
   - [x] تثبيت Panel:
     ```bash
     php artisan filament:install --panels
     ```
   - [x] اختيار إنشاء panel باسم `admin` (أو `filament`) بحيث يكون المسار مختلفاً عن `/dashboard` الحالي، مثلاً: `/admin` للوحة Filament.

2. **الإعداد**
   - [x] تكوين الـ Panel في `app/Providers/Filament/AdminPanelProvider.php` (أو الملف المنشأ):
     - مسار الدخول: مثلاً `Path::make('admin')` حتى لا يتعارض مع `dashboard` الحالي.
     - استخدام نفس الـ Guard والـ User model الحالي (مثلاً `auth()->guard('web')`).
   - [x] إذا كان تسجيل الدخول الحالي يعتمد على `username` وليس `email`، ضبط Filament لاستخدام `username` في صفحة الـ login.

3. **التحقق**
   - [x] الدخول إلى `/admin` (أو المسار المختار) والتأكد من ظهور لوحة Filament بدون تعطيل `/dashboard` أو `/login` الحالية.

**النتيجة:** لوحة Filament تعمل بمسار منفصل، واللوحة القديمة ما زالت على `/dashboard`.

**تم التنفيذ:**
- تثبيت `filament/filament` ^4.0 (الإصدار 4.9.0) و`php artisan filament:install --panels` — تم إنشاء `app/Providers/Filament/AdminPanelProvider.php` مع مسار `admin`.
- الـ Panel مُكوَّن على المسار `/admin` (لوحة Filament على `/admin`، تسجيل الدخول على `/admin/login`).
- تم إنشاء صفحة تسجيل دخول مخصصة `App\Filament\Pages\Auth\Login` تستخدم **username** بدلاً من email، مع رسالة خطأ بالعربية.
- تم تطبيق واجهة `FilamentUser` على نموذج `User` مع `canAccessPanel()` يعيد `true`.
- تسجيل الـ Provider في `bootstrap/providers.php` تم تلقائياً. اللوحة القديمة (`/dashboard`, `/login`) لم تُغيَّر.

---

### المرحلة 2: موارد المستخدم والملف الشخصي (User / Profile)

1. **تسجيل الدخول في Filament**
   - [x] إذا كان الـ User يستخدم `username`: تكوين `FilamentUser` أو تعديل شاشة تسجيل الدخول لاستخدام `username` بدلاً من `email`. *(تم في المرحلة 1)*
   - [x] التأكد من أن نفس جدول `users` ومعلومات الجلسة مستخدمة حتى لا يضطر المستخدم لتسجيل الدخول مرتين.

2. **الملف الشخصي**
   - [x] استخدام Filament Profile page (إن وُجد في الإصدار) أو إنشاء صفحة مخصصة داخل الـ Panel لتعديل الاسم، البريد، اسم المستخدم، وكلمة المرور.
   - [x] نقل منطق `AuthController@update` و`showProfile` إلى Filament (صفحة أو Resource) دون حذف الـ routes الحالية؛ يمكن لاحقاً إعادة توجيه روابط الملف الشخصي من اللوحة القديمة إلى Filament إذا رغبت.

**النتيجة:** إدارة المستخدم والملف الشخصي تعمل داخل Filament مع بقاء الخيار القديم إن أردت.

**تم التنفيذ:**
- إنشاء صفحة مخصصة **`App\Filament\Pages\Auth\EditProfile`** تمتد من `Filament\Auth\Pages\EditProfile` مع إضافة حقل **اسم المستخدم** (username) مع التحقق `unique(ignoreRecord: true)`.
- النموذج يتضمن: الاسم، اسم المستخدم، البريد الإلكتروني، كلمة المرور (اختيارية مع تأكيد)، وكلمة المرور الحالية (عند تغيير كلمة المرور أو البريد).
- تسجيل الصفحة في الـ Panel عبر `->profile(EditProfile::class)` في `AdminPanelProvider`.
- المسار: **`/admin/profile`**. الرابط يظهر في قائمة المستخدم (أيقونة المستخدم في الشريط العلوي أو الجانبي). لم يتم حذف مسارات اللوحة الحالية (`/profile`, `PUT /update`).

---

### المرحلة 3: موارد المحتوى (Content)

1. **إنشاء ContentResource في Filament**
   - [x] نموذج: `Content` مع الحقول: title, sub_title, description, image_path, index, type.
   - [x] استخدام Filament Forms و Tables مع:
     - فلترة حسب `type` (Service, About, Question, Testimonials, Team, Client).
     - رفع الصور لـ `image_path` (استخدام FileUpload مع مسار مناسب، مثلاً نفس منطق `uploadFileInPublic` أو تخزين في storage ثم عرض الرابط).
   - [x] إعادة استخدام قواعد التحقق والمنطق من `ContentService` إن أمكن (أو نقله إلى Form Request أو إلى الـ Resource).

2. **التمييز بين الأنواع في الواجهة**
   - [x] إما تبويبات (Tabs) داخل نفس الـ Resource حسب `type`.
   - [x] أو إعدادات في الجدول (فلاتر) لاختيار نوع المحتوى مع إمكانية إنشاء/تعديل من نفس الشاشة.

3. **الترتيب (index)**
   - [x] دعم حقل `index` للترتيب وعرضه في الجدول مع إمكانية التعديل.

**النتيجة:** إدارة كاملة للمحتوى (خدمات، من نحن، أسئلة، فريق، عملاء، وشهادات) من لوحة Filament مع الحفاظ على اللوحة الحالية.

**تم التنفيذ:**
- إنشاء **ContentResource** (`App\Filament\Resources\Contents\`) عبر `php artisan make:filament-resource Content --generate --view`.
- **النموذج (ContentForm):** العنوان، العنوان الفرعي، الوصف، الصورة (FileUpload على `disk('public')` ومجلد `Image/Services`)، الترتيب (index)، النوع (Select من TypeEnum مع تسميات عربية: خدمات، من نحن، أسئلة، شهادات، الفريق، العملاء).
- **الجدول (ContentsTable):** أعمدة للصورة (مع disk public)، العنوان، العنوان الفرعي، الترتيب، النوع (مع عرض التسمية بدل الرقم)، وتواريخ الإنشاء/التحديث. **فلتر Select** حسب النوع. **ترتيب افتراضي** حسب `index`.
- **Infolist:** عرض تفاصيل السجل مع تسمية النوع.
- **التسميات والتنقل:** مجموعة "المحتوى" وتسميات بالعربية. اللوحة الحالية (`/contents/*`) لم تُحذف.

---

### المرحلة 4: الإعدادات (Setting)

1. **إنشاء SettingResource أو صفحة إعدادات واحدة**
   - [x] بما أن الإعدادات غالباً سجل واحد (مثلاً `id = 1`)، يفضّل استخدام **صفحة مخصصة (Custom Page)** في Filament بدلاً من Resource كامل.
   - [x] نموذج يحتوي حقول: title, description, phone_number, email, address، وأي حقول إضافية (مثل google_map_url، روابط السوشيال ميديا).
   - [x] حفظ التعديلات على نفس السجل المستخدم في اللوحة الحالية حتى يبقى الموقع الأمامي يعمل بنفس البيانات.

2. **التحقق**
   - [x] تعديل إعدادات من Filament ثم التأكد أن الصفحة الرئيسية تعرض نفس البيانات.

**النتيجة:** إدارة الإعدادات من Filament مع بقاء اللوحة الحالية وقاعدة البيانات كما هي.

**تم التنفيذ:**
- إنشاء صفحة **`App\Filament\Pages\SettingsPage`** (صفحة مخصصة وليست Resource).
- النموذج مقسّم إلى أقسام: **البيانات الأساسية** (title, description, phone_number, email, address)، **روابط التواصل الاجتماعي** (facebook_url, instagram_url, x_url, linkedin_url) قابلة للطي، **خريطة الموقع** (google_map_url) قابلة للطي.
- إذا لم يوجد سجل إعدادات، يُنشأ سجل افتراضي تلقائياً عند أول فتح للصفحة.
- التسميات معربة ومترجمة عبر `lang/ar/filament.php` و `lang/en/filament.php` (مفتاح `filament.settings.*`).
- المسار: **`/admin/settings-page`**. الصفحة تظهر في الشريط الجانبي ضمن مجموعة "المحتوى". اللوحة الحالية (`/setting/{id}/edit`) لم تُحذف.

---

### المرحلة 5: المشتركون (Subscribers)

1. **إنشاء SubscriberResource**
   - [x] جدول: عرض البريد وتاريخ التسجيل (وما تريد).
   - [x] إمكانية حذف مشترك (استخدام DeleteAction).
   - [x] عدم الحاجة لإنشاء مشترك يدوياً من اللوحة غالباً (الاستمرار باستقبال الـ store من الموقع العام).

2. **التحقق**
   - [x] التأكد أن نموذج الاشتراك في الموقع (`/subscribers` أو النموذج في الصفحة الرئيسية) ما زال يعمل ويظهر المشتركون الجدد في Filament.

**النتيجة:** قائمة المشتركين وإدارة الحذف من Filament.

**تم التنفيذ:**
- إنشاء **SubscriberResource** (`App\Filament\Resources\Subscribers\`) عبر `make:filament-resource Subscriber --generate --view`.
- **الجدول:** البريد الإلكتروني، تاريخ الاشتراك (created_at)، مع إجراءات عرض وحذف وحذف جماعي. ترتيب افتراضي حسب تاريخ الاشتراك (الأحدث أولاً).
- **تعطيل إنشاء مشترك من اللوحة:** `canCreate()` يعيد `false`، وحذف صفحات create و edit من `getPages()` (تبقى index و view فقط).
- التسميات معربة/مترجمة عبر `filament.subscribers.*`. المجموعة: "المحتوى". مسار القائمة: **`/admin/subscribers`**. مسار `POST /subscribers` في الموقع لم يُغيَّر.

---

### المرحلة 6: رسائل التواصل (Contacts)

1. **إنشاء ContactResource**
   - [x] جدول: name, email, phone_number, subject, message, created_at.
   - [x] عرض للقراءة فقط أو تفاصيل الرسالة (بدون تعديل).
   - [x] إمكانية حذف الرسائل (وحذف جماعي).
   - [x] عدم تغيير route `POST /contact` الحالي؛ يبقى يستقبل الرسائل ويخزنها ويُرسل الإيميل كما هو.

2. **التحقق**
   - إرسال رسالة من نموذج التواصل في الموقع والتأكد من ظهورها في Filament.

**النتيجة:** عرض وإدارة رسائل التواصل من Filament مع بقاء استقبال الرسائل من الموقع كما هو.

**تم التنفيذ:**
- إنشاء **ContactResource** (`App\Filament\Resources\Contacts\`) عبر `make:filament-resource Contact --generate --view`.
- **الجدول:** الاسم، البريد، رقم الهاتف، الموضوع، الرسالة (اختياري)، تاريخ الاستلام؛ ترتيب افتراضي حسب الأحدث. إجراءات: عرض، حذف، حذف جماعي.
- **صفحات:** قائمة (index) وعرض (view) فقط؛ لا إنشاء ولا تعديل (`canCreate()` = false، حذف صفحات create و edit).
- التسميات عبر `filament.contacts.*` والمجموعة "المحتوى". مسار القائمة: **`/admin/contacts`**. مسار `POST /contact` لم يُغيَّر.

---

### المرحلة 7: تحسينات إضافية (اختيارية)

- **لوحة رئيسية (Dashboard) في Filament**
  - [x] إحصائيات سريعة: عدد المحتويات، عدد المشتركين، عدد رسائل التواصل (ويدجت StatsOverview مع روابط للموارد).
- **صلاحيات (Roles/Permissions)** — لم يُنفَّذ
  - إذا أضفت لاحقاً أدواراً (مثلاً عبر Spatie Laravel Permission)، ربطها مع Filament للتحكم في من يرى ماذا.
- **سجل النشاط (Activity Log)** — لم يُنفَّذ
  - تتبع من عدّل ماذا ومتى (يمكن استخدام حزم مثل spatie/laravel-activitylog مع Filament).
- **تصدير (Export)** — [x] تم التنفيذ
  - تصدير المشتركين ورسائل التواصل إلى CSV/XLSX من زر في رأس الجدول (ExportAction مع SubscriberExporter و ContactExporter). نشر migrations الخاصة بـ filament-actions.
- **إشعارات** — لم يُنفَّذ
  - إشعار داخل Filament عند وصول رسالة تواصل جديدة أو مشترك جديد (مثلاً عبر Filament Notifications أو قنوات أخرى).

**تم التنفيذ (لوحة رئيسية):**
- إنشاء **StatsOverview** (`App\Filament\Widgets\StatsOverview.php`) يعرض: عدد المحتويات، عدد المشتركين، عدد رسائل التواصل، مع أيقونات وروابط لصفحات الموارد. التسميات عبر `filament.dashboard.stats.*`.

**تم التنفيذ (تصدير):**
- **SubscriberExporter** و **ContactExporter** (`App\Filament\Exports\`) مع أعمدة مترجمة. زر **تصدير** في رأس جدول المشتركين وجدول رسائل التواصل (CSV/XLSX). ترجمات الإشعارات في `filament.export.*`. نشر وتشغيل migrations الخاصة بـ `filament-actions` (exports، imports، failed_import_rows).

---

## 4. هيكل المسارات بعد التنفيذ (مقترح)

| الاستخدام | المسار الحالي | مسار Filament المقترح |
|-----------|----------------|------------------------|
| لوحة تحكم قديمة | `/dashboard` | يبقى كما هو |
| تسجيل الدخول قديم | `/login` | يبقى كما هو |
| لوحة Filament | — | `/admin` (أو `/filament`) |
| تسجيل الدخول Filament | — | `/admin/login` (ضمن Panel) |

بهذا لا يتم حذف أي route قديم، وتكون لوحة Filament إضافة موازية احترافية.

---

## 5. قائمة تحقق نهائية

- [ ] Filament مثبت و Panel يعمل على مسار منفصل.
- [ ] تسجيل الدخول (username/email) يعمل مع نفس جدول المستخدمين.
- [ ] الملف الشخصي متاح داخل Filament.
- [ ] Content (جميع الأنواع) يُدار من Filament مع صور وترتيب.
- [ ] الإعدادات (Setting) قابلة للتعديل من Filament.
- [ ] المشتركون (Subscribers) معروضون وقابلون للحذف.
- [ ] رسائل التواصل (Contacts) معروضة وقابلة للإدارة.
- [ ] اللوحة الحالية (`/dashboard` وجميع روابطها) ما زالت تعمل دون تغيير.
- [ ] نموذج الاشتراك ونموذج التواصل في الموقع العام يعملان كما هما.

---

## 6. مراجع مفيدة

- [Filament 4.x - Documentation](https://filamentphp.com/docs/4.x)
- [Filament Resources](https://filamentphp.com/docs/4.x/panels/resources/getting-started)
- [Custom Pages](https://filamentphp.com/docs/4.x/panels/pages)
- [Authentication (Custom User)](https://filamentphp.com/docs/4.x/panels/users)

---

*آخر تحديث: بناءً على مراجعة routes/web والـ Controllers والـ Views في المشروع.*
