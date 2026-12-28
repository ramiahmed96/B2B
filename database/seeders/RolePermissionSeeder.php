<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'countries.manage' => 'Open, close and default trading countries.',
            'categories.manage' => 'Create, edit and retire categories.',
            'users.manage' => 'Manage accounts and roles.',
            'vendors.verify' => 'Approve or reject business profiles.',
            'products.moderate' => 'Approve, reject and feature listings.',
            'rfqs.manage' => 'Oversee requests for quotation.',
            'orders.manage' => 'Oversee orders and shipping milestones.',
            'disputes.manage' => 'Resolve buyer and supplier disputes.',
            'settings.manage' => 'Edit marketplace settings.',
            'audit.view' => 'Read the audit trail.',
        ];

        foreach ($permissions as $name => $description) {
            Permission::findOrCreate($name, 'web');
        }

        $matrix = [
            'super-admin' => array_keys($permissions),
            'admin' => [
                'countries.manage', 'categories.manage', 'users.manage', 'vendors.verify',
                'products.moderate', 'rfqs.manage', 'orders.manage', 'disputes.manage',
                'settings.manage', 'audit.view',
            ],
            'moderator' => ['vendors.verify', 'products.moderate', 'disputes.manage'],
            'vendor' => [],
            'buyer' => [],
        ];

        foreach (config('b2b.roles') as $role => $description) {
            $model = Role::findOrCreate($role, 'web');
            $model->syncPermissions($matrix[$role] ?? []);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
