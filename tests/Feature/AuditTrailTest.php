<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditTrailTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Administrator', 'email' => 'audit-admin@test.local',
            'role' => 'admin', 'password' => 'Password123!',
        ]);
    }

    private function assetPayload(string $name): array
    {
        return [
            'asset_code' => 'AUD-001', 'name' => $name,
            'type' => 'hardware', 'status' => 'in_use',
        ];
    }

    public function test_only_admin_can_view_audit_history(): void
    {
        $admin = $this->admin();
        $viewer = User::create(['name'=>'Viewer', 'email'=>'audit-viewer@test.local', 'role'=>'viewer', 'password'=>'Password123!']);
        $staff = User::create(['name'=>'Staff', 'email'=>'audit-staff@test.local', 'role'=>'staff', 'password'=>'Password123!']);

        $this->get('/audit-logs')->assertRedirect('/login');
        $this->actingAs($viewer)->get('/audit-logs')->assertForbidden();
        $this->actingAs($staff)->get('/audit-logs')->assertForbidden();
        $this->actingAs($admin)->get('/audit-logs')->assertOk()->assertSee('Log History');
    }

    public function test_asset_create_update_delete_produces_actor_and_diff(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/assets', $this->assetPayload('Router A'))->assertRedirect();
        $asset = Asset::where('asset_code', 'AUD-001')->firstOrFail();
        $created = AuditLog::where('event', 'created')->firstOrFail();
        $this->assertSame($admin->id, $created->user_id);
        $this->assertSame('Router A', $created->new_values['name']);

        $this->actingAs($admin)->put('/assets/'.$asset->id, $this->assetPayload('Router B'))->assertRedirect();
        $updated = AuditLog::where('event', 'updated')->firstOrFail();
        $this->assertSame(['name' => 'Router A'], $updated->old_values);
        $this->assertSame(['name' => 'Router B'], $updated->new_values);

        // Pengiriman form dengan nilai identik tidak memunculkan log perubahan palsu.
        $this->actingAs($admin)->put('/assets/'.$asset->id, $this->assetPayload('Router B'))->assertRedirect();
        $this->assertDatabaseCount('audit_logs', 2);

        $this->actingAs($admin)->delete('/assets/'.$asset->id)->assertRedirect();
        $this->assertDatabaseMissing('assets', ['id' => $asset->id]);
        $deleted = AuditLog::where('event', 'deleted')->firstOrFail();
        $this->assertSame('Router B', $deleted->old_values['name']);
        $this->actingAs($admin)->get('/audit-logs/'.$deleted->id)->assertOk()->assertSee('Router B');
    }

    public function test_user_password_never_enters_audit_log(): void
    {
        $admin = $this->admin();
        $staff = User::create(['name'=>'Staff A', 'email'=>'staff-a@test.local', 'role'=>'staff', 'password'=>'Before123!']);

        $this->actingAs($admin)->put('/users/'.$staff->id, [
            'name'=>'Staff B', 'email'=>'staff-a@test.local', 'role'=>'viewer',
            'password'=>'After123!', 'password_confirmation'=>'After123!',
        ])->assertRedirect();

        $log = AuditLog::where('subject_type', 'user')->where('event', 'updated')->firstOrFail();
        $this->assertSame('Staff A', $log->old_values['name']);
        $this->assertSame('Staff B', $log->new_values['name']);
        $this->assertSame('Diubah (nilai dirahasiakan)', $log->new_values['password_changed']);
        $this->assertStringNotContainsString('Before123!', $log->toJson());
        $this->assertStringNotContainsString('After123!', $log->toJson());
        $this->assertArrayNotHasKey('password', $log->new_values);
    }
}
