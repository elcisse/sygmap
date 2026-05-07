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

        $permissionsByModule = [
            'administration' => ['view', 'create', 'edit', 'delete', 'assign'],
            'parametrage' => ['view', 'create', 'edit', 'delete', 'validate'],
            'planification' => ['view', 'create', 'edit', 'delete', 'validate'],
            'dao' => ['view', 'create', 'edit', 'publish', 'validate'],
            'soumissions' => ['view', 'register', 'open', 'validate'],
            'evaluations' => ['view', 'score', 'validate'],
            'attributions' => ['view', 'propose', 'validate', 'notify'],
            'contrats' => ['view', 'create', 'edit', 'sign', 'validate'],
            'execution' => ['view', 'create', 'edit', 'validate'],
            'paiements' => ['view', 'request', 'approve', 'validate'],
            'litiges' => ['view', 'create', 'edit', 'resolve'],
            'reporting' => ['view', 'export'],
        ];

        $allPermissions = collect($permissionsByModule)
            ->flatMap(function (array $actions, string $module) {
                return collect($actions)->map(fn (string $action) => "$module.$action");
            })
            ->unique()
            ->values();

        $allPermissions->each(function (string $permission): void {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        });

        $rolesMatrix = [
            'Administrateur' => $allPermissions->all(),
            'DAF' => [
                'planification.view', 'planification.validate',
                'dao.view',
                'soumissions.view',
                'evaluations.view',
                'attributions.view', 'attributions.validate',
                'contrats.view', 'contrats.validate',
                'execution.view',
                'paiements.view', 'paiements.approve', 'paiements.validate',
                'litiges.view',
                'reporting.view', 'reporting.export',
            ],
            'PRMP' => [
                'planification.view', 'planification.create', 'planification.edit', 'planification.validate',
                'dao.view', 'dao.create', 'dao.edit', 'dao.publish', 'dao.validate',
                'soumissions.view', 'soumissions.open', 'soumissions.validate',
                'evaluations.view',
                'attributions.view', 'attributions.propose', 'attributions.validate', 'attributions.notify',
                'contrats.view', 'contrats.create', 'contrats.edit', 'contrats.sign',
                'execution.view',
                'paiements.view',
                'litiges.view',
                'reporting.view', 'reporting.export',
            ],
            'Commission' => [
                'dao.view',
                'soumissions.view', 'soumissions.open',
                'evaluations.view', 'evaluations.score', 'evaluations.validate',
                'attributions.view', 'attributions.propose',
                'reporting.view',
            ],
            'Contrôleur' => [
                'planification.view',
                'dao.view',
                'soumissions.view',
                'evaluations.view',
                'attributions.view', 'attributions.validate',
                'contrats.view', 'contrats.validate',
                'execution.view',
                'paiements.view', 'paiements.validate',
                'litiges.view', 'litiges.resolve',
                'reporting.view', 'reporting.export',
            ],
            'Fournisseur' => [
                'dao.view',
                'soumissions.view', 'soumissions.register',
                'attributions.view',
                'contrats.view',
            ],
        ];

        foreach ($rolesMatrix as $roleName => $permissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($permissions);
        }
    }
}
