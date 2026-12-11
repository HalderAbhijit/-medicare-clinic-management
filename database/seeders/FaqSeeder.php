<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How can I book an appointment?',
                'answer' => 'Select a doctor and service, choose an available date and time, and submit your appointment request.',
            ],
            [
                'question' => 'Can I choose a specific doctor?',
                'answer' => 'Yes. You can view doctor profiles and select your preferred doctor while booking.',
            ],
            [
                'question' => 'Is online appointment booking available?',
                'answer' => 'Yes. You can submit appointment requests through our website.',
            ],
            [
                'question' => 'Will my appointment be confirmed immediately?',
                'answer' => 'No. Your appointment request will initially remain pending until clinic staff review and confirm it.',
            ],
            [
                'question' => 'Can I reschedule my appointment?',
                'answer' => 'Please contact the clinic to request a change to your appointment.',
            ],
            [
                'question' => 'How can I contact the clinic?',
                'answer' => 'You can contact the clinic using the phone number, email address or enquiry form displayed on the website.',
            ],
            [
                'question' => 'Can I view consultation fees?',
                'answer' => 'Yes. Available services and their demonstration consultation fees are displayed in the services section.',
            ],
            [
                'question' => 'What happens after I submit an enquiry?',
                'answer' => 'The clinic team reviews your enquiry and responds using the contact details you provide.',
            ],
        ];

        foreach ($faqs as $index => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                [
                    'answer' => $faq['answer'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}