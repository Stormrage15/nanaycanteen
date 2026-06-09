<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomersTableSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Juan Dela Cruz',
                'type' => 'individual',
                'contact_number' => '09123456789',
                'email' => 'juan@example.com',
                'credit_limit' => 5000,
                'payday_schedule' => 'twice_monthly',
                'custom_payday' => null,
                'address' => '123 Main St.',
            ],
            [
                'name' => 'Faculty Room',
                'type' => 'office',
                'contact_number' => '09234567890',
                'email' => 'faculty@school.com',
                'credit_limit' => 10000,
                'payday_schedule' => 'weekly',
                'custom_payday' => null,
                'address' => 'Faculty Building',
            ],
            [
                'name' => 'Admin Office',
                'type' => 'office',
                'contact_number' => '09345678901',
                'email' => 'admin@school.com',
                'credit_limit' => 15000,
                'payday_schedule' => 'twice_monthly',
                'custom_payday' => null,
                'address' => 'Admin Building',
            ],
            [
                'name' => 'Maria Santos',
                'type' => 'individual',
                'contact_number' => '09456789012',
                'email' => 'maria@example.com',
                'credit_limit' => 3000,
                'payday_schedule' => 'custom',
                'custom_payday' => '30',
                'address' => '456 Oak St.',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}