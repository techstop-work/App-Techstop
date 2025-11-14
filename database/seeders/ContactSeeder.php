<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $contacts = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@techcorp.com',
                'phone' => '+1-555-0123',
                'company' => 'TechCorp Solutions',
                'service' => 'web-development',
                'message' => 'TechStop is interested in developing a new e-commerce platform for the retail business. The project requires custom features including inventory management, payment processing, and customer analytics. Looking for a comprehensive solution that can scale with business growth.',
                'is_read' => false,
                'created_at' => now()->subHours(2),
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@innovate.io',
                'phone' => '+1-555-0456',
                'company' => 'Innovate Startup',
                'service' => 'cloud-solutions',
                'message' => 'The startup needs to migrate the entire infrastructure to the cloud. Currently running on-premise servers that are becoming costly to maintain. Looking for AWS or Azure migration services with focus on cost optimization and scalability.',
                'is_read' => true,
                'created_at' => now()->subHours(6),
            ],
            [
                'name' => 'Michael Davis',
                'email' => 'mike.davis@consulting.com',
                'phone' => '+1-555-0789',
                'company' => 'Davis Consulting Group',
                'service' => 'virtual-assistance',
                'message' => 'The consulting firm requires virtual assistance for administrative tasks including client communication, scheduling, document preparation, and basic research. Looking for dedicated support to help streamline operations.',
                'is_read' => false,
                'created_at' => now()->subHours(12),
            ],
            [
                'name' => 'Lisa Wilson',
                'email' => 'lisa.wilson@healthtech.com',
                'phone' => '+1-555-0321',
                'company' => 'HealthTech Innovations',
                'service' => 'it-consulting',
                'message' => 'HealthTech needs IT infrastructure assessment and modernization strategy. Current systems are outdated and causing productivity issues. Require comprehensive analysis and implementation roadmap for digital transformation.',
                'is_read' => true,
                'created_at' => now()->subDays(1),
            ],
            [
                'name' => 'Robert Brown',
                'email' => 'robert.brown@manufacturing.com',
                'phone' => '+1-555-0654',
                'company' => 'Brown Manufacturing',
                'service' => 'data-management',
                'message' => 'Manufacturing company looking to implement data analytics solution for production optimization. Need help with data collection, processing, and visualization to improve operational efficiency and reduce waste.',
                'is_read' => false,
                'created_at' => now()->subDays(2),
            ],
            [
                'name' => 'Emily Chen',
                'email' => 'emily.chen@retailplus.com',
                'phone' => '+1-555-0987',
                'company' => 'RetailPlus Chain',
                'service' => 'web-development',
                'message' => 'Multi-location retail chain needs customer loyalty program development. Require mobile app and web platform integration with existing POS systems. Focus on user experience and real-time rewards tracking.',
                'is_read' => true,
                'created_at' => now()->subDays(3),
            ],
            [
                'name' => 'David Martinez',
                'email' => 'david.martinez@financegroup.com',
                'phone' => '+1-555-0147',
                'company' => 'Martinez Finance Group',
                'service' => 'cloud-solutions',
                'message' => 'Financial services firm requiring secure cloud infrastructure setup with compliance focus. Need GDPR and SOX compliance, data encryption, and disaster recovery planning. Security is the top priority.',
                'is_read' => false,
                'created_at' => now()->subDays(4),
            ],
            [
                'name' => 'Jennifer Taylor',
                'email' => 'jennifer.taylor@edutech.org',
                'phone' => '+1-555-0258',
                'company' => 'EduTech Solutions',
                'service' => 'web-development',
                'message' => 'Educational technology company needs learning management system development. Require features for course creation, student tracking, assessment tools, and integration with video conferencing platforms.',
                'is_read' => true,
                'created_at' => now()->subDays(5),
            ],
            [
                'name' => 'James Anderson',
                'email' => 'james.anderson@logistics.com',
                'phone' => '+1-555-0369',
                'company' => 'Anderson Logistics',
                'service' => 'it-consulting',
                'message' => 'Logistics company seeking IT strategy consultation for warehouse automation. Need assessment of current systems and recommendations for implementing IoT sensors, inventory tracking, and route optimization.',
                'is_read' => false,
                'created_at' => now()->subDays(6),
            ],
            [
                'name' => 'Amanda White',
                'email' => 'amanda.white@marketing.agency',
                'phone' => '+1-555-0741',
                'company' => 'White Marketing Agency',
                'service' => 'virtual-assistance',
                'message' => 'Digital marketing agency requires virtual assistance for social media management, content creation support, client reporting, and campaign monitoring. Looking for creative and technical support.',
                'is_read' => true,
                'created_at' => now()->subDays(7),
            ],
            [
                'name' => 'Christopher Lee',
                'email' => 'chris.lee@realestate.com',
                'phone' => '+1-555-0852',
                'company' => 'Lee Real Estate Group',
                'service' => 'web-development',
                'message' => 'Real estate company needs property management platform development. Require features for listing management, client portal, document storage, and integration with MLS systems. Mobile responsiveness essential.',
                'is_read' => false,
                'created_at' => now()->subDays(8),
            ],
            [
                'name' => 'Michelle Garcia',
                'email' => 'michelle.garcia@nonprofit.org',
                'phone' => '+1-555-0963',
                'company' => 'Community Impact Foundation',
                'service' => 'data-management',
                'message' => 'Non-profit organization seeking donor management and analytics system. Need solution for tracking donations, volunteer management, impact reporting, and automated communication with supporters.',
                'is_read' => true,
                'created_at' => now()->subDays(9),
            ],
        ];

        foreach ($contacts as $contact) {
            Contact::create($contact);
        }
    }
}