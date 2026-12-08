# دليل تثبيت وتشغيل نظام نقاهة لإدارة الصيدليات

هذا الدليل يشرح خطوات تثبيت مشروع **نقاهة - نظام إدارة صيدليات** وتشغيله محليًا (Laragon/XAMPP) أو على استضافة، مع خطوات قاعدة البيانات والتشغيل واستيراد قاموس الأدوية.

> هذا الدليل مدعوم بالصور من داخل المشروع (مجلد docs/installation/).

---

## 1) المتطلبات

### متطلبات الخادم/الجهاز
- PHP **8.2** أو أحدث
- Composer
- MySQL 5.7+ / MariaDB (اختياري) أو SQLite (الافتراضي في المشروع)
- Apache/Nginx (أو Laragon/XAMPP)
- امتدادات PHP الشائعة: mbstring, openssl, pdo, pdo_sqlite أو pdo_mysql, 	okenizer, xml, ctype, json, ileinfo

### اختياري (للتطوير/البناء)
- Node.js + npm (فقط إذا أردت تشغيل 
pm run build)
- Git

---

## 2) تثبيت المشروع على سيرفر محلي (Laragon / XAMPP)

### الطريقة A: Laragon (مُوصى بها على Windows)
1. انسخ مجلد المشروع إلى:
   C:\laragon\www\pharmacy-system
2. شغّل Laragon (Apache + MySQL إن احتجت MySQL).
3. افتح Terminal داخل مجلد المشروع.

### الطريقة B: XAMPP
1. انسخ مجلد المشروع إلى:
   C:\xampp\htdocs\pharmacy-system
2. شغّل Apache (و MySQL إذا كنت ستستخدم MySQL).
3. افتح Terminal داخل مجلد المشروع.

### صورة (واجهة النظام بعد التشغيل)
![تسجيل الدخول](installation/step-02.png)

---

## 3) إعداد ملف البيئة (.env)

1. انسخ ملف البيئة:
   `ash
   copy .env.example .env
   `
   (أو cp .env.example .env على Linux/Mac)

2. افتح ملف .env وعدّل الإعدادات الأساسية:

`env
APP_NAME="نقاهة"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost/pharmacy-system/public
`

> إذا كنت تستخدم php artisan serve غيّر APP_URL إلى:
> APP_URL=http://127.0.0.1:8000

---

## 4) إعداد قاعدة البيانات

## الخيار 1 (الافتراضي): SQLite (أسهل)
المشروع مضبوط افتراضيًا على SQLite.

في .env:
`env
DB_CONNECTION=sqlite
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=
`

تأكد من وجود ملف قاعدة البيانات:
database/database.sqlite

إذا لم يكن موجودًا أنشئ ملفًا فارغًا بنفس الاسم.

## الخيار 2: MySQL
1. أنشئ قاعدة بيانات جديدة (مثلاً pharmacy_system) بترميز utf8mb4_unicode_ci.
2. عدّل .env:

`env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pharmacy_system
DB_USERNAME=root
DB_PASSWORD=
`

### صورة (لوحة التحكم بعد الدخول)
![لوحة التحكم](installation/step-03.png)

---

## 5) تثبيت الاعتمادات (Dependencies)

داخل مجلد المشروع نفّذ:

`ash
composer install
`

ثم أنشئ مفتاح التطبيق:

`ash
php artisan key:generate
`

### (اختياري) ملفات الواجهة الأمامية
المشروع يعمل محليًا بالملفات الموجودة، لكن إذا أردت بناء الأصول:
`ash
npm install
npm run build
`

> إذا ظهر خطأ مثل Cannot find package 'vite' فهذا يعني أن 
pm install لم يتم بعد.

---

## 6) تشغيل المايجريشن والبيانات التجريبية

### تشغيل الجداول (Migrations)
`ash
php artisan migrate
`

### تشغيل البيانات التجريبية (Seeder)
`ash
php artisan db:seed
`

