<?php

namespace Tests\Feature;

use App\Models\NewsletterSubscriber;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterTest extends TestCase
{
    use RefreshDatabase;

    // ── Admin index (any authenticated user) ─────────────────────────────────

    public function test_index_requires_authentication(): void
    {
        $this->get(route('admin.newsletter.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_index_lists_subscribers(): void
    {
        NewsletterSubscriber::factory()->count(3)->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.newsletter.index'))
            ->assertOk()
            ->assertViewHas('subscribers');
    }

    // ── Toggle status ────────────────────────────────────────────────────────

    public function test_toggle_flips_active_to_unsubscribed(): void
    {
        $sub = NewsletterSubscriber::factory()->create(['status' => 'active']);
        $director = User::factory()->director()->create();

        $this->actingAs($director)
            ->patch(route('admin.newsletter.toggle', $sub))
            ->assertRedirect(route('admin.newsletter.index'));

        $this->assertDatabaseHas('newsletter_subscribers', [
            'id'     => $sub->id,
            'status' => 'unsubscribed',
        ]);
    }

    public function test_toggle_flips_unsubscribed_to_active(): void
    {
        $sub = NewsletterSubscriber::factory()->unsubscribed()->create();
        $director = User::factory()->director()->create();

        $this->actingAs($director)
            ->patch(route('admin.newsletter.toggle', $sub))
            ->assertRedirect(route('admin.newsletter.index'));

        $this->assertDatabaseHas('newsletter_subscribers', [
            'id'     => $sub->id,
            'status' => 'active',
        ]);
    }

    // ── Delete ───────────────────────────────────────────────────────────────

    public function test_destroy_removes_subscriber(): void
    {
        $sub = NewsletterSubscriber::factory()->create();
        $director = User::factory()->director()->create();

        $this->actingAs($director)
            ->delete(route('admin.newsletter.destroy', $sub))
            ->assertRedirect(route('admin.newsletter.index'));

        $this->assertDatabaseMissing('newsletter_subscribers', ['id' => $sub->id]);
    }

    // ── Export ───────────────────────────────────────────────────────────────

    public function test_export_returns_csv_with_active_subscribers(): void
    {
        NewsletterSubscriber::factory()->count(2)->create(['status' => 'active']);
        NewsletterSubscriber::factory()->unsubscribed()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('admin.newsletter.export'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        // CSV should have header + 2 active rows (not the unsubscribed one)
        $lines = array_filter(explode("\n", trim($response->getContent())));
        $this->assertCount(3, $lines); // header + 2 active
    }

    // ── Content manager role cannot write ────────────────────────────────────

    public function test_content_manager_cannot_delete_subscriber(): void
    {
        $sub = NewsletterSubscriber::factory()->create();
        $cm  = User::factory()->contentManager()->create();

        $this->actingAs($cm)
            ->delete(route('admin.newsletter.destroy', $sub))
            ->assertForbidden();
    }
}