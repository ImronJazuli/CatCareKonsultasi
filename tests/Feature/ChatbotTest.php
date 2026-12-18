<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_send_chat_message_and_save_history(): void
    {
        config([
            'services.gemini.api_key' => 'fake-test-key',
            'services.gemini.model' => 'gemini-test-model',
            'services.gemini.mock' => false,
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-test-model:generateContent' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => "Apakah kucing masih mau minum?\n\nTingkat urgensi: PANTAU",
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $response = $this->actingAs($customer)
            ->postJson('/chat/send', [
                'message' => 'Kucing saya bersin ringan hari ini.',
            ]);

        $response->assertOk()
            ->assertJson([
                'status' => 'ok',
                'urgency' => 'PANTAU',
            ]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $customer->id,
            'role' => ChatMessage::ROLE_USER,
            'content' => 'Kucing saya bersin ringan hari ini.',
        ]);

        $this->assertDatabaseHas('chat_messages', [
            'user_id' => $customer->id,
            'role' => ChatMessage::ROLE_MODEL,
        ]);

        Http::assertSent(function ($request) {
            return $request->hasHeader('x-goog-api-key', 'fake-test-key')
                && str_contains($request->url(), 'generateContent');
        });
    }

    public function test_gemini_failure_returns_friendly_error_without_500(): void
    {
        config([
            'services.gemini.api_key' => 'fake-test-key',
            'services.gemini.model' => 'gemini-test-model',
            'services.gemini.mock' => false,
        ]);

        Http::fake([
            '*' => fn () => throw new ConnectionException('cURL error 28: Operation timed out'),
        ]);

        $customer = User::factory()->create();

        $response = $this->actingAs($customer)
            ->postJson('/chat/send', [
                'message' => 'Kucing saya lemas.',
            ]);

        $response->assertStatus(503)
            ->assertJsonStructure(['error']);

        $this->assertSame(0, ChatMessage::count());
    }

    public function test_user_can_reset_only_their_own_chat_history(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        ChatMessage::create(['user_id' => $userA->id, 'role' => 'user', 'content' => 'Pesan A']);
        ChatMessage::create(['user_id' => $userB->id, 'role' => 'user', 'content' => 'Pesan B']);

        $this->actingAs($userA)
            ->postJson('/chat/reset')
            ->assertOk();

        $this->assertSame(0, ChatMessage::where('user_id', $userA->id)->count());
        $this->assertSame(1, ChatMessage::where('user_id', $userB->id)->count());
    }

    public function test_chat_send_route_is_throttled_at_20_requests_per_minute(): void
    {
        config([
            'services.gemini.api_key' => 'fake-test-key',
            'services.gemini.model' => 'gemini-test-model',
            'services.gemini.mock' => false,
        ]);

        Http::fake([
            '*' => Http::response([
                'candidates' => [
                    ['content' => ['parts' => [['text' => 'Halo!']]]],
                ],
            ], 200),
        ]);

        $customer = User::factory()->create();

        for ($i = 1; $i <= 20; $i++) {
            $this->actingAs($customer)
                ->postJson('/chat/send', ['message' => "Pesan {$i}"])
                ->assertOk();
        }

        $this->actingAs($customer)
            ->postJson('/chat/send', ['message' => 'Pesan ke-21'])
            ->assertStatus(429);
    }

    public function test_chat_mock_mode_returns_simulated_reply_without_http_call(): void
    {
        config([
            'services.gemini.api_key' => 'fake-test-key',
            'services.gemini.mock' => true,
        ]);

        Http::fake();

        $customer = User::factory()->create();

        $response = $this->actingAs($customer)
            ->postJson('/chat/send', [
                'message' => 'Kucing saya kejang dan tidak sadarkan diri!',
            ]);

        $response->assertOk()
            ->assertJson([
                'status' => 'ok',
                'mode' => 'mock',
                'urgency' => 'DARURAT',
            ]);

        Http::assertNothingSent();
        $this->assertSame(2, ChatMessage::where('user_id', $customer->id)->count());
    }

    public function test_empty_gemini_api_key_logs_error_and_does_not_fallback_to_mock(): void
    {
        config([
            'services.gemini.api_key' => '',
            'services.gemini.mock' => false,
        ]);

        Http::fake();
        Log::spy();

        $customer = User::factory()->create();

        $response = $this->actingAs($customer)
            ->postJson('/chat/send', [
                'message' => 'Kucing saya bersin ringan.',
            ]);

        $response->assertStatus(503)
            ->assertJsonStructure(['error']);

        Http::assertNothingSent();
        Log::shouldHaveReceived('error')->once();
        $this->assertSame(0, ChatMessage::count());
    }

    public function test_chat_page_displays_always_visible_mode_badge(): void
    {
        $customer = User::factory()->create();

        config(['services.gemini.mock' => true]);
        $this->actingAs($customer)
            ->get('/chat')
            ->assertOk()
            ->assertSee('id="chat-mode-badge"', false)
            ->assertSee('data-mode="mock"', false)
            ->assertSee('Simulasi');

        config([
            'services.gemini.mock' => false,
            'services.gemini.api_key' => 'fake-test-key',
        ]);
        $this->actingAs($customer)
            ->get('/chat')
            ->assertOk()
            ->assertSee('id="chat-mode-badge"', false)
            ->assertSee('data-mode="live"', false)
            ->assertSee('Live');
    }
}
