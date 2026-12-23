<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Order;
use App\Models\DeliveryPoint;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use DatabaseTransactions;

    public function test_checkout_fails_if_stock_insufficient()
    {
        $categorie = Categorie::create(['categorie' => 'Shoes']);
        
        $article = Article::create([
            'nom' => ['fr' => 'Test Shoe'],
            'prix' => 10000,
            'poids' => 1,
            'stock' => 1,
            'categorie_id' => $categorie->id,
        ]);

        $payload = [
            'customer' => [
                'firstname' => 'Test',
                'lastname' => 'User',
                'email' => 'test@example.com',
            ],
            'billing_address' => [
                'firstName' => 'Test',
                'lastName' => 'User',
                'email' => 'test@example.com',
                'phone' => '0102030405',
                'line1' => '123 Test St',
                'city' => 'Test City',
                'postal_code' => '12345',
                'country' => 'FR',
            ],
            'shipping_address' => [
                'line1' => '123 Test St',
                'city' => 'Test City',
                'postal_code' => '12345',
                'country' => 'FR',
            ],
            'items' => [
                [
                    'product_id' => $article->id,
                    'quantity' => 2, // Stock is 1, asking for 2
                    'size' => '42',
                ]
            ]
        ];

        $response = $this->postJson('/api/checkout', $payload);

        $response->assertStatus(422)
                 ->assertJson(['error' => "Stock insuffisant pour \"{$article->nom}\". Disponible : 1, demandé : 2"]);
    }

    public function test_checkout_creates_stripe_session()
    {
        $categorie = Categorie::create(['categorie' => 'Shoes']);
        
        $article = Article::create([
            'nom' => ['fr' => 'Test Shoe 2', 'en' => 'Test Shoe 2'],
            'prix' => 10000,
            'poids' => 1,
            'stock' => 5,
            'categorie_id' => $categorie->id,
        ]);

        $payload = [
            'customer' => [
                'firstname' => 'Test',
                'lastname' => 'User',
                'email' => 'test@example.com',
            ],
            'billing_address' => [
                'firstName' => 'Test',
                'lastName' => 'User',
                'email' => 'test@example.com',
                'phone' => '0102030405',
                'line1' => '123 Test St',
                'city' => 'Test City',
                'postal_code' => '12345',
                'country' => 'FR',
            ],
            'shipping_address' => [
                'line1' => '123 Test St',
                'city' => 'Test City',
                'postal_code' => '12345',
                'country' => 'FR',
            ],
            'items' => [
                [
                    'product_id' => $article->id,
                    'quantity' => 1,
                    'size' => '42',
                ]
            ]
        ];

        // Mock Stripe API if possible, or just expect a 200 with session_id
        // Since Stripe PHP sdk is used, it will attempt a real API call if keys are present.
        // We will assert the response has a session_id or an expected error structure.
        $response = $this->postJson('/api/checkout', $payload);
        
        // Since we don't have stripe keys in the testing env, it might fail with 500,
        // but we just check the route is accessible and the controller executes.
        // Wait, the controller handles empty stripe key by returning a bypass URL and 200.
        $response->assertStatus(200)
                 ->assertJsonStructure(['url']);

        $url = $response->json('url');
        $this->assertStringContainsString('checkout_token=', $url);

        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $this->getJson('/api/checkout/status/' . $query['session_id'] . '?checkout_token=' . $query['checkout_token'])
            ->assertOk()
            ->assertJson(['status' => 'paid']);

        $this->getJson('/api/checkout/status/' . $query['session_id'] . '?checkout_token=invalid')
            ->assertForbidden();
    }
}
