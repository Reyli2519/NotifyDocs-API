<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifyDocsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_notifydocs_issues_and_retrieves_json_receipt(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('NotifyDocs API');

        $response = $this->postJson(route('api.receipts.store'), [
            'customer_name' => 'Tech Solutions C.A.',
            'customer_email' => 'pagos@techsolutions.ve',
            'customer_phone' => '+58 4244969231',
            'currency' => 'USD',
            'tax_rate' => 16,
            'notification_channel' => 'both',
            'items' => [
                ['description' => 'Integración API Laravel', 'qty' => 1, 'unit_price' => 500],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('status', 'created')
            ->assertJsonPath('data.total', 580);

        $receiptNumber = $response->json('data.receipt_number');

        $this->getJson(route('api.receipts.show', $receiptNumber))
            ->assertStatus(200)
            ->assertJsonPath('data.receipt_number', $receiptNumber);
    }
}
