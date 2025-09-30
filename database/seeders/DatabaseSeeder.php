<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
        $admin = Role::create(['name' => 'admin']);
        $editor = Role::create(['name' => 'editor']);
        $viewer = Role::create(['name' => 'viewer']);

        $createPost = Permission::create(['name' => 'create post']);
        $editPost = Permission::create(['name' => 'edit post']);
        $deletePost = Permission::create(['name' => 'delete post']);
        $viewPost = Permission::create(['name' => 'view post']);

        $admin->givePermissionTo(Permission::all());

        $editor->givePermissionTo(['create post', 'edit post', 'view post']);

        $viewer->givePermissionTo(['view post']);

        return $this->call([
            CategorySeeder::class,
            UserSeeder::class,
            PostSeeder::class
        ]);
    }
}
