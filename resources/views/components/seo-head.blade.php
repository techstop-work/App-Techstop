@props(['title' => 'TechStop | Web & IT Services', 'description' => 'Tech That Amplifies Your Works - Cutting-edge Web Development, Cloud Computing, IT Strategy, Virtual Assistance, and Data Management services & solutions to modernize businesses and maximize growth.', 'keywords' => 'web development services, cloud infrastructure solutions, IT consulting experts, virtual assistant services, data management systems, business technology solutions', 'canonical' => null])

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<link rel="canonical" href="{{ $canonical ?? url()->current() }}">

<!-- Hreflang for International SEO -->
<link rel="alternate" hreflang="en" href="{{ url()->current() }}">
<link rel="alternate" hreflang="en-US" href="{{ url()->current() }}">
<link rel="alternate" hreflang="en-GB" href="{{ url()->current() }}">
<link rel="alternate" hreflang="en-CA" href="{{ url()->current() }}">
<link rel="alternate" hreflang="en-AU" href="{{ url()->current() }}">
<link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

<!-- Open Graph -->
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:site_name" content="TechStop">
<meta property="og:locale" content="en_US">
<meta property="og:image" content="https://d3jlee53a2unt8.cloudfront.net/site-frotend/hero-image-Photoroom.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="TechStop - Professional Web Development & IT Services">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="https://d3jlee53a2unt8.cloudfront.net/site-frotend/hero-image-Photoroom.png">
<meta name="twitter:image:alt" content="TechStop - Professional Web Development & IT Services">

<!-- Technical SEO -->
<meta name="theme-color" content="#156373">
<meta name="msapplication-TileColor" content="#156373">
<meta name="author" content="TechStop">
<meta name="generator" content="Laravel">
<meta name="application-name" content="TechStop">
<meta name="apple-mobile-web-app-title" content="TechStop">

<!-- Preconnect for performance -->
<link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
<link rel="dns-prefetch" href="https://techstop.pro">

@php
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => 'https://techstop.pro/#organization',
                'name' => 'TechStop',
                'alternateName' => 'TechStop - Web & IT Services',
                'url' => 'https://techstop.pro',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => 'https://techstop.pro/favicon.svg',
                    'width' => 512,
                    'height' => 512
                ],
                'description' => $description,
                'foundingDate' => '2025',
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'contactType' => 'customer service',
                    'url' => 'https://techstop.pro/contact',
                    'availableLanguage' => 'English'
                ],
                'areaServed' => 'Worldwide',
                'serviceType' => ['Web Development', 'Cloud Solutions', 'IT Consulting', 'Virtual Assistance', 'Data Management'],
                'sameAs' => [
                    'https://www.linkedin.com/company/techstop',
                    'https://twitter.com/techstop'
                ],
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'US'
                ]
            ],
            [
                '@type' => 'WebSite',
                '@id' => 'https://techstop.pro/#website',
                'url' => 'https://techstop.pro',
                'name' => 'TechStop',
                'alternateName' => 'TechStop - Web & IT Services',
                'description' => $description,
                'publisher' => ['@id' => 'https://techstop.pro/#organization'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => 'https://techstop.pro/blog?search={search_term_string}',
                    'query-input' => 'required name=search_term_string'
                ]
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_filter([
                    [
                        '@type' => 'ListItem',
                        'position' => 1,
                        'name' => 'Home',
                        'item' => 'https://techstop.pro'
                    ],
                    request()->is('services') ? [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'Services',
                        'item' => 'https://techstop.pro/services'
                    ] : null,
                    request()->is('about') ? [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'About',
                        'item' => 'https://techstop.pro/about'
                    ] : null,
                    request()->is('blog*') ? [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'Blog',
                        'item' => 'https://techstop.pro/blog'
                    ] : null,
                    request()->is('contact') ? [
                        '@type' => 'ListItem',
                        'position' => 2,
                        'name' => 'Contact',
                        'item' => 'https://techstop.pro/contact'
                    ] : null
                ])
            ]
        ]
    ];
@endphp
<script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES) !!}</script>