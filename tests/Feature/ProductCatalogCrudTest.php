<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductCatalogCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_and_operator_can_crud_products_and_customer_is_forbidden(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $operator = User::factory()->create(['role' => 'operator']);
        $customer = User::factory()->create(['role' => 'customer']);

        // Customer cannot access /products
        $this->actingAs($customer)->get('/products')->assertStatus(403);
        $this->actingAs($customer)->post('/products', [])->assertStatus(403);

        // Operator can view /products (auto-seeds 4 defaults)
        $this->actingAs($operator)->get('/products')
            ->assertStatus(200)
            ->assertSee('Premium Jasmine White Rice');

        // Admin creates a new product with custom type & origin country
        $this->actingAs($admin)->post('/products', [
            'code' => 'Coffee',
            'name' => 'Sumatra Mandheling Arabica',
            'commodity_type' => 'Coffee & Beans',
            'origin_country' => 'Indonesia',
            'grade' => 'Specialty Grade 1',
            'hs_code' => '0901.11.10',
            'unit_price_usd' => 1250.00,
            'is_active' => '1',
        ])->assertRedirect('/products');

        $product = Product::where('code', 'Coffee')->firstOrFail();
        $this->assertSame('Coffee & Beans', $product->commodity_type);
        $this->assertSame('Indonesia', $product->origin_country);

        // Operator updates product type, origin country, and price
        $this->actingAs($operator)->put("/products/{$product->id}", [
            'code' => 'Coffee',
            'name' => 'Gayo Aceh Arabica',
            'commodity_type' => 'Specialty Beverage',
            'origin_country' => 'Indonesia (Aceh)',
            'grade' => 'Export Grade 1',
            'hs_code' => '0901.11.10',
            'unit_price_usd' => 1400.00,
            'is_active' => '1',
        ])->assertRedirect('/products');

        $product->refresh();
        $this->assertSame('Gayo Aceh Arabica', $product->name);
        $this->assertSame('Specialty Beverage', $product->commodity_type);
        $this->assertSame('Indonesia (Aceh)', $product->origin_country);
        $this->assertEquals(1400.00, (float) $product->unit_price_usd);

        // Toggle inactive & back to active
        $this->actingAs($operator)->post("/products/{$product->id}/toggle")->assertRedirect('/products');
        $this->assertFalse($product->fresh()->is_active);
        $this->actingAs($operator)->post("/products/{$product->id}/toggle")->assertRedirect('/products');
        $this->assertTrue($product->fresh()->is_active);

        // Delete product
        $this->actingAs($admin)->delete("/products/{$product->id}")->assertRedirect('/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_newly_created_product_appears_in_customer_shop_and_can_be_purchased(): void
    {
        $operator = User::factory()->create(['role' => 'operator']);
        $customer = User::factory()->create(['role' => 'customer']);

        $carrier = Carrier::create([
            'code' => 'MSK',
            'name' => 'Maersk Line',
            'transport_mode' => 'SEA',
            'is_active' => true,
        ]);

        $origin = Location::create([
            'code' => 'IDTPP',
            'name' => 'Tanjung Priok',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'type' => 'PORT',
            'latitude' => -6.1038,
            'longitude' => 106.8837,
        ]);

        $dest = Location::create([
            'code' => 'SGSIN',
            'name' => 'Port of Singapore',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'type' => 'PORT',
            'latitude' => 1.2644,
            'longitude' => 103.8228,
        ]);

        $this->actingAs($operator)->post('/products', [
            'code' => 'Sugar',
            'name' => 'Refined White Cane Sugar',
            'commodity_type' => 'Sugar & Sweeteners',
            'origin_country' => 'Thailand',
            'grade' => 'ICUMSA 45',
            'hs_code' => '1701.99.10',
            'unit_price_usd' => 620.00,
            'is_active' => '1',
        ])->assertRedirect('/products');

        $this->actingAs($customer)->get('/shop')
            ->assertStatus(200)
            ->assertSee('Refined White Cane Sugar')
            ->assertSee('Sugar &amp; Sweeteners', false)
            ->assertSee('Thailand');

        $response = $this->actingAs($customer)->post('/shop', [
            'cargo_type' => 'Sugar',
            'weight' => 100,
            'carrier_id' => $carrier->id,
            'origin_id' => $origin->id,
            'destination_id' => $dest->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('shipments', [
            'customer_id' => $customer->id,
            'cargo_type' => 'Sugar',
            'commodity_price_usd' => 62000.00,
        ]);
    }

    public function test_origin_port_is_automatically_locked_to_product_origin_country(): void
    {
        Product::ensureDefaults();
        $customer = User::factory()->create(['role' => 'customer']);
        $carrier = Carrier::create(['code' => 'MSK', 'name' => 'Maersk Line', 'transport_mode' => 'SEA', 'is_active' => true]);

        $brazil = Location::create([
            'code' => 'BRSSZ', 'name' => 'Port of Santos', 'city' => 'Santos', 'country' => 'Brazil',
            'type' => 'PORT', 'latitude' => -23.9678, 'longitude' => -46.2956,
        ]);
        $jakarta = Location::create([
            'code' => 'IDTPP', 'name' => 'Tanjung Priok', 'city' => 'Jakarta', 'country' => 'Indonesia',
            'type' => 'PORT', 'latitude' => -6.1038, 'longitude' => 106.8837,
        ]);

        // Even if request submits Jakarta as origin_id for Corn (origin_country = Brazil),
        // backend enforces Brazil (BRSSZ) as the origin port.
        $this->actingAs($customer)->post('/shop', [
            'cargo_type' => 'Corn',
            'weight' => 50,
            'carrier_id' => $carrier->id,
            'origin_id' => $jakarta->id,
            'destination_id' => $jakarta->id,
        ])->assertRedirect();

        $this->assertDatabaseHas('shipments', [
            'customer_id' => $customer->id,
            'cargo_type' => 'Corn',
            'origin_id' => $brazil->id,
            'destination_id' => $jakarta->id,
        ]);
    }
}
