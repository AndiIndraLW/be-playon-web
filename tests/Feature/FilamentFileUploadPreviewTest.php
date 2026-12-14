<?php

namespace Tests\Feature;

use App\Filament\Resources\Articles\Schemas\ArticleForm;
use App\Filament\Resources\HomepageSettings\Schemas\HomepageSettingForm;
use App\Filament\Resources\Projects\Schemas\ProjectForm;
use App\Filament\Resources\Services\Schemas\ServiceForm;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FilamentFileUploadPreviewTest extends TestCase
{
    public function test_public_disk_generates_same_origin_relative_storage_urls(): void
    {
        $url = Storage::disk('public')->url('projects/featured/sample.png');

        $this->assertSame('/storage/projects/featured/sample.png', $url);
    }

    public function test_all_resource_forms_configure_file_uploads_on_public_disk_with_relative_preview_urls(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('test-media/sample.png', 'fake-image-bytes');

        $formClasses = [
            HomepageSettingForm::class,
            ProjectForm::class,
            ArticleForm::class,
            ServiceForm::class,
        ];

        foreach ($formClasses as $formClass) {
            $schema = $formClass::configure(Schema::make());
            $fileUploads = array_filter(
                $schema->getComponents(withHidden: true),
                static fn ($component): bool => $component instanceof FileUpload,
            );

            $this->assertNotEmpty($fileUploads, "{$formClass} should define at least one FileUpload component.");

            foreach ($fileUploads as $fileUpload) {
                $this->assertSame('public', $fileUpload->getDiskName(), "{$formClass}::{$fileUpload->getName()} should use the public disk.");
                $this->assertSame('public', $fileUpload->getVisibility(), "{$formClass}::{$fileUpload->getName()} should use public visibility.");

                $uploaded = $fileUpload->getUploadedFile('test-media/sample.png', null);

                $this->assertIsArray($uploaded);
                $this->assertSame('/storage/test-media/sample.png', $uploaded['url']);
            }
        }
    }
}
