<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ServiceSeeder::class,
            DoctorSeeder::class,
            DoctorAvailabilitySeeder::class,
            AppointmentSeeder::class,
            EnquirySeeder::class,
            FaqSeeder::class,
            ClinicSettingSeeder::class,
        ]);
    }
}