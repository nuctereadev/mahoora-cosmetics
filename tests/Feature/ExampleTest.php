<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Support\VercelDemoDatabase;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_the_shop_home_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MAHOORA');
        $response->assertSee('پرفروش‌های این هفته');
    }

    public function test_listing_search_product_cart_checkout_and_newsletter(): void
    {
        $category = Category::first();
        $brand = Brand::first();
        $product = Product::first();

        $this->get(route('category', $category))->assertOk()->assertSee($category->name);
        $this->get(route('brand', $brand))->assertOk()->assertSee($brand->name);
        $this->get(route('product', $product))->assertOk()->assertSee($product->name);
        $this->get(route('search', ['q' => mb_substr($product->name, 0, 4)]))->assertOk()->assertSee($product->name);

        config(['session.driver' => 'cookie']);

        $this->postJson(route('cart.add', $product), ['qty' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);

        $this->get(route('cart.index'))->assertOk()->assertSee($product->name);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'مریم رضایی',
            'phone' => '09121234567',
            'city' => 'تهران',
            'address' => 'خیابان ولیعصر، کوچه بهار، پلاک ۱۲',
        ]);

        $order = Order::latest('id')->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('order.success', $order));
        $this->get(route('order.success', $order))->assertOk()->assertSee($order->number);

        $this->postJson(route('newsletter.store'), ['email' => 'buyer@mahoora.ir'])
            ->assertOk()
            ->assertJsonFragment(['message' => 'عضویت شما در خبرنامه ماهورا ثبت شد']);
    }

    public function test_admin_seeder_rejects_weak_passwords_and_works_with_cookie_session(): void
    {
        $this->setEnvVar('ADMIN_EMAIL', 'admin@mahoora.ir');
        $this->setEnvVar('ADMIN_PASSWORD', 'mahoora1405');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $this->setEnvVar('ADMIN_PASSWORD', '');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $strongPass = 'Mh#VercelDemo!2026';
        $this->setEnvVar('ADMIN_PASSWORD', $strongPass);
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(1, User::count());

        config(['session.driver' => 'cookie']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@mahoora.ir',
            'password' => $strongPass,
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('داشبورد');
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.resources.index', 'products'))->assertOk();

        $this->post(route('admin.settings.update'), [
            'site_name' => 'MAHOORA DEMO',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('MAHOORA DEMO');

        $this->post(route('admin.logout'))->assertRedirect(route('home'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_vercel_demo_database_and_ephemeral_uploads_work_without_duplication(): void
    {
        $tmpDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'mh_vercel_test_'.uniqid();
        mkdir($tmpDir, 0777, true);
        $dbPath = $tmpDir.DIRECTORY_SEPARATOR.'database.sqlite';

        $origConnection = config('database.default');
        $origPath = config('database.connections.sqlite.database');
        $origVercel = getenv('VERCEL');
        $origTmp = getenv('VERCEL_TMP_DIR');

        try {
            $this->setEnvVar('VERCEL', '1');
            $this->setEnvVar('VERCEL_TMP_DIR', $tmpDir);
            $this->setEnvVar('ADMIN_EMAIL', 'admin@mahoora.ir');
            $this->setEnvVar('ADMIN_PASSWORD', 'Mh#VercelDemo!2026');

            config([
                'database.default' => 'sqlite',
                'database.connections.sqlite.database' => $dbPath,
            ]);
            DB::purge('sqlite');

            VercelDemoDatabase::ensureReady();

            $this->assertFileExists($dbPath);
            $this->assertFileExists($dbPath.'.ready');
            $productCount = Product::count();
            $this->assertGreaterThan(10, $productCount);
            $this->assertSame(1, User::count());

            VercelDemoDatabase::ensureReady();
            Artisan::call('db:seed', ['--class' => SiteContentSeeder::class, '--force' => true]);
            $this->assertSame($productCount, Product::count());

            // Verify image uploads on Vercel go strictly into tmp/uploads, not public/images
            $admin = User::first();
            $fakePng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            $tmpUpload = $tmpDir.DIRECTORY_SEPARATOR.'tiny.png';
            file_put_contents($tmpUpload, $fakePng);
            $file = new UploadedFile($tmpUpload, 'tiny.png', 'image/png', null, true);

            $this->actingAs($admin)->post(route('admin.resources.store', 'products'), [
                'name' => 'رژلب دمو ورسل',
                'filter' => 'makeup',
                'price' => '۳۵۰۰۰۰',
                'stock' => 5,
                'is_active' => 1,
                'image' => $file,
            ])->assertRedirect(route('admin.resources.index', 'products'));

            $created = Product::where('name', 'رژلب دمو ورسل')->first();
            $this->assertNotNull($created);
            $this->assertFileExists($tmpDir.DIRECTORY_SEPARATOR.'uploads'.DIRECTORY_SEPARATOR.$created->image);
            $this->assertFileDoesNotExist(public_path('images/'.$created->image));
        } finally {
            DB::disconnect('sqlite');
            config([
                'database.default' => $origConnection,
                'database.connections.sqlite.database' => $origPath,
            ]);
            DB::purge('sqlite');

            $this->setEnvVar('VERCEL', $origVercel === false ? '' : $origVercel);
            $this->setEnvVar('VERCEL_TMP_DIR', $origTmp === false ? '' : $origTmp);

            $this->deleteDirectory($tmpDir);
        }
    }

    private function setEnvVar(string $key, string $value): void
    {
        if ($value === '') {
            putenv($key);
            unset($_ENV[$key], $_SERVER[$key]);

            return;
        }

        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    private function deleteDirectory(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        foreach (scandir($dir) ?: [] as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $dir.DIRECTORY_SEPARATOR.$entry;
            is_dir($path) ? $this->deleteDirectory($path) : @unlink($path);
        }

        @rmdir($dir);
    }
}
