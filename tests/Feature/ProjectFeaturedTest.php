<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectFeaturedTest extends TestCase
{
    use RefreshDatabase;

    public function test_activating_featured_on_another_project_deactivates_previous_featured(): void
    {
        $first = Project::factory()->create([
            'title' => 'First Featured',
            'slug' => 'first-featured',
            'is_featured' => true,
        ]);

        $this->assertTrue($first->fresh()->is_featured);
        $this->assertNotNull($first->fresh()->featured_at);

        $second = Project::factory()->create([
            'title' => 'Second Featured',
            'slug' => 'second-featured',
            'is_featured' => true,
        ]);

        $this->assertSame(1, Project::where('is_featured', true)->count());
        $this->assertFalse($first->fresh()->is_featured);
        $this->assertNull($first->fresh()->featured_at);
        $this->assertTrue($second->fresh()->is_featured);
        $this->assertNotNull($second->fresh()->featured_at);
    }

    public function test_editing_other_fields_on_featured_project_keeps_it_featured(): void
    {
        $featured = Project::factory()->create([
            'title' => 'Original Title',
            'slug' => 'original-title',
            'is_featured' => true,
        ]);

        $originalFeaturedAt = $featured->featured_at;

        $featured->update([
            'title' => 'Updated Title',
        ]);

        $this->assertTrue($featured->fresh()->is_featured);
        $this->assertEquals($originalFeaturedAt, $featured->fresh()->featured_at);
    }

    public function test_featured_endpoints_return_active_featured_project_with_tags(): void
    {
        $tag = Tag::create([
            'name' => 'Broadcast',
            'slug' => 'broadcast',
        ]);

        Project::factory()->create([
            'title' => 'Regular Work',
            'slug' => 'regular-work',
            'is_featured' => false,
        ]);

        $featured = Project::factory()->create([
            'title' => 'Featured Work',
            'slug' => 'featured-work',
            'is_featured' => true,
        ]);
        $featured->tags()->attach($tag);

        foreach (['/api/projects/featured', '/api/featured'] as $endpoint) {
            $response = $this->getJson($endpoint);

            $response->assertOk()
                ->assertJsonPath('data.id', $featured->id)
                ->assertJsonPath('data.title', 'Featured Work')
                ->assertJsonPath('data.is_featured', true)
                ->assertJsonPath('data.tags.0.name', 'Broadcast');
        }
    }

    public function test_featured_endpoint_returns_null_when_no_project_is_featured(): void
    {
        Project::factory()->count(2)->create([
            'is_featured' => false,
        ]);

        $response = $this->getJson('/api/projects/featured');

        $response->assertOk()
            ->assertJsonPath('data', null);
    }

    public function test_projects_index_can_filter_featured(): void
    {
        Project::factory()->create([
            'title' => 'Featured Work',
            'is_featured' => true,
        ]);

        Project::factory()->count(2)->create([
            'is_featured' => false,
        ]);

        $response = $this->getJson('/api/projects?featured=true');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Featured Work');
    }
}
