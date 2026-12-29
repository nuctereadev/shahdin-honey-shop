<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Feature;
use App\Models\Link;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();

        if (Category::exists() || Product::exists()) {
            return;
        }

        $catIds = $this->seedCategories();
        $this->seedProducts($catIds);
        $this->seedFeatures();
        $this->seedArticles();
        $this->seedLinks();
    }

    private function seedSettings(): void
    {
        $settings = [
            'general' => [
                'site_name' => 'شهدین',
                'site_tagline' => 'عسل طبیعی سیستان',
                'site_title' => 'شهدین | فروشگاه عسل طبیعی',
                'default_description' => 'شهدین؛ فروشگاه عسل طبیعی سیستان با عسل خام و بدون افزودنی، برگهٔ آنالیز، ضمانت اصالت و ارسال به سراسر کشور',
                'search_placeholder' => 'جستجوی عسل کنار، چهل گیاه، با موم…',
            ],
            'hero' => [
                'hero_line1' => 'عسل طبیعی از',
                'hero_em' => 'شهدین',
                'hero_line2' => 'بخواه!',
                'hero_sub' => 'عسل خام و بدون افزودنی، مستقیم از زنبورستان‌های سیستان تا سفرهٔ خانهٔ شما؛ با ضمانت اصالت و ارسال به سراسر کشور.',
                'hero_cta' => 'مشاهده محصولات',
                'hero_dipper_alt' => 'چوب عسل با عسل طلایی در حال چکیدن',
                'hero_comb_alt' => 'شانهٔ عسل طبیعی تازه',
            ],
            'cats' => [
                'cats_title' => 'دسته‌بندی محصولات',
                'cats_sub' => 'از کنار و چهل گیاه تا عسل با موم؛ هر سلیقه‌ای یک انتخاب دارد',
            ],
            'about' => [
                'about_kicker' => 'خرید عسل طبیعی و ارگانیک',
                'about_title' => 'محصولی از دل سیستان',
                'about_h' => 'از کندوی زنبورستان، بدون واسطه تا خانهٔ شما',
                'about_text' => 'شهدین عسل را از زنبورداران سیستان و بلوچستان تهیه می‌کند؛ جایی که زنبورها از گل‌های کنار، گز و گیاهان دارویی دشت تغذیه می‌کنند و همین، طعم و عطر متفاوتی به عسل می‌دهد. هر محموله پیش از بسته‌بندی از نظر رطوبت، ساکارز و اصالت بررسی می‌شود و عسل به صورت خام و بدون حرارت‌دیدگی، با همان آنزیم‌ها و خواص طبیعی‌اش به دست شما می‌رسد. اگر عسلی که تحویل گرفتید با توضیحات صفحهٔ محصول فرق داشت، بدون قید و شرط پس گرفته می‌شود.',
                'about_feat1' => 'ضمانت اصالت و بازگشت',
                'about_feat2' => 'عسل خام، بدون افزودنی',
                'about_feat3' => 'بسته‌بندی بهداشتی و محکم',
                'about_cta' => 'مشاهده محصولات',
                'about_img_alt' => 'ظرف عسل طبیعی شهدین روی میز چوبی',
                'stamp_title' => 'آزمایش‌شده و دارای برگهٔ آنالیز',
                'stamp_text' => 'ساکارز زیر ۳ درصد در عسل کنار',
            ],
            'deals' => [
                'deals_title' => "محصولات\nتخفیف‌دار",
                'deals_note' => 'تا پایان جشنوارهٔ برداشت پاییزه',
            ],
            'contact' => [
                'phone1_link' => '+985433224455',
                'phone1_display' => '054 - 3322 4455',
                'phone2_link' => '+989151234567',
                'phone2_display' => '0915 123 4567',
                'address' => 'زاهدان، خیابان دانشگاه، فروشگاه شهدین، پلاک ۴۲',
                'email' => 'info@shahdin.ir',
            ],
            'blog' => [
                'blog_title' => 'مجلهٔ عسل شهدین',
                'blog_sub' => 'راهنمای تشخیص عسل طبیعی، خواص عسل و نکات مصرف.',
            ],
            'footer' => [
                'footer_about' => 'فروشگاه عسل طبیعی شهدین از سال ۱۳۹۶ عسل خام زنبورستان‌های سیستان را بدون واسطه به سراسر کشور می‌فرستد؛ با برگهٔ آنالیز، ضمانت بازگشت و بسته‌بندی‌ای که شیشه را سالم به دست شما برساند.',
                'newsletter_title' => 'از تخفیف‌ها جا نمانید',
                'newsletter_text' => 'جشنوارهٔ هر برداشت و عسل‌های تازه را زودتر از همه باخبر شوید.',
                'newsletter_placeholder' => 'ایمیل شما',
                'newsletter_button' => 'عضویت',
                'newsletter_success' => 'عضویت شما در خبرنامهٔ شهدین ثبت شد.',
                'copyright' => '© ۱۴۰۴ فروشگاه عسل شهدین — همهٔ حقوق محفوظ است.',
                'tagline' => 'عسل طبیعی سیستان، از کندو تا سفره',
            ],
            'shop' => [
                'shipping_cost' => '350000',
                'free_shipping_from' => '3000000',
                'free_shipping_note' => 'ارسال برای سفارش‌های بالای ۳ میلیون تومان رایگان است.',
                'checkout_note' => 'پرداخت این نسخه در محل یا هماهنگی تلفنی است؛ درگاه بانکی بعداً وصل می‌شود.',
                'order_success_text' => 'سفارش شما ثبت شد. کارشناسان شهدین برای هماهنگی پرداخت و ارسال با شما تماس می‌گیرند.',
            ],
        ];

        foreach ($settings as $group => $items) {
            foreach ($items as $key => $value) {
                Setting::firstOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
            }
        }

        Setting::forgetCache();
    }

    /** @return array<string, int> */
    private function seedCategories(): array
    {
        $categories = [
            ['عسل کنار', 'cat-konar.jpg'],
            ['عسل با موم', 'cat-honeycomb.jpg'],
            ['عسل چهل گیاه', 'cat-forty-herbs.jpg'],
            ['عسل ویژه', 'cat-special.jpg'],
        ];

        $ids = [];
        foreach ($categories as $i => [$name, $image]) {
            $ids[$name] = Category::create([
                'name' => $name, 'image' => $image, 'sort_order' => $i + 1, 'is_active' => true,
            ])->id;
        }

        return $ids;
    }

    /** @param array<string, int> $catIds */
    private function seedProducts(array $catIds): void
    {
        $rows = [
            // محصولات تخفیف‌دار
            ['p-konar-3kg.jpg', 'عسل سه کیلویی کنار', 'بستهٔ اقتصادی خانواده · برداشت پاییز', 1950000, 2400000, 4.9, 'عسل کنار', ['is_deal' => true]],
            ['p-special-1kg.jpg', 'عسل یک کیلویی ویژه', 'منتخب زنبورستان · طعم ملایم', 585000, 720000, 4.8, 'عسل ویژه', ['is_deal' => true]],
            ['p-konar-2kg.jpg', 'عسل دو کیلویی کنار', 'ساکارز پایین · مناسب مصرف روزانه', 1350000, 1600000, 4.8, 'عسل کنار', ['is_deal' => true]],
            ['p-honeycomb-1kg.jpg', 'عسل با موم یک کیلویی', 'شانهٔ تازهٔ کندو · برش روز', 690000, 810000, 4.7, 'عسل با موم', ['is_deal' => true]],
            ['p-forty-herbs-1kg.jpg', 'عسل چهل گیاه یک کیلویی', 'عطر گیاهان دارویی دشت سیستان', 540000, 660000, 4.7, 'عسل چهل گیاه', ['is_deal' => true]],

            // محصولات بیشتر برای فروشگاه و دسته‌بندی‌ها
            ['cat-konar.jpg', 'عسل کنار یک کیلویی', 'طعم گرم و ماندگار · ساکارز پایین', 420000, null, 4.6, 'عسل کنار', []],
            ['cat-special.jpg', 'عسل ویژه نیم کیلویی', 'منتخب زنبورستان · بستهٔ هدیه', 320000, null, 4.7, 'عسل ویژه', []],
            ['cat-forty-herbs.jpg', 'عسل چهل گیاه نیم کیلویی', 'عطر گیاهان دارویی دشت', 290000, null, 4.6, 'عسل چهل گیاه', []],
        ];

        foreach ($rows as $i => [$image, $name, $meta, $price, $old, $rating, $cat, $extra]) {
            Product::create(array_merge([
                'category_id' => $catIds[$cat] ?? null,
                'name' => $name,
                'meta' => $meta,
                'image' => $image,
                'price' => $price,
                'old_price' => $old,
                'stock' => 10,
                'rating' => $rating,
                'description' => $name.' از فروشگاه عسل طبیعی شهدین؛ '.$meta.".\n\nعسل خام و بدون افزودنی، همراه با برگهٔ آنالیز آزمایشگاه و ۷ روز مهلت بازگشت. برای مشاورهٔ انتخاب عسل با پشتیبانی شهدین تماس بگیرید.",
                'is_deal' => false,
                'sort_order' => $i + 1,
                'is_active' => true,
            ], $extra));
        }
    }

    private function seedFeatures(): void
    {
        $features = [
            ['truck', 'ارسال سریع سراسری', 'تحویل ۲ تا ۴ روز کاری با بسته‌بندی ضدضربه'],
            ['shield', 'ضمانت اصالت عسل', 'برگهٔ آنالیز آزمایشگاه همراه هر سفارش'],
            ['card', 'پرداخت امن بانکی', 'درگاه پرداخت معتبر و امکان پرداخت در محل'],
            ['head', 'پشتیبانی زنبوردار', 'مشاورهٔ انتخاب عسل، هر روز ۸ تا ۲۲'],
        ];

        foreach ($features as $i => [$icon, $title, $subtitle]) {
            Feature::create(['icon' => $icon, 'title' => $title, 'subtitle' => $subtitle, 'sort_order' => $i + 1, 'is_active' => true]);
        }
    }

    private function seedArticles(): void
    {
        $articles = [
            [
                'title' => 'چطور عسل طبیعی را از تقلبی تشخیص دهیم؟',
                'tag' => 'راهنمای خرید',
                'date_label' => '۵ دی ۱۴۰۵ · راهنمای خرید',
                'excerpt' => 'چند نشانهٔ ساده به شما کمک می‌کند عسل خام و طبیعی را از عسل تقلبی تشخیص دهید.',
                'image' => 'about-honey.jpg',
                'read_time' => '۵ دقیقه مطالعه',
                'body' => "اولین نشانهٔ عسل طبیعی، عطر و طعم گل است. عسلی که فقط شیرین باشد و بوی گل نداشته باشد، ممکن است با شربت قند مخلوط شده باشد.\n\nعسل خام به‌مرور زمان شکرک می‌زند؛ این شکرک طبیعی است و نشانهٔ خوبی است. عسل تقلبی معمولاً همیشه شفاف و رقیق می‌ماند.\n\nبرگهٔ آنالیز آزمایشگاه مطمئن‌ترین راه است. در این برگه میزان ساکارز، رطوبت و دیاستاز عسل نوشته شده است. در عسل کنار، ساکارز باید زیر ۳ درصد باشد.\n\nقیمت خیلی پایین هم یکی دیگر از نشانه‌های هشدار است. عسل طبیعی زحمت و هزینه دارد؛ عسلی که خیلی ارزان‌تر از بازار است را با دقت بیشتری بررسی کنید.",
            ],
            [
                'title' => 'خواص عسل کنار برای بدن',
                'tag' => 'سلامت',
                'date_label' => '۱ دی ۱۴۰۵ · سلامت',
                'excerpt' => 'عسل کنار از گل‌های درخت کنار در جنوب ایران به دست می‌آید و طعمی گرم و ماندگار دارد.',
                'image' => 'cat-konar.jpg',
                'read_time' => '۴ دقیقه مطالعه',
                'body' => "عسل کنار یکی از شناخته‌شده‌ترین عسل‌های جنوب ایران است. زنبورها در فصل گل‌دهی درخت کنار از شهد این گل تغذیه می‌کنند و عسلی با رنگ تیره و طعم گرم تولید می‌کنند.\n\nاین عسل به‌خاطر ساکارز پایین و مواد مؤثرهٔ گیاهی، طرفداران زیادی دارد و در فصل سرد سال بیشتر مورد استفاده قرار می‌گیرد.\n\nبهتر است عسل را در آب ولرم (نه داغ) حل کنید تا آنزیم‌های طبیعی آن از بین نرود. یک قاشق عسل در صبحانه یا همراه چای ولرم کافی است.\n\nکودکان زیر دو سال نباید عسل بخورند. اگر بیماری خاصی دارید، پیش از مصرف با پزشک خود مشورت کنید.",
            ],
            [
                'title' => 'عسل با موم چیست و چطور مصرف می‌شود؟',
                'tag' => 'دانستنی',
                'date_label' => '۲۷ آذر ۱۴۰۵ · دانستنی',
                'excerpt' => 'عسل با موم، عسلی است که همراه با شانهٔ طبیعی کندو بسته‌بندی می‌شود؛ تازه‌ترین شکل مصرف عسل.',
                'image' => 'cat-honeycomb.jpg',
                'read_time' => '۴ دقیقه مطالعه',
                'body' => "عسل با موم همان عسلی است که هنوز از شانهٔ کندو جدا نشده است. زنبورها عسل را در حجره‌های مومی ذخیره می‌کنند و این موم با عسل خواص بیشتری دارد.\n\nموم عسل خوراکی است و می‌توان آن را همراه عسل جوید. برای مصرف، یک تکه موم را با کارد تمیز بردارید و همراه عسل یا با نان بخورید.\n\nعسل با موم باید در جای خنک و دور از نور نگهداری شود. موم در دمای اتاق نرم می‌شود، بنابراین آن را در یخچال نگذارید.\n\nاگر عسل با موم را برای اولین بار امتحان می‌کنید، مقدار کم شروع کنید تا طعم و بافت موم را بشناسید.",
            ],
        ];

        foreach ($articles as $i => $article) {
            Article::create($article + ['sort_order' => $i + 1, 'is_active' => true]);
        }
    }

    private function seedLinks(): void
    {
        $links = [
            // Header navigation
            ['nav_main', 'صفحه اصلی', '/'],
            ['nav_main', 'محصولات', '/#cats'],
            ['nav_main', 'درباره ما', '/#about'],
            ['nav_main', 'تماس با ما', '/#footer'],
            ['nav_main', 'ارتباط با ما', '/#footer'],

            // Mobile drawer menu
            ['nav_drawer', 'صفحه اصلی', '/'],
            ['nav_drawer', 'محصولات', '/#cats'],
            ['nav_drawer', 'محصولات تخفیف‌دار', '/#deals'],
            ['nav_drawer', 'درباره ما', '/#about'],
            ['nav_drawer', 'تماس با ما', '/#footer'],
            ['nav_drawer', 'ارتباط با ما', '/#footer'],

            // Footer — quick access
            ['footer_quick', 'صفحه اصلی', '/'],
            ['footer_quick', 'محصولات', '/#cats'],
            ['footer_quick', 'محصولات تخفیف‌دار', '/#deals'],
            ['footer_quick', 'درباره ما', '/#about'],
            ['footer_quick', 'پیگیری سفارش', '/track'],

            // Footer — customer services
            ['footer_service', 'شرایط ارسال', '/#footer'],
            ['footer_service', 'ضمانت بازگشت کالا', '/#footer'],
            ['footer_service', 'حریم خصوصی', '/#footer'],
            ['footer_service', 'پرسش‌های متداول', '/#footer'],
            ['footer_service', 'ثبت شکایت', '/#footer'],
        ];

        $order = [];
        foreach ($links as [$group, $title, $url]) {
            $order[$group] = ($order[$group] ?? 0) + 1;
            Link::create([
                'group' => $group, 'title' => $title, 'url' => $url,
                'sort_order' => $order[$group], 'is_active' => true,
            ]);
        }
    }
}
