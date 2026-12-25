<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_endpoint_stores_message_in_database(): void
    {
        $payload = [
            'name' => 'Nadya Pratama',
            'email' => 'nadya@brand.com',
            'phone' => '+62 812-3456-7890',
            'company' => 'PlayOn Brand',
            'services' => ['play-on-digital', 'play-on-ground'],
            'eventScale' => 'arena',
            'location' => 'Surabaya',
            'message' => 'Kami ingin menggelar festival musik dan brand activation di Surabaya tahun ini.',
            'website' => '',
        ];

        $response = $this->postJson('/api/contact', $payload);

        $response->assertCreated()
            ->assertJsonPath('ok', true)
            ->assertJsonStructure(['ok', 'message', 'data' => ['id']]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Nadya Pratama',
            'email' => 'nadya@brand.com',
            'phone' => '+62 812-3456-7890',
            'company' => 'PlayOn Brand',
            'event_scale' => 'arena',
            'location' => 'Surabaya',
            'status' => 'new',
        ]);

        $stored = ContactMessage::first();
        $this->assertSame(['play-on-digital', 'play-on-ground'], $stored?->services);
    }

    public function test_contact_endpoint_validates_required_fields(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'A',
            'email' => 'not-an-email',
            'message' => 'Too short',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_endpoint_silently_ignores_honeypot_spam(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'Spam Bot',
            'email' => 'bot@spam.example',
            'message' => 'Buy cheap backlinks and spammy stuff right now please.',
            'website' => 'https://spam.example',
        ]);

        $response->assertOk()
            ->assertJsonPath('ok', true);

        $this->assertDatabaseCount('contact_messages', 0);
    }
}
