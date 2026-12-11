<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'General Consultation',
                'slug' => 'general-consultation',
                'description' => 'General health consultation and preventive healthcare guidance.',
                'duration_minutes' => 30,
                'consultation_fee' => 500,
                'icon' => 'stethoscope',
            ],
            [
                'name' => 'Physiotherapy',
                'slug' => 'physiotherapy',
                'description' => 'Personalized physiotherapy and rehabilitation sessions.',
                'duration_minutes' => 45,
                'consultation_fee' => 700,
                'icon' => 'activity',
            ],
            [
                'name' => 'Dental Consultation',
                'slug' => 'dental-consultation',
                'description' => 'Dental examinations and oral healthcare consultations.',
                'duration_minutes' => 30,
                'consultation_fee' => 400,
                'icon' => 'smile',
            ],
            [
                'name' => 'Skin Consultation',
                'slug' => 'skin-consultation',
                'description' => 'Clinical skin and dermatology consultations.',
                'duration_minutes' => 30,
                'consultation_fee' => 600,
                'icon' => 'user-round',
            ],
            [
                'name' => 'Sports Injury Treatment',
                'slug' => 'sports-injury-treatment',
                'description' => 'Assessment and rehabilitation planning for sports injuries.',
                'duration_minutes' => 60,
                'consultation_fee' => 1000,
                'icon' => 'activity',
            ],
            [
                'name' => 'Pain Management',
                'slug' => 'pain-management',
                'description' => 'Consultation for chronic pain and musculoskeletal conditions.',
                'duration_minutes' => 45,
                'consultation_fee' => 800,
                'icon' => 'heart-pulse',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                array_merge($service, ['is_active' => true])
            );
        }
    }
}