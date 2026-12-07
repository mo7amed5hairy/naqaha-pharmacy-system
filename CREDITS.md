# CREDITS / الاعتمادات وتراخيص الطرف الثالث

هذا الملف يوضح الأصول والمكتبات الخارجية المستخدمة في منتج "نقاهة - نظام إدارة الصيدليات".

## 1) المكتبات البرمجية (عبر Composer)

| الحزمة | الاستخدام | الترخيص | المصدر |
|---|---|---|---|
| laravel/framework (^12) | إطار العمل الخلفي | MIT | https://github.com/laravel/framework |
| laravel/tinker (^2.10) | أوامر تفاعلية | MIT | https://github.com/laravel/tinker |

### تبعيات تطوير (لا تُضمَّن في الحزمة النهائية)
| الحزمة | الترخيص | المصدر |
|---|---|---|
| phpunit/phpunit | BSD-3-Clause | https://github.com/sebastianbergmann/phpunit |
| fakerphp/faker | MIT | https://github.com/FakerPHP/Faker |
| mockery/mockery | BSD-3-Clause | https://github.com/mockery/mockery |
| laravel/pint | MIT | https://github.com/laravel/pint |
| laravel/sail | MIT | https://github.com/laravel/sail |
| laravel/pail | MIT | https://github.com/laravel/pail |
| nunomaduro/collision | MIT | https://github.com/nunomaduro/collision |

## 2) مكتبات الواجهة (Frontend)

| الأصل | الاستخدام | الترخيص | المصدر |
|---|---|---|---|
| Tailwind CSS (ملف تشغيل محلي public/js/tailwind.js) | تنسيق الواجهة | MIT | https://github.com/tailwindlabs/tailwindcss |
| Font Awesome Free v6.4.0 (CSS/خطوط محلية) | أيقونات | الأيقونات: CC BY 4.0، الخطوط: SIL OFL 1.1، الكود: MIT | https://fontawesome.com |
| Vite / laravel-vite-plugin / @tailwindcss/vite (إعداد بناء) | بناء الأصول (اختياري للتطوير) | MIT | https://vitejs.dev / https://github.com/laravel/vite-plugin |

## 3) الخطوط

| الخط | الاستخدام | الترخيص | ملاحظة |
|---|---|---|---|
| Cairo (مرجع خط مفضل) | خط عربي في CSS | SIL Open Font License (OFL) | المشروع يحدد Cairo كخيار أول مع بدائل نظامية عربية (Noto Naskh Arabic / Segoe UI / Tahoma) ولا يعتمد على تحميل خارجي إجباري. |

## 4) الصور/الأصول الرسومية

| الأصل | الملف | المصدر/الترخيص | ملاحظة |
|---|---|---|---|
| شعار نقاهة | public/images/logo.svg | أصل أصلي تم إنشاؤه خصيصاً لهذا المنتج | يمكن استبداله بشعار المشتري. |
| خلفية تسجيل الدخول | public/images/login-bg.svg | أصل أصلي تم إنشاؤه خصيصاً لهذا المنتج (SVG) | بدون تبعيات خارجية. |
| رسم توضيحي للأدوية | public/images/medicines.svg | أصل أصلي تم إنشاؤه خصيصاً لهذا المنتج (SVG) | غير مرتبط بواجهة حالياً؛ أصل احتياطي. |

## 5) ملاحظات امتثال

- لا يحتوي المنتج على مفاتيح API أو بيانات شخصية ضمن الملفات المصدرية المخصصة للتوزيع.
- تم إزالة الروابط/بيانات التواصل الخارجية من واجهة المنتج.
- تم إزالة الشعارات/العلامات التي لا يملكها ناشر المنتج.
- يوصى بمراجعة أي أصول يضيفها المشتري لاحقاً (صور/شعارات/خطوط) والتأكد من ترخيصها.
