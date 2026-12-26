<?php

use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;

return [

    'resources' => [
        'products' => [
            'label' => 'محصولات',
            'singular' => 'محصول',
            'model' => Product::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام محصول', 'type' => 'text', 'required' => true],
                'brand_id' => ['label' => 'برند', 'type' => 'relation', 'model' => Brand::class],
                'category_id' => ['label' => 'دسته‌بندی', 'type' => 'relation', 'model' => Category::class],
                'filter' => ['label' => 'گروه فیلتر', 'type' => 'select', 'options' => Product::FILTERS],
                'image' => ['label' => 'عکس محصول (خالی یعنی عکس قبلی بماند)', 'type' => 'image'],
                'price' => ['label' => 'قیمت (تومان)', 'type' => 'money', 'required' => true],
                'old_price' => ['label' => 'قیمت قبل از تخفیف', 'type' => 'money'],
                'discount' => ['label' => 'درصد تخفیف', 'type' => 'number'],
                'rating' => ['label' => 'امتیاز (مثل ۴٫۶)', 'type' => 'text'],
                'reviews' => ['label' => 'تعداد نظر', 'type' => 'number'],
                'has_shades' => ['label' => 'چند رنگ دارد', 'type' => 'bool'],
                'is_best' => ['label' => 'در پرفروش‌ها', 'type' => 'bool'],
                'is_new' => ['label' => 'در تازه‌ها', 'type' => 'bool'],
                'is_discount' => ['label' => 'در تخفیف‌ها', 'type' => 'bool'],
                'stock' => ['label' => 'موجودی', 'type' => 'number'],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'categories' => [
            'label' => 'دسته‌بندی‌ها',
            'singular' => 'دسته',
            'model' => Category::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'زیرنویس', 'type' => 'text'],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'filter' => ['label' => 'گروه فیلتر', 'type' => 'select', 'options' => Product::FILTERS],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'brands' => [
            'label' => 'برندها',
            'singular' => 'برند',
            'model' => Brand::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام برند', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'زیرنویس', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'articles' => [
            'label' => 'مجله زیبایی',
            'singular' => 'مقاله',
            'model' => Article::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'excerpt' => ['label' => 'خلاصه', 'type' => 'textarea'],
                'category' => ['label' => 'دسته', 'type' => 'text'],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'read_minutes' => ['label' => 'دقیقه مطالعه', 'type' => 'number'],
                'published_on' => ['label' => 'تاریخ', 'type' => 'text'],
                'is_featured' => ['label' => 'مقاله ویژه', 'type' => 'bool'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'slides' => [
            'label' => 'اسلایدهای هیرو',
            'singular' => 'اسلاید',
            'model' => HeroSlide::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'text' => ['label' => 'متن', 'type' => 'textarea'],
                'kicker' => ['label' => 'نوشته‌ی بالای هیرو', 'type' => 'text'],
                'price_from' => ['label' => 'شروع قیمت از', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش', 'type' => 'bool'],
            ],
        ],
    ],

    'setting_groups' => [
        'general' => [
            'label' => 'اطلاعات فروشگاه',
            'fields' => [
                'site_name' => ['label' => 'نام فروشگاه', 'type' => 'text'],
                'site_tagline' => ['label' => 'زیرنویس لوگو', 'type' => 'text'],
                'topbar_text' => ['label' => 'نوار بالای سایت', 'type' => 'text'],
                'footer_about' => ['label' => 'معرفی در فوتر', 'type' => 'textarea'],
                'copyright' => ['label' => 'کپی‌رایت', 'type' => 'text'],
                'free_shipping_note' => ['label' => 'یادداشت ارسال رایگان', 'type' => 'text'],
            ],
        ],
        'contact' => [
            'label' => 'تماس',
            'fields' => [
                'phone' => ['label' => 'شماره پشتیبانی', 'type' => 'text'],
                'email' => ['label' => 'ایمیل', 'type' => 'text'],
                'address' => ['label' => 'نشانی', 'type' => 'text'],
            ],
        ],
        'hero' => [
            'label' => 'هیرو و کمپین',
            'fields' => [
                'hero_kicker' => ['label' => 'نوشته‌ی کوچک هیرو', 'type' => 'text'],
                'hero_tag' => ['label' => 'برچسب کالکشن', 'type' => 'text'],
                'hero_cta' => ['label' => 'متن دکمه', 'type' => 'text'],
                'hero_image_alt' => ['label' => 'توضیح عکس هیرو', 'type' => 'text'],
                'discount_title' => ['label' => 'عنوان بنر تخفیف', 'type' => 'text'],
                'discount_text' => ['label' => 'متن بنر تخفیف', 'type' => 'text'],
                'discount_mini' => ['label' => 'برچسب بنر تخفیف', 'type' => 'text'],
            ],
        ],
        'magazine' => [
            'label' => 'مجله و خبرنامه',
            'fields' => [
                'magazine_title' => ['label' => 'عنوان مجله', 'type' => 'text'],
                'magazine_lead' => ['label' => 'متن مجله', 'type' => 'text'],
                'newsletter_title' => ['label' => 'عنوان خبرنامه', 'type' => 'text'],
                'newsletter_text' => ['label' => 'متن خبرنامه', 'type' => 'text'],
            ],
        ],
    ],
];
