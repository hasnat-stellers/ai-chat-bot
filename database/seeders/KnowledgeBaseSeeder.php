<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KnowledgeBase;

class KnowledgeBaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'title' => 'Pricing Plans',
                'category' => 'pricing',
                'content' => 'Our Basic plan costs $10/month. The Pro plan is $29/month and includes priority support.',
            ],
            [
                'title' => 'Refund Policy',
                'category' => 'faq',
                'content' => 'We offer a 14-day money-back guarantee if you are not satisfied with our service.',
            ],
            [
                'title' => 'Business Hours',
                'category' => 'general',
                'content' => 'Our support team is available Monday to Friday, 9 AM to 5 PM EST.',
            ],
        ];

        foreach ($data as $item) {
            KnowledgeBase::create($item);
        }
    }
}
