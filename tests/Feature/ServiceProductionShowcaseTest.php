<?php

namespace Tests\Feature;

use App\Filament\Resources\Services\Schemas\ServiceForm;
use App\Models\Service;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceProductionShowcaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_show_endpoint_returns_normalized_gallery_for_production_showcase(): void
    {
        Service::create([
            'slug' => 'play-on-digital',
            'title' => 'Play-On Digital',
            'gallery' => [
                'item-a' => 'services/gallery/showcase-1.jpg',
                'item-b' => '',
                'item-c' => 'services/gallery/showcase-2.jpg',
            ],
        ]);

        $response = $this->getJson('/api/services/play-on-digital');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'play-on-digital')
            ->assertJsonCount(2, 'data.gallery')
            ->assertJsonPath('data.gallery.0', 'services/gallery/showcase-1.jpg')
            ->assertJsonPath('data.gallery.1', 'services/gallery/showcase-2.jpg');
    }

    public function test_service_form_defines_production_showcase_section_with_reorderable_public_gallery_upload(): void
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

        $showcaseSection = collect($components)->first(
            static fn ($component): bool => $component instanceof Section && $component->getHeading() === 'Production Showcase',
        );

        $this->assertNotNull($showcaseSection, 'ServiceForm should define a Production Showcase section.');

        $galleryUpload = collect($showcaseSection->getDefaultChildComponents())->first(
            static fn ($component): bool => $component instanceof FileUpload && $component->getName() === 'gallery',
        );

        $this->assertNotNull($galleryUpload, 'Production Showcase section should define a gallery FileUpload.');
        $this->assertSame('public', $galleryUpload->getDiskName());
        $this->assertSame('public', $galleryUpload->getVisibility());
        $this->assertTrue($galleryUpload->isMultiple());
        $this->assertTrue($galleryUpload->isReorderable());
        $this->assertSame('services/gallery', $galleryUpload->getDirectory());
    }
}
