@extends('layouts.app')

@php
$seoTitle = 'Privacy Policy | TechStop';
$seoDescription = 'TechStop privacy policy: How TechStop collect, use, and protect your information. Secure data handling, GDPR compliance, and transparent privacy practices for all technology services.';
$seoKeywords = 'privacy policy, data protection, GDPR compliance, information security, data privacy, techstop privacy';
@endphp

@section('content')
<!-- Hero Section -->
<div class="relative py-16 bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">
                Privacy <span style="color: #156373;">Policy</span>
            </h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                How TechStop collects, uses, and protects your information
            </p>
        </div>
    </div>
</div>

<!-- Privacy Policy Content -->
<section class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-4xl sm:px-6 lg:px-8">
        <div class="prose prose-lg max-w-none">
            
            <!-- Introduction -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Introduction</h2>
                <p class="text-gray-600 mb-4">
                    TechStop ("Company," "TechStop," or "service provider") is committed to protecting your privacy. This Privacy Policy explains how information is collected, used, and disclosed when you use TechStop services including web development, virtual assistance, cloud solutions, IT consulting, and data management.
                </p>
                <p class="text-gray-600">
                    By using <a href="{{ route('services') }}" wire:navigate class="text-blue-600 hover:underline">TechStop services</a>, you agree to the collection and use of information in accordance with this policy. Please also review our <a href="{{ route('terms-conditions') }}" wire:navigate class="text-blue-600 hover:underline">Terms & Conditions</a>.
                </p>
            </div>

            <!-- Information Collection -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Information Collection and Use</h2>
                
                <h3 class="text-xl font-semibold text-gray-900 mb-3">Personal Information</h3>
                <p class="text-gray-600 mb-4">TechStop may collect the following types of personal information:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Contact information (name, email address, phone number)</li>
                    <li>Business information (company name, job title, industry)</li>
                    <li>Project requirements and technical specifications</li>
                    <li>Payment and billing information</li>
                    <li>Communication records and support interactions</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Technical Information</h3>
                <p class="text-gray-600 mb-4">When providing services, TechStop may collect:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Website analytics and performance data</li>
                    <li>Server logs and system information</li>
                    <li>Application usage statistics</li>
                    <li>Cloud infrastructure metrics</li>
                </ul>
            </div>

            <!-- How Information is Used -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">How Information is Used</h2>
                <p class="text-gray-600 mb-4">TechStop uses collected information for:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Providing web development and technical services</li>
                    <li>Managing virtual assistance tasks and communications</li>
                    <li>Implementing and maintaining cloud solutions</li>
                    <li>Delivering IT consulting and support services</li>
                    <li>Processing payments and managing billing</li>
                    <li>Improving service quality and performance</li>
                    <li>Communicating about projects and updates</li>
                    <li>Complying with legal obligations</li>
                </ul>
            </div>

            <!-- Data Protection -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Data Protection and Security</h2>
                <p class="text-gray-600 mb-4">
                    TechStop implements appropriate technical and organizational measures to protect personal information:
                </p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Encrypted data transmission and storage</li>
                    <li>Secure cloud infrastructure with access controls</li>
                    <li>Regular security audits and monitoring</li>
                    <li>Employee training on data protection practices</li>
                    <li>Backup and disaster recovery procedures</li>
                </ul>
            </div>

            <!-- Information Sharing -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Information Sharing</h2>
                <p class="text-gray-600 mb-4">TechStop does not sell personal information. Information may be shared in these circumstances:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>With trusted service providers who assist in delivering services</li>
                    <li>When required by law or legal process</li>
                    <li>To protect rights, property, or safety</li>
                    <li>With explicit consent for specific purposes</li>
                </ul>
            </div>

            <!-- Data Retention -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Data Retention</h2>
                <p class="text-gray-600 mb-4">
                    TechStop retains personal information for as long as necessary to provide services and fulfill legal obligations. Project data and communications are typically retained for:
                </p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Active projects: Duration of engagement plus 2 years</li>
                    <li>Financial records: 7 years for tax and accounting purposes</li>
                    <li>Support communications: 3 years for service improvement</li>
                </ul>
            </div>

            <!-- Your Rights -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Your Rights</h2>
                <p class="text-gray-600 mb-4">You have the right to:</p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Access your personal information</li>
                    <li>Correct inaccurate or incomplete data</li>
                    <li>Request deletion of your information</li>
                    <li>Object to processing of your data</li>
                    <li>Request data portability</li>
                    <li>Withdraw consent where applicable</li>
                </ul>
            </div>

            <!-- Cookies and Tracking -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Cookies and Tracking</h2>
                <p class="text-gray-600 mb-4">
                    TechStop uses cookies and similar technologies to improve service delivery and user experience. This includes:
                </p>
                <ul class="list-disc pl-6 text-gray-600 mb-6">
                    <li>Essential cookies for website functionality</li>
                    <li>Analytics cookies to understand usage patterns</li>
                    <li>Performance cookies to optimize service delivery</li>
                </ul>
            </div>

            <!-- Third-Party Services -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Third-Party Services</h2>
                <p class="text-gray-600 mb-4">
                    TechStop may use third-party services for cloud hosting, analytics, and payment processing. These providers have their own privacy policies and data protection measures.
                </p>
            </div>

            <!-- Updates -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Policy Updates</h2>
                <p class="text-gray-600 mb-4">
                    This Privacy Policy may be updated periodically. Significant changes will be communicated through email or website notifications. Continued use of TechStop services constitutes acceptance of any updates.
                </p>
            </div>



        </div>
    </div>
</section>

@endsection