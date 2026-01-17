<?php

  

namespace Database\Seeders;

  

use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

use App\Models\User;

use Spatie\Permission\Models\Role;

use Spatie\Permission\Models\Permission;

  

class CreateAdminUserSeeder extends Seeder

{

    /**

     * Run the database seeds.

     */

    public function run(): void
    {
        // membuat admin
        $admin = User::create([
            'name' => 'Admin', 
             'email' => 'admin@gmail.com',
             'password' => bcrypt('123456')
         ]);
         // membuat peran admin
        //  $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        //  $adminPermissions = Permission::whereIn('name', [
        //      'role-list', 'role-create', 'role-edit', 'role-delete',
        //      'product-list', 'product-create', 'product-edit', 'product-delete',
        //      'cuti-list' // Admin hanya bisa melihat semua data cuti
        // ])->get();
        // $adminRole->syncPermissions($adminPermissions);
        // $admin->assignRole([$adminRole->id]);

        // //membuat user
         $user = User::create([
             'name' => 'User', 
             'email' => 'user@gmail.com',
             'password' => bcrypt('123456')
         ]);

        // // Membuat peran User & memberikan izin tertentu
        // $userRole = Role::firstOrCreate(['name' => 'User']);
        // $userPermissions = Permission::whereIn('name', [
        //     'cuti-create' // User hanya bisa mengajukan cuti
        // ])->get();
        // $userRole->syncPermissions($userPermissions);
        // $user->assignRole([$userRole->id]);
    }
}