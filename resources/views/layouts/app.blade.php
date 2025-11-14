<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CWQD960T0S"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-CWQD960T0S');
    </script>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-head 
        :title="$seoTitle ?? 'TechStop | Web & IT Services'"
        :description="$seoDescription ?? 'Tech That Amplifies Your Works - Cutting-edge Web Development, Cloud Computing, IT Strategy, Virtual Assistance, and Data Management services & solutions to modernize businesses and maximize growth.'"
        :keywords="$seoKeywords ?? 'technology solutions, web development, cloud solutions, IT consulting, virtual assistance, data management'"
        :canonical="$canonical ?? null"
    />
    
    <link rel="icon" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/favicon (3)/favicon.ico" sizes="any">
    <link rel="icon" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/favicon (3)/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/favicon (3)/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="96x96" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/favicon (3)/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="192x192" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/favicon (3)/web-app-manifest-192x192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/favicon (3)/web-app-manifest-512x512.png">
    <link rel="manifest" href="https://d3jlee53a2unt8.cloudfront.net/site-frotend/favicon (3)/site.webmanifest">
    
    <!-- Font loading optimized in page-speed component -->
    
    @if (app()->environment('production'))
        @if (file_exists(public_path('build/manifest.json')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    @else
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    
    <x-page-speed />
    @livewireStyles
</head>
<body>
    <livewire:header />
    <livewire:sidebar />
    <main class="pt-16" role="main">
        @yield('content')
    </main>
    <livewire:footer />
    <script>let l=!1;function loadLivewire(){if(l)return;l=!0;const s=document.createElement('script');s.src='/livewire/livewire.js?id=df3a17f2';document.head.appendChild(s)}['click','scroll','keydown','touchstart'].forEach(e=>document.addEventListener(e,loadLivewire,{once:!0,passive:!0}));setTimeout(loadLivewire,3e3);</script>
    
    <!-- Optimized animations loaded from external file -->
    <script>
    // Minimal inline script to avoid blocking
    if (window.TechStopApp && window.TechStopApp.scrollAnimations) {
        window.TechStopApp.scrollAnimations.reinit();
    }
    </script>
    
    @php
        $pageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => url()->current() . '#webpage',
            'url' => url()->current(),
            'name' => $seoTitle ?? 'TechStop | Web & IT Services',
            'description' => $seoDescription ?? 'Tech That Amplifies Your Works - Cutting-edge Web Development, Cloud Computing, IT Strategy, Virtual Assistance, and Data Management services & solutions to modernize businesses and maximize growth.',
            'isPartOf' => ['@id' => 'https://techstop.pro/#website'],
            'about' => ['@id' => 'https://techstop.pro/#organization'],
            'datePublished' => '2019-01-01',
            'dateModified' => now()->toISOString()
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($pageSchema, JSON_UNESCAPED_SLASHES) !!}</script>
</body>
</html>