# MAHOORA — فروشگاه اینترنتی آرایشی و مراقبتی ماهورا

[![Live Demo](https://img.shields.io/badge/Live%20Demo-mahooracosmetics.dequa.ir-d81b60?style=for-the-badge)](https://mahooracosmetics.dequa.ir/)

**پیش‌نمایش زنده (Live Demo):** [https://mahooracosmetics.dequa.ir/](https://mahooracosmetics.dequa.ir/)

یک فروشگاه اینترنتی کامل و داینامیک (راست‌به‌چپ فارسی) برای محصولات آرایشی، مراقبت پوست و مراقبت مو، پیاده‌سازی‌شده با **Laravel 13** و **SQLite** همراه با پنل مدیریت اختصاصی.

## امکانات

### فروشگاه (Storefront)
- **صفحه اصلی داینامیک**: اسلایدر هیرو، دسته‌بندی‌های اصلی، پرفروش‌های هفته، پیشنهادهای شگفت‌انگیز و تخفیف‌ها، تازه‌ترین محصولات، برندهای همکار و مجله زیبایی
- **صفحات داخلی کامل**: مشاهده دسته‌بندی‌ها (`/category/{id}`), فیلتر بر اساس برند (`/brand/{id}`), جست‌وجوی زنده و صفحه‌نتایج (`/search`), صفحه اختصاصی محصول (`/product/{id}`) با محصولات مرتبط
- **سبد خرید و ثبت سفارش**: سبد خرید مبتنی بر Session (`App\Support\Cart`) با محاسبه خودکار هزینه ارسال و ارسال رایگان بالای ۱٬۵۰۰٬۰۰۰ تومان، فرم ثبت سفارش و صفحه تایید سفارش با شماره پیگیری
- **خبرنامه**: عضویت در خبرنامه با ذخیره ایمیل در دیتابیس

### پنل مدیریت (`/admin`)
- داشبورد آمار سفارش‌ها، محصولات و فروش
- مدیریت کامل سفارش‌ها (فیلتر بر اساس وضعیت، مشاهده جزئیات اقلام، تغییر وضعیت و حذف)
- مدیریت داینامیک منابع: **محصولات**، **دسته‌بندی‌ها**، **برندها**، **مقالات مجله** و **اسلایدهای هیرو** همراه با آپلود تصویر
- تنظیمات کلی فروشگاه، اطلاعات تماس و متون بخش‌های صفحه اصلی

---

## راه‌اندازی سریع (Local Setup)

```bash
git clone https://github.com/nuctereadev/mahoora-cosmetics.git
cd mahoora-cosmetics

composer install
cp .env.example .env
php artisan key:generate

# ساخت فایل دیتابیس SQLite (در ویندوز می‌توانید فایل خالی database/database.sqlite بسازید)
touch database/database.sqlite

php artisan migrate --seed
php artisan serve
```

اجرای تست‌ها:

```bash
php artisan test
```

### حساب ادمین (پس از تنظیم محیط)
برای ایجاد حساب مدیریت هنگام Seed، حتماً در فایل `.env` متغیرهای `ADMIN_EMAIL` و یک رمز عبور قوی حداقل ۱۲ کاراکتری در `ADMIN_PASSWORD` تنظیم کنید؛ سیدر به‌صورت عمدی هیچ رمز پیش‌فرض ناامنی نمی‌سازد.

- **آدرس ورود:** `/admin/login`
- **ایمیل نمونه:** `admin@mahoora.ir` (`ADMIN_EMAIL`)
- **رمز عبور:** مقدار `ADMIN_PASSWORD` (حداقل ۱۲ کاراکتر)

---

## اجرا روی Vercel (بدون دیتابیس)

پروژه برای دیپلوی روی Vercel آماده است و به هیچ دیتابیس یا متغیر محیطی نیاز ندارد:

- `vercel.json` با `"framework": null`، `buildCommand` و `installCommand` خالی و تابع `api/index.php` روی ران‌تایم `vercel-php@0.9.0`؛ همه‌ی مسیرها به `/api/index.php` می‌روند.
- `api/index.php` و `App\Support\VercelRuntime`: سرو فایل‌های استاتیک `public/` با MIME درست، مسدود کردن فایل‌های PHP و مخفی، انتقال کش/ویوهای کامپایل‌شده/لاگ به `/tmp`، نشست `cookie` و کش `array`.
- `App\Support\DemoSandbox` و میدل‌ور `EnsureDemoDatabaseReady`: در هر درخواست، داده‌های اولیه از `database/demo-seed.sql` در یک SQLite درون‌حافظه‌ای بارگذاری می‌شود؛ هیچ فایل یا سرور دیتابیسی ساخته نمی‌شود.
- **ورود نمایشی:** در صفحه‌ی `/admin/login` کادر «ورود نمایشی» با ایمیل `demo@mahoora.ir` و رمز `Demo@1405` و دکمه‌ی «ورود سریع با حساب دمو» نمایش داده می‌شود.
- **تغییرات هر بازدیدکننده:** هر تغییری که در پنل بدهید (محتوا، تنظیمات، سفارش، پیام و…) فقط در کوکی مرورگر خودتان (`demo_state`، فشرده و چندتکه) ذخیره می‌شود و برای دیگران دیده نمی‌شود. با پاک‌کردن کوکی‌های سایت، همه‌چیز به حالت اولیه برمی‌گردد.
- آپلود تصویر در پنل روی Vercel فقط به‌صورت موقت در `/tmp/uploads` ذخیره می‌شود و دائمی نیست.
- اجرای محلی حالت دمو: `DEMO_SANDBOX=true php artisan serve` (در حالت عادی، پروژه از `database/database.sqlite` استفاده می‌کند).
- بعد از تغییر Migrationها یا `SiteContentSeeder`، فایل داده‌ی دمو را با `php artisan demo:build-seed` دوباره بسازید.

در داشبورد Vercel: Framework Preset = Other، Build Command و Install Command خالی، Node.js 22.x. به Environment Variable نیازی نیست.

---

## پیش‌نمایش تصاویر (Screenshots)

### نسخه دسکتاپ (Desktop)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/01-mahoora-cosmetics-desktop-light-homepage-hero.webp" alt="Homepage Hero" width="420"><br>
      <sub>صفحه اصلی و هیرو</sub>
    </td>
    <td align="center">
      <img src="screenshots/02-mahoora-cosmetics-desktop-light-categories-best-sellers.webp" alt="Categories and Best Sellers" width="420"><br>
      <sub>دسته‌بندی‌ها و پرفروش‌ها</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/03-mahoora-cosmetics-desktop-light-discount-new-products.webp" alt="Discounts and New Products" width="420"><br>
      <sub>تخفیف‌ها و محصولات جدید</sub>
    </td>
    <td align="center">
      <img src="screenshots/04-mahoora-cosmetics-desktop-light-brands-magazine.webp" alt="Brands and Magazine" width="420"><br>
      <sub>برندها و مجله زیبایی</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/05-mahoora-cosmetics-desktop-light-category-cosmetics.webp" alt="Category Page" width="420"><br>
      <sub>صفحه دسته‌بندی</sub>
    </td>
    <td align="center">
      <img src="screenshots/06-mahoora-cosmetics-desktop-light-search-results.webp" alt="Search Results" width="420"><br>
      <sub>نتایج جست‌وجو</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/07-mahoora-cosmetics-desktop-light-product-detail.webp" alt="Product Detail" width="420"><br>
      <sub>جزئیات محصول</sub>
    </td>
    <td align="center">
      <img src="screenshots/08-mahoora-cosmetics-desktop-light-shopping-cart.webp" alt="Shopping Cart" width="420"><br>
      <sub>سبد خرید</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/09-mahoora-cosmetics-desktop-light-checkout-form.webp" alt="Checkout Form" width="420"><br>
      <sub>فرم ثبت سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/10-mahoora-cosmetics-desktop-light-order-confirmation.webp" alt="Order Confirmation" width="420"><br>
      <sub>تایید نهایی سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/11-mahoora-cosmetics-desktop-light-admin-login.webp" alt="Admin Login" width="420"><br>
      <sub>ورود به پنل مدیریت</sub>
    </td>
    <td align="center">
      <img src="screenshots/12-mahoora-cosmetics-desktop-light-admin-dashboard.webp" alt="Admin Dashboard" width="420"><br>
      <sub>داشبورد مدیریت</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/13-mahoora-cosmetics-desktop-light-admin-orders-management.webp" alt="Admin Orders" width="420"><br>
      <sub>مدیریت سفارش‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/14-mahoora-cosmetics-desktop-light-admin-order-detail.webp" alt="Admin Order Detail" width="420"><br>
      <sub>جزئیات سفارش در ادمین</sub>
    </td>
  </tr>
  <tr>
    <td align="center" colspan="2">
      <img src="screenshots/15-mahoora-cosmetics-desktop-light-admin-products-management.webp" alt="Admin Products Management" width="420"><br>
      <sub>مدیریت محصولات</sub>
    </td>
  </tr>
</table>

### نسخه موبایل (Mobile)

<table>
  <tr>
    <td align="center">
      <img src="screenshots/16-mahoora-cosmetics-mobile-light-homepage-hero.webp" alt="Mobile Homepage Hero" width="240"><br>
      <sub>صفحه اصلی</sub>
    </td>
    <td align="center">
      <img src="screenshots/17-mahoora-cosmetics-mobile-light-categories-best-sellers.webp" alt="Mobile Categories and Best Sellers" width="240"><br>
      <sub>دسته‌بندی و پرفروش‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/18-mahoora-cosmetics-mobile-light-discount-magazine.webp" alt="Mobile Discounts and Magazine" width="240"><br>
      <sub>تخفیف‌ها و مجله</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/19-mahoora-cosmetics-mobile-light-category-cosmetics.webp" alt="Mobile Category Page" width="240"><br>
      <sub>صفحه دسته‌بندی</sub>
    </td>
    <td align="center">
      <img src="screenshots/20-mahoora-cosmetics-mobile-light-search-results.webp" alt="Mobile Search Results" width="240"><br>
      <sub>نتایج جست‌وجو</sub>
    </td>
    <td align="center">
      <img src="screenshots/21-mahoora-cosmetics-mobile-light-product-detail.webp" alt="Mobile Product Detail" width="240"><br>
      <sub>جزئیات محصول</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/22-mahoora-cosmetics-mobile-light-shopping-cart.webp" alt="Mobile Shopping Cart" width="240"><br>
      <sub>سبد خرید</sub>
    </td>
    <td align="center">
      <img src="screenshots/23-mahoora-cosmetics-mobile-light-checkout-form.webp" alt="Mobile Checkout Form" width="240"><br>
      <sub>ثبت سفارش</sub>
    </td>
    <td align="center">
      <img src="screenshots/24-mahoora-cosmetics-mobile-light-order-confirmation.webp" alt="Mobile Order Confirmation" width="240"><br>
      <sub>تایید سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/25-mahoora-cosmetics-mobile-light-admin-dashboard.webp" alt="Mobile Admin Dashboard" width="240"><br>
      <sub>داشبورد ادمین</sub>
    </td>
    <td align="center">
      <img src="screenshots/26-mahoora-cosmetics-mobile-light-admin-orders-management.webp" alt="Mobile Admin Orders" width="240"><br>
      <sub>سفارش‌ها در ادمین</sub>
    </td>
    <td align="center">
      <img src="screenshots/27-mahoora-cosmetics-mobile-light-admin-order-detail.webp" alt="Mobile Admin Order Detail" width="240"><br>
      <sub>جزئیات سفارش</sub>
    </td>
  </tr>
  <tr>
    <td align="center">
      <img src="screenshots/28-mahoora-cosmetics-mobile-light-admin-products-management.webp" alt="Mobile Admin Products" width="240"><br>
      <sub>مدیریت محصولات</sub>
    </td>
    <td align="center">
      <img src="screenshots/29-mahoora-cosmetics-mobile-light-admin-categories.webp" alt="Mobile Admin Categories" width="240"><br>
      <sub>مدیریت دسته‌بندی‌ها</sub>
    </td>
    <td align="center">
      <img src="screenshots/30-mahoora-cosmetics-mobile-light-admin-settings.webp" alt="Mobile Admin Settings" width="240"><br>
      <sub>تنظیمات سایت</sub>
    </td>
  </tr>
</table>
