<?php

namespace Tests\Feature;

use App\Models\HomepageSetting;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectHighlightTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_highlight_up_to_six_projects(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            Project::factory()->create([
                'title' => "Project {$i}",
                'slug' => "project-{$i}",
                'is_highlight' => true,
            ]);
        }

        $this->assertSame(6, Project::where('is_highlight', true)->count());
    }

    public function test_activating_seventh_highlight_automatically_deactivates_first_highlight(): void
    {
        $projects = [];
        for ($i = 1; $i <= 6; $i++) {
            $projects[$i] = Project::factory()->create([
                'title' => "Project {$i}",
                'slug' => "project-{$i}",
                'is_highlight' => true,
            ]);
            // Ensure sequential timestamps
            $projects[$i]->updateQuietly([
                'highlighted_at' => now()->subMinutes(10 - $i),
            ]);
        }

        $this->assertSame(6, Project::where('is_highlight', true)->count());
        $this->assertTrue($projects[1]->fresh()->is_highlight);

        // Activate the 7th project
        $project7 = Project::factory()->create([
            'title' => 'Project 7',
            'slug' => 'project-7',
            'is_highlight' => true,
        ]);

        $this->assertSame(6, Project::where('is_highlight', true)->count());

        // The 1st project should now be inactive
        $this->assertFalse($projects[1]->fresh()->is_highlight);
        $this->assertNull($projects[1]->fresh()->highlighted_at);

        // Projects 2 through 7 should be active
        for ($i = 2; $i <= 6; $i++) {
            $this->assertTrue($projects[$i]->fresh()->is_highlight);
        }
        $this->assertTrue($project7->fresh()->is_highlight);
    }

    public function test_editing_other_fields_on_existing_highlighted_project_does_not_change_order_or_deactivate_others(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            Project::factory()->create([
                'title' => "Project {$i}",
                'slug' => "project-{$i}",
                'is_highlight' => true,
            ]);
        }

        $project2 = Project::where('slug', 'project-2')->first();
        $originalHighlightedAt = $project2->highlighted_at;

        $project2->update([
            'title' => 'Updated Project 2 Title',
        ]);

        $this->assertSame(6, Project::where('is_highlight', true)->count());
        $this->assertTrue($project2->fresh()->is_highlight);
        $this->assertEquals($originalHighlightedAt, $project2->fresh()->highlighted_at);
    }

    public function test_deactivating_and_reactivating_moves_project_to_newest_highlight(): void
    {
        $projects = [];
        for ($i = 1; $i <= 6; $i++) {
            $projects[$i] = Project::factory()->create([
                'title' => "Project {$i}",
                'slug' => "project-{$i}",
                'is_highlight' => true,
            ]);
            $projects[$i]->updateQuietly([
                'highlighted_at' => now()->subMinutes(10 - $i),
            ]);
        }

        // Deactivate project 2
        $projects[2]->update(['is_highlight' => false]);
        $this->assertSame(5, Project::where('is_highlight', true)->count());

        // Create project 7 with highlight true
        $project7 = Project::factory()->create([
            'title' => 'Project 7',
            'slug' => 'project-7',
            'is_highlight' => true,
        ]);
        $this->assertSame(6, Project::where('is_highlight', true)->count());

        // Reactivate project 2 (now making it the 7th active project)
        $projects[2]->update(['is_highlight' => true]);

        // Total active highlights should still be 6
        $this->assertSame(6, Project::where('is_highlight', true)->count());

        // The oldest remaining active project was Project 1, so it should be deactivated
        $this->assertFalse($projects[1]->fresh()->is_highlight);
        $this->assertTrue($projects[2]->fresh()->is_highlight);
        $this->assertTrue($project7->fresh()->is_highlight);
    }

    public function test_homepage_settings_api_includes_highlights(): void
    {
        HomepageSetting::create([
            'hero_title' => 'Welcome to PlayOn',
        ]);

        $highlighted = Project::factory()->count(3)->create([
            'is_highlight' => true,
        ]);

        $unhighlighted = Project::factory()->create([
            'is_highlight' => false,
        ]);

        $response = $this->getJson('/api/homepage-settings');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'hero_title',
                    'highlights',
                ],
                'highlights',
            ]);

        $this->assertCount(3, $response->json('data.highlights'));
        $this->assertCount(3, $response->json('highlights'));
    }

    public function test_projects_highlights_endpoint_returns_only_highlights(): void
    {
        Project::factory()->count(4)->create([
            'is_highlight' => true,
        ]);

        Project::factory()->count(2)->create([
            'is_highlight' => false,
        ]);

        $response = $this->getJson('/api/projects/highlights');

        $response->assertOk()
            ->assertJsonCount(4, 'data');
    }

    public function test_projects_index_can_filter_highlights(): void
    {
        Project::factory()->count(3)->create([
            'is_highlight' => true,
        ]);

        Project::factory()->count(2)->create([
            'is_highlight' => false,
        ]);

        $responseAll = $this->getJson('/api/projects');
        $responseAll->assertOk()->assertJsonCount(5, 'data');

        $responseFiltered = $this->getJson('/api/projects?highlight=true');
        $responseFiltered->assertOk()->assertJsonCount(3, 'data');
    }
}
