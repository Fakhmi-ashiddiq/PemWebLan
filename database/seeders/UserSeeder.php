<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'position' => 'System Administrator',
            'bio' => 'System administrator with full access to all features.'
        ]);
        $admin->assignRole('admin');

        // Create Project Manager
        $manager = User::create([
            'name' => 'Project Manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'position' => 'Project Manager',
            'bio' => 'Experienced project manager leading development teams.'
        ]);
        $manager->assignRole('project_manager');

        // Create 3 Team Members
        $teamMember1 = User::create([
            'name' => 'Alice Developer',
            'email' => 'alice@example.com',
            'password' => Hash::make('password'),
            'position' => 'Frontend Developer',
            'bio' => 'Frontend developer specializing in Vue.js and TypeScript.'
        ]);
        $teamMember1->assignRole('team_member');

        $teamMember2 = User::create([
            'name' => 'Bob Developer',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
            'position' => 'Backend Developer',
            'bio' => 'Backend developer with expertise in Laravel and API development.'
        ]);
        $teamMember2->assignRole('team_member');

        $teamMember3 = User::create([
            'name' => 'Charlie Developer',
            'email' => 'charlie@example.com',
            'password' => Hash::make('password'),
            'position' => 'Full Stack Developer',
            'bio' => 'Full stack developer with experience in both frontend and backend development.'
        ]);
        $teamMember3->assignRole('team_member');
    }
}
