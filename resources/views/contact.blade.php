@extends('layouts.app')

@php
$seoTitle = 'Connect with TechStop - Where Technology Meets Purpose';
$seoDescription = 'Start your digital transformation with TechStop. Expert consultation for web development, cloud solutions, IT strategy, and business technology needs.';
$seoKeywords = 'technology consultation request, web development inquiry, cloud solutions quote, IT consulting contact, free business technology assessment, professional development services';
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

<!-- Hero Section -->
<div class="relative py-20 bg-gradient-to-br from-gray-50 to-gray-100 overflow-hidden">
    
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8 relative z-10">
        <div class="text-center">
            <div class="inline-flex items-center px-4 py-2 mb-6 text-sm font-medium text-gray-700 bg-white rounded-full shadow-sm scroll-animate" data-delay="0">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                Ready to Help
            </div>
            
            <h1 class="text-5xl font-bold text-gray-900 mb-6 scroll-animate" data-delay="80">
                Let's Start Your 
                <span style="color: #156373;">Digital Journey</span>
            </h1>
            
            <p class="text-xl text-gray-600 max-w-3xl mx-auto mb-8 scroll-animate" data-delay="160">
                Ready to transform your business? Connect with TechStop and discover how technology solutions can help achieve your business goals.
            </p>
        </div>
    </div>
</div>

<livewire:contact-section />

<livewire:faq-section />

@endsection