<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@admin.com';

        $user = User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name'       => 'admin',
                'email'      => $email,
                'password'   => Hash::make('12345678'),
                'roles_name' => json_encode(['owner']),
                'Status'     => 'Active',
            ]);
        } else {
            $user->update([
                'name'       => 'admin',
                'roles_name' => json_encode(['owner']),
                'Status'     => 'Active',
            ]);
        }

        // role
        $role = Role::firstOrCreate([
            'name' => 'owner',
            'guard_name' => 'web',
        ]);

        // permissions
        $role->syncPermissions(Permission::all());

        // assign role
        $user->syncRoles([$role]);
    }
}
