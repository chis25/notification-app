<?php

namespace Tests\Feature;

use App\Enums\Priority;
use App\Enums\Status;
use App\Models\Notification;
use App\Services\QueueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Redis::flushall();
    }

    public function test_notifications_request(): void
    {
        $payload = [
            'channel' => 'sms',
            'text' => 'Test message',
            'users_ids' => [1, 3, 5],
            'priority' => 'normal'
        ];

        $response = $this->postJson('/api/notifications/send', $payload);

        $response->assertStatus(202)
            ->assertJsonStructure([
                'status',
                'users_count',
                'users'
            ]);

        $this->assertEquals(3, $response->json('users_count'));

        $this->assertDatabaseCount('notifications', 3);
        $this->assertDatabaseHas('notifications', [
            'status' => 'queued',
            'priority' => 'normal'
        ]);
    }

    public function test_duplicates()
    {
        $payload = [
            'channel' => 'sms',
            'text' => 'Test',
            'users_ids' => [1]
        ];

        $response1 = $this->postJson('/api/notifications/send', $payload);
        $response1->assertStatus(202);

        $response2 = $this->postJson('/api/notifications/send', $payload);
        $response2->assertStatus(202);

        $this->assertDatabaseCount('notifications', 1);
    }

    public function test_history()
    {
        Notification::create([
            'user_id' => 9,
            'status' => 'delivered',
            'text' => 'Message 1',
            'channel' => 'sms',
            'priority' => 'low'
        ]);

        Notification::create([
            'user_id' => 9,
            'status' => 'failed',
            'text' => 'Message 2',
            'channel' => 'email',
            'priority' => 'high'
        ]);

        $response = $this->getJson('/api/notifications/history/9');

        $response->assertStatus(200);

        $this->assertCount(2, $response->json());
        $this->assertEquals('delivered', $response->json()[1]['status']);
    }
}
