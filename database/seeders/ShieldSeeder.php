<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use BezhanSalleh\FilamentShield\Support\Utils;
use Spatie\Permission\PermissionRegistrar;

class ShieldSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $tenants = '[
            {"id":1,"name":"Global","slug":"global","created_at":"2026-03-01T03:51:51.000000Z","updated_at":"2026-03-01T03:51:51.000000Z"},
            {"id":2,"name":"Data Center","slug":"data-center","created_at":"2026-03-01T02:50:22.000000Z","updated_at":"2026-03-01T02:50:22.000000Z"},
            {"id":3,"name":"Persandian","slug":"persandian","created_at":"2026-03-01T07:08:33.000000Z","updated_at":"2026-03-01T07:08:33.000000Z"}
            ]';
        $users = '[
            {"id":1,"name":"SupAdmin","email":"superadmin@gmail.com","email_verified_at":null,"created_at":"2026-02-28T06:58:33.000000Z","updated_at":"2026-02-28T06:58:33.000000Z","password":"$2y$12$YyhVcmBZdXJsTRuc4XrQmeGKUb68GNdMKjhwk11Z3zKZcjiAgGCh.","tenant_roles":{"1":["super_admin"]}},
            {"id":2,"name":"Admin DC","email":"admindc@gmail.com","email_verified_at":null,"created_at":"2026-03-01T06:28:30.000000Z","updated_at":"2026-03-01T06:28:30.000000Z","password":"$2y$12$PoyXvWUFTVl7tzeuaIPZC.XX8\\/.0Ve0lA0yfUnN\\/kTQekaleA7iei","tenant_roles":{"2":["admin_divisi"]}},
            {"id":3,"name":"Admin Persandian","email":"adminsandi@gmail.com","email_verified_at":null,"created_at":"2026-03-02T01:04:39.000000Z","updated_at":"2026-03-02T01:04:39.000000Z","password":"$2y$12$.10n1SQGAqmX1Gkx7YbVz.5MmuH0WhhuQW2RWtXvQd.W5xpjAM2Ou","tenant_roles":{"3":["admin_divisi"]}},
            {"id":4,"name":"Pegawai DC","email":"pegawaidc@gmail.com","email_verified_at":null,"created_at":"2026-03-04T16:59:41.000000Z","updated_at":"2026-03-04T16:59:41.000000Z","password":"$2y$12$mg2aKRiFakBAhYYMKJE3guSUHXpfqGBDqdMBEqG11vVbEl1LwOz86","tenant_roles":{"2":["pegawai_divisi"]}},
            {"id":5,"name":"Pegawai Persandian","email":"pegawaisandi@gmail.com","email_verified_at":null,"created_at":"2026-03-05T02:44:53.000000Z","updated_at":"2026-03-05T02:44:53.000000Z","password":"$2y$12$BHQ1hmMFoEKcq4x0PoO1ruMk0mf\\/ieed4c5.HKMdEs\\/vq7d78a9my","tenant_roles":{"3":["pegawai_divisi"]}}]';
        $userTenantPivot = '[{"id":1,"user_id":1,"division_id":2},{"id":2,"user_id":1,"division_id":1},{"id":3,"user_id":2,"division_id":2},{"id":4,"user_id":1,"division_id":3},{"id":5,"user_id":3,"division_id":3},{"id":6,"user_id":4,"division_id":2},{"id":7,"user_id":5,"division_id":3}]';
        $rolesWithPermissions = '[{"name":"super_admin","guard_name":"web","permissions":["ViewAny:Role","View:Role","Create:Role","Update:Role","Delete:Role","Restore:Role","ForceDelete:Role","ForceDeleteAny:Role","RestoreAny:Role","Replicate:Role","Reorder:Role","ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","Restore:Category","ForceDelete:Category","ForceDeleteAny:Category","RestoreAny:Category","Replicate:Category","Reorder:Category","ViewAny:Cause","View:Cause","Create:Cause","Update:Cause","Delete:Cause","Restore:Cause","ForceDelete:Cause","ForceDeleteAny:Cause","RestoreAny:Cause","Replicate:Cause","Reorder:Cause","ViewAny:Inventory","View:Inventory","Create:Inventory","Update:Inventory","Delete:Inventory","Restore:Inventory","ForceDelete:Inventory","ForceDeleteAny:Inventory","RestoreAny:Inventory","Replicate:Inventory","Reorder:Inventory","ViewAny:ProductIn","View:ProductIn","Create:ProductIn","Update:ProductIn","Delete:ProductIn","Restore:ProductIn","ForceDelete:ProductIn","ForceDeleteAny:ProductIn","RestoreAny:ProductIn","Replicate:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Create:ProductItem","Update:ProductItem","Delete:ProductItem","Restore:ProductItem","ForceDelete:ProductItem","ForceDeleteAny:ProductItem","RestoreAny:ProductItem","Replicate:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Create:ProductOut","Update:ProductOut","Delete:ProductOut","Restore:ProductOut","ForceDelete:ProductOut","ForceDeleteAny:ProductOut","RestoreAny:ProductOut","Replicate:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","Create:Source","Update:Source","Delete:Source","Restore:Source","ForceDelete:Source","ForceDeleteAny:Source","RestoreAny:Source","Replicate:Source","Reorder:Source","ViewAny:Unit","View:Unit","Create:Unit","Update:Unit","Delete:Unit","Restore:Unit","ForceDelete:Unit","ForceDeleteAny:Unit","RestoreAny:Unit","Replicate:Unit","Reorder:Unit","ViewAny:User","View:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User","View:Dashboard","View:MyProfilePage","View:ProductStat","ViewAny:ProcurementRequest","View:ProcurementRequest","Create:ProcurementRequest","Reorder:ProcurementRequest","View:LatestRequests","View:ProductInOutChart","Update:ProcurementRequest","Delete:ProcurementRequest","Restore:ProcurementRequest","ForceDelete:ProcurementRequest","ForceDeleteAny:ProcurementRequest","RestoreAny:ProcurementRequest","Replicate:ProcurementRequest"],"division_id":null},{"name":"admin_divisi","guard_name":"web","permissions":["ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","Restore:Category","ForceDelete:Category","ForceDeleteAny:Category","RestoreAny:Category","Replicate:Category","Reorder:Category","ViewAny:Cause","View:Cause","Create:Cause","Update:Cause","Delete:Cause","Restore:Cause","ForceDelete:Cause","ForceDeleteAny:Cause","RestoreAny:Cause","Replicate:Cause","Reorder:Cause","ViewAny:Inventory","View:Inventory","Create:Inventory","Update:Inventory","Delete:Inventory","Restore:Inventory","ForceDelete:Inventory","ForceDeleteAny:Inventory","RestoreAny:Inventory","Replicate:Inventory","Reorder:Inventory","ViewAny:ProductIn","View:ProductIn","Create:ProductIn","Update:ProductIn","Delete:ProductIn","Restore:ProductIn","ForceDelete:ProductIn","ForceDeleteAny:ProductIn","RestoreAny:ProductIn","Replicate:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Create:ProductItem","Update:ProductItem","Delete:ProductItem","Restore:ProductItem","ForceDelete:ProductItem","ForceDeleteAny:ProductItem","RestoreAny:ProductItem","Replicate:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Create:ProductOut","Update:ProductOut","Delete:ProductOut","Restore:ProductOut","ForceDelete:ProductOut","ForceDeleteAny:ProductOut","RestoreAny:ProductOut","Replicate:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","Create:Source","Update:Source","Delete:Source","Restore:Source","ForceDelete:Source","ForceDeleteAny:Source","RestoreAny:Source","Replicate:Source","Reorder:Source","ViewAny:Unit","View:Unit","Create:Unit","Update:Unit","Delete:Unit","Restore:Unit","ForceDelete:Unit","ForceDeleteAny:Unit","RestoreAny:Unit","Replicate:Unit","Reorder:Unit","ViewAny:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User","View:Dashboard","View:MyProfilePage","View:ProductStat","ViewAny:ProcurementRequest","View:ProcurementRequest","Create:ProcurementRequest","Reorder:ProcurementRequest","View:LatestRequests","View:ProductInOutChart","Update:ProcurementRequest","Delete:ProcurementRequest","Restore:ProcurementRequest","ForceDelete:ProcurementRequest","ForceDeleteAny:ProcurementRequest","RestoreAny:ProcurementRequest","Replicate:ProcurementRequest"],"division_id":null},{"name":"pegawai_divisi","guard_name":"web","permissions":["ViewAny:Category","View:Category","ViewAny:Cause","View:Cause","ViewAny:Inventory","View:Inventory","ViewAny:ProductIn","View:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","ViewAny:Unit","View:Unit","View:Dashboard","View:MyProfilePage","View:ProductStat","ViewAny:ProcurementRequest","View:ProcurementRequest","Create:ProcurementRequest","Reorder:ProcurementRequest","View:LatestRequests","View:ProductInOutChart"],"division_id":null},{"name":"super_admin","guard_name":"web","permissions":["ViewAny:Role","View:Role","Create:Role","Update:Role","Delete:Role","Restore:Role","ForceDelete:Role","ForceDeleteAny:Role","RestoreAny:Role","Replicate:Role","Reorder:Role","ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","Restore:Category","ForceDelete:Category","ForceDeleteAny:Category","RestoreAny:Category","Replicate:Category","Reorder:Category","ViewAny:Cause","View:Cause","Create:Cause","Update:Cause","Delete:Cause","Restore:Cause","ForceDelete:Cause","ForceDeleteAny:Cause","RestoreAny:Cause","Replicate:Cause","Reorder:Cause","ViewAny:Inventory","View:Inventory","Create:Inventory","Update:Inventory","Delete:Inventory","Restore:Inventory","ForceDelete:Inventory","ForceDeleteAny:Inventory","RestoreAny:Inventory","Replicate:Inventory","Reorder:Inventory","ViewAny:ProductIn","View:ProductIn","Create:ProductIn","Update:ProductIn","Delete:ProductIn","Restore:ProductIn","ForceDelete:ProductIn","ForceDeleteAny:ProductIn","RestoreAny:ProductIn","Replicate:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Create:ProductItem","Update:ProductItem","Delete:ProductItem","Restore:ProductItem","ForceDelete:ProductItem","ForceDeleteAny:ProductItem","RestoreAny:ProductItem","Replicate:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Create:ProductOut","Update:ProductOut","Delete:ProductOut","Restore:ProductOut","ForceDelete:ProductOut","ForceDeleteAny:ProductOut","RestoreAny:ProductOut","Replicate:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","Create:Source","Update:Source","Delete:Source","Restore:Source","ForceDelete:Source","ForceDeleteAny:Source","RestoreAny:Source","Replicate:Source","Reorder:Source","ViewAny:Unit","View:Unit","Create:Unit","Update:Unit","Delete:Unit","Restore:Unit","ForceDelete:Unit","ForceDeleteAny:Unit","RestoreAny:Unit","Replicate:Unit","Reorder:Unit","ViewAny:User","View:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User","View:Dashboard","View:MyProfilePage","View:ProductStat","ViewAny:ProcurementRequest","View:ProcurementRequest","Create:ProcurementRequest","Reorder:ProcurementRequest","View:LatestRequests","View:ProductInOutChart","Update:ProcurementRequest","Delete:ProcurementRequest","Restore:ProcurementRequest","ForceDelete:ProcurementRequest","ForceDeleteAny:ProcurementRequest","RestoreAny:ProcurementRequest","Replicate:ProcurementRequest"],"division_id":1},{"name":"super_admin","guard_name":"web","permissions":["ViewAny:Role","View:Role","Create:Role","Update:Role","Delete:Role","Restore:Role","ForceDelete:Role","ForceDeleteAny:Role","RestoreAny:Role","Replicate:Role","Reorder:Role","ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","Restore:Category","ForceDelete:Category","ForceDeleteAny:Category","RestoreAny:Category","Replicate:Category","Reorder:Category","ViewAny:Cause","View:Cause","Create:Cause","Update:Cause","Delete:Cause","Restore:Cause","ForceDelete:Cause","ForceDeleteAny:Cause","RestoreAny:Cause","Replicate:Cause","Reorder:Cause","ViewAny:Inventory","View:Inventory","Create:Inventory","Update:Inventory","Delete:Inventory","Restore:Inventory","ForceDelete:Inventory","ForceDeleteAny:Inventory","RestoreAny:Inventory","Replicate:Inventory","Reorder:Inventory","ViewAny:ProductIn","View:ProductIn","Create:ProductIn","Update:ProductIn","Delete:ProductIn","Restore:ProductIn","ForceDelete:ProductIn","ForceDeleteAny:ProductIn","RestoreAny:ProductIn","Replicate:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Create:ProductItem","Update:ProductItem","Delete:ProductItem","Restore:ProductItem","ForceDelete:ProductItem","ForceDeleteAny:ProductItem","RestoreAny:ProductItem","Replicate:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Create:ProductOut","Update:ProductOut","Delete:ProductOut","Restore:ProductOut","ForceDelete:ProductOut","ForceDeleteAny:ProductOut","RestoreAny:ProductOut","Replicate:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","Create:Source","Update:Source","Delete:Source","Restore:Source","ForceDelete:Source","ForceDeleteAny:Source","RestoreAny:Source","Replicate:Source","Reorder:Source","ViewAny:Unit","View:Unit","Create:Unit","Update:Unit","Delete:Unit","Restore:Unit","ForceDelete:Unit","ForceDeleteAny:Unit","RestoreAny:Unit","Replicate:Unit","Reorder:Unit","ViewAny:User","View:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User","View:Dashboard","View:MyProfilePage","View:ProductStat","ViewAny:ProcurementRequest","View:ProcurementRequest","Create:ProcurementRequest","Reorder:ProcurementRequest","View:LatestRequests","View:ProductInOutChart","Update:ProcurementRequest","Delete:ProcurementRequest","Restore:ProcurementRequest","ForceDelete:ProcurementRequest","ForceDeleteAny:ProcurementRequest","RestoreAny:ProcurementRequest","Replicate:ProcurementRequest"],"division_id":2},{"name":"super_admin","guard_name":"web","permissions":["ViewAny:Role","View:Role","Create:Role","Update:Role","Delete:Role","Restore:Role","ForceDelete:Role","ForceDeleteAny:Role","RestoreAny:Role","Replicate:Role","Reorder:Role","ViewAny:Category","View:Category","Create:Category","Update:Category","Delete:Category","Restore:Category","ForceDelete:Category","ForceDeleteAny:Category","RestoreAny:Category","Replicate:Category","Reorder:Category","ViewAny:Cause","View:Cause","Create:Cause","Update:Cause","Delete:Cause","Restore:Cause","ForceDelete:Cause","ForceDeleteAny:Cause","RestoreAny:Cause","Replicate:Cause","Reorder:Cause","ViewAny:Inventory","View:Inventory","Create:Inventory","Update:Inventory","Delete:Inventory","Restore:Inventory","ForceDelete:Inventory","ForceDeleteAny:Inventory","RestoreAny:Inventory","Replicate:Inventory","Reorder:Inventory","ViewAny:ProductIn","View:ProductIn","Create:ProductIn","Update:ProductIn","Delete:ProductIn","Restore:ProductIn","ForceDelete:ProductIn","ForceDeleteAny:ProductIn","RestoreAny:ProductIn","Replicate:ProductIn","Reorder:ProductIn","ViewAny:ProductItem","View:ProductItem","Create:ProductItem","Update:ProductItem","Delete:ProductItem","Restore:ProductItem","ForceDelete:ProductItem","ForceDeleteAny:ProductItem","RestoreAny:ProductItem","Replicate:ProductItem","Reorder:ProductItem","ViewAny:ProductOut","View:ProductOut","Create:ProductOut","Update:ProductOut","Delete:ProductOut","Restore:ProductOut","ForceDelete:ProductOut","ForceDeleteAny:ProductOut","RestoreAny:ProductOut","Replicate:ProductOut","Reorder:ProductOut","ViewAny:Source","View:Source","Create:Source","Update:Source","Delete:Source","Restore:Source","ForceDelete:Source","ForceDeleteAny:Source","RestoreAny:Source","Replicate:Source","Reorder:Source","ViewAny:Unit","View:Unit","Create:Unit","Update:Unit","Delete:Unit","Restore:Unit","ForceDelete:Unit","ForceDeleteAny:Unit","RestoreAny:Unit","Replicate:Unit","Reorder:Unit","ViewAny:User","View:User","Create:User","Update:User","Delete:User","Restore:User","ForceDelete:User","ForceDeleteAny:User","RestoreAny:User","Replicate:User","Reorder:User","View:Dashboard","View:MyProfilePage","View:ProductStat","ViewAny:ProcurementRequest","View:ProcurementRequest","Create:ProcurementRequest","Reorder:ProcurementRequest","View:LatestRequests","View:ProductInOutChart","Update:ProcurementRequest","Delete:ProcurementRequest","Restore:ProcurementRequest","ForceDelete:ProcurementRequest","ForceDeleteAny:ProcurementRequest","RestoreAny:ProcurementRequest","Replicate:ProcurementRequest"],"division_id":3}]';
        $directPermissions = '[]';

        // 1. Seed tenants first (if present)
        if (! blank($tenants) && $tenants !== '[]') {
            static::seedTenants($tenants);
        }

        // 2. Seed roles with permissions
        static::makeRolesWithPermissions($rolesWithPermissions);

        // 3. Seed direct permissions
        static::makeDirectPermissions($directPermissions);

        // 4. Seed users with their roles/permissions (if present)
        if (! blank($users) && $users !== '[]') {
            static::seedUsers($users);
        }

        // 5. Seed user-tenant pivot (if present)
        if (! blank($userTenantPivot) && $userTenantPivot !== '[]') {
            static::seedUserTenantPivot($userTenantPivot);
        }

        $this->command->info('Shield Seeding Completed.');
    }

    protected static function seedTenants(string $tenants): void
    {
        if (blank($tenantData = json_decode($tenants, true))) {
            return;
        }

        $tenantModel = 'App\Models\Division';
        if (blank($tenantModel)) {
            return;
        }

        foreach ($tenantData as $tenant) {
            $tenantModel::firstOrCreate(
                ['id' => $tenant['id']],
                $tenant
            );
        }
    }

    protected static function seedUsers(string $users): void
    {
        if (blank($userData = json_decode($users, true))) {
            return;
        }

        $userModel = 'App\Models\User';
        $tenancyEnabled = true;

        foreach ($userData as $data) {
            // Extract role/permission data before creating user
            $roles = $data['roles'] ?? [];
            $permissions = $data['permissions'] ?? [];
            $tenantRoles = $data['tenant_roles'] ?? [];
            $tenantPermissions = $data['tenant_permissions'] ?? [];
            unset($data['roles'], $data['permissions'], $data['tenant_roles'], $data['tenant_permissions']);

            $user = $userModel::firstOrCreate(
                ['email' => $data['email']],
                $data
            );

            // Handle tenancy mode - sync roles/permissions per tenant
            if ($tenancyEnabled && (! empty($tenantRoles) || ! empty($tenantPermissions))) {
                foreach ($tenantRoles as $tenantId => $roleNames) {
                    $contextId = $tenantId === '_global' ? null : $tenantId;
                    setPermissionsTeamId($contextId);
                    $user->syncRoles($roleNames);
                }

                foreach ($tenantPermissions as $tenantId => $permissionNames) {
                    $contextId = $tenantId === '_global' ? null : $tenantId;
                    setPermissionsTeamId($contextId);
                    $user->syncPermissions($permissionNames);
                }
            } else {
                // Non-tenancy mode
                if (! empty($roles)) {
                    $user->syncRoles($roles);
                }

                if (! empty($permissions)) {
                    $user->syncPermissions($permissions);
                }
            }
        }
    }

    protected static function seedUserTenantPivot(string $pivot): void
    {
        if (blank($pivotData = json_decode($pivot, true))) {
            return;
        }

        $pivotTable = 'division_user';
        if (blank($pivotTable)) {
            return;
        }

        foreach ($pivotData as $row) {
            $uniqueKeys = [];

            if (isset($row['user_id'])) {
                $uniqueKeys['user_id'] = $row['user_id'];
            }

            $tenantForeignKey = 'division_id';
            if (! blank($tenantForeignKey) && isset($row[$tenantForeignKey])) {
                $uniqueKeys[$tenantForeignKey] = $row[$tenantForeignKey];
            }

            if (! empty($uniqueKeys)) {
                DB::table($pivotTable)->updateOrInsert($uniqueKeys, $row);
            }
        }
    }

    protected static function makeRolesWithPermissions(string $rolesWithPermissions): void
    {
        if (blank($rolePlusPermissions = json_decode($rolesWithPermissions, true))) {
            return;
        }

        /** @var \Illuminate\Database\Eloquent\Model $roleModel */
        $roleModel = Utils::getRoleModel();
        /** @var \Illuminate\Database\Eloquent\Model $permissionModel */
        $permissionModel = Utils::getPermissionModel();

        $tenancyEnabled = true;
        $teamForeignKey = 'division_id';

        foreach ($rolePlusPermissions as $rolePlusPermission) {
            $tenantId = $rolePlusPermission[$teamForeignKey] ?? null;

            // Set tenant context for role creation and permission sync
            if ($tenancyEnabled) {
                setPermissionsTeamId($tenantId);
            }

            $roleData = [
                'name' => $rolePlusPermission['name'],
                'guard_name' => $rolePlusPermission['guard_name'],
            ];

            // Include tenant ID in role data (can be null for global roles)
            if ($tenancyEnabled && ! blank($teamForeignKey)) {
                $roleData[$teamForeignKey] = $tenantId;
            }

            $role = $roleModel::firstOrCreate($roleData);

            if (! blank($rolePlusPermission['permissions'])) {
                $permissionModels = collect($rolePlusPermission['permissions'])
                    ->map(fn ($permission) => $permissionModel::firstOrCreate([
                        'name' => $permission,
                        'guard_name' => $rolePlusPermission['guard_name'],
                    ]))
                    ->all();

                $role->syncPermissions($permissionModels);
            }
        }
    }

    public static function makeDirectPermissions(string $directPermissions): void
    {
        if (blank($permissions = json_decode($directPermissions, true))) {
            return;
        }

        /** @var \Illuminate\Database\Eloquent\Model $permissionModel */
        $permissionModel = Utils::getPermissionModel();

        foreach ($permissions as $permission) {
            if ($permissionModel::whereName($permission['name'])->doesntExist()) {
                $permissionModel::create([
                    'name' => $permission['name'],
                    'guard_name' => $permission['guard_name'],
                ]);
            }
        }
    }
}
