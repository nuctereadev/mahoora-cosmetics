<?php

namespace Tests\Feature;

use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_a_product_can_be_added_to_the_cart(): void
    {
        $product = \App\Models\Product::first();

        $this->postJson(route('cart.add', $product), ['qty' => 2])
            ->assertOk()
            ->assertJson(['count' => 2]);

        $this->get(route('cart.index'))->assertSee($product->name);
    }
}
