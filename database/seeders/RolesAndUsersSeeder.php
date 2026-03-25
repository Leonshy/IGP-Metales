<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar cache de roles
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear roles
        $adminRole  = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $editorRole = Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web']);

        // Crear usuario administrador
        $admin = User::updateOrCreate(
            ['email' => 'admin@igp.com.py'],
            [
                'name'      => 'Administrador IGP',
                'password'  => Hash::make('IGP@dmin2025!'),
                'is_active' => true,
            ]
        );
        $admin->syncRoles([$adminRole]);

        // Crear usuario editor
        $editor = User::updateOrCreate(
            ['email' => 'editor@igp.com.py'],
            [
                'name'      => 'Editor IGP',
                'password'  => Hash::make('IGP@Editor2025!'),
                'is_active' => true,
            ]
        );
        $editor->syncRoles([$editorRole]);

        $this->command->info('Roles y usuarios creados.');
        $this->command->info('Admin: admin@igp.com.py / IGP@dmin2025!');
        $this->command->info('Editor: editor@igp.com.py / IGP@Editor2025!');
    }
}
