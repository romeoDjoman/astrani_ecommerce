<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Models\User;
use App\Models\Order;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_view_their_own_orders()
    {
        $user = User::factory()->create();
        
        $order1 = Order::create([
            'user_id' => $user->id,
            'tracking_number' => 'TRK-123',
            'session_id' => 'cs_test_123',
            'order_date' => now(),
            'billing_name' => 'User',
            'billing_prenom' => 'Test',
            'billing_email' => $user->email,
            'billing_phone' => '0102030405',
            'shipping_address' => '123 Street, City, Country',
            'payment_method' => 'card',
            'order_subtotal' => 100,
            'shipping_cost' => 10,
            'order_total' => 110,
            'status' => 'pending',
            'currency' => 'EUR',
            'locale' => 'fr',
        ]);

        $response = $this->actingAs($user)->getJson('/api/orders');

        $response->assertStatus(200)
                 ->assertJsonFragment(['tracking_number' => 'TRK-123']);
    }

    public function test_user_cannot_view_others_orders()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();
        
        $order1 = Order::create([
            'user_id' => $user1->id,
            'tracking_number' => 'TRK-123',
            'session_id' => 'cs_test_123',
            'order_date' => now(),
            'billing_name' => 'User',
            'billing_prenom' => 'Test',
            'billing_email' => $user1->email,
            'billing_phone' => '0102030405',
            'shipping_address' => '123 Street, City, Country',
            'payment_method' => 'card',
            'order_subtotal' => 100,
            'shipping_cost' => 10,
            'order_total' => 110,
            'status' => 'pending',
            'currency' => 'EUR',
            'locale' => 'fr',
        ]);

        $response = $this->actingAs($user2)->getJson("/api/orders/{$order1->id}");

        // In a properly secured app this should be 403 or 404
        // Since we scope the query with where('user_id', ...), findOrFail throws 404.
        $response->assertStatus(404);
    }
}
