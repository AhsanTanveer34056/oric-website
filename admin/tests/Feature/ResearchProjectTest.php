<?php

namespace Tests\Feature;

use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResearchProjectTest extends TestCase
{
    use RefreshDatabase;

    private User $director;

    protected function setUp(): void
    {
        parent::setUp();
        $this->director = User::factory()->director()->create();
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'title'          => 'Drought Tolerance in Wheat',
            'pi_name'        => 'Dr. Ahmed Ali',
            'faculty'        => 'Agriculture',
            'funding_source' => 'HEC',
            'budget'         => '500000.00',
            'start_date'     => '2024-01-01',
            'end_date'       => '2025-12-31',
            'status'         => 'active',
            'description'    => 'Study on drought resistance.',
        ], $overrides);
    }

    // ── Index ────────────────────────────────────────────────────────────────

    public function test_index_lists_projects(): void
    {
        ResearchProject::factory()->count(3)->create();

        $this->actingAs($this->director)
            ->get(route('admin.projects.index'))
            ->assertOk()
            ->assertViewHas('projects');
    }

    // ── Create / Store ───────────────────────────────────────────────────────

    public function test_create_form_is_accessible(): void
    {
        $this->actingAs($this->director)
            ->get(route('admin.projects.create'))
            ->assertOk();
    }

    public function test_store_creates_project_and_redirects(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.projects.store'), $this->validPayload())
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('research_projects', [
            'title'   => 'Drought Tolerance in Wheat',
            'pi_name' => 'Dr. Ahmed Ali',
        ]);
    }

    public function test_store_fails_validation_without_required_fields(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.projects.store'), [])
            ->assertSessionHasErrors(['title', 'pi_name', 'faculty', 'funding_source', 'budget', 'start_date', 'end_date']);
    }

    public function test_store_fails_when_end_date_before_start_date(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.projects.store'), $this->validPayload([
                'start_date' => '2025-01-01',
                'end_date'   => '2024-01-01',
            ]))
            ->assertSessionHasErrors('end_date');
    }

    // ── Show ─────────────────────────────────────────────────────────────────

    public function test_show_displays_project(): void
    {
        $project = ResearchProject::factory()->create();

        $this->actingAs($this->director)
            ->get(route('admin.projects.show', $project))
            ->assertOk()
            ->assertViewHas('project', $project);
    }

    // ── Edit / Update ────────────────────────────────────────────────────────

    public function test_edit_form_is_accessible(): void
    {
        $project = ResearchProject::factory()->create();

        $this->actingAs($this->director)
            ->get(route('admin.projects.edit', $project))
            ->assertOk();
    }

    public function test_update_modifies_project(): void
    {
        $project = ResearchProject::factory()->create();

        $this->actingAs($this->director)
            ->put(route('admin.projects.update', $project), $this->validPayload(['title' => 'Updated Title']))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseHas('research_projects', ['title' => 'Updated Title']);
    }

    // ── Destroy ───────────────────────────────────────────────────────────────

    public function test_destroy_deletes_project(): void
    {
        $project = ResearchProject::factory()->create();

        $this->actingAs($this->director)
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('research_projects', ['id' => $project->id]);
    }
}