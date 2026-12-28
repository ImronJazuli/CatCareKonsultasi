<?php

namespace Tests\Feature;

use App\Models\ChatbotReference;
use App\Models\ChatMessage;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ChatbotReferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_chatbot_references_while_customer_and_dokter_are_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $dokter = User::factory()->dokter()->create();

        $this->actingAs($customer)->get(route('admin.chatbot-references.index'))->assertStatus(403);
        $this->actingAs($dokter)->postJson(route('admin.chatbot-references.store'), [])->assertStatus(403);

        $createRes = $this->actingAs($admin)->postJson(route('admin.chatbot-references.store'), [
            'title' => 'Panduan Parvovirus Anjing',
            'category' => 'Pencernaan',
            'pet_type' => 'Anjing',
            'keywords' => 'parvo, diare darah, muntah hebat',
            'content' => 'Diare berdarah disertai lemas pada anak anjing harus segera diperiksakan ke dokter hewan.',
            'urgency_hint' => 'DARURAT',
            'is_active' => true,
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('reference.title', 'Panduan Parvovirus Anjing')
            ->assertJsonPath('dashboard.analytics.activeReferencesCount', 1);

        $refId = (int) $createRes->json('reference.id');

        $this->actingAs($admin)
            ->patchJson(route('admin.chatbot-references.update', $refId), [
                'title' => 'Panduan Parvovirus Anjing (Revisi)',
                'category' => 'Pencernaan',
                'pet_type' => 'Anjing',
                'keywords' => 'parvo, diare darah',
                'content' => 'Segera kunjungi klinik untuk infus dan uji cepat.',
                'urgency_hint' => 'DARURAT',
                'is_active' => false,
            ])
            ->assertOk()
            ->assertJsonPath('reference.isActive', false);

        $this->actingAs($admin)
            ->deleteJson(route('admin.chatbot-references.destroy', $refId))
            ->assertOk();

        $this->assertDatabaseMissing('chatbot_references', ['id' => $refId]);
    }

    public function test_chatbot_injects_active_db_references_and_pet_profile_into_gemini_and_logs_mock_warning(): void
    {
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();
        $pet = Pet::factory()->create([
            'user_id' => $customer->id,
            'name' => 'Kiko',
            'species' => 'Kucing',
            'allergies' => 'Alergi ayam',
        ]);

        $activeRef = ChatbotReference::create([
            'title' => 'Triase FLUTD Kucing',
            'category' => 'Urinaria',
            'pet_type' => 'Kucing',
            'keywords' => 'susah kencing, jongkok lama',
            'content' => 'Sumbatan saluran kemih kucing adalah kegawatan medis.',
            'urgency_hint' => 'DARURAT',
            'is_active' => true,
            'updated_by' => $admin->id,
        ]);

        ChatbotReference::create([
            'title' => 'Rujukan Nonaktif',
            'category' => 'Pencernaan',
            'pet_type' => 'Kucing & Anjing',
            'keywords' => 'susah kencing',
            'content' => 'Tidak boleh ikut masuk.',
            'urgency_hint' => 'PANTAU',
            'is_active' => false,
        ]);

        // Live mode check
        config([
            'services.gemini.api_key' => 'fake-live-key',
            'services.gemini.model' => 'gemini-test-model',
            'services.gemini.mock' => false,
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-test-model:generateContent' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => "Segera bawa Kiko ke klinik terdekat.\n\nTingkat urgensi: DARURAT"],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $liveRes = $this->actingAs($customer)->postJson(route('chat.send'), [
            'message' => 'Kucing saya susah kencing dan jongkok lama di pasir.',
            'pet_id' => $pet->id,
        ]);

        $liveRes->assertOk()
            ->assertJsonPath('mode', 'live')
            ->assertJsonPath('urgency', 'DARURAT')
            ->assertJsonPath('reference_ids.0', $activeRef->id);

        Http::assertSent(function ($request) {
            $sys = (string) ($request->data()['systemInstruction']['parts'][0]['text'] ?? '');

            return str_contains($sys, 'Triase FLUTD Kucing')
                && str_contains($sys, 'Kiko')
                && str_contains($sys, 'Alergi ayam')
                && ! str_contains($sys, 'Rujukan Nonaktif');
        });

        $savedModelMsg = ChatMessage::query()->where('role', ChatMessage::ROLE_MODEL)->latest('id')->firstOrFail();
        $this->assertSame('live', $savedModelMsg->response_mode);
        $this->assertSame($pet->id, $savedModelMsg->pet_id);
        $this->assertContains($activeRef->id, $savedModelMsg->reference_ids);

        // Mock mode explicitly logs warning and records 'mock' mode
        config(['services.gemini.mock' => true]);
        Log::spy();

        $mockRes = $this->actingAs($customer)->postJson(route('chat.send'), [
            'message' => 'Kucing saya susah kencing lagi.',
            'pet_id' => $pet->id,
        ]);

        $mockRes->assertOk()
            ->assertJsonPath('mode', 'mock')
            ->assertJsonPath('reference_ids.0', $activeRef->id);

        Log::shouldHaveReceived('warning')->once();
    }
}
