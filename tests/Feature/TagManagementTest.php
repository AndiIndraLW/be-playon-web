<?php

namespace Tests\Feature;

use App\Filament\Resources\Projects\Schemas\ProjectForm;
use App\Filament\Resources\Tags\Schemas\TagForm;
use App\Filament\Resources\Tags\TagResource;
use App\Models\Project;
use App\Models\Tag;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tags_endpoint_returns_only_active_tags_ordered_with_project_counts(): void
    {
        $second = Tag::factory()->create([
            'name' => 'Branding',
            'slug' => 'branding',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $first = Tag::factory()->create([
            'name' => 'E-Sports',
            'slug' => 'e-sports',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Tag::factory()->inactive()->create([
            'name' => 'Archived',
            'slug' => 'archived',
            'sort_order' => 0,
        ]);

        $projectA = Project::factory()->create();
        $projectB = Project::factory()->create();
        $projectA->tags()->attach([$first->id, $second->id]);
        $projectB->tags()->attach([$first->id]);

        $response = $this->getJson('/api/tags');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.slug', 'e-sports')
            ->assertJsonPath('data.0.projects_count', 2)
            ->assertJsonPath('data.1.slug', 'branding')
            ->assertJsonPath('data.1.projects_count', 1);
    }

    public function test_projects_index_includes_tags_and_filters_by_tag_slug(): void
    {
        $esports = Tag::factory()->create([
            'name' => 'E-Sports',
            'slug' => 'e-sports',
            'sort_order' => 1,
        ]);

        $branding = Tag::factory()->create([
            'name' => 'Branding',
            'slug' => 'branding',
            'sort_order' => 2,
        ]);

        $projectA = Project::factory()->create(['slug' => 'project-a']);
        $projectB = Project::factory()->create(['slug' => 'project-b']);

        $projectA->tags()->attach([$esports->id]);
        $projectB->tags()->attach([$branding->id]);

        $allResponse = $this->getJson('/api/projects');
        $allResponse->assertOk()
            ->assertJsonCount(2, 'data');

        $filteredResponse = $this->getJson('/api/projects?tag=e-sports');
        $filteredResponse->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'project-a')
            ->assertJsonPath('data.0.tags.0.slug', 'e-sports');
    }

    public function test_project_show_includes_tags_and_syncs_legacy_tag_column(): void
    {
        $tag = Tag::factory()->create([
            'name' => '3D VFX',
            'slug' => '3d-vfx',
        ]);

        $project = Project::factory()->create(['slug' => 'astral-rift', 'tag' => []]);
        $project->tags()->attach([$tag->id]);
        $project->syncLegacyTagColumn();

        $this->assertSame(['3D VFX'], $project->fresh()->tag);

        $response = $this->getJson('/api/projects/astral-rift');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'astral-rift')
            ->assertJsonPath('data.tags.0.slug', '3d-vfx')
            ->assertJsonPath('data.tag.0', '3D VFX');
    }

    public function test_filament_tag_resource_and_project_form_define_expected_fields(): void
    {
        $this->assertSame('Tags', TagResource::getNavigationLabel());

        $tagSchema = TagForm::configure(Schema::make());
        $tagFields = collect($tagSchema->getComponents(withHidden: true))
            ->keyBy(static fn ($component): string => $component->getName());

        $this->assertInstanceOf(TextInput::class, $tagFields->get('name'));
        $this->assertInstanceOf(TextInput::class, $tagFields->get('slug'));
        $this->assertInstanceOf(TextInput::class, $tagFields->get('sort_order'));
        $this->assertInstanceOf(Toggle::class, $tagFields->get('is_active'));

        $projectSchema = ProjectForm::configure(Schema::make());
        $projectTagField = collect($projectSchema->getComponents(withHidden: true))
            ->first(static fn ($component): bool => $component instanceof Select && $component->getName() === 'tags');

        $this->assertNotNull($projectTagField, 'ProjectForm should define a tags Select field.');
    }
}
