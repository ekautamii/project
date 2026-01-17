<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role_admin = Role::updateOrCreate(
            [
                'name' => 'Admin'
            ],
            ['name' => 'Admin']
        );

        $role_user = Role::updateOrCreate(
            [
                'name' => 'User'
            ],
            ['name' => 'User']
        );

        $permission = Permission::updateOrCreate(
            [
                'name' => 'data-cuti'
            ],
            ['name' => 'data-cuti']
        );

        $permission2 = Permission::updateOrCreate(
            [
                'name' => 'pengajuan-cuti'
            ],
            ['name' => 'pengajuan-cuti']
        );

        $role_admin->givePermissionTo($permission);
        $role_user->givePermissionTo($permission2);

        $user = User::find(1);
        $user2 = User::find(2);

        $user->assignRole(['Admin']);
        $user2->assignRole(['User']);

        // $permissions = [
        //     // izin untuk role
        //    'role-list',
        //    'role-create',
        //    'role-edit',
        //    'role-delete',

        //    //izin untuk product
        //    'product-list',
        //    'product-create',
        //    'product-edit',
        //    'product-delete',

        //    'cuti-list',
        //    'cuti-create'   // Mengajukan cuti
        // ];  

        // foreach ($permissions as $permission) {
        //      Permission::firstOrCreate(['name' => $permission]);
        // }
    }
}