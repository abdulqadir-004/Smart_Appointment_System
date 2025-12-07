<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Account Opening', 'description' => 'Open a new bank account', 'duration' => 30, 'is_active' => 1],
            ['name' => 'Loan Consultation', 'description' => 'Get advice for personal or business loans', 'duration' => 45, 'is_active' => 1],
            ['name' => 'ATM Card Issue', 'description' => 'Apply for a new ATM/Debit card', 'duration' => 20, 'is_active' => 1],
            ['name' => 'Cheque Book Request', 'description' => 'Request a new cheque book', 'duration' => 15, 'is_active' => 1],
            ['name' => 'Account Statement', 'description' => 'Get printed account statement', 'duration' => 10, 'is_active' => 1],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }
    }
}