سيتم إنشاء مستخدم أدمن تجريبي:
- كود الموظف: 1001
- كلمة المرور: 12345678

### صورة (صفحة الأدوية)
![الأدوية](installation/step-04.png)

---

## 7) تشغيل قاموس الأدوية (أكثر من 5000 دواء)

المشروع يحتوي على Seeder مخصص لإضافة **قاموس أدوية كبير (أكثر من 5000 دواء)** لأغراض التجربة/البيع.

### الأمر
`ash
php artisan db:seed --class=MedicineDictionarySeeder
`

### ماذا يفعل هذا السيدر؟
- يضيف قاموس أدوية كبير (يستهدف 5200+ دواء).
- يتجنب التكرار (لا يكرر نفس الاسم إذا كان موجودًا).
- يستخدم أول unit type موجودة، وإن لم توجد ينشئ وحدة افتراضية.

### ملاحظات
- يمكن تشغيله بعد php artisan migrate.
- يمكن تشغيله مرة أخرى بأمان (لن يضيف تكرارًا ولن يكرر الإدخال إذا وصل للعدد المستهدف).

### صورة (إدارة المخزون)
![المخزون](installation/step-11.png)

---

## 8) تشغيل المشروع

### الخيار A: عبر Laragon/XAMPP (Apache)
افتح المتصفح على:
http://localhost/pharmacy-system/public

### الخيار B: عبر خادم Laravel المدمج
`ash
php artisan serve
`
ثم افتح:
http://127.0.0.1:8000

### بيانات الدخول التجريبية
- كود الموظف: 1001
- كلمة المرور: 12345678

### صورة (إنشاء فاتورة)
![فاتورة](installation/step-12.png)

---

## 9) (اختياري) استضافة cPanel

1. ارفع ملفات المشروع إلى السيرفر.
2. اجعل public هو Document Root (أو انقل محتويات public حسب إعداد الاستضافة).
3. أنشئ قاعدة بيانات MySQL ومستخدمًا واربطهما.
4. عدّل .env بإعدادات الاستضافة وقاعدة البيانات.
5. نفّذ:
`ash
composer install --no-dev
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
`
6. تأكد من صلاحيات الكتابة لمجلدات:
storage/ و ootstrap/cache/

---

## 10) التخصيص السريع

- اسم المشروع: من .env (APP_NAME) ومن إعدادات config/app.php.
- الشعار: public/images/logo.svg
- خلفية تسجيل الدخول: public/images/login-bg.svg
- صفحة الأدوية الافتراضية: public/images/medicines.svg
- ألوان/ستايل: ملفات Blade + Tailwind CSS

---

## 11) حل المشاكل الشائعة

### الصفحة تظهر بدون تنسيق
- تأكد من APP_URL صحيح (خصوصًا مع Laragon تحت مجلد فرعي).
- نفّذ:
`ash
php artisan optimize:clear
`
- ثم Hard Refresh بالمتصفح (Ctrl+F5).

### خطأ 404 على /public
- تأكد أن المسار المستخدم ينتهي بـ /public عند التشغيل عبر Apache.
- أو استخدم php artisan serve.

### خطأ قاعدة البيانات
- راجع إعدادات DB في .env.
- في SQLite تأكد أن database/database.sqlite موجود.
- ثم:
`ash
php artisan migrate
`

### مشكلة في الصلاحيات
- شغّل:
`ash
php artisan permission:cache-reset
`
(إن وُجدت) أو امسح الكاش:
`ash
php artisan optimize:clear
`

---

## 12) صور إضافية من النظام

### شاشة المستخدمين
![المستخدمين](installation/step-05.png)

### شاشة صلاحيات المستخدمين
![الصلاحيات](installation/step-06.png)

### شاشة الجرد/التقارير
![التقارير](installation/step-16.png)

---

## حقوق وملاحظات
- النظام مُجهز للعمل باللغة العربية و RTL.
- لا تقم برفع ملف .env إلى GitHub.
