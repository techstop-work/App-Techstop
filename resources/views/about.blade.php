@extends('layouts.app')

@php
$seoTitle = 'About TechStop - Technology That Elevates Business Excellence';
$seoDescription = 'TechStop delivers sophisticated technology solutions with purpose and precision. Trusted partner providing web development, cloud services, and strategic IT guidance.';
$seoKeywords = 'technology company profile, enterprise IT services, reliable web development, professional cloud consulting, experienced technology team, business technology partnership';
@endphp

@section('content')
<!-- Hero Section -->
<div class="relative py-20 bg-gradient-to-br from-gray-50 to-gray-100 overflow-hidden">
    
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 relative z-10">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 mb-6 text-sm font-medium text-gray-700 bg-white rounded-full shadow-sm scroll-animate" data-delay="0">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                Technology Partner
            </div>
            
            <h1 class="text-5xl font-bold text-gray-900 mb-6 scroll-animate" data-delay="80">
                Empowering Businesses Through 
                <span style="color: #156373;">Technology</span>
            </h1>
            
            <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8 scroll-animate" data-delay="160">
                Leading technology partner specializing in comprehensive digital solutions that accelerate business growth, enhance operational efficiency, and deliver measurable results across industries.
            </p>
        </div>
    </div>
</div>

<!-- Company Story -->
<section class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="scroll-animate" data-delay="0">
                <h2 class="text-4xl font-bold text-gray-900 mb-6">
                    TechStop <span style="color: #156373;">Story</span>
                </h2>
                <p class="text-lg text-gray-600 mb-6">
                    TechStop represents the convergence of innovation and reliability in the technology services landscape. Built on a foundation of technical excellence and client success, the company has established itself as a trusted partner for businesses seeking transformative digital solutions.
                </p>
                <p class="text-gray-600 mb-8">
                    From startups to enterprise organizations, TechStop delivers comprehensive technology services including custom web development, cloud infrastructure management, strategic IT consulting, virtual assistance, data analytics, and round-the-clock technical support. Every solution is engineered for scalability, security, and sustainable business growth.
                </p>
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="text-center p-4 bg-gray-50 rounded-lg about-card">
                        <div class="text-3xl font-bold" style="color: #156373;">24/7</div>
                        <div class="text-sm text-gray-600">Support Available</div>
                    </div>
                    <div class="text-center p-4 bg-gray-50 rounded-lg about-card">
                        <div class="text-3xl font-bold" style="color: #156373;">100%</div>
                        <div class="text-sm text-gray-600">Quality Focus</div>
                    </div>
                </div>
            </div>
            
            <div class="relative scroll-animate" data-delay="120">
                <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="TechStop developers working on web development, cloud solutions and IT consulting projects" class="w-full h-96 object-cover rounded-2xl shadow-lg" loading="lazy" width="800" height="384">
            </div>
        </div>
    </div>
</section>

<!-- Mission & Values -->
<section class="py-16 bg-gray-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate" data-delay="0">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Mission & <span style="color: #156373;">Values</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Core values that shape every interaction and decision
            </p>
        </div>
        
        <div class="mb-16 scroll-animate" data-delay="80">
            <div class="bg-white rounded-2xl p-8 md:p-12 text-center shadow-lg about-card">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">TechStop Mission</h3>
                <p class="text-lg text-gray-600 max-w-4xl mx-auto">
                    Empowering organizations worldwide with cutting-edge technology solutions that bridge the gap between business objectives and digital capabilities. TechStop exists to transform complex challenges into streamlined processes, ensuring every client achieves sustainable competitive advantage through strategic technology implementation.
                </p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center p-6 bg-white rounded-xl shadow-sm value-card scroll-animate" data-delay="120">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center value-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Excellence</h3>
                <p class="text-gray-600">Commitment to superior quality through rigorous testing, best practices, and continuous improvement in every deliverable.</p>
            </div>
            
            <div class="text-center p-6 bg-white rounded-xl shadow-sm value-card scroll-animate" data-delay="160">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center value-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Client-Centric</h3>
                <p class="text-gray-600">Business success drives every decision. Solutions are tailored to specific objectives, ensuring measurable outcomes and long-term value creation.</p>
            </div>
            
            <div class="text-center p-6 bg-white rounded-xl shadow-sm value-card scroll-animate" data-delay="200">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center value-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Reliability</h3>
                <p class="text-gray-600">Unwavering dependability through robust infrastructure, proactive monitoring, and guaranteed 99.9% uptime with continuous support.</p>
            </div>
            
            <div class="text-center p-6 bg-white rounded-xl shadow-sm value-card scroll-animate" data-delay="240">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center value-icon" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Innovation</h3>
                <p class="text-gray-600">Forward-thinking approach leveraging emerging technologies and industry best practices to deliver future-ready solutions.</p>
            </div>
        </div>
    </div>
