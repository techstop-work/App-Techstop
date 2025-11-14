@extends('layouts.app')

@php
$seoTitle = 'Terms & Conditions | TechStop';
$seoDescription = 'TechStop terms and conditions: Service agreements, payment terms, SLA commitments, and legal terms for web development, cloud solutions, IT consulting & virtual assistance.';
$seoKeywords = 'terms conditions, service agreement, SLA, payment terms, web development terms, IT consulting agreement, techstop terms';
@endphp

@section('content')
<!-- Hero Section -->
<div class="relative py-16 bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                Terms & <span style="color: #156373;">Conditions</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Terms of service for TechStop technology solutions and consulting services
            </p>
        </div>
    </div>
</div>

<!-- Terms Content -->
<section class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-4xl sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none">
            
            <!-- Introduction -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Agreement to Terms</h2>
                <p class="text-gray-600 mb-4">
                    These Terms and Conditions ("Terms") govern your use of TechStop services including web development, virtual assistance, cloud solutions, IT consulting, and data management services ("Services").
                </p>
                <p class="text-gray-600">
                    By engaging <a href="{{ route('services') }}" wire:navigate class="text-blue-600 hover:underline">TechStop services</a>, you agree to be bound by these Terms. Please also review our <a href="{{ route('privacy-policy') }}" wire:navigate class="text-blue-600 hover:underline">Privacy Policy</a>. If you do not agree to these Terms, please do not use TechStop services.
                </p>
            </div>

            <!-- Services Description -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Services Provided</h2>
                
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Web Development</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Custom web application development</li>
                    <li>Responsive website design and implementation</li>
                    <li>E-commerce platform development</li>
                    <li>Website maintenance and updates</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Virtual Assistance</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Administrative support services</li>
                    <li>Customer service management</li>
                    <li>Content creation and management</li>
                    <li>Project coordination and support</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Cloud Solutions</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Cloud infrastructure setup and migration</li>
                    <li>Cloud security implementation</li>
                    <li>Backup and disaster recovery solutions</li>
                    <li>Performance optimization and monitoring</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">IT Consulting</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>Technology assessment and planning</li>
                    <li>Digital transformation strategy</li>
                    <li>Security audits and recommendations</li>
                    <li>System integration consulting</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Data Management</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Database design and optimization</li>
                    <li>Data analytics and reporting</li>
                    <li>Business intelligence solutions</li>
                    <li>Data migration and integration</li>
                </ul>
            </div>

            <!-- Client Responsibilities -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Client Responsibilities</h2>
                <p class="text-gray-600 mb-4">Clients agree to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Provide accurate project requirements and specifications</li>
                    <li>Supply necessary access credentials and permissions</li>
                    <li>Respond to requests for information in a timely manner</li>
                    <li>Review and approve deliverables within agreed timeframes</li>
                    <li>Make payments according to agreed terms</li>
                    <li>Maintain confidentiality of proprietary TechStop methods</li>
                </ul>
            </div>

            <!-- Payment Terms -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Payment Terms</h2>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Project costs are outlined in individual service agreements</li>
                    <li>Payment schedules vary by project scope and duration</li>
                    <li>Invoices are due within 30 days of receipt</li>
                    <li>Late payments may incur additional fees</li>
                    <li>Services may be suspended for overdue accounts</li>
                    <li>All prices are exclusive of applicable taxes</li>
                </ul>
            </div>

            <!-- Intellectual Property -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Intellectual Property</h2>
                
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Client-Owned Content</h3>
                <p class="text-gray-600 mb-4">
                    Clients retain ownership of their business data, content, and proprietary information provided to TechStop.
                </p>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">TechStop-Developed Solutions</h3>
                <p class="text-gray-600 mb-4">
                    Custom solutions developed specifically for clients become client property upon full payment. TechStop retains rights to general methodologies, frameworks, and non-client-specific code.
                </p>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Third-Party Components</h3>
                <p class="text-gray-600 mb-6">
                    Third-party software, libraries, and services remain subject to their respective licenses and terms.
                </p>
            </div>

            <!-- Service Level Agreement -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Service Level Agreement</h2>
                
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Availability</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-4">
                    <li>TechStop aims for 99.9% uptime for hosted services</li>
                    <li>Scheduled maintenance windows are communicated in advance</li>
                    <li>Emergency maintenance may occur with minimal notice</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Support Response Times</h3>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Critical issues: 1 hour response time</li>
                    <li>High priority issues: 4 hours response time</li>
                    <li>Standard requests: 24 hours response time</li>
                    <li>General inquiries: 48 hours response time</li>
                </ul>
            </div>

            <!-- Confidentiality -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Confidentiality</h2>
                <p class="text-gray-600 mb-4">
                    TechStop maintains strict confidentiality regarding client information, business processes, and proprietary data. This includes:
                </p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Non-disclosure of client business information</li>
                    <li>Secure handling of sensitive data</li>
                    <li>Limited access to client systems and information</li>
                    <li>Confidentiality obligations for all TechStop personnel</li>
                </ul>
            </div>

            <!-- Limitation of Liability -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Limitation of Liability</h2>
                <p class="text-gray-600 mb-4">
                    TechStop's liability is limited to the amount paid for services in the 12 months preceding any claim. TechStop is not liable for:
                </p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Indirect, incidental, or consequential damages</li>
                    <li>Loss of profits, data, or business opportunities</li>
                    <li>Third-party service interruptions or failures</li>
                    <li>Client misuse of delivered solutions</li>
                </ul>
            </div>

            <!-- Warranties -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Warranties and Disclaimers</h2>
                
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Service Warranty</h3>
                <p class="text-gray-600 mb-4">
                    TechStop warrants that services will be performed with professional skill and care in accordance with industry standards.
                </p>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Disclaimer</h3>
                <p class="text-gray-600 mb-6">
                    Except as expressly stated, services are provided "as is" without warranties of any kind, express or implied.
                </p>
            </div>

            <!-- Termination -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Termination</h2>
                <p class="text-gray-600 mb-4">Either party may terminate services with written notice:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>30 days notice for ongoing services</li>
                    <li>Immediate termination for material breach</li>
                    <li>Immediate termination for non-payment</li>
                    <li>Client remains responsible for work completed</li>
                </ul>
            </div>

            <!-- Governing Law -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Governing Law</h2>
                <p class="text-gray-600 mb-6">
                    These Terms are governed by the laws of the jurisdiction where TechStop operates. Any disputes will be resolved through binding arbitration or in the appropriate courts.
                </p>
            </div>

            <!-- Changes to Terms -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Changes to Terms</h2>
                <p class="text-gray-600 mb-6">
                    TechStop reserves the right to modify these Terms with 30 days written notice. Continued use of services constitutes acceptance of modified Terms.
                </p>
            </div>



        </div>
    </div>
</section>

@endsection