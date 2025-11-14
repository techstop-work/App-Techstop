@extends('layouts.app')

@php
$seoTitle = 'TechStop - Web Development & IT Solutions';
$seoDescription = 'TechStop is your partner for digital growth. Build faster, scale smarter, and run your business with modern web, cloud, and IT solutions.';
$seoKeywords = 'web development services, cloud infrastructure solutions, IT consulting experts, virtual assistant services, data management systems, business technology solutions, digital transformation consulting, enterprise software development';
@endphp

@section('content')

@livewire('toast-notification')

@if(session('toast'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            showToast('{{ session('toast') }}');
        });
    </script>
@endif

<div class="relative bg-gray-50">
    <div class="absolute bottom-0 right-0 overflow-hidden lg:inset-y-0">
        <img class="w-auto h-full" 
             src="https://d3jlee53a2unt8.cloudfront.net/site-frotend/background-pattern.png" 
             alt="TechStop background pattern" 
             width="800" height="600"
             fetchpriority="high" 
             decoding="async" />
    </div>



    <section class="relative py-12 sm:py-16 lg:pt-20 lg:pb-36 overflow-hidden">
        
        <div class="px-4 mx-auto sm:px-6 lg:px-8 max-w-7xl relative z-10">
            <div class="grid grid-cols-1 gap-y-8 lg:items-center lg:grid-cols-2 sm:gap-y-20 xl:grid-cols-5">
                <div class="text-center xl:col-span-2 lg:text-left md:px-16 lg:px-0">
                    <div class="max-w-sm mx-auto sm:max-w-md md:max-w-full">
                        <!-- Animated badge -->
                        <div class="inline-flex items-center px-4 py-2 mb-6 text-sm font-medium text-gray-700 bg-gray-100 rounded-full animate-fade-in-up" style="animation-delay: 0.1s;">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                            Professional Tech Solutions
                        </div>
                        
                        <h1 class="text-4xl font-bold leading-tight text-gray-900 sm:text-5xl sm:leading-tight lg:text-6xl lg:leading-tight font-pj animate-fade-in-up" style="animation-delay: 0.2s;">
                            <span class="sr-only">TechStop Web Development, Cloud Solutions & IT Consulting - </span>Start. Scale. <span class="relative">
                                <span style="color: #156373;">Succeed.</span>
                                <div class="absolute -bottom-2 left-0 w-full h-1 transform scale-x-0 animate-scale-x" style="background: linear-gradient(to right, #5e7082, #071013); animation-delay: 0.8s;"></div>
                            </span>
                        </h1>
                        
                        <p class="mt-6 text-lg text-gray-600 font-pj animate-fade-in-up" style="animation-delay: 0.3s;">Enterprise-grade technology solutions that drive real business growth.</p>

                        <!-- Animated service tags -->
                        <div class="mt-8 flex flex-wrap justify-center lg:justify-start gap-3 animate-fade-in-up" style="animation-delay: 0.4s;">
                            <span class="px-3 py-1 text-sm bg-white rounded-full shadow-sm border hover:shadow-md transition-shadow duration-200">Web Development</span>
                            <span class="px-3 py-1 text-sm bg-white rounded-full shadow-sm border hover:shadow-md transition-shadow duration-200">Virtual Assistance</span>
                            <span class="px-3 py-1 text-sm bg-white rounded-full shadow-sm border hover:shadow-md transition-shadow duration-200">Cloud Solutions</span>
                            <span class="px-3 py-1 text-sm bg-white rounded-full shadow-sm border hover:shadow-md transition-shadow duration-200">IT Consulting</span>
                            <span class="px-3 py-1 text-sm bg-white rounded-full shadow-sm border hover:shadow-md transition-shadow duration-200">Data management</span>
                        </div>
                    </div>

                    <div class="mt-10 sm:flex sm:items-center sm:justify-center lg:justify-start sm:space-x-5 lg:mt-12 animate-fade-in-up" style="animation-delay: 0.5s;">
                        <a
                            href="{{ route('contact') }}"
                            wire:navigate
                            title=""
                            class="inline-flex items-center px-8 py-3 text-base font-semibold text-white transition-all duration-200 rounded-lg hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2" style="background-color: #156373;"
                            role="button"
                        >
                            Get Started
                        </a>

                        <a
                            href="{{ route('about') }}"
                            wire:navigate
                            title=""
                            class="inline-flex items-center px-8 py-3 mt-4 text-base font-semibold transition-all duration-200 bg-white rounded-lg sm:mt-0 hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-offset-2" style="color: #156373; border: 2px solid #5e7082;"
                            role="button"
                        >
                            Learn More
                        </a>
                    </div>
                </div>

                <div class="xl:col-span-3 animate-fade-in-right" style="animation-delay: 0.6s;">
                    <div class="relative max-w-none">
                        <img class="w-full h-auto object-contain hover:scale-105 transition-transform duration-500" 
                             src="https://d3jlee53a2unt8.cloudfront.net/site-frotend/hero-image-Photoroom.png" 
                             alt="TechStop technology solutions illustration" 
                             width="800" height="600" 
                             loading="eager" 
                             fetchpriority="high" 
                             decoding="async" />

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<section class="py-12 bg-gray-50 sm:py-16 lg:py-20">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" data-animation="fade-up">
            <h2 class="text-3xl font-bold leading-tight sm:text-4xl xl:text-5xl font-pj" style="color: #071013;">Comprehensive <span style="color: #156373;">Tech Solutions</span></h2>
            <p class="mt-4 text-base leading-7 text-gray-600 sm:mt-8 font-pj">Empowering businesses with innovative technology solutions that transform ideas into reality</p>
        </div>

        <div class="w-full mt-10 sm:mt-16 lg:mt-20">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6"> 
            <div class="w-full scroll-animate" data-animation="fade-up" data-delay="80">
                <div class="relative h-full tech-card">
                    <span class="absolute top-0 left-0 w-full h-full mt-1 ml-1 rounded-lg tech-shadow" style="background-color: #156373;"></span>
                    <div class="relative h-full p-5 bg-white border-2 rounded-lg" style="border-color: #156373;">
                        <div class="flex items-center -mt-1">
                            <h3 class="my-2 ml-3 text-lg font-bold text-gray-800">Web Development</h3>
                        </div>
                        <p class="mt-3 mb-1 text-xs font-medium uppercase" style="color: #156373;">------------</p>
                        <p class="mb-2 text-gray-600">Custom web applications and responsive websites that deliver exceptional user experiences and drive business growth.</p>
                    </div>
                </div>
            </div>
            <div class="w-full scroll-animate" data-animation="fade-up" data-delay="120">
                <div class="relative h-full tech-card">
                    <span class="absolute top-0 left-0 w-full h-full mt-1 ml-1 rounded-lg tech-shadow" style="background-color: #243749ff;"></span>
                    <div class="relative h-full p-5 bg-white border-2 rounded-lg" style="border-color: #617488ff;">
                        <div class="flex items-center -mt-1">
                            <h3 class="my-2 ml-3 text-lg font-bold text-gray-800">Cloud Solutions</h3>
                        </div>
                        <p class="mt-3 mb-1 text-xs font-medium uppercase" style="color: #5e7082;">------------</p>
                        <p class="mb-2 text-gray-600">Scalable cloud infrastructure and migration services that reduce costs while improving performance and security.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="w-full scroll-animate" data-animation="fade-up" data-delay="160">
                <div class="relative h-full tech-card">
                    <span class="absolute top-0 left-0 w-full h-full mt-1 ml-1 rounded-lg tech-shadow" style="background-color: #aeb6c1;"></span>
                    <div class="relative h-full p-5 bg-white border-2 rounded-lg" style="border-color: #aeb6c1;">
                        <div class="flex items-center -mt-1">
                            <h3 class="my-2 ml-3 text-lg font-bold text-gray-800">Virtual Assistance</h3>
                        </div>
                        <p class="mt-3 mb-1 text-xs font-medium uppercase" style="color: #2a492aff;">------------</p>
                        <p class="mb-2 text-gray-600">Professional remote support services that handle administrative tasks, allowing you to focus on core business activities.</p>
                    </div>
                </div>
            </div>
            <div class="w-full scroll-animate" data-animation="fade-up" data-delay="200">
                <div class="relative h-full tech-card">
                    <span class="absolute top-0 left-0 w-full h-full mt-1 ml-1 rounded-lg tech-shadow" style="background-color: #172d35ff;"></span>
                    <div class="relative h-full p-5 bg-white border-2 rounded-lg" style="border-color: #071013;">
                        <div class="flex items-center -mt-1">
                            <h3 class="my-2 ml-3 text-lg font-bold text-gray-800">IT Consulting</h3>
                        </div>
                        <p class="mt-3 mb-1 text-xs font-medium uppercase" style="color: #071013;">------------</p>
                        <p class="mb-2 text-gray-600">Strategic technology guidance and expert advice to optimize your IT infrastructure and digital transformation initiatives.</p>
                    </div>
                </div>
            </div>
            <div class="w-full scroll-animate" data-animation="fade-up" data-delay="240">
                <div class="relative h-full tech-card">
                    <span class="absolute top-0 left-0 w-full h-full mt-1 ml-1 rounded-lg tech-shadow" style="background-color: #156373;"></span>
                    <div class="relative h-full p-5 bg-white border-2 rounded-lg" style="border-color: #156373;">
                        <div class="flex items-center -mt-1">
                            <h3 class="my-2 ml-3 text-lg font-bold text-gray-800">Data management</h3>
                        </div>
                        <p class="mt-3 mb-1 text-xs font-medium uppercase" style="color: #156373;">------------</p>
                        <p class="mb-2 text-gray-600">Comprehensive data organization, storage, and analytics solutions that turn information into actionable business insights.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- Featured Blog Section -->
<x-featured-posts :posts="$featuredPosts ?? collect()" title="Latest Insights" />

@if(isset($featuredPosts) && $featuredPosts->count() > 0)
<div class="text-center pb-16">
    <a href="{{ route('blog') }}" wire:navigate class="inline-flex items-center px-6 py-3 text-base font-semibold text-white rounded-lg transition-all duration-200 hover:opacity-90" style="background-color: #156373;">
        View All Articles
        <svg class="w-5 h-5 ml-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
        </svg>
    </a>
</div>
@endif

<!-- Stats Section -->
<section class="py-16 sm:py-20 lg:py-24" style="background-color: #071013;">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-12 scroll-animate" data-delay="0">
            <h2 class="text-3xl font-bold leading-tight text-white sm:text-4xl xl:text-5xl font-pj">Expertise & Dedication in <span style="color: #4ECDC4;">Every Project.</span> </h2>
            <p class="mt-4 text-base leading-7 text-gray-300 sm:mt-8 font-pj">What Tech_Stop bring to every project and partnership</p>
        </div>
        
        <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
            <div class="text-center scroll-animate stats-card" data-delay="80">
                <div class="text-4xl font-bold text-white sm:text-5xl xl:text-6xl font-pj">100%</div>
                <p class="mt-2 text-sm font-medium uppercase tracking-wider" style="color: #4ECDC4;">Quality</p>
                <p class="mt-1 text-gray-400 text-sm">Cutting-edge tech stack mastery</p>
            </div>
            <div class="text-center scroll-animate stats-card" data-delay="120">
                <div class="text-4xl font-bold text-white sm:text-5xl xl:text-6xl font-pj">5+</div>
                <p class="mt-2 text-sm font-medium uppercase tracking-wider" style="color: #4ECDC4;">Years </p>
                <p class="mt-1 text-gray-400 text-sm">Proven track record in tech</p>
            </div>
            <div class="text-center scroll-animate stats-card" data-delay="160">
                <div class="text-4xl font-bold text-white sm:text-5xl xl:text-6xl font-pj">99.9%</div>
                <p class="mt-2 text-sm font-medium uppercase tracking-wider" style="color: #4ECDC4;">Uptime SLA</p>
                <p class="mt-1 text-gray-400 text-sm">Reliable service availability</p>
            </div>
            <div class="text-center scroll-animate stats-card" data-delay="200">
                <div class="text-4xl font-bold text-white sm:text-5xl xl:text-6xl font-pj">24/7</div>
                <p class="mt-2 text-sm font-medium uppercase tracking-wider" style="color: #4ECDC4;">Support</p>
                <p class="mt-1 text-gray-400 text-sm">Always here when needed</p>
            </div>
        </div>
    </div>
