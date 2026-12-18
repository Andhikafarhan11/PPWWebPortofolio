<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_projects_returns_expected_json_structure(): void
    {
        $category = Category::factory()->create(['name' => 'Web Application']);
        $technology = Technology::factory()->create(['name' => 'Laravel']);
        $project = Project::factory()->create([
            'category_id' => $category->id,
            'status'      => 'published',
        ]);
        $project->technologies()->sync([$technology->id]);

        $response = $this->getJson('/api/projects');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'title',
                        'slug',
                        'summary',
                        'thumbnail',
                        'category',
                        'technologies',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_api_project_detail_returns_matching_slug(): void
    {
        $category = Category::factory()->create();
        $project = Project::factory()->create([
            'slug'        => 'api-detail-project',
            'category_id' => $category->id,
            'status'      => 'published',
        ]);

        $response = $this->getJson('/api/projects/' . $project->slug);

        $response->assertOk()
            ->assertJsonPath('data.slug', $project->slug)
            ->assertJsonPath('data.title', $project->judul);
    }

    public function test_api_categories_returns_expected_json_structure(): void
    {
        $category = Category::factory()->create(['name' => 'Mobile Application']);
        Project::factory()->create([
            'category_id' => $category->id,
            'status'      => 'published',
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'projects_count',
                    ],
                ],
            ]);
    }

    public function test_api_tags_returns_expected_json_structure(): void
    {
        $technology = Technology::factory()->create(['name' => 'Tailwind CSS']);
        $project = Project::factory()->create(['status' => 'published']);
        $project->technologies()->sync([$technology->id]);

        $response = $this->getJson('/api/tags');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'projects_count',
                    ],
                ],
            ]);
    }
}
