# إصلاح مشكلة ERR_TOO_MANY_REDIRECTS

## وصف المشكلة

عند زيارة الموقع `kiwi4art.com` يظهر الخطأ:

```
This page isn't working
kiwi4art.com redirected you too many times.
Try deleting your cookies.
ERR_TOO_MANY_REDIRECTS
```

## السبب الجذري (المُكتشف)

**DocumentRoot يشير إلى المجلد الجذر بدلاً من `public`!**

عند وضع الملفات في المجلد الجذر (root) تعمل، وعند وضعها في `public/` تعيد 404:
- `test-debug.php` في **root** → يعمل ✓
- `test-debug.php` في **public/** → 404 ✗
- `test-no-redirect.html` في **root** → يعمل ✓
- `test-no-redirect.html` في **public/** → 404 ✗

هذا يعني أن السيرفر يبحث عن الملفات في المسار الخاطئ. Laravel يتطلب أن يكون **DocumentRoot = مجلد public**.

## الحل الأساسي: تصحيح DocumentRoot

غيّر إعدادات السيرفر ليشير DocumentRoot إلى مجلد `public`:

### Nginx
```nginx
root /path/to/kiwi4art/public;   # وليس /path/to/kiwi4art
```

### Apache
```apache
DocumentRoot /path/to/kiwi4art/public
```

### cPanel
1. Domains → اختيار kiwi4art.com
2. Document Root → غيّره من `public_html` أو `kiwi4art` إلى `public_html/public` أو `kiwi4art/public`

### بديل: إضافة index.php و .htaccess في الجذر

إذا لم تستطع تغيير DocumentRoot (مثلاً استضافة مشتركة)، أضف في **جذر المشروع** (نفس مستوى مجلد app/):

**index.php** (في الجذر):
```php
<?php
require __DIR__.'/public/index.php';
```

**.htaccess** (في الجذر):
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
```

**تحذير:** هذا يعرّض جذر المشروع. تأكد أن .env وملفات الحساسة خارج المسار العام. الأفضل تصحيح DocumentRoot.

---

## حلول إضافية (TrustProxies)

### 1. تفعيل TrustProxies في `bootstrap/app.php`

تم إضافة السطر التالي لتمكين Laravel من قراءة رؤوس البروكسي:

```php
$middleware->trustProxies(at: '*');
```

هذا يسمح لـ Laravel بمعرفة أن الطلب الأصلي كان عبر HTTPS من خلال رأس `X-Forwarded-Proto`.

### 2. التأكد من إعدادات السيرفر

تأكد أن Nginx/Apache يمرر الرؤوس التالية:

```nginx
# مثال لـ Nginx
proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
proxy_set_header X-Forwarded-Proto $scheme;
proxy_set_header X-Forwarded-Host $host;
```

### 3. إعدادات .env على السيرفر

```env
APP_URL=https://kiwi4art.com
SESSION_SECURE_COOKIE=true
```

## أدوات التشخيص المضافة

### مسار التشخيص `/debug-request`

تم إضافة مسار مؤقت لعرض معلومات الطلب:

```
https://kiwi4art.com/debug-request
```

يعيد JSON يحتوي على:
- `scheme` و `secure`: ما يراه Laravel (يفترض أن يكون `https` و `true` بعد الإصلاح)
- `X-Forwarded-Proto`: قيمة الرأس من البروكسي
- إعدادات التطبيق

**مهم:** احذف هذا المسار من `routes/web.php` بعد التأكد من حل المشكلة (أمان).

### السجلات (Logs)

لتفعيل سجلات تفصيلية، في `config/logging.php` أو `.env`:

```env
LOG_LEVEL=debug
LOG_CHANNEL=stack
LOG_STACK=single
```

السجلات في: `storage/logs/laravel.log`

### استخدام RedirectDiagnostics Middleware (اختياري)

إذا احتجت سجلات عند كل طلب، أضف الـ middleware في `bootstrap/app.php`:

```php
$middleware->append(\App\Http\Middleware\RedirectDiagnostics::class);
```

ثم احذفه بعد التشخيص.

## خطوات التحقق

1. انشر التعديلات على السيرفر
2. امسح الكوكيز للموقع
3. زر `https://kiwi4art.com`
4. إذا استمرت المشكلة، زر `https://kiwi4art.com/debug-request` وتحقق من قيم `scheme` و `X-Forwarded-Proto`

## إزالة أدوات التشخيص بعد الحل

1. احذف مسار `/debug-request` من `routes/web.php`
2. احذف ملف `app/Http/Middleware/RedirectDiagnostics.php` إن لم تعد بحاجة له
