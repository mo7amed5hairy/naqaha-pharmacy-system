# نقاهة - نظام إدارة الصيدليات

تطبيق ويب عربي لإدارة الصيدليات والمخزون والفواتير والتقارير.

## البدء السريع
راجع دليل التثبيت الكامل هنا: [`docs/README.ar.md`](docs/README.ar.md)

## المتطلبات الأساسية
- PHP 8.2+
- Composer

## تشغيل سريع
```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

بيانات الدخول التجريبية:
- كود الموظف: `1001`
- كلمة المرور: `12345678`

## الترخيص والاعتمادات
راجع [`CREDITS.md`](CREDITS.md).
