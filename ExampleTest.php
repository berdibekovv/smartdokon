<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_expense_can_be_added(): void
    {
        $user = $this->makeAdmin();

        $this->actingAs($user)->post('/expenses', [
            'type' => 'elektr',
            'amount' => 100000,
            'expense_date' => '2026-12-10',
            'note' => 'Elektr to‘lovi',
        ])->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'type' => 'elektr', 'amount' => 100000, 'user_id' => $user->id,
        ]);
    }

    public function test_product_customer_stock_sale_and_reports_work(): void
    {
        $user = $this->makeAdmin();
        $this->actingAs($user);

        $this->post('/products', [
            'name' => 'Test mahsulot', 'barcode' => 'TEST-001', 'category_id' => null,
            'cost_price' => 8000, 'sell_price' => 10000, 'quantity' => 10, 'min_quantity' => 2,
        ])->assertRedirect();
        $productId = DB::table('products')->where('barcode', 'TEST-001')->value('id');
        $this->assertNotNull($productId);

        $this->post('/customers', ['full_name' => 'Test mijoz', 'phone' => '+998900000000'])->assertRedirect();
        $customerId = DB::table('customers')->where('full_name', 'Test mijoz')->value('id');

        $this->post('/stock/move', ['product_id' => $productId, 'type' => 'kirim', 'quantity' => 5, 'note' => 'Kirim test'])->assertRedirect();
        $this->assertDatabaseHas('stock_history', ['product_id' => $productId, 'type' => 'kirim', 'quantity' => 5, 'user_id' => $user->id]);

        $this->post('/sales', [
            'items' => [['product_id' => $productId, 'quantity' => 2]],
            'paid_cash' => 20000,
            'paid_card' => 0,
            'customer_id' => $customerId,
        ])->assertRedirect();
        $this->assertDatabaseHas('sales', ['user_id' => $user->id, 'total' => 20000, 'paid_cash' => 20000]);
        $this->assertDatabaseHas('products', ['id' => $productId, 'quantity' => 13]);

        foreach (['/', '/products', '/stock', '/sales', '/customers', '/expenses', '/reports', '/settings'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_duplicate_barcode_is_validation_error_not_server_error(): void
    {
        $user = $this->makeAdmin();
        $this->actingAs($user);

        DB::table('products')->insert([
            'name' => 'Bir', 'barcode' => 'DUP-100', 'cost_price' => 1000, 'sell_price' => 1500,
            'quantity' => 1, 'min_quantity' => 1, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->post('/products', [
            'name' => 'Ikki', 'barcode' => 'DUP-100', 'category_id' => null,
            'cost_price' => 1000, 'sell_price' => 1500, 'quantity' => 1, 'min_quantity' => 1,
        ])->assertSessionHasErrors('barcode');
    }

    private function makeAdmin(): User
    {
        return User::create([
            'full_name' => 'Administrator',
            'username' => 'admin_test_' . uniqid(),
            'password' => 'admin123',
            'role' => 'admin',
        ]);
    }
}
