<?php

namespace Database\Seeders;

use App\Models\ClinicSetting;
use Illuminate\Database\Seeder;

class ClinicSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'clinic_name' => 'MediCare Clinic',
            'tagline' => 'Your Health, Our Priority',
            'phone' => '+91 98765 43210',
            'email' => 'contact@example.test',
            'address' => 'Kolkata, West Bengal, India',
            'opening_hours' => 'Monday - Saturday, 9:00 AM - 7:00 PM',
            'website' => 'http://127.0.0.1:8000',
            'currency' => 'INR',
            'currency_symbol' => '₹',
        ];

        foreach ($settings as $key => $value) {
            ClinicSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}