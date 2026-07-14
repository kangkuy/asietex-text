<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            '',
            'create',
            'read',
            'update',
            'delete',
            'approval',
            'export'
        ];

        $menu = [
            [
                'name' => 'dashboard',
                'permissions' => '2',
                'submenu' => []
            ],
            [
                'name' => 'product',
                'permissions' => '1,2,3,4',
                'submenu' => []
            ],
            [
                'name' => 'transaction',
                'permissions' => '1,2,3,4',
                'submenu' => []
            ],
            [
                'name' => 'settings',
                'permissions' => '2',
                'submenu' => [
                    [
                        'name' => 'roles',
                        'permissions' => '1,2,3,4'
                    ],
                    [
                        'name' => 'permissions',
                        'permissions' => '1,2,3,4'
                    ],
                    [
                        'name' => 'users',
                        'permissions' => '1,2,3,4'
                    ]
                ]
            ]
        ];

        $roles = [
            'Super Admin' => Role::findByName('Super Admin')
        ];

        /**
         * Permission tiap role
         *
         * 1 = create
         * 2 = read
         * 3 = update
         * 4 = delete
         * 5 = approval
         * 6 = export
         */
        $rolePermissions = [

            'Super Admin' => [
                '*' => [1, 2, 3, 4, 5, 6]
            ]

        ];

        foreach ($menu as $item) {

            foreach (explode(',', $item['permissions']) as $permissionId) {

                $permissionName = $permissions[$permissionId] . ' ' . $item['name'];

                $permission = Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]);

                foreach ($roles as $roleName => $role) {

                    if ($roleName === 'Super Admin') {
                        $role->givePermissionTo($permission);
                        continue;
                    }

                    if (!isset($rolePermissions[$roleName][$item['name']])) {
                        continue;
                    }

                    if (in_array((int)$permissionId, $rolePermissions[$roleName][$item['name']])) {
                        $role->givePermissionTo($permission);
                    }
                }
            }

            foreach ($item['submenu'] as $subMenu) {

                foreach (explode(',', $subMenu['permissions']) as $permissionId) {

                    $permissionName = $item['name'] . ' ' . $permissions[$permissionId] . ' ' . $subMenu['name'];

                    $permission = Permission::firstOrCreate([
                        'name' => $permissionName,
                        'guard_name' => 'web',
                    ]);

                    foreach ($roles as $roleName => $role) {

                        if ($roleName === 'Super Admin') {
                            $role->givePermissionTo($permission);
                        }
                    }
                }
            }
        }
    }
}
