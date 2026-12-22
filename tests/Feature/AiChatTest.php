<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiChatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_homepage_renders_ai_chat_widget_instead_of_floating_whatsapp_pill(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aiChatWidget', false)
            ->assertSee('Chat AI')
            ->assertDontSee('WhatsApp Sales');
    }

    public function test_ai_chat_returns_503_when_groq_api_key_is_missing(): void
    {
        config(['services.groq.api_key' => '']);

        $this->postJson(route('ai.chat'), [
            'message' => 'Halo, ada produk apa saja?',
        ])->assertStatus(503)
            ->assertJson([
                'ok' => false,
            ]);
    }

    public function test_ai_chat_calls_groq_api_with_catalog_context_and_returns_reply(): void
    {
        config([
            'services.groq.api_key' => 'gsk_test_fake_key',
            'services.groq.model' => 'llama-3.3-70b-versatile',
            'services.groq.base_url' => 'https://api.groq.com/openai/v1',
        ]);

        Http::fake([
            'https://api.groq.com/openai/v1/chat/completions' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'role' => 'assistant',
                            'content' => 'Halo! Kami menyediakan Bubuk Cangkang Kerang Alami kemasan 1 kg hingga 50 kg.',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('ai.chat'), [
            'message' => 'Produk apa saja yang tersedia?',
            'history' => [
                ['role' => 'user', 'content' => 'Halo'],
                ['role' => 'assistant', 'content' => 'Halo, ada yang bisa dibantu?'],
            ],
        ]);

        $response->assertOk()->assertJson([
            'ok' => true,
            'reply' => 'Halo! Kami menyediakan Bubuk Cangkang Kerang Alami kemasan 1 kg hingga 50 kg.',
        ]);

        Http::assertSent(function (HttpRequest $request) {
            $messages = $request->data()['messages'] ?? [];
            $systemPrompt = $messages[0]['content'] ?? '';

            return $request->url() === 'https://api.groq.com/openai/v1/chat/completions'
                && $request->hasHeader('Authorization', 'Bearer gsk_test_fake_key')
                && ($request->data()['model'] ?? null) === 'llama-3.3-70b-versatile'
                && count($messages) === 4
                && str_contains($systemPrompt, 'PT Borneo Island')
                && str_contains($systemPrompt, 'Bubuk Cangkang Kerang Alami');
        });
    }

    public function test_dedicated_ai_chat_page_renders_fullscreen_with_back_button(): void
    {
        $this->get(route('ai.page'))
            ->assertOk()
            ->assertSee('aiChatPage', false)
            ->assertSee('Kembali')
            ->assertSee('Asisten AI')
            ->assertDontSee('id="aiChatWidget"', false)
            ->assertDontSee('id="siteNav"', false);
    }

    public function test_ai_chat_validates_empty_message(): void
    {
        $this->postJson(route('ai.chat'), [
            'message' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }
}
