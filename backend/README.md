# موقع مؤمن الجبالي

Laravel 13 + Blade + Tailwind CSS. الموقع بالإنجليزية ولوحة التحكم بالعربية.

## التشغيل على الجهاز

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan admin:create
npm run build
php artisan serve
```

الموقع على http://localhost:8000 ولوحة التحكم على http://localhost:8000/admin.
أمر `admin:create` يسألك عن البريد وكلمة المرور. شغّله مرة أخرى بنفس البريد لتغيير كلمة المرور.

## ماذا في لوحة التحكم

- المشاريع والمهارات والدورات والدروس والمقالات والشهادات وآراء الطلاب: إضافة وتعديل وترتيب وإخفاء.
- النبذة والبريد والهاتف وروابط التواصل. الحقل الفارغ لا يظهر في الموقع.
- رسائل الزوار، واشتراكات الطلاب.

الأقسام الفارغة لا تظهر في الموقع.

## الدورات المدفوعة

- **بدون Stripe:** يصلك طلب الطالب في صفحة «الاشتراكات»، وتفتح له الدورة بعد أن تستلم المبلغ.
- **مع Stripe:** أضف `STRIPE_SECRET` و`STRIPE_WEBHOOK_SECRET` في `.env`، وأضف في حسابك على Stripe عنوان `https://your-domain/stripe/webhook` للحدثين `checkout.session.completed` و`checkout.session.async_payment_succeeded`.

## النشر

1. استضافة فيها PHP 8.3 أو أحدث وقاعدة MySQL، والدومين موجّه إلى مجلد `backend/public`.
2. في `.env`: `APP_ENV=production` و`APP_DEBUG=false` و`APP_URL` و`SESSION_SECURE_COOKIE=true` وبيانات `DB_*` و`MAIL_*`.
3. `composer install --no-dev --optimize-autoloader` ثم `npm run build` ثم `php artisan migrate --force --seed` ثم `php artisan admin:create` ثم `php artisan optimize`.

## نسخة GitHub Pages

GitHub Pages لا يشغّل PHP. الأمر `php artisan site:export` يكتب نسخة ثابتة من الصفحة الرئيسية في جذر المستودع. زر الإرسال فيها يفتح بريد الزائر، ولا يوجد فيها تسجيل دخول أو دروس.

## الاختبارات

```powershell
php artisan test
```