</section>

<!-- What Sets TechStop Apart -->
<section class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate" data-delay="0">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                What Sets TechStop <span style="color: #156373;">Apart</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Quantifiable benefits and competitive advantages that position TechStop as the preferred technology partner
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center p-8 border border-gray-200 rounded-xl metric-card scroll-animate" data-delay="80">
                <div class="text-4xl font-bold mb-2" style="color: #156373;">100%</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Quality Assurance</h3>
                <p class="text-gray-600">Zero-compromise approach to quality with multi-stage testing, code reviews, and performance optimization protocols.</p>
            </div>
            
            <div class="text-center p-8 border border-gray-200 rounded-xl metric-card scroll-animate" data-delay="120">
                <div class="text-4xl font-bold mb-2" style="color: #156373;">∞</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Technology Leadership</h3>
                <p class="text-gray-600">Continuous investment in emerging technologies, certifications, and industry expertise to deliver cutting-edge solutions.</p>
            </div>
            
            <div class="text-center p-8 border border-gray-200 rounded-xl metric-card scroll-animate" data-delay="160">
                <div class="text-4xl font-bold mb-2" style="color: #156373;">99.9%</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Service Reliability</h3>
                <p class="text-gray-600">Enterprise-grade infrastructure with redundant systems, automated monitoring, and proactive maintenance ensuring maximum availability.</p>
            </div>
            
            <div class="text-center p-8 border border-gray-200 rounded-xl metric-card scroll-animate" data-delay="200">
                <div class="text-4xl font-bold mb-2" style="color: #156373;">24/7</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Global Support</h3>
                <p class="text-gray-600">Comprehensive technical assistance across time zones with dedicated support teams and rapid emergency response protocols.</p>
            </div>
            
            <div class="text-center p-8 border border-gray-200 rounded-xl metric-card scroll-animate" data-delay="240">
                <div class="text-4xl font-bold mb-2" style="color: #156373;">48hrs</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Rapid Deployment</h3>
                <p class="text-gray-600">Streamlined onboarding process and agile methodologies enable swift project initiation and accelerated time-to-market.</p>
            </div>
            
            <div class="text-center p-8 border border-gray-200 rounded-xl metric-card scroll-animate" data-delay="280">
                <div class="text-4xl font-bold mb-2" style="color: #156373;">5+</div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Proven Expertise</h3>
                <p class="text-gray-600">Extensive experience across diverse industries and technologies, delivering successful outcomes for complex business challenges.</p>
            </div>
        </div>
    </div>
</section>

