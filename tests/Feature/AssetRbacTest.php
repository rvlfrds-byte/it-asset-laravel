<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_must_log_in_to_view_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_viewer_cannot_access_asset_create_or_user_management(): void
    {
        $viewer = User::create(['name' => 'Viewer', 'email' => 'viewer@test.local', 'role' => 'viewer', 'password' => 'Password123!']);
        $this->actingAs($viewer)->get('/assets/create')->assertForbidden();
        $this->actingAs($viewer)->get('/users')->assertForbidden();
    }

    public function test_staff_can_create_asset(): void
    {
        $staff = User::create(['name' => 'Staff', 'email' => 'staff@test.local', 'role' => 'staff', 'password' => 'Password123!']);
        $this->actingAs($staff)->post('/assets', [
            'asset_code' => 'TEST-001',
            'name' => 'Laptop Test',
            'type' => 'hardware',
            'status' => 'in_use',
            'warranty_end' => now()->addDays(15)->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseHas('assets', ['asset_code' => 'TEST-001']);
    }

    public function test_dashboard_shows_expiring_warranty_and_subscription(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.local', 'role' => 'admin', 'password' => 'Password123!']);
        Asset::create([
            'asset_code' => 'TEST-002', 'name' => 'Firewall Test', 'type' => 'hardware', 'status' => 'in_use',
            'warranty_end' => now()->addDays(5)->toDateString(),
            'subscription_end' => now()->addDays(25)->toDateString(),
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)->get('/dashboard?days=30')
            ->assertOk()->assertSee('Firewall Test')->assertSee('Warranty')->assertSee('Subscription');
    }
}
