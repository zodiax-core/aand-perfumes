<?php

namespace Tests\Feature;

use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreMigrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_storefront_pages_load_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('Noir Oud');
        $this->get('/shop')->assertOk()->assertSee('All Perfumes');
        $this->get('/shop?cat=oud-attar')->assertOk()->assertSee('Noir Oud');
        $this->get('/product/noir-oud')->assertOk()->assertSee('Noir Oud');
        $this->get('/cart')->assertOk();
        $this->get('/track-order')->assertOk();
        $this->get('/page/about-us')->assertOk()->assertSee('About Us');
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/admin/login')->assertOk();
        $this->get('/wishlist')->assertRedirect('/login');
        $this->get('/account')->assertRedirect('/login');
    }

    public function test_ajax_cart_and_checkout_flow(): void
    {
        $variant = ProductVariant::first();

        $this->postJson('/ajax/cart', [
            'action' => 'add',
            'variant_id' => $variant->id,
            'qty' => 2,
        ])->assertOk()->assertJson(['ok' => true, 'count' => 2]);

        $this->get('/checkout')->assertOk();

        $response = $this->post('/checkout', [
            'name' => 'Ali Khan',
            'email' => 'ali@example.com',
            'phone' => '03001112233',
            'address' => 'House 12, Street 4',
            'city' => 'Lahore',
            'payment_method' => 'cod',
        ]);

        $response->assertRedirect('/order-success');
        $this->get('/order-success')->assertOk()->assertSee('Thank you, Ali!');
    }

    public function test_customer_admin_and_store_manager_portals(): void
    {
        $customer = User::where('role', 'customer')->first();
        $this->actingAs($customer)->get('/account')->assertOk();
        $this->actingAs($customer)->get('/admin')->assertRedirect('/admin/login');

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard');
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/products')->assertOk();
        $this->actingAs($admin)->get('/admin/categories')->assertOk();
        $this->actingAs($admin)->get('/admin/inventory')->assertOk();
        $this->actingAs($admin)->get('/admin/customers')->assertOk();
        $this->actingAs($admin)->get('/admin/coupons')->assertOk();
        $this->actingAs($admin)->get('/admin/banners')->assertOk();
        $this->actingAs($admin)->get('/admin/reviews')->assertOk();
        $this->actingAs($admin)->get('/admin/messages')->assertOk();
        $this->actingAs($admin)->get('/admin/pages')->assertOk();
        $this->actingAs($admin)->get('/admin/reports')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();
        $this->actingAs($admin)->get('/admin/store-managers')->assertOk();
    }
}