<!-- Comprehensive Services Overview -->
<section class="py-16 bg-gray-50">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate" data-delay="0">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Complete Technology <span style="color: #156373;">Ecosystem</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                End-to-end technology solutions designed to accelerate digital transformation and drive sustainable business growth
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
            <!-- Development & Engineering -->
            <div class="bg-white rounded-2xl p-8 shadow-lg about-card scroll-animate" data-delay="80">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mr-4" style="background-color: #156373;">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Development & Engineering</h3>
                </div>
                <p class="text-gray-600 mb-4">
                    Custom web applications, e-commerce platforms, and responsive websites built with modern frameworks and optimized for performance, security, and scalability.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Full-stack web development
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        E-commerce solutions
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Mobile-responsive design
                    </li>
                </ul>
            </div>
            
            <!-- Cloud & Infrastructure -->
            <div class="bg-white rounded-2xl p-8 shadow-lg about-card scroll-animate" data-delay="120">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mr-4" style="background-color: #156373;">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5.5 16a3.5 3.5 0 01-.369-6.98 4 4 0 117.753-1.977A4.5 4.5 0 1113.5 16h-8z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Cloud & Infrastructure</h3>
                </div>
                <p class="text-gray-600 mb-4">
                    Scalable cloud solutions, migration services, and infrastructure management that grow with business needs while maintaining security and cost-effectiveness.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Cloud migration & setup
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Infrastructure optimization
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Security implementation
                    </li>
                </ul>
            </div>
            
            <!-- Strategic Consulting -->
            <div class="bg-white rounded-2xl p-8 shadow-lg about-card scroll-animate" data-delay="160">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mr-4" style="background-color: #156373;">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M11 3a1 1 0 10-2 0v1a1 1 0 102 0V3zM15.657 5.757a1 1 0 00-1.414-1.414l-.707.707a1 1 0 001.414 1.414l.707-.707zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM5.05 6.464A1 1 0 106.464 5.05l-.707-.707a1 1 0 00-1.414 1.414l.707.707zM5 10a1 1 0 01-1 1H3a1 1 0 110-2h1a1 1 0 011 1zM8 16v-1h4v1a2 2 0 11-4 0zM12 14c.015-.34.208-.646.477-.859a4 4 0 10-4.954 0c.27.213.462.519.477.859h4z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Strategic Consulting</h3>
                </div>
                <p class="text-gray-600 mb-4">
                    Technology assessments, digital transformation roadmaps, and strategic guidance to align IT investments with business objectives and competitive positioning.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Technology assessments
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Digital transformation
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Security audits
                    </li>
                </ul>
            </div>
            
            <!-- Business Support -->
            <div class="bg-white rounded-2xl p-8 shadow-lg about-card scroll-animate" data-delay="200">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mr-4" style="background-color: #156373;">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Business Support</h3>
                </div>
                <p class="text-gray-600 mb-4">
                    Professional virtual assistance, data management, and 24/7 technical support services that streamline operations and enhance productivity.
                </p>
                <ul class="space-y-2 text-sm text-gray-600">
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Virtual assistance services
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Data analytics & insights
                    </li>
                    <li class="flex items-center">
                        <span class="w-2 h-2 rounded-full mr-3" style="background-color: #156373;"></span>
                        Round-the-clock support
                    </li>
                </ul>
            </div>
        </div>
        

    </div>
</section>

<!-- Why Choose TechStop -->
<section class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-16 scroll-animate" data-delay="0">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">
                Why Choose <span style="color: #156373;">TechStop</span>
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Strategic advantages that make TechStop the preferred technology partner
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center p-6 bg-gray-50 rounded-xl value-card scroll-animate" data-delay="80">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Quality Focused</h3>
                <p class="text-gray-600">Commitment to excellence with rigorous testing and best practices in every project delivery.</p>
            </div>
            
            <div class="text-center p-6 bg-gray-50 rounded-xl value-card scroll-animate" data-delay="120">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Rapid Implementation</h3>
                <p class="text-gray-600">Agile development processes and streamlined workflows ensure faster time-to-market.</p>
            </div>
            
            <div class="text-center p-6 bg-gray-50 rounded-xl value-card scroll-animate" data-delay="160">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Scalable Solutions</h3>
                <p class="text-gray-600">Future-ready architecture that adapts and grows with evolving business needs.</p>
            </div>
            
            <div class="text-center p-6 bg-gray-50 rounded-xl value-card scroll-animate" data-delay="200">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Security First</h3>
                <p class="text-gray-600">Enterprise-grade security measures integrated into every solution and process.</p>
            </div>
            
            <div class="text-center p-6 bg-gray-50 rounded-xl value-card scroll-animate" data-delay="240">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Dedicated Support</h3>
                <p class="text-gray-600">Personalized attention with dedicated project managers and continuous communication.</p>
            </div>
            
            <div class="text-center p-6 bg-gray-50 rounded-xl value-card scroll-animate" data-delay="280">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background-color: #156373;">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4zM18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">Cost Effective</h3>
                <p class="text-gray-600">Transparent pricing with maximum value delivery and no hidden costs or surprises.</p>
            </div>
        </div>
    </div>
</section>


@endsection