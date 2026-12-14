<?php

namespace Tests\Feature;

use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Models\Service;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceOverviewCapabilitiesTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_show_endpoint_returns_overview_subtitle_and_capabilities(): void
    {
        Service::create([
            'slug' => 'play-on-digital',
            'title' => 'Play-On Digital',
            'sub_title' => 'Social Media Management',
            'description' => '<p>Short description</p>',
            'overview_subtitle' => 'Custom overview subtitle for Play-On Digital.',
            'capabilities' => [
                [
                    'image' => 'services/capabilities/card-1.jpg',
                    'title' => 'Pre-Event Hype',
                    'description' => 'Building audience anticipation before launch.',
                ],
                [
                    'image' => 'services/capabilities/card-2.jpg',
                    'title' => 'Live Event Coverage',
                    'description' => 'Real-time highlights and instant stories.',
                ],
            ],
        ]);

        $response = $this->getJson('/api/services/play-on-digital');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'play-on-digital')
            ->assertJsonPath('data.overview_subtitle', 'Custom overview subtitle for Play-On Digital.')
            ->assertJsonCount(2, 'data.capabilities')
            ->assertJsonPath('data.capabilities.0.image', 'services/capabilities/card-1.jpg')
            ->assertJsonPath('data.capabilities.0.title', 'Pre-Event Hype')
            ->assertJsonPath('data.capabilities.0.description', 'Building audience anticipation before launch.')
            ->assertJsonPath('data.capabilities.1.title', 'Live Event Coverage');
    }

    public function test_service_form_defines_overview_subtitle_and_capabilities_repeater_with_public_image_upload(): void
    {
        $schema = ServiceForm::configure(Schema::make());

        $components = [];
        $walk = static function (array $items) use (&$walk, &$components): void {
            foreach ($items as $item) {
                $components[] = $item;
                if (method_exists($item, 'getDefaultChildComponents')) {
                    $walk($item->getDefaultChildComponents());
                }
            }
        };

        $walk($schema->getComponents(withHidden: true));

        $subtitleField = collect($components)->first(
            static fn ($component): bool => method_exists($component, 'getName') && $component->getName() === 'overview_subtitle',
        );

        $this->assertNotNull($subtitleField, 'ServiceForm should define an overview_subtitle field.');

        $repeater = collect($components)->first(
            static fn ($component): bool => $component instanceof Repeater && $component->getName() === 'capabilities',
        );

        $this->assertNotNull($repeater, 'ServiceForm should define a capabilities Repeater.');

        $imageUpload = collect($repeater->getDefaultChildComponents())->first(
            static fn ($component): bool => $component instanceof FileUpload && $component->getName() === 'image',
        );

        $this->assertNotNull($imageUpload, 'Capabilities repeater should define an image FileUpload.');
        $this->assertSame('public', $imageUpload->getDiskName());
        $this->assertSame('public', $imageUpload->getVisibility());
    }
}
