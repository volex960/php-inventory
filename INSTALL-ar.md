# دليل التركيب — VIZORA Inventory

## المتطلبات
- PHP ٨٫٠ أو أحدث.
- امتداد `pdo_sqlite` (موجود افتراضيًا في معظم الاستضافات).
- لا MySQL، لا Composer، لا صلاحيات خاصة.

## خطوات التركيب
1. ارفع كل الملفات إلى مجلد الموقع (ما عدا `demo/` و`store/`).
2. أعطِ مجلد `data/` صلاحية الكتابة.
3. افتح الموقع: ستظهر شاشة الدخول.
4. ادخل بـ `admin@demo.com` وكلمة المرور `demo1234`.
5. غيّر كلمة المرور من قاعدة البيانات مباشرة:
   - أنشئ هاشًا جديدًا: `php -r "echo password_hash('كلمتك', PASSWORD_DEFAULT);"`
   - حدّثه: `UPDATE users SET pass_hash = '...' WHERE id = 1;`
6. اضبط `config.php`:
   - `VIZORA_APP_NAME`: اسم الشركة.
   - `VIZORA_SEED_DEMO`: اقلبها إلى `false` قبل التشغيل الحقيقي.
7. احذف `data/inventory.sqlite` بعد قلب المفتاح لتبدأ بمخزن فارغ، ثم أعد فتح الموقع ليُنشأ ملف جديد (سيُنشئ الحساب التجريبي مرة أخرى إن كان المفتاح `false` فلن يُنشأ — أنشئ حسابك من جدول `users` أو من سكربت صغير).

> ملاحظة مهمة: مع `VIZORA_SEED_DEMO = false` لن يُنشأ أي حساب. أنشئ حسابك بهذا السطر بعد أول فتح:
> `php -r "require 'app/db.php'; $pdo = vizora_db('data/inventory.sqlite'); $pdo->prepare('INSERT INTO users (email, pass_hash, name, created_at) VALUES (?,?,?,?)')->execute(['you@site.com', password_hash('كلمتك', PASSWORD_DEFAULT), 'مدير المخزن', gmdate('Y-m-d H:i:s')]);"`

## حماية قاعدة البيانات
- `data/.htaccess` يمنع الوصول للملف على Apache.
- على Nginx أضف: `location ~ ^/data/ { deny all; }`
- الأفضل: انقل ملف SQLite خارج مجلد الموقع وعدّل `VIZORA_DB_PATH` في `config.php`.

## النسخ الاحتياطي
انسخ `data/inventory.sqlite` دوريًا. كل شيء في هذا الملف: الأصناف، الحركات، الحسابات.

## الترحيل إلى MySQL (اختياري، يدوي)
السكربت يستخدم PDO، فالتغيير يحتاج: تعديل `vizora_db()` لفتح `mysql:` بدل `sqlite:`، وتحويل الجداول (`AUTOINCREMENT` ← `AUTO_INCREMENT`). غير مشمول في الدعم.
