<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorAvailability;
use Illuminate\Database\Seeder;

class DoctorAvailabilitySeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            'dr-arindam-sen' => [
                [1, '09:00', '13:00'],
                [3, '09:00', '13:00'],
                [5, '09:00', '13:00'],
            ],
            'dr-priya-sharma' => [
                [1, '10:00', '14:00'],
                [2, '10:00', '14:00'],
                [4, '10:00', '14:00'],
            ],
            'dr-souvik-chatterjee' => [
                [1, '09:00', '12:00'],
                [2, '09:00', '12:00'],
                [3, '09:00', '12:00'],
                [4, '09:00', '12:00'],
                [5, '09:00', '12:00'],
            ],
            'dr-ananya-roy' => [
                [2, '15:00', '19:00'],
                [4, '15:00', '19:00'],
                [6, '10:00', '14:00'],
            ],
            'dr-rahul-das' => [
                [1, '14:00', '18:00'],
                [3, '14:00', '18:00'],
                [5, '14:00', '18:00'],
            ],
        ];

        foreach ($schedules as $slug => $days) {
            $doctor = Doctor::where('slug', $slug)->firstOrFail();

            foreach ($days as [$day, $start, $end]) {
                DoctorAvailability::updateOrCreate(
                    [
                        'doctor_id' => $doctor->id,
                        'day_of_week' => $day,
                    ],
                    [
                        'start_time' => $start,
                        'end_time' => $end,
                        'slot_duration' => 30,
                        'is_available' => true,
                    ]
                );
            }
        }
    }
}