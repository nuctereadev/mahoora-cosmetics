<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    private function setEnvVar(string $key, string $value): void
    {
        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_all_admin_screens_render_and_image_picker_works(): void
    {
        $this->setEnvVar('ADMIN_EMAIL', 'admin@mahoora.ir');
        $this->setEnvVar('ADMIN_PASSWORD', 'Mh#AdminTest!2026');
        DatabaseSeeder::seedAdminFromEnv();
        $this->actingAs(User::firstOrFail());

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('آخرین سفارش‌ها');
        $this->get(route('admin.orders.index'))->assertOk();
        $this->get(route('admin.settings.edit'))->assertOk();
        $this->get(route('admin.subscribers.index'))->assertOk();
        $this->get(route('admin.subscribers.export'))->assertOk();

        foreach (array_keys(config('admin.resources')) as $resource) {
            $config = config('admin.resources.'.$resource);
            $this->get(route('admin.resources.index', $resource))->assertOk();
            $this->get(route('admin.resources.create', $resource))->assertOk();
            $first = $config['model']::first();
            if ($first) {
                $this->get(route('admin.resources.edit', [$resource, $first->id]))->assertOk();
            }
        }

        $product = Product::first();
        $this->get(route('admin.resources.index', ['products', 'q' => $product->name]))
            ->assertOk()->assertSee($product->name);

        $this->put(route('admin.resources.update', ['products', $product->id]), [
            'name' => $product->name,
            'price' => (string) $product->price,
            'image_pick' => 'hero.jpg',
        ])->assertRedirect(route('admin.resources.index', 'products'));

        $this->assertSame('hero.jpg', $product->fresh()->image);
    }
}