</section>

<section class="py-12 bg-white sm:py-16 lg:py-20">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center scroll-animate" data-delay="0">
            <h2 class="text-3xl font-bold leading-tight sm:text-4xl xl:text-5xl font-pj" style="color: #071013;">Why Choose <span style="color: #156373;">Tech_Stop</span></h2>
            <p class="mt-4 text-base leading-7 text-gray-600 sm:mt-8 font-pj">Tech_Stop brings expertise, innovation, tailored solutions, efficiency, and a commitment to sustained success</p>
        </div>

        <div class="grid grid-cols-1 mt-10 text-center sm:mt-16 sm:grid-cols-2 sm:gap-x-12 gap-y-12 md:grid-cols-3 md:gap-0 xl:mt-24">
            <div class="md:p-8 lg:p-14 scroll-animate feature-card" data-delay="80">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center feature-icon transition-all duration-300" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 font-pj">Modern Web Development</h3>
                <p class="mt-5 text-base text-gray-600 font-pj">Responsive, fast-loading websites built with the latest frameworks and technologies.</p>
            </div>

            <div class="md:p-8 lg:p-14 md:border-l md:border-gray-200 scroll-animate feature-card" data-delay="120">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center feature-icon transition-all duration-300" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 font-pj">Professional Virtual Assistance</h3>
                <p class="mt-5 text-base text-gray-600 font-pj">Dedicated virtual assistant to streamline your workflow and boost productivity.</p>
            </div>

            <div class="md:p-8 lg:p-14 md:border-l md:border-gray-200 scroll-animate feature-card" data-delay="160">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center feature-icon transition-all duration-300" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 font-pj">Scalable Cloud Solutions</h3>
                <p class="mt-5 text-base text-gray-600 font-pj">Secure, cost-effective cloud infrastructure that grows with your business needs.</p>
            </div>

            <div class="md:p-8 lg:p-14 md:border-t md:border-gray-200 scroll-animate feature-card" data-delay="200">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center feature-icon transition-all duration-300" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.477.859h4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 font-pj">Strategic IT Consulting</h3>
                <p class="mt-5 text-base text-gray-600 font-pj">Expert guidance to optimize your technology infrastructure and digital transformation.</p>
            </div>

            <div class="md:p-8 lg:p-14 md:border-l md:border-gray-200 md:border-t scroll-animate feature-card" data-delay="240">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center feature-icon transition-all duration-300" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 font-pj">Smart Data Management</h3>
                <p class="mt-5 text-base text-gray-600 font-pj">Transform raw data into actionable business insights with advanced analytics solutions.</p>
            </div>
            
            <div class="md:p-8 lg:p-14 md:border-l md:border-gray-200 md:border-t scroll-animate feature-card" data-delay="280">
                <div class="w-16 h-16 mx-auto mb-6 rounded-full flex items-center justify-center feature-icon transition-all duration-300" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 font-pj">Reliable 24/7 Support</h3>
                <p class="mt-5 text-base text-gray-600 font-pj">Round-the-clock technical assistance and customer support to keep your systems running smoothly.</p>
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

<!-- Contact Form Section -->

<livewire:contact-section />

<livewire:faq-section />

@endsection

<style>
@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fade-in-right {
    from {
        opacity: 0;
        transform: translateX(30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes scale-x {
    from {
        transform: scaleX(0);
    }
    to {
        transform: scaleX(1);
    }
}

@keyframes scroll-fade-up {
    from {
        opacity: 0;
        transform: translateY(50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.8s ease-out forwards;
    opacity: 0;
}

.animate-fade-in-right {
    animation: fade-in-right 0.8s ease-out forwards;
    opacity: 0;
}

.animate-scale-x {
    animation: scale-x 0.6s ease-out forwards;
}

.scroll-animate {
    opacity: 0;
    transform: translateY(50px);
    transition: all 0.8s ease-out;
}

.scroll-animate.animate {
    opacity: 1;
    transform: translateY(0);
}
</style>

<!-- Scroll animations handled in layout -->