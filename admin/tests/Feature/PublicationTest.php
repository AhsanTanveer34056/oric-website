<?php

namespace Tests\Feature;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicationTest extends TestCase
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
            'title'    => 'Novel Drought-Resistance Mechanisms in Wheat',
            'authors'  => 'Dr. Ahmed Ali, Dr. Sara Khan',
            'abstract' => 'This paper investigates drought resistance in wheat varieties.',
            'journal'  => 'Pakistan Journal of Botany',
            'doi'      => '10.1234/pjb.2024.001',
            'year'     => (int) date('Y'),
            'category' => 'Research Article',
            'citations' => 0,
            'status'   => 'published',
        ], $overrides);
    }

    // ── Index ────────────────────────────────────────────────────────────────

    public function test_index_lists_publications(): void
    {
        Publication::factory()->count(3)->create();

        $this->actingAs($this->director)
            ->get(route('admin.publications.index'))
            ->assertOk()
            ->assertViewHas('publications');
    }

    // ── Create / Store ───────────────────────────────────────────────────────

    public function test_create_form_is_accessible(): void
    {
        $this->actingAs($this->director)
            ->get(route('admin.publications.create'))
            ->assertOk();
    }

    public function test_store_creates_publication_and_redirects(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.publications.store'), $this->validPayload())
            ->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseHas('publications', [
            'title'  => 'Novel Drought-Resistance Mechanisms in Wheat',
            'status' => 'published',
        ]);
    }

    public function test_store_fails_validation_without_required_fields(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.publications.store'), [])
            ->assertSessionHasErrors(['title', 'authors', 'year', 'status']);
    }

    public function test_store_rejects_future_year(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.publications.store'), $this->validPayload(['year' => (int) date('Y') + 5]))
            ->assertSessionHasErrors('year');
    }

    public function test_store_rejects_invalid_status(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.publications.store'), $this->validPayload(['status' => 'approved']))
            ->assertSessionHasErrors('status');
    }

    // ── Edit / Update ────────────────────────────────────────────────────────

    public function test_edit_form_is_accessible(): void
    {
        $pub = Publication::factory()->create();

        $this->actingAs($this->director)
            ->get(route('admin.publications.edit', $pub))
            ->assertOk();
    }

    public function test_update_modifies_publication(): void
    {
        $pub = Publication::factory()->create();

        $this->actingAs($this->director)
            ->put(route('admin.publications.update', $pub), $this->validPayload(['title' => 'Revised Title']))
            ->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseHas('publications', ['title' => 'Revised Title']);
    }

    // ── Destroy ───────────────────────────────────────────────────────────────

    public function test_destroy_deletes_publication(): void
    {
        $pub = Publication::factory()->create();

        $this->actingAs($this->director)
            ->delete(route('admin.publications.destroy', $pub))
            ->assertRedirect(route('admin.publications.index'));

        $this->assertDatabaseMissing('publications', ['id' => $pub->id]);
    }

    // ── RBAC ─────────────────────────────────────────────────────────────────

    public function test_unauthenticated_user_cannot_access_publications(): void
    {
        $this->get(route('admin.publications.index'))
            ->assertRedirect(route('admin.login'));
    }
}