<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = new User([
            'name' => 'Admin User',
            'email' => 'admin@teamboard.test',
            'password' => 'password123',
            'department' => 'Administration',
            'position' => 'System Administrator',
            'phone' => '670000001',
        ]);
        $admin->role = 'admin';
        $admin->save();

        $staff = [
            ['Alice Ngu', 'alice@teamboard.test', 'Finance', 'Accountant', '670000002'],
            ['Brice Tabi', 'brice@teamboard.test', 'IT', 'Developer', '670000003'],
            ['Carine Foka', 'carine@teamboard.test', 'HR', 'HR Officer', '670000004'],
        ];

        foreach ($staff as [$name, $email, $dept, $pos, $phone]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => 'password123',
                'department' => $dept,
                'position' => $pos,
                'phone' => $phone,
            ]);
        }

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Welcome to TeamBoard',
            'body' => 'This is the new internal notice board. Check here for company news.',
        ]);

        Announcement::create([
            'user_id' => $admin->id,
            'title' => 'Staff meeting on Friday',
            'body' => 'All staff should be in the main hall by 10am.',
        ]);

        $this->call(BirthdayDemoSeeder::class);
    }
}
