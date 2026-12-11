<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            ['Amit Roy', 'amit@example.test', '9100000001'],
            ['Sneha Das', 'sneha@example.test', '9100000002'],
            ['Rahul Ghosh', 'rahul@example.test', '9100000003'],
            ['Priyanka Sen', 'priyanka@example.test', '9100000004'],
            ['Suman Dutta', 'suman@example.test', '9100000005'],
            ['Ananya Paul', 'ananya@example.test', '9100000006'],
            ['Arjun Bose', 'arjun@example.test', '9100000007'],
            ['Riya Mitra', 'riya@example.test', '9100000008'],
            ['Kunal Roy', 'kunal@example.test', '9100000009'],
            ['Moumita Das', 'moumita@example.test', '9100000010'],
            ['Sourav Sen', 'sourav@example.test', '9100000011'],
            ['Ishita Ghosh', 'ishita@example.test', '9100000012'],
        ];

        $doctors = Doctor::with([
            'availabilities',
            'services'
        ])->get();

        if ($doctors->isEmpty()) {
            throw new \RuntimeException('No doctors found.');
        }

        foreach ($patients as $index => $patient) {
            $doctor = $doctors[$index % $doctors->count()];

            $availability = $doctor->availabilities
                ->filter(fn($item) => $item->is_available)
                ->values()
                ->first();

            $service = $doctor->services->first();

            if (!$availability || !$service) {
                continue;
            }

            $date = Carbon::today()
                ->next($availability->day_of_week)
                ->addWeeks(intdiv($index, $doctors->count()));

            $time = Carbon::parse($availability->start_time)
                ->addMinutes($availability->slot_duration * ($index % 3))
                ->format('H:i:s');

            $reference = 'MED-DEMO-' . str_pad(
                $index + 1,
                4,
                '0',
                STR_PAD_LEFT
            );

            Appointment::updateOrCreate(
                ['booking_reference' => $reference],
                [
                    'doctor_id' => $doctor->id,
                    'service_id' => $service->id,
                    'patient_name' => $patient[0],
                    'patient_email' => $patient[1],
                    'patient_phone' => $patient[2],
                    'appointment_date' => $date->toDateString(),
                    'appointment_time' => $time,
                    'status' => $index % 3 === 0
                        ? 'confirmed'
                        : 'pending',
                    'patient_message' => 'Demonstration appointment.',
                    'admin_notes' => null,
                    'confirmed_at' => $index % 3 === 0
                        ? now()
                        : null,
                ]
            );
        }
    }
}