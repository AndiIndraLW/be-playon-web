<?php

namespace Tests\Feature;

use App\Models\HomepageSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageSettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_problem_frame_endpoint_returns_data_when_setting_exists(): void
    {
        HomepageSetting::create([
            'problem_frame_title' => 'Custom Frame',
            'problem_frame_text_1' => 'Custom problem narrative',
            'problem_frame_text_2' => 'Custom solution narrative',
        ]);

        $response = $this->getJson('/api/problem-frame');

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'title' => 'Custom Frame',
                    'text_1' => 'Custom problem narrative',
                    'text_2' => 'Custom solution narrative',
                    'problem_frame_title' => 'Custom Frame',
                    'problem_frame_text' => 'Custom problem narrative',
                    'problem_frame_text_1' => 'Custom problem narrative',
                    'problem_frame_text_2' => 'Custom solution narrative',
                ],
            ]);
    }

    public function test_problem_frame_endpoint_handles_missing_setting_gracefully(): void
    {
        $response = $this->getJson('/api/problem-frame');

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'title' => 'Problem Frame',
                    'text_1' => null,
                    'text_2' => null,
                ],
            ]);
    }

    public function test_homepage_settings_index_includes_problem_frame_fields(): void
    {
        HomepageSetting::create([
            'hero_title' => 'Hero Title',
            'problem_frame_title' => 'Problem Frame',
            'problem_frame_text_1' => 'Block 1 text',
            'problem_frame_text_2' => 'Block 2 text',
        ]);

        $response = $this->getJson('/api/homepage-settings');

        $response->assertOk()
            ->assertJsonPath('data.problem_frame_title', 'Problem Frame')
            ->assertJsonPath('data.problem_frame_text_1', 'Block 1 text')
            ->assertJsonPath('data.problem_frame_text_2', 'Block 2 text');
    }

    public function test_why_play_on_endpoint_returns_data_when_setting_exists(): void
    {
        HomepageSetting::create([
            'why_playon_title' => 'Custom Kenapa',
            'why_playon_items' => [
                ['setup' => 'Setup text', 'punchline' => 'Punchline text'],
            ],
        ]);

        $response = $this->getJson('/api/why-play-on');

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'title' => 'Custom Kenapa',
                    'items' => [
                        ['setup' => 'Setup text', 'punchline' => 'Punchline text'],
                    ],
                ],
            ]);
    }

    public function test_why_play_on_endpoint_returns_defaults_when_missing(): void
    {
        $response = $this->getJson('/api/why-play-on');

        $response->assertOk()
            ->assertJsonPath('data.title', 'Kenapa Play-On')
            ->assertJsonCount(3, 'data.items');
    }

    public function test_homepage_settings_index_includes_why_playon_fields(): void
    {
        HomepageSetting::create([
            'why_playon_title' => 'Kenapa Play-On',
            'why_playon_items' => [
                ['setup' => 'A', 'punchline' => 'B'],
            ],
        ]);

        $response = $this->getJson('/api/homepage-settings');

        $response->assertOk()
            ->assertJsonPath('data.why_playon_title', 'Kenapa Play-On')
            ->assertJsonPath('data.why_playon_items.0.setup', 'A');
    }

    public function test_homepage_settings_returns_most_recently_updated_record(): void
    {
        $older = HomepageSetting::create([
            'hero_title' => 'Old Hero Title',
        ]);

        HomepageSetting::create([
            'hero_title' => 'Newer Hero Title',
        ]);

        $this->getJson('/api/homepage-settings')
            ->assertOk()
            ->assertJsonPath('data.hero_title', 'Newer Hero Title');

        $older->forceFill([
            'hero_title' => 'Updated Older Hero Title',
            'updated_at' => now()->addMinute(),
        ])->save();

        $this->getJson('/api/homepage-settings')
            ->assertOk()
            ->assertJsonPath('data.hero_title', 'Updated Older Hero Title');
    }
}
