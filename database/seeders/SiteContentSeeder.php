<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seed-data.json')), true);

        $this->settings();

        if (Category::query()->exists() || Product::query()->exists()) {
            return;
        }

        $categories = [];
        foreach ($data['categories'] as $i => $row) {
            $categories[$row['filter']][] = Category::create([
                'name' => $row['title'],
                'subtitle' => $row['subtitle'],
                'image' => $row['image'],
                'filter' => $row['filter'],
                'sort_order' => $i,
            ]);
        }

        $brands = [];
        foreach ($data['brands'] as $i => $row) {
            $brands[$row['name']] = Brand::create([
                'name' => $row['name'],
                'subtitle' => $row['subtitle'],
                'sort_order' => $i,
            ]);
        }

        $categoryFor = [
            'makeup' => 'لوازم آرایشی',
            'skin' => 'مراقبت پوست',
            'hair' => 'مراقبت مو',
        ];

        foreach ($data['products'] as $i => $row) {
            $categoryName = $categoryFor[$row['filter']] ?? 'لوازم آرایشی';
            $category = Category::where('name', $categoryName)->first();

            Product::create([
                'category_id' => $category?->id,
                'brand_id' => $brands[$row['brand']]->id ?? null,
                'name' => $row['name'],
                'filter' => $row['filter'],
                'image' => $row['image'],
                'price' => $row['price'],
                'old_price' => $row['old_price'],
                'discount' => $row['discount'],
                'rating' => $row['rating'],
                'reviews' => $row['reviews'],
                'has_shades' => $row['has_shades'],
                'is_best' => in_array('best', $row['collections'], true),
                'is_new' => in_array('new', $row['collections'], true),
                'is_discount' => in_array('discount', $row['collections'], true),
                'stock' => 25,
                'sort_order' => $i,
            ]);
        }

        foreach ($data['articles'] as $i => $row) {
            Article::create([
                'title' => $row['title'],
                'excerpt' => $row['excerpt'],
                'category' => $row['category'],
                'image' => $row['image'],
                'read_minutes' => $row['read_minutes'],
                'published_on' => $row['date'],
                'is_featured' => $row['is_featured'],
                'sort_order' => $i,
            ]);
        }

        $slides = [
            ['درخشش زمستانی<br>با کالکشن آرایش', 'رژلب، ریمل و پک‌های منتخب با رنگ‌های گرم زمستانی؛ همه اصل و با ضمانت اصالت.', '۲۹۸٬۰۰۰'],
            ['مراقبت پوست<br>در روزهای سرد', 'کرم‌های مرطوب‌کننده و ضدآفتاب‌های منتخب برای پوستی نرم و شاداب در زمستان.', '۲۸۵٬۰۰۰'],
            ['موهایی براق<br>با روغن آرگان', 'سرم‌ها و ماسک‌های اصل برندهای معتبر، با ضمانت اصالت و ارسال سریع.', '۳۱۰٬۰۰۰'],
            ['عطرهای گرم<br>برای شب‌های ماهورا', 'ادکلن و اسپلش‌های زنانه و مردانه با رایحه‌های ماندگار زمستانی.', '۴۲۰٬۰۰۰'],
        ];

        foreach ($slides as $i => [$title, $text, $price]) {
            HeroSlide::create([
                'kicker' => $i === 0 ? 'MAHOORA · WINTER EDIT · 1405' : null,
                'title' => $title,
                'text' => $text,
                'price_from' => $price,
                'sort_order' => $i,
            ]);
        }
    }

    private function settings(): void
    {
        $settings = [
            'site_name' => 'MAHOORA',
            'site_tagline' => 'فروشگاه آرایشی و مراقبتی ماهورا',
            'topbar_text' => '☾ ضمانت اصالت همه کالاها · ارسال به سراسر کشور · شرایط ارسال رایگان',
            'footer_about' => 'ماهورا فروشگاه آنلاین محصولات اصل آرایشی، مراقبت پوست و مو است؛ با راهنمایی که انتخاب درست را ساده می‌کند.',
            'copyright' => '© ۱۴۰۵ تمامی حقوق برای فروشگاه ماهورا محفوظ است.',
            'free_shipping_note' => 'ارسال رایگان برای خرید بالای ۱٬۵۰۰٬۰۰۰ تومان',
            'phone' => '۰۹۱۲ ۸۹۵ ۷۲۸۲',
            'email' => 'mahoora@gmail.com',
            'address' => 'تهران، میدان آزادی، خیابان آزادگان، ورودی سه',
            'hero_kicker' => 'MAHOORA · WINTER EDIT · 1405',
            'hero_tag' => 'جدید — کالکشن زمستانی ماهورا',
            'hero_cta' => 'مشاهده و خرید ←',
            'hero_image_alt' => 'دختر روی هلال ماه صورتی با لوازم آرایش و دانه‌های برف',
            'discount_title' => 'تخفیف‌های این ماه',
            'discount_text' => 'آرایش و مراقبت پوست با قیمت ویژه، تا پایان کمپین.',
            'discount_mini' => '✦ پیشنهاد ویژه ماهورا',
            'magazine_title' => 'مجله زیبایی ماهورا',
            'magazine_lead' => 'راهنماهای کوتاه و کاربردی برای انتخاب درست محصولات آرایشی و مراقبتی.',
            'newsletter_title' => 'عضویت در خبرنامه ماهورا',
            'newsletter_text' => 'از تخفیف‌ها، محصولات جدید و راهنماهای زیبایی زودتر باخبر شو.',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
