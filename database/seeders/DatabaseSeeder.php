<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // create roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $employeeRole = Role::firstOrCreate(['name' => 'Employee']);

        // create admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@test.com'],
            ['name' => 'Admin User', 'password' => bcrypt('password')]
        );
        $admin->assignRole($adminRole);

        // create employee
        $emp = User::firstOrCreate(
            ['email' => 'employee@test.com'],
            ['name' => 'Employee User', 'password' => bcrypt('password')]
        );
        $emp->assignRole($employeeRole);
    }
}
