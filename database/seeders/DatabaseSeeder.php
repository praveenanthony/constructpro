<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Worker;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ Create user
        $user = User::create([
            'position' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('12345678'),
        ]);

        // ✅ Create employee linked to user
        Employee::create([
            'user_id' => $user->id,
            'emp_id' => 'EMP001',
            'f_name' => 'John',
            'l_name' => 'Doe',
            'dob' => '1990-01-01',
            'address' => '123 Main Street',
            'primary_contact' => '0712345678',
            'secondary_contact' => '0771234567',
            'nic' => '901234567V',
            'nic_address' => 'Colombo, Sri Lanka',
            'hire_date' => '2020-01-01',
        ]);

        $workers = [
            ['role' => 'Mason', 'rate' => 4000],
            ['role' => 'Helper', 'rate' => 3000],
            ['role' => 'Electrician', 'rate' => 3500],
            ['role' => 'Plumber', 'rate' => 3000],
            ['role' => 'Carpenter', 'rate' => 4500],
            ['role' => 'Painter', 'rate' => 3000],
        ];

        foreach ($workers as $worker) {
            Worker::create($worker);
        }
    }
}
