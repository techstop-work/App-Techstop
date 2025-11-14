@extends('layouts.app')

@php
$seoTitle = 'TechStop Services - Crafted Technology Solutions for Growth';
$seoDescription = 'TechStop provides expertly crafted web development, cloud infrastructure, IT consulting, and virtual assistance services that elevate business performance.';
$seoKeywords = 'custom web application development, cloud infrastructure management, strategic IT consulting, professional virtual assistance, enterprise data solutions, technology service provider';
@endphp

@section('content')
<!-- Hero Section -->
<div class="relative py-20 bg-gradient-to-br from-gray-50 to-gray-100 overflow-hidden">
    
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 relative z-10">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 mb-6 text-sm font-medium text-gray-700 bg-white rounded-full shadow-sm scroll-animate" data-delay="0">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                Complete Tech Solutions
            </div>
            
            <h1 class="text-5xl font-bold text-gray-900 mb-6 scroll-animate" data-delay="80">
                Transform Your Business with 
                <span style="color: #156373;">Expert Services</span>
            </h1>
            
            <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8 scroll-animate" data-delay="160">
                From web development to cloud solutions, comprehensive technology services that drive growth and innovation.
            </p>
        </div>
    </div>
</div>

<!-- Services Grid -->
<section id="services" class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate" data-delay="0">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                <span style="color: #156373;">Core Services</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Comprehensive technology solutions tailored to your business needs
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Web Development -->
            <div class="group relative bg-white rounded-xl shadow-lg p-8 border border-gray-100 scroll-animate service-card" data-delay="80">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center service-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Web Development</h3>
                <p class="text-gray-600 mb-6 text-center">Custom web applications and responsive websites built with modern frameworks</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Custom Web Applications
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        E-commerce Solutions
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Responsive Design
                    </li>
                </ul>
            </div>
            
            <!-- Virtual Assistance -->
            <div class="group relative bg-white rounded-xl shadow-lg p-8 border border-gray-100 scroll-animate service-card" data-delay="120">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center service-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Virtual Assistance</h3>
                <p class="text-gray-600 mb-6 text-center">Professional remote support to streamline your operations and boost productivity</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Administrative Support
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Customer Service
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Content Management
                    </li>
                </ul>
            </div>
            
            <!-- Cloud Solutions -->
            <div class="group relative bg-white rounded-xl shadow-lg p-8 border border-gray-100 scroll-animate service-card" data-delay="160">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center service-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Cloud Solutions</h3>
                <p class="text-gray-600 mb-6 text-center">Scalable cloud infrastructure that grows with your business needs</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Cloud Migration
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Infrastructure Setup
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Security Implementation
                    </li>
                </ul>
            </div>
            
            <!-- IT Consulting -->
            <div class="group relative bg-white rounded-xl shadow-lg p-8 border border-gray-100 scroll-animate service-card" data-delay="200">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center service-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.477.859h4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">IT Consulting</h3>
                <p class="text-gray-600 mb-6 text-center">Strategic technology guidance to optimize your IT infrastructure</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Technology Assessment
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Digital Transformation
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Security Audits
                    </li>
                </ul>
            </div>
            
            <!-- Data Management -->
            <div class="group relative bg-white rounded-xl shadow-lg p-8 border border-gray-100 scroll-animate service-card" data-delay="240">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center service-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">Data Management</h3>
                <p class="text-gray-600 mb-6 text-center">Transform raw data into actionable business insights</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Database Design
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Data Analytics
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Business Intelligence
                    </li>
                </ul>
            </div>
            
            <!-- 24/7 Support -->
            <div class="group relative bg-white rounded-xl shadow-lg p-8 border border-gray-100 scroll-animate service-card" data-delay="280">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center service-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4 text-center">24/7 Support</h3>
                <p class="text-gray-600 mb-6 text-center">Round-the-clock technical assistance and customer support</p>
                <ul class="space-y-2 mb-6">
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Technical Support
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7-293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        System Monitoring
                    </li>
                    <li class="flex items-center text-sm text-gray-600">
                        <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Emergency Response
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Process Section -->
<section class="py-16 bg-gray-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate" data-delay="0">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                TechStop <span style="color: #156373;">Process</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                A proven methodology that ensures successful project delivery
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center scroll-animate process-step" data-delay="80">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center text-white font-bold text-xl step-number transition-all duration-300" style="background-color: #156373;">
                    1
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Discovery</h3>
                <p class="text-gray-600">Analyzing requirements, goals, and current infrastructure to create tailored solutions.</p>
            </div>
            
            <div class="text-center scroll-animate process-step" data-delay="120">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center text-white font-bold text-xl step-number transition-all duration-300" style="background-color: #156373;">
                    2
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Planning</h3>
                <p class="text-gray-600">Detailed project planning with timelines, milestones, and resource allocation.</p>
            </div>
            
            <div class="text-center scroll-animate process-step" data-delay="160">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center text-white font-bold text-xl step-number transition-all duration-300" style="background-color: #156373;">
                    3
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Implementation</h3>
                <p class="text-gray-600">Agile development and deployment with regular updates and client feedback.</p>
            </div>
            
            <div class="text-center scroll-animate process-step" data-delay="200">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center text-white font-bold text-xl step-number transition-all duration-300" style="background-color: #156373;">
                    4
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Support</h3>
                <p class="text-gray-600">Ongoing maintenance, monitoring, and support to ensure optimal performance.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gray-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 text-center scroll-animate cta-card" data-delay="0">
            <div class="inline-flex items-center px-4 py-2 mb-6 text-sm font-medium rounded-full scroll-animate" style="background-color: #156373; color: white;" data-delay="80">
                <span class="w-2 h-2 bg-white rounded-full mr-2"></span>
                Ready to Get Started?
            </div>
            
            <h2 class="text-3xl md:text-4xl font-bold mb-4 text-gray-900 scroll-animate" data-delay="120">
                Transform Your Business <span style="color: #156373;">Today</span>
            </h2>
            
            <p class="text-lg max-w-2xl mx-auto mb-8 text-gray-600 scroll-animate" data-delay="160">
                Partner with Tech_Stop to unlock your business potential through innovative technology solutions.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-8 scroll-animate" data-delay="200">
                <a href="{{ route('contact') }}" wire:navigate class="inline-flex items-center px-8 py-3 text-base font-semibold text-white rounded-lg cta-btn" style="background-color: #156373;">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                    Start Your Project
                </a>
            </div>
            
            <div class="flex flex-wrap justify-center items-center gap-6 text-sm text-gray-500 scroll-animate" data-delay="240">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    24h Response Time
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-2" style="color: #156373;" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                    Expert consultation
                </div>
            </div>
        </div>
    </div>
</section>
@endsection