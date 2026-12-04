<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $rowNo = 1;
        $allPermissionIds = [];

        foreach (Permission::MODULES as $module) {
            foreach (Permission::ACTIONS as $action) {
                $name = $module.'.'.$action;
                $permission = Permission::query()->updateOrCreate(
                    ['name' => $name],
                    [
                        'row_no' => $rowNo++,
                        'module' => $module,
                        'action' => $action,
                        'description' => ucfirst(str_replace('-', ' ', $action)).' '.str_replace('_', ' ', $module),
                    ],
                );
                $allPermissionIds[$name] = $permission->id;
            }
        }

        $superAdminRole = Role::query()->updateOrCreate(
            ['slug' => 'super-admin'],
            [
                'row_no' => 1,
                'name' => 'Super Admin',
                'description' => 'Full unrestricted access across all CMS modules and API endpoints.',
                'is_system' => true,
            ],
        );
        $superAdminRole->permissions()->sync(array_values($allPermissionIds));

        $adminRole = Role::query()->updateOrCreate(
            ['slug' => 'admin'],
            [
                'row_no' => 2,
                'name' => 'Admin',
                'description' => 'Operational administrator across catalog, content, dealers, and inquiries.',
                'is_system' => false,
            ],
        );
        $adminPermIds = collect($allPermissionIds)
            ->reject(fn (string $id, string $name): bool => in_array($name, ['roles.destroy', 'roles.bulk-destroy'], true))
            ->values()
            ->all();
        $adminRole->permissions()->sync($adminPermIds);

        $editorRole = Role::query()->updateOrCreate(
            ['slug' => 'content-editor'],
            [
                'row_no' => 3,
                'name' => 'Content Editor',
                'description' => 'Manages daily news, agronomic articles, case studies, and media assets.',
                'is_system' => false,
            ],
        );
        $editorPerms = [];
        foreach (['posts', 'case_studies', 'categories', 'crops', 'media', 'pages', 'slides', 'sponsors', 'social_links'] as $mod) {
            foreach (['view', 'create', 'update', 'delete', 'restore'] as $act) {
                $key = $mod.'.'.$act;
                if (isset($allPermissionIds[$key])) {
                    $editorPerms[] = $allPermissionIds[$key];
                }
            }
        }
        foreach (['inquiries.view', 'inquiries.update'] as $key) {
            if (isset($allPermissionIds[$key])) {
                $editorPerms[] = $allPermissionIds[$key];
            }
        }
        $editorRole->permissions()->sync($editorPerms);

        $productManagerRole = Role::query()->updateOrCreate(
            ['slug' => 'product-manager'],
            [
                'row_no' => 4,
                'name' => 'Product Manager',
                'description' => 'Manages fertilizer catalog, categories, crops, and dealers.',
                'is_system' => false,
            ],
        );
        $pmPerms = [];
        foreach (['products', 'categories', 'crops', 'dealers', 'media'] as $mod) {
            foreach (['view', 'create', 'update', 'delete', 'restore', 'bulk-delete'] as $act) {
                $key = $mod.'.'.$act;
                if (isset($allPermissionIds[$key])) {
                    $pmPerms[] = $allPermissionIds[$key];
                }
            }
        }
        $productManagerRole->permissions()->sync($pmPerms);

        $superAdmin = User::query()->updateOrCreate(
            ['email' => 'admin@bongdinagro.com'],
            [
                'row_no' => 1,
                'name' => 'Sokha Meas (Super Admin)',
                'phone' => '+855 12 888 999',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );
        $superAdmin->roles()->sync([$superAdminRole->id]);

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@bongdinagro.com'],
            [
                'row_no' => 2,
                'name' => 'Dara Chan (Agronomy Editor)',
                'phone' => '+855 12 777 666',
                'password' => Hash::make('Password123!'),
                'email_verified_at' => now(),
                'is_active' => true,
            ],
        );
        $editor->roles()->sync([$editorRole->id]);
    }
}
