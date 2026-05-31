<?php

namespace Tests\Feature;

use App\Models\ResearchProject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    // ── Unauthenticated ──────────────────────────────────────────────────────

    public function test_unauthenticated_user_redirected_from_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_unauthenticated_user_redirected_from_write_route(): void
    {
        $this->post(route('admin.projects.store'), [])
            ->assertRedirect(route('admin.login'));
    }

    // ── content_manager (read-only) ──────────────────────────────────────────

    public function test_content_manager_can_view_dashboard(): void
    {
        $this->actingAs(User::factory()->contentManager()->create())
            ->get(route('admin.dashboard'))
            ->assertOk();
    }

    public function test_content_manager_is_forbidden_from_project_create(): void
    {
        $this->actingAs(User::factory()->contentManager()->create())
            ->get(route('admin.projects.create'))
            ->assertForbidden();
    }

    public function test_content_manager_is_forbidden_from_project_store(): void
    {
        $this->actingAs(User::factory()->contentManager()->create())
            ->post(route('admin.projects.store'), [])
            ->assertForbidden();
    }

    public function test_content_manager_is_forbidden_from_users_index(): void
    {
        $this->actingAs(User::factory()->contentManager()->create())
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    // ── director ─────────────────────────────────────────────────────────────

    public function test_director_can_access_project_create(): void
    {
        $this->actingAs(User::factory()->director()->create())
            ->get(route('admin.projects.create'))
            ->assertOk();
    }

    public function test_director_is_forbidden_from_users_index(): void
    {
        $this->actingAs(User::factory()->director()->create())
            ->get(route('admin.users.index'))
            ->assertForbidden();
    }

    // ── super_admin ───────────────────────────────────────────────────────────

    public function test_super_admin_can_access_users_index(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('admin.users.index'))
            ->assertOk();
    }

    public function test_super_admin_can_access_project_create(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get(route('admin.projects.create'))
            ->assertOk();
    }
}