<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        




        //seeeding role names


        $adminRole = Role::create(['name' => 'admin']);
        $editorRole = Role::create(['name' => 'editor']);
        $userRole = Role::create(['name' => 'user']);




        //seeding users


        $Admin = new User();
        $Admin->name = 'Admin';
        $Admin->email = 'admin@gmail.com';
        $Admin->password = 'admin123';
        $Admin->type = 'admin';
        $Admin->save();

        $editor = new User();
        $editor->name = 'Editor';
        $editor->email = 'editor@gmail.com';
        $editor->password = 'editor123';
        $editor->type = 'editor';
        $editor->save();

        $user = new User();
        $user->name = 'User';
        $user->email = 'user@gmail.com';
        $user->password = 'editor123';
        $user->type = 'user';
        $user->save();

        //seeding permissions

        $permission = ['View Post', 'Edit Post', 'Delete Post', 'Manage User', 'Creat Post'];

        foreach ($permission as $perm) {
            Permission::create(['name' => $perm]);
        }

        //attaching permissions

        $Admin->permissions()->attach(Permission::pluck('id'));

        $editor->permissions()->attach(
            Permission::whereIn('name', ['Create Post', 'Edit Post','View Post'])->pluck('id')
        );

        $user->permissions()->attach(
            Permission::where('name', 'View Post')->pluck('id')
        );


        //attaching roles with all users

        $admin = User::where('type', 'admin')->first();

        $admin->roles()->attach($adminRole->id);


        $editor = User::where('type', 'editor')->first();
        $editor->roles()->attach($editorRole->id);

        $user = User::where('type', 'user')->first();
        $user->roles()->attach($userRole->id);






        // attach permissions with  Roles
        $adminRole->permissions()->attach(Permission::pluck('id'));

        $editorRole->permissions()->attach(
            Permission::whereIn('name', ['Create Post', 'Edit Post'])->pluck('id')
        );

        $userRole->permissions()->attach(
            Permission::where('name', 'View Post')->pluck('id')
        );

    }
}
