<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use Illuminate\Database\Seeder;

class EnquirySeeder extends Seeder
{
    public function run(): void
    {
        $enquiries = [
            [
                'name' => 'Amit Roy',
                'email' => 'amit@example.test',
                'phone' => '9100000001',
                'subject' => 'Physiotherapy appointment',
                'message' => 'I would like to know about physiotherapy consultation timings.',
                'status' => 'new',
            ],
            [
                'name' => 'Sneha Das',
                'email' => 'sneha@example.test',
                'phone' => '9100000002',
                'subject' => 'Dental services',
                'message' => 'Please share details about your dental consultation.',
                'status' => 'in_progress',
            ],
            [
                'name' => 'Rahul Ghosh',
                'email' => 'rahul@example.test',
                'phone' => '9100000003',
                'subject' => 'Consultation fee',
                'message' => 'I would like to know the consultation fees.',
                'status' => 'resolved',
            ],
            [
                'name' => 'Priyanka Sen',
                'email' => 'priyanka@example.test',
                'phone' => '9100000004',
                'subject' => 'Doctor availability',
                'message' => 'Which days is the dermatologist available?',
                'status' => 'new',
            ],
            [
                'name' => 'Suman Dutta',
                'email' => 'suman@example.test',
                'phone' => '9100000005',
                'subject' => 'Sports injury treatment',
                'message' => 'Do you provide sports injury rehabilitation?',
                'status' => 'in_progress',
            ],
            [
                'name' => 'Ananya Paul',
                'email' => 'ananya@example.test',
                'phone' => '9100000006',
                'subject' => 'Clinic location',
                'message' => 'Please share your clinic address.',
                'status' => 'closed',
            ],
            [
                'name' => 'Arjun Bose',
                'email' => 'arjun@example.test',
                'phone' => '9100000007',
                'subject' => 'Appointment cancellation',
                'message' => 'I would like information about rescheduling appointments.',
                'status' => 'new',
            ],
            [
                'name' => 'Riya Mitra',
                'email' => 'riya@example.test',
                'phone' => '9100000008',
                'subject' => 'General enquiry',
                'message' => 'Are appointments available on Saturdays?',
                'status' => 'resolved',
            ],
        ];

        foreach ($enquiries as $enquiry) {
            Enquiry::updateOrCreate(
                [
                    'email' => $enquiry['email'],
                    'subject' => $enquiry['subject'],
                ],
                $enquiry
            );
        }
    }
}