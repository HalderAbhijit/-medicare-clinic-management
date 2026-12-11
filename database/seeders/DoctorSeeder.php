<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            [
                'name' => 'Dr. Arindam Sen',
                'slug' => 'dr-arindam-sen',
                'specialization' => 'Physiotherapy',
                'qualification' => 'BPT, MPT (Orthopaedics)',
                'experience_years' => 12,
                'bio' => 'Specialist in musculoskeletal rehabilitation, sports injuries and pain management.',
                'email' => 'arindam@example.test',
                'phone' => '9000000001',
            ],
            [
                'name' => 'Dr. Priya Sharma',
                'slug' => 'dr-priya-sharma',
                'specialization' => 'Dentistry',
                'qualification' => 'BDS, MDS',
                'experience_years' => 9,
                'bio' => 'Experienced dentist specializing in preventive and restorative dental care.',
                'email' => 'priya@example.test',
                'phone' => '9000000002',
            ],
            [
                'name' => 'Dr. Souvik Chatterjee',
                'slug' => 'dr-souvik-chatterjee',
                'specialization' => 'General Medicine',
                'qualification' => 'MBBS, MD',
                'experience_years' => 15,
                'bio' => 'Focused on general health consultations and preventive healthcare.',
                'email' => 'souvik@example.test',
                'phone' => '9000000003',
            ],
            [
                'name' => 'Dr. Ananya Roy',
                'slug' => 'dr-ananya-roy',
                'specialization' => 'Dermatology',
                'qualification' => 'MBBS, MD (Dermatology)',
                'experience_years' => 8,
                'bio' => 'Specialist in clinical dermatology and skin health.',
                'email' => 'ananya@example.test',
                'phone' => '9000000004',
            ],
            [
                'name' => 'Dr. Rahul Das',
                'slug' => 'dr-rahul-das',
                'specialization' => 'Sports Rehabilitation',
                'qualification' => 'BPT, MPT (Sports)',
                'experience_years' => 7,
                'bio' => 'Works with athletes and patients recovering from sports-related injuries.',
                'email' => 'rahul@example.test',
                'phone' => '9000000005',
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::updateOrCreate(
                ['slug' => $doctor['slug']],
                array_merge($doctor, ['is_active' => true])
            );
        }


        $assignments = [
            'dr-arindam-sen' => [
                'physiotherapy',
                'pain-management',
            ],
            'dr-priya-sharma' => [
                'dental-consultation',
            ],
            'dr-souvik-chatterjee' => [
                'general-consultation',
            ],
            'dr-ananya-roy' => [
                'skin-consultation',
            ],
            'dr-rahul-das' => [
                'sports-injury-treatment',
                'physiotherapy',
            ],
        ];

        foreach ($assignments as $doctorSlug => $serviceSlugs) {
            $doctor = Doctor::where('slug', $doctorSlug)->firstOrFail();

            $serviceIds = \App\Models\Service::whereIn(
                'slug',
                $serviceSlugs
            )->pluck('id')->all();

            $doctor->services()->sync($serviceIds);
        }

    }
}