<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Redis;
use GuzzleHttp\Client;

class RedisFaqSeeder extends Seeder
{
    public function run()
    {
        $client = new Client([
            'base_uri' => env('OLLAMA_HOST', 'http://localhost:11434'),
            'headers' => [
                'Content-Type' => 'application/json',
            ]
        ]);

        $faqs = [
            [
                'id' => 1,
                'question' => 'What are your business hours?',
                'answer' => 'Our business hours are 9AM to 6PM, Monday to Friday.'
            ],
            [
                'id' => 2,
                'question' => 'Where are you located?',
                'answer' => 'We are located in Karachi, Pakistan.'
            ],
            [
                'id' => 3,
                'question' => 'How can I contact support?',
                'answer' => 'You can contact support via email support@mycompany.com or call +92-300-1234567.'
            ],
            [
                'id' => 4,
                'question' => 'Do you offer customer support on weekends?',
                'answer' => 'Currently our support team is available Monday to Friday during business hours.'
            ],
            [
                'id' => 5,
                'question' => 'What services does your company provide?',
                'answer' => 'We provide software development, web development, and IT consulting services.'
            ],
            [
                'id' => 6,
                'question' => 'How long does it take to complete a project?',
                'answer' => 'Project timelines depend on the scope and complexity, but most projects take 2 to 8 weeks.'
            ],
            [
                'id' => 7,
                'question' => 'Do you offer custom software development?',
                'answer' => 'Yes, we specialize in custom software solutions tailored to client requirements.'
            ],
            [
                'id' => 8,
                'question' => 'How can I request a quote?',
                'answer' => 'You can request a quote by emailing us or filling out the contact form on our website.'
            ],
            [
                'id' => 9,
                'question' => 'Do you provide website development services?',
                'answer' => 'Yes, we build modern, responsive websites for businesses of all sizes.'
            ],
            [
                'id' => 10,
                'question' => 'What technologies do you use?',
                'answer' => 'We use technologies such as Laravel, React, Vue, Node.js, and modern cloud platforms.'
            ],
            [
                'id' => 11,
                'question' => 'Do you offer maintenance services?',
                'answer' => 'Yes, we offer ongoing maintenance and support packages for all our projects.'
            ],
            [
                'id' => 12,
                'question' => 'Can you redesign my existing website?',
                'answer' => 'Yes, we can redesign and improve your existing website with modern UI and better performance.'
            ],
            [
                'id' => 13,
                'question' => 'Do you provide mobile app development?',
                'answer' => 'Yes, we develop both Android and iOS mobile applications.'
            ],
            [
                'id' => 14,
                'question' => 'How do I get started with your services?',
                'answer' => 'You can get started by contacting us with your project details.'
            ],
            [
                'id' => 15,
                'question' => 'Do you work with international clients?',
                'answer' => 'Yes, we work with clients from around the world.'
            ],
            [
                'id' => 16,
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept bank transfers, online payments, and other agreed payment methods.'
            ],
            [
                'id' => 17,
                'question' => 'Do you sign NDAs?',
                'answer' => 'Yes, we are happy to sign a Non-Disclosure Agreement before starting any project.'
            ],
            [
                'id' => 18,
                'question' => 'Will I get updates during the project?',
                'answer' => 'Yes, we provide regular progress updates during development.'
            ],
            [
                'id' => 19,
                'question' => 'Do you provide SEO services?',
                'answer' => 'Yes, we offer basic SEO optimization for websites.'
            ],
            [
                'id' => 20,
                'question' => 'Can you help with hosting and domain setup?',
                'answer' => 'Yes, we can assist with domain registration and hosting setup.'
            ],
            [
                'id' => 21,
                'question' => 'What industries do you work with?',
                'answer' => 'We work with startups, small businesses, and enterprises across various industries.'
            ],
            [
                'id' => 22,
                'question' => 'Do you offer eCommerce development?',
                'answer' => 'Yes, we build custom eCommerce websites and online stores.'
            ],
            [
                'id' => 23,
                'question' => 'How secure are your applications?',
                'answer' => 'We follow industry best practices to ensure secure and reliable applications.'
            ],
            [
                'id' => 24,
                'question' => 'Do you provide API development?',
                'answer' => 'Yes, we develop RESTful APIs and integrate third-party services.'
            ],
            [
                'id' => 25,
                'question' => 'Can I upgrade my project later?',
                'answer' => 'Yes, all our solutions are scalable and can be upgraded later.'
            ],
            [
                'id' => 26,
                'question' => 'Do you offer consultation before starting a project?',
                'answer' => 'Yes, we provide consultation to understand your requirements before starting.'
            ],
            [
                'id' => 27,
                'question' => 'How do you ensure project quality?',
                'answer' => 'We follow testing, code reviews, and quality assurance processes.'
            ],
            [
                'id' => 28,
                'question' => 'Will I own the source code?',
                'answer' => 'Yes, once the project is completed and payment is settled, you will own the source code.'
            ],
            [
                'id' => 29,
                'question' => 'Do you provide training after project delivery?',
                'answer' => 'Yes, we can provide training sessions to help you manage your system.'
            ],
            [
                'id' => 30,
                'question' => 'What if I face issues after the project is delivered?',
                'answer' => 'We provide post-delivery support to resolve any issues.'
            ],
            [
                'id' => 31,
                'question' => 'Do you provide system integration services?',
                'answer' => 'Yes, we can integrate your system with third-party platforms and services.'
            ],
            [
                'id' => 32,
                'question' => 'How quickly do you respond to support requests?',
                'answer' => 'We typically respond to support requests within one business day.'
            ],
            [
                'id' => 33,
                'question' => 'Can I schedule a meeting with your team?',
                'answer' => 'Yes, you can schedule a meeting by contacting us via email or phone.'
            ]
        ];

        foreach ($faqs as $faq) {
            if (!Redis::exists('faq:' . $faq['id'])) {

                // Generate embedding using Ollama
                $response = $client->post('/api/embed', [
                    'json' => [
                        'model' => 'embeddinggemma:latest',
                        'input' => $faq['question']
                    ]
                ]);

                $data = json_decode($response->getBody(), true);
                $vector = $data['embeddings'][0] ?? [];

                if (empty($vector)) {
                    throw new \RuntimeException('Failed to generate embedding for FAQ id ' . $faq['id']);
                }

                // Store in Redis
                Redis::set('faq:' . $faq['id'], json_encode([
                    'id' => $faq['id'],
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'vector' => $vector
                ]));
            }
        }

        $this->command->info('FAQs seeded into Redis successfully using Ollama embeddings!');
    }
}
