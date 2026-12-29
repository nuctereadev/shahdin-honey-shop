<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Link;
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
                'category_id' => ['label' => 'دسته‌بندی', 'type' => 'relation', 'model' => Category::class],
                'meta' => ['label' => 'مشخصات کوتاه (مثل ۳ کیلوگرم · برداشت پاییز)', 'type' => 'text'],
                'image' => ['label' => 'عکس محصول', 'type' => 'image'],
                'price' => ['label' => 'قیمت (تومان)', 'type' => 'money', 'required' => true],
                'old_price' => ['label' => 'قیمت قبل از تخفیف', 'type' => 'money'],
                'stock' => ['label' => 'موجودی', 'type' => 'number'],
                'rating' => ['label' => 'امتیاز کاربران (۰ تا ۵)', 'type' => 'rating'],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'is_deal' => ['label' => 'در بخش محصولات تخفیف‌دار', 'type' => 'bool'],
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
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'features' => [
            'label' => 'مزیت‌های خرید',
            'singular' => 'مزیت',
            'model' => Feature::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'icon' => ['label' => 'نماد', 'type' => 'select', 'options' => Feature::ICONS],
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'subtitle' => ['label' => 'زیرنویس', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش', 'type' => 'bool'],
            ],
        ],
        'articles' => [
            'label' => 'مقالات وبلاگ',
            'singular' => 'مقاله',
            'model' => Article::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'tag' => ['label' => 'برچسب (مثل راهنمای خرید)', 'type' => 'text'],
                'date_label' => ['label' => 'تاریخ و برچسب', 'type' => 'text'],
                'excerpt' => ['label' => 'خلاصه', 'type' => 'textarea'],
                'body' => ['label' => 'متن کامل مقاله', 'type' => 'textarea'],
                'image' => ['label' => 'عکس', 'type' => 'image'],
                'read_time' => ['label' => 'زمان مطالعه (مثل ۵ دقیقه مطالعه)', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'links' => [
            'label' => 'لینک‌های سایت',
            'singular' => 'لینک',
            'model' => Link::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'group' => ['label' => 'محل نمایش', 'type' => 'select', 'options' => Link::GROUPS],
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'url' => ['label' => 'آدرس مقصد (مثل /blog یا /#about)', 'type' => 'text', 'required' => true],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
    ],

    'setting_groups' => [
        'general' => [
            'label' => 'اطلاعات فروشگاه',
            'fields' => [
                'site_name' => ['label' => 'نام فروشگاه', 'type' => 'text'],
                'site_tagline' => ['label' => 'زیرنویس لوگو (مثل عسل طبیعی سیستان)', 'type' => 'text'],
                'site_title' => ['label' => 'عنوان صفحه', 'type' => 'text'],
                'default_description' => ['label' => 'توضیح متای صفحه', 'type' => 'textarea'],
                'search_placeholder' => ['label' => 'متن راهنمای جست‌وجو', 'type' => 'text'],
            ],
        ],
        'hero' => [
            'label' => 'هیرو',
            'fields' => [
                'hero_line1' => ['label' => 'عنوان — بخش اول', 'type' => 'text'],
                'hero_em' => ['label' => 'عنوان — کلمهٔ رنگی', 'type' => 'text'],
                'hero_line2' => ['label' => 'عنوان — بخش آخر', 'type' => 'text'],
                'hero_sub' => ['label' => 'متن زیر عنوان', 'type' => 'textarea'],
                'hero_cta' => ['label' => 'متن دکمه', 'type' => 'text'],
                'hero_dipper_alt' => ['label' => 'توضیح عکس اول', 'type' => 'text'],
                'hero_comb_alt' => ['label' => 'توضیح عکس دوم', 'type' => 'text'],
            ],
        ],
        'cats' => [
            'label' => 'بخش دسته‌بندی‌ها',
            'fields' => [
                'cats_title' => ['label' => 'عنوان', 'type' => 'text'],
                'cats_sub' => ['label' => 'متن زیر عنوان', 'type' => 'textarea'],
            ],
        ],
        'about' => [
            'label' => 'بخش درباره ما',
            'fields' => [
                'about_kicker' => ['label' => 'برچسب بالای عنوان', 'type' => 'text'],
                'about_title' => ['label' => 'عنوان', 'type' => 'text'],
                'about_h' => ['label' => 'زیرعنوان', 'type' => 'text'],
                'about_text' => ['label' => 'متن', 'type' => 'textarea'],
                'about_feat1' => ['label' => 'مزیت ۱', 'type' => 'text'],
                'about_feat2' => ['label' => 'مزیت ۲', 'type' => 'text'],
                'about_feat3' => ['label' => 'مزیت ۳', 'type' => 'text'],
                'about_cta' => ['label' => 'متن دکمه', 'type' => 'text'],
                'about_img_alt' => ['label' => 'توضیح عکس', 'type' => 'text'],
                'stamp_title' => ['label' => 'کارت روی عکس — عنوان', 'type' => 'text'],
                'stamp_text' => ['label' => 'کارت روی عکس — متن', 'type' => 'text'],
            ],
        ],
        'deals' => [
            'label' => 'بخش محصولات تخفیف‌دار',
            'fields' => [
                'deals_title' => ['label' => 'عنوان کارت (هر خط یک سطر)', 'type' => 'textarea'],
                'deals_note' => ['label' => 'متن زیر عنوان', 'type' => 'text'],
            ],
        ],
        'contact' => [
            'label' => 'تماس و نشانی',
            'fields' => [
                'phone1_link' => ['label' => 'تلفن ثابت — برای تماس (مثل 985433224455+)', 'type' => 'text'],
                'phone1_display' => ['label' => 'تلفن ثابت — برای نمایش', 'type' => 'text'],
                'phone2_link' => ['label' => 'موبایل — برای تماس (مثل 989151234567+)', 'type' => 'text'],
                'phone2_display' => ['label' => 'موبایل — برای نمایش', 'type' => 'text'],
                'address' => ['label' => 'نشانی', 'type' => 'text'],
                'email' => ['label' => 'ایمیل', 'type' => 'text'],
            ],
        ],
        'blog' => [
            'label' => 'وبلاگ',
            'fields' => [
                'blog_title' => ['label' => 'عنوان صفحه وبلاگ', 'type' => 'text'],
                'blog_sub' => ['label' => 'متن زیر عنوان', 'type' => 'text'],
            ],
        ],
        'footer' => [
            'label' => 'فوتر و خبرنامه',
            'fields' => [
                'footer_about' => ['label' => 'معرفی در فوتر', 'type' => 'textarea'],
                'newsletter_title' => ['label' => 'خبرنامه — عنوان', 'type' => 'text'],
                'newsletter_text' => ['label' => 'خبرنامه — متن', 'type' => 'text'],
                'newsletter_placeholder' => ['label' => 'خبرنامه — متن راهنمای ایمیل', 'type' => 'text'],
                'newsletter_button' => ['label' => 'خبرنامه — متن دکمه', 'type' => 'text'],
                'newsletter_success' => ['label' => 'خبرنامه — پیام تشکر', 'type' => 'text'],
                'copyright' => ['label' => 'کپی‌رایت', 'type' => 'text'],
                'tagline' => ['label' => 'متن دوم نوار پایانی فوتر', 'type' => 'text'],
            ],
        ],
        'shop' => [
            'label' => 'فروش و ارسال',
            'fields' => [
                'shipping_cost' => ['label' => 'هزینهٔ ارسال (تومان)', 'type' => 'text'],
                'free_shipping_from' => ['label' => 'ارسال رایگان از (تومان)', 'type' => 'text'],
                'free_shipping_note' => ['label' => 'یادداشت ارسال رایگان', 'type' => 'text'],
                'checkout_note' => ['label' => 'یادداشت صفحهٔ ثبت سفارش', 'type' => 'text'],
                'order_success_text' => ['label' => 'متن صفحهٔ موفقیت سفارش', 'type' => 'text'],
            ],
        ],
    ],
];
