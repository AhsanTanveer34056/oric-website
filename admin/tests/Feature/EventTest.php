<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventTest extends TestCase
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
            'title'       => 'Annual Research Workshop',
            'description' => 'A workshop on research methodologies.',
            'type'        => 'workshop',
            'event_date'  => date('Y-m-d', strtotime('+30 days')),
            'venue'       => 'UAF Auditorium',
            'seats'       => 100,
            'status'      => 'upcoming',
        ], $overrides);
    }

    // ── Index ────────────────────────────────────────────────────────────────

    public function test_index_lists_events(): void
    {
        Event::factory()->count(3)->create();

        $this->actingAs($this->director)
            ->get(route('admin.events.index'))
            ->assertOk()
            ->assertViewHas('events');
    }

    // ── Create / Store ───────────────────────────────────────────────────────

    public function test_create_form_is_accessible(): void
    {
        $this->actingAs($this->director)
            ->get(route('admin.events.create'))
            ->assertOk();
    }

    public function test_store_creates_event_and_redirects(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.events.store'), $this->validPayload())
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', [
            'title' => 'Annual Research Workshop',
            'type'  => 'workshop',
        ]);
    }

    public function test_store_fails_validation_without_required_fields(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.events.store'), [])
            ->assertSessionHasErrors(['title', 'description', 'type', 'event_date', 'venue', 'status']);
    }

    public function test_store_rejects_invalid_type(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.events.store'), $this->validPayload(['type' => 'party']))
            ->assertSessionHasErrors('type');
    }

    public function test_store_rejects_invalid_status(): void
    {
        $this->actingAs($this->director)
            ->post(route('admin.events.store'), $this->validPayload(['status' => 'unknown']))
            ->assertSessionHasErrors('status');
    }

    // ── Edit / Update ────────────────────────────────────────────────────────

    public function test_edit_form_is_accessible(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->director)
            ->get(route('admin.events.edit', $event))
            ->assertOk();
    }

    public function test_update_modifies_event(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->director)
            ->put(route('admin.events.update', $event), $this->validPayload(['title' => 'Updated Event Title']))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseHas('events', ['title' => 'Updated Event Title']);
    }

    // ── Destroy ───────────────────────────────────────────────────────────────

    public function test_destroy_deletes_event(): void
    {
        $event = Event::factory()->create();

        $this->actingAs($this->director)
            ->delete(route('admin.events.destroy', $event))
            ->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    // ── RBAC ─────────────────────────────────────────────────────────────────

    public function test_unauthenticated_user_cannot_access_events(): void
    {
        $this->get(route('admin.events.index'))
            ->assertRedirect(route('admin.login'));
    }
}