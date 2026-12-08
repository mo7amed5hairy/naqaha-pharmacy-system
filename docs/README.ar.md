# نقاهة - نظام إدارة الصيدليات

## نبذة عن المنتج
**نقاهة** هو تطبيق ويب لإدارة عمليات الصيدلية اليومية: إدارة الأدوية وأنواع الوحدات، متابعة المخزون، تسجيل الصرف، إنشاء فواتير، وعرض تقارير شهرية وتقارير جرد. الواجهة عربية بالكامل ومناسبة للاستخدام على الشاشات المختلفة (حاسب/تابلت/جوال).

## ما الذي ستحصل عليه
- ملفات المشروع البرمجية كاملة (Laravel + Blade).
- قاعدة بيانات SQLite جاهزة للإعداد (أو إمكانية استخدام MySQL).
- ملف إعدادات `.env.example`.
- بيانات تجريبية (Seeder) لإنشاء مستخدم مدير وأصناف تجريبية.
- هذا الدليل وملفات الاعتمادات.

## المتطلبات
قبل التشغيل تأكد من توفر:
- PHP 8.2 أو أحدث
- Composer
- امتدادات PHP الشائعة: `mbstring`, `openssl`, `pdo`, `pdo_sqlite` (أو `pdo_mysql`), `fileinfo`, `ctype`, `tokenizer`, `xml`
- متصفح حديث (Chrome / Edge / Firefox)

> ملاحظة: Node.js غير مطلوب للتشغيل الأساسي لأن ملفات الواجهة الجاهزة مضمنة. ستحتاج Node.js فقط إذا رغبت في تعديل وبناء أصول Vite.

## التثبيت خطوة بخطوة (محلياً)
1. فك ضغط الملف في مجلد المشروع (مثلاً داخل `C:\laragon\www` أو أي مجلد تختاره).
2. افتح Terminal داخل مجلد المشروع.
3. ثبّت اعتماديات PHP:
   ```bash
   composer install
   ```
4. أنشئ ملف الإعدادات:
   ```bash
   copy .env.example .env
   ```
   (على Linux/Mac: `cp .env.example .env`)
5. أنشئ مفتاح التطبيق:
   ```bash
   php artisan key:generate
   ```
6. أنشئ قاعدة البيانات (SQLite الافتراضي):
   - تأكد من وجود الملف: `database/database.sqlite`
   - إن لم يكن موجوداً أنشئه:
     - Windows PowerShell: `New-Item -ItemType File -Path database/database.sqlite -Force`
     - Linux/Mac: `touch database/database.sqlite`
7. شغّل الترحيلات والبيانات التجريبية:
   ```bash
   php artisan migrate --seed
   ```
8. شغّل التطبيق:
   ```bash
   php artisan serve
   ```
9. افتح المتصفح على:
   `http://127.0.0.1:8000/login`

## بيانات الدخول التجريبية (بعد seed)
- كود الموظف: `1001`
- كلمة المرور: `12345678`

> غيّر بيانات المدير بعد أول تسجيل دخول.

## استخدام MySQL بدلاً من SQLite (اختياري)
1. أنشئ قاعدة بيانات MySQL.
2. عدّل في `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=naqhah
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. نفّذ:
   ```bash
   php artisan migrate --seed
   ```

## كيفية تعديل الإعدادات
كل الإعدادات الأساسية في ملف `.env`:
- `APP_NAME`: اسم النظام الظاهر.
- `APP_URL`: رابط الموقع.
- `APP_LOCALE`: اللغة الافتراضية (ar).
- `APP_TIMEZONE`: المنطقة الزمنية.
- إعدادات قاعدة البيانات: `DB_*`.

## كيفية تغيير الشعار والاسم
- الشعار: استبدل الملف `public/images/logo.svg` بشعارك (بنفس الاسم أو عدّل المسار في `resources/views/layouts/app.blade.php` و`resources/views/auth/login.blade.php`).
- اسم النظام: غيّر `APP_NAME` في `.env`.
- نصوص الواجهة: موجودة داخل ملفات الواجهات `resources/views/`.

## تشغيل مجدول التهيئة الشهرية (اختياري)
يوجد أمر لتهيئة مخزون شهري:
```bash
php artisan stock:initialize-monthly
```
على Windows يمكن استخدام `run_scheduler.bat` أو إعداد Task Scheduler لتشغيل:
```bash
php artisan schedule:run
```

## حل المشاكل الشائعة
### الصفحة لا تعمل / خطأ 500
- تأكد من تنفيذ:
  ```bash
  php artisan key:generate
  php artisan migrate --seed
  ```
- تأكد من صلاحيات الكتابة لمجلدي `storage` و`bootstrap/cache`.

### لا يمكن تسجيل الدخول
- تأكد من تشغيل `php artisan migrate --seed`.
- استخدم بيانات الدخول التجريبية: `1001 / 12345678`.

### خطأ قاعدة بيانات SQLite
- تأكد من وجود `database/database.sqlite`.
- تأكد من تفعيل امتداد `pdo_sqlite` في PHP.

### الأيقونات/التنسيق لا تظهر بشكل صحيح
- تأكد من وجود مجلد `public/css` و`public/js` و`public/webfonts` كما هي.
- امسح كاش المتصفح.

## ملاحظات مهمة
- غيّر كلمة مرور المدير الافتراضية قبل الاستخدام الحقيقي.
- لا ترفع ملف `.env` إلى أي مستودع عام.
- راجع ملف `CREDITS.md` للاطلاع على تراخيص الأصول والمكتبات.


## قاموس أدوية كبير (Seeder)

لإضافة أكثر من 5000 دواء إلى قاموس الأدوية:

`ash
php artisan db:seed --class=MedicineDictionarySeeder
`

راجع أيضًا: docs/INSTALLATION_GUIDE.ar.md و docs/INSTALLATION_GUIDE.en.md.
