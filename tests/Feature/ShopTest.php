<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Subscriber;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_home_page_renders_seeded_content(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('شهدین')
            ->assertSee('عسل طبیعی سیستان')
            ->assertSee('مشاهده محصولات')
            ->assertSee('دسته‌بندی محصولات')
            ->assertSee('عسل کنار')
            ->assertSee('عسل با موم')
            ->assertSee('عسل چهل گیاه')
            ->assertSee('عسل ویژه')
            ->assertSee('محصولی از دل سیستان')
            ->assertSee('آزمایش‌شده و دارای برگهٔ آنالیز')
            ->assertSee('تخفیف‌دار')
            ->assertSee('تا پایان جشنوارهٔ برداشت پاییزه')
            ->assertSee('عسل سه کیلویی کنار')
            ->assertSee('عسل یک کیلویی ویژه')
            ->assertSee('عسل دو کیلویی کنار')
            ->assertSee('عسل با موم یک کیلویی')
            ->assertSee('عسل چهل گیاه یک کیلویی')
            ->assertSee('۱۹٪ تخفیف')
            ->assertSee('ارسال سریع سراسری')
            ->assertSee('پشتیبانی زنبوردار')
            ->assertSee('از تخفیف‌ها جا نمانید')
            ->assertSee('زاهدان، خیابان دانشگاه، فروشگاه شهدین، پلاک ۴۲')
            ->assertSee('054 - 3322 4455')
            ->assertSee('info@shahdin.ir')
            ->assertSee('css/site.css')
            ->assertSee('js/site.js');
    }

    public function test_listing_and_search_pages_work(): void
    {
        $this->get(route('search'))
            ->assertOk()
            ->assertSee('فروشگاه عسل شهدین')
            ->assertSee('عسل کنار یک کیلویی')
            ->assertSee('عسل ویژه نیم کیلویی');

        $this->get(route('search', ['q' => 'چهل گیاه']))
            ->assertOk()
            ->assertSee('عسل چهل گیاه یک کیلویی')
            ->assertDontSee('عسل سه کیلویی کنار');

        $this->get(route('search', ['q' => 'ناموجود-xyz']))
            ->assertOk()
            ->assertSee('کالایی با این مشخصات پیدا نشد');

        $this->get(route('search', ['sort' => 'cheap']))
            ->assertOk()
            ->assertSee('عسل چهل گیاه نیم کیلویی');
    }

    public function test_category_and_product_pages_work(): void
    {
        $category = Category::where('name', 'عسل کنار')->firstOrFail();
        $this->get(route('category', $category))
            ->assertOk()
            ->assertSee('عسل سه کیلویی کنار')
            ->assertSee('عسل دو کیلویی کنار')
            ->assertDontSee('عسل یک کیلویی ویژه');

        $product = Product::where('name', 'عسل سه کیلویی کنار')->firstOrFail();
        $this->get(route('product', $product))
            ->assertOk()
            ->assertSee('عسل سه کیلویی کنار')
            ->assertSee('بستهٔ اقتصادی خانواده · برداشت پاییز')
            ->assertSee('افزودن به سبد خرید')
            ->assertSee('محصولات مشابه')
            ->assertSee('عسل دو کیلویی کنار');
    }

    public function test_blog_and_article_pages_work(): void
    {
        $this->get(route('magazine'))
            ->assertOk()
            ->assertSee('مجلهٔ عسل شهدین')
            ->assertSee('چطور عسل طبیعی را از تقلبی تشخیص دهیم؟');

        $article = Article::firstOrFail();
        $this->get(route('article', $article))
            ->assertOk()
            ->assertSee($article->title)
            ->assertSee($article->excerpt)
            ->assertSee('مقاله‌های دیگر');
    }

    public function test_newsletter_subscribes_once(): void
    {
        $this->postJson(route('newsletter'), ['email' => 'bad-email'])
            ->assertStatus(422);

        $this->postJson(route('newsletter'), ['email' => 'honey@example.com'])
            ->assertOk()
            ->assertJson(['message' => 'عضویت شما در خبرنامهٔ شهدین ثبت شد.']);

        $this->postJson(route('newsletter'), ['email' => 'honey@example.com'])
            ->assertOk()
            ->assertJson(['message' => 'شما قبلاً عضو خبرنامه شده‌اید.']);

        $this->assertSame(1, Subscriber::count());
    }

    public function test_cart_add_update_and_remove_work(): void
    {
        $product = Product::where('name', 'عسل یک کیلویی ویژه')->firstOrFail();

        $this->get(route('cart.index'))->assertOk()->assertSee('سبد خرید هنوز خالی است');

        $this->postJson(route('cart.add', $product), ['qty' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('عسل یک کیلویی ویژه')
            ->assertSee('۱٬۱۷۰٬۰۰۰');

        $this->put(route('cart.update', $product), ['qty' => 1])->assertRedirect(route('cart.index'));
        $this->get(route('cart.index'))->assertSee('۵۸۵٬۰۰۰');

        $this->delete(route('cart.remove', $product))->assertRedirect(route('cart.index'));
        $this->get(route('cart.index'))->assertSee('سبد خرید هنوز خالی است');
    }

    public function test_checkout_creates_order_with_sh_prefix_and_tracks_it(): void
    {
        $product = Product::where('name', 'عسل سه کیلویی کنار')->firstOrFail();

        $this->postJson(route('cart.add', $product), ['qty' => 1])->assertOk();
        $this->get(route('checkout'))->assertOk()->assertSee('ثبت سفارش');

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'مریم رضایی',
            'phone' => '09151234567',
            'city' => 'زاهدان',
            'postal_code' => '9815612345',
            'address' => 'خیابان دانشگاه، کوچهٔ گل، پلاک ۱۲',
            'note' => '',
        ]);

        $order = Order::firstOrFail();
        $response->assertRedirect(route('order.success', $order));
        $this->assertStringStartsWith('SH-', $order->number);
        $this->assertSame(1950000, $order->subtotal);
        $this->assertSame(350000, $order->shipping);
        $this->assertSame(2300000, $order->total);
        $this->assertSame(1, $order->items()->count());
        $this->assertSame(9, $product->fresh()->stock);

        $this->get(route('order.success', $order))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('مریم رضایی');

        $this->get(route('order.track', ['number' => $order->number, 'phone' => '۰۹۱۵۱۲۳۴۵۶۷']))
            ->assertOk()
            ->assertSee('در انتظار تأیید')
            ->assertSee('مریم رضایی');

        $this->get(route('order.track', ['number' => $order->number, 'phone' => '09150000000']))
            ->assertOk()
            ->assertSee('سفارشی با این شماره و شمارهٔ تماس پیدا نشد');
    }

    public function test_free_shipping_applies_over_threshold(): void
    {
        $product = Product::where('name', 'عسل سه کیلویی کنار')->firstOrFail();

        $this->postJson(route('cart.add', $product), ['qty' => 2])->assertOk();

        $this->post(route('checkout.store'), [
            'customer_name' => 'علی کریمی',
            'phone' => '09120000000',
            'city' => 'تهران',
            'address' => 'خیابان آزادی، پلاک ۵، واحد ۲',
        ])->assertRedirect();

        $order = Order::firstOrFail();
        $this->assertSame(0, $order->shipping);
        $this->assertSame(3900000, $order->total);
    }

    public function test_weak_admin_password_is_rejected(): void
    {
        $set = function (string $key, string $value): void {
            putenv($key.'='.$value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        };

        $set('ADMIN_EMAIL', 'admin@shahdin.ir');
        $set('ADMIN_PASSWORD', 'shahdin1405');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $set('ADMIN_PASSWORD', 'short');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $this->assertFalse(DatabaseSeeder::isStrongAdminPassword('shahdin1405'));

        $set('ADMIN_PASSWORD', 'Shahdin@1405Honey');
        DatabaseSeeder::seedAdminFromEnv();
        $user = User::firstOrFail();
        $this->assertSame('admin@shahdin.ir', $user->email);
        $this->assertTrue(Hash::check('Shahdin@1405Honey', $user->password));
    }
}
