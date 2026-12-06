<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh untuk belajar secara lokal. Ganti password sebelum digunakan secara nyata.
        $password = env('DEMO_PASSWORD', 'Admin123!');
        $admin = User::firstOrCreate(
            ['email' => 'admin@asset.local'],
            ['name' => 'Administrator', 'role' => 'admin', 'password' => $password]
        );
        User::firstOrCreate(['email' => 'staff@asset.local'], [
            'name' => 'Staff IT', 'role' => 'staff', 'password' => $password,
        ]);
        User::firstOrCreate(['email' => 'viewer@asset.local'], [
            'name' => 'Auditor / Viewer', 'role' => 'viewer', 'password' => $password,
        ]);

        $today = Carbon::today();
        $rows = [
            ['AST-001', 'Dell PowerEdge R760', 'hardware', 'Server', 'Dell', 'R760', 'SN-R760-001', 'Data Center', 'Infrastructure', 'IT Infrastructure', 'in_use', 21, null],
            ['AST-002', 'FortiGate 80F Firewall', 'hardware', 'Network Security', 'Fortinet', '80F', 'FG80F-DEMO', 'Server Room', 'Network', 'Network Team', 'in_use', 7, 24],
            ['AST-003', 'Microsoft 365 Business Premium', 'software', 'Cloud License', 'Microsoft', 'M365 BP', 'LIC-M365-01', 'Cloud', 'IT', 'All Users', 'in_use', null, 14],
            ['AST-004', 'Veeam Backup & Replication', 'software', 'Backup', 'Veeam', 'VBR', 'LIC-VEEAM-01', 'Data Center', 'Infrastructure', 'Backup Team', 'in_use', null, -4],
            ['AST-005', 'Synology RackStation', 'hardware', 'NAS', 'Synology', 'RS Series', 'SYN-DEMO', 'Server Room', 'Infrastructure', 'Storage Team', 'in_use', -10, null],
            ['AST-006', 'Laptop Lenovo ThinkPad', 'hardware', 'Laptop', 'Lenovo', 'ThinkPad T14', 'LN-T14-001', 'Head Office', 'Finance', 'Finance Staff', 'in_use', 60, null],
            ['AST-007', 'Google Workspace Business', 'service', 'SaaS', 'Google', 'Workspace', 'LIC-GWS-01', 'Cloud', 'IT', 'All Users', 'in_use', null, 75],
            ['AST-008', 'APC Smart-UPS', 'hardware', 'UPS', 'APC', 'SMT Series', 'APC-001', 'Data Center', 'Infrastructure', 'IT Infrastructure', 'in_use', 110, null],
            ['AST-009', 'Antivirus Endpoint License', 'software', 'Security', 'Kaspersky', 'Endpoint', 'LIC-AV-01', 'Cloud', 'IT', 'IT Security', 'in_use', null, 29],
            ['AST-010', 'Cisco Catalyst Switch', 'hardware', 'Switch', 'Cisco', 'C1000', 'C1000-DEMO', 'Branch Office', 'Network', 'Network Team', 'in_repair', 2, null],
            ['AST-011', 'Laptop Dell Latitude', 'hardware', 'Laptop', 'Dell', 'Latitude', 'DL-LAT-01', 'Warehouse', 'IT', null, 'in_stock', 85, null],
            ['AST-012', 'SSL Certificate Web Server', 'service', 'Certificate', 'Sectigo', 'SSL', 'SSL-DEMO-01', 'Cloud', 'IT', 'Web Team', 'in_use', null, -30],
            ['AST-013', 'Server Lama - Nonaktif', 'hardware', 'Server', 'HP', 'ProLiant', 'OLD-01', 'Storage Room', 'IT', null, 'retired', -15, null],
        ];

        foreach ($rows as [$code, $name, $type, $category, $brand, $model, $serial, $location, $department, $assignee, $status, $warrantyDays, $subscriptionDays]) {
            Asset::firstOrCreate(['asset_code' => $code], [
                'name' => $name, 'type' => $type, 'category' => $category,
                'brand' => $brand, 'model' => $model, 'serial_number' => $serial,
                'location' => $location, 'department' => $department,
                'assigned_to' => $assignee, 'status' => $status,
                'purchase_date' => $today->copy()->subYear()->toDateString(),
                'warranty_start' => $warrantyDays !== null ? $today->copy()->subYear()->toDateString() : null,
                'warranty_end' => $warrantyDays !== null ? $today->copy()->addDays($warrantyDays)->toDateString() : null,
                'subscription_start' => $subscriptionDays !== null ? $today->copy()->subYear()->toDateString() : null,
                'subscription_end' => $subscriptionDays !== null ? $today->copy()->addDays($subscriptionDays)->toDateString() : null,
                'created_by' => $admin->id,
                'notes' => 'Data contoh untuk demonstrasi dan pengujian.',
            ]);
        }
    }
}
