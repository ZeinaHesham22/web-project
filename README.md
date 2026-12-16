# web-project (IT Support System)

نظام تيكتس للدعم الفني بـ PHP + MySQL.

## التشغيل على XAMPP

1. شغّل **Apache** و **MySQL** من XAMPP Control Panel.
2. حط فولدر المشروع جوه `C:\xampp\htdocs\` (مثلاً `C:\xampp\htdocs\web-project`).
3. افتح `http://localhost/phpmyadmin` ← **Import** ← اختار `database/schema.sql` ← **Go**.
   (بيعمل داتابيز `it_support` والجداول والبيانات التجريبية. تشغيله تاني بيمسح الداتا ويرجّعها للأصل.)
4. افتح `http://localhost/web-project/`.

لو إعدادات MySQL عندك مختلفة (يوزر أو باسورد أو بورت): انسخ `includes/config.sample.php` باسم `includes/config.php` وعدّل عليه. الملف ده بيتتجاهل في git.

## حسابات تجريبية

| الدور | الإيميل | الباسورد |
|-------|---------|----------|
| IT | `ahmed@company.com` | `1234` |
| IT | `zeina@company.com` | `12345678` |
| Employee | `sara@company.com` | `1234` |

## الداتابيز

- `users`: المستخدمين (الباسورد متخزن hash).
- `tickets`: التيكتس، مربوطة بـ `users`.
- `ticket_updates`: التحديثات والكومنتات على كل تيكت.

كل التعامل مع الداتابيز في `includes/data.php` (PDO + prepared statements)، والاتصال في `includes/db.php`.
