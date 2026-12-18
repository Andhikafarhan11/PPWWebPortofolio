<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_published_projects(): void
    {
        $category = Category::factory()->create(['name' => 'Web Application']);
        $published = Project::factory()->create([
            'judul'       => 'Published Portfolio App',
            'category_id' => $category->id,
            'status'      => 'published',
        ]);
        $draft = Project::factory()->draft()->create([
            'judul'       => 'Hidden Draft Project',
            'category_id' => $category->id,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($published->judul);
        $response->assertDontSee($draft->judul);
    }

    public function test_projects_index_displays_published_projects(): void
    {
        $published = Project::factory()->create([
            'judul'  => 'Sistem Informasi Demo',
            'status' => 'published',
        ]);
        $draft = Project::factory()->draft()->create([
            'judul' => 'Proyek Rahasia Draft',
        ]);

        $response = $this->get('/projects');

        $response->assertOk();
        $response->assertSee($published->judul);
        $response->assertDontSee($draft->judul);
    }

    public function test_project_detail_can_be_viewed_by_slug(): void
    {
        $project = Project::factory()->create([
            'judul'  => 'Detail Project Uji',
            'slug'   => 'detail-project-uji',
            'status' => 'published',
        ]);

        $response = $this->get('/projects/' . $project->slug);

        $response->assertOk();
        $response->assertSee($project->judul);
    }

    public function test_non_existent_project_slug_returns_404(): void
    {
        $response = $this->get('/projects/slug-yang-tidak-pernah-ada');

        $response->assertNotFound();
    }
}
