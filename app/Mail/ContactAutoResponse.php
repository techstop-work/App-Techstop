<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Contact;

class ContactAutoResponse extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $contact;
    public $serviceDetails;

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
        $this->serviceDetails = $this->getServiceDetails($contact->service);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address('business@techstop.pro', 'TechStop'),
            subject: 'Thank you for contacting TechStop - ' . $this->serviceDetails['title'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-auto-response',
        );
    }

    private function getServiceDetails($service)
    {
        $services = [
            'web-development' => [
                'title' => 'Web Development Services',
                'description' => 'Custom web applications, responsive websites, and modern web solutions',
                'timeline' => '2-8 weeks',
                'next_steps' => 'A web development specialist will review your request and contact you soon to discover your specific needs and requirements.',
                'features' => [
                    'Custom responsive design',
                    'Modern frameworks (React, Laravel, etc.)',
                    'SEO optimization',
                    'Performance optimization',
                    'Security implementation'
                ]
            ],
            'virtual-assistance' => [
                'title' => 'Virtual Assistance Services',
                'description' => 'Professional virtual assistants to help streamline your business operations',
                'timeline' => '1-2 weeks to start',
                'next_steps' => 'A virtual assistance specialist will review your request and contact you soon to understand your specific needs and requirements.',
                'features' => [
                    'Administrative support',
                    'Customer service',
                    'Data entry and management',
                    'Social media management',
                    'Research and analysis'
                ]
            ],
            'cloud-solutions' => [
                'title' => 'Cloud Solutions',
                'description' => 'Scalable cloud infrastructure and migration services',
                'timeline' => '3-12 weeks',
                'next_steps' => 'A cloud solutions specialist will review your request and contact you soon to discuss your infrastructure needs and requirements.',
                'features' => [
                    'AWS/Azure cloud migration',
                    'Infrastructure as Code',
                    'Auto-scaling solutions',
                    'Security and compliance',
                    'Cost optimization'
                ]
            ],
            'it-consulting' => [
                'title' => 'IT Consulting Services',
                'description' => 'Strategic IT guidance and technology roadmap planning',
                'timeline' => '2-6 weeks',
                'next_steps' => 'An IT consulting specialist will review your request and contact you soon to understand your technology challenges and objectives.',
                'features' => [
                    'Technology assessment',
                    'Digital transformation strategy',
                    'System integration planning',
                    'Security audits',
                    'Process optimization'
                ]
            ],
            'data-management' => [
                'title' => 'Data Management Services',
                'description' => 'Comprehensive data solutions including analytics, warehousing, and governance',
                'timeline' => '4-10 weeks',
                'next_steps' => 'A data management specialist will review your request and contact you soon to discuss your data requirements and goals.',
                'features' => [
                    'Data warehouse design',
                    'ETL/ELT processes',
                    'Business intelligence dashboards',
                    'Data governance frameworks',
                    'Advanced analytics'
                ]
            ],
            'other' => [
                'title' => 'Custom Technology Solutions',
                'description' => 'Tailored technology solutions for your unique business needs',
                'timeline' => 'To be determined',
                'next_steps' => 'A technology specialist will review your request and contact you soon to understand your specific needs and requirements.',
                'features' => [
                    'Custom software development',
                    'System integration',
                    'Technology consulting',
                    'Process automation',
                    'Digital transformation'
                ]
            ]
        ];

        return $services[$service] ?? $services['other'];
    }
}