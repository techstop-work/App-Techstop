<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "TechStop",
  "url": "https://techstop.pro",
  "logo": "https://techstop.pro/favicon.svg",
  "description": "TechStop is your partner for digital growth. Build faster, scale smarter, and run your business with modern web, cloud, and IT solutions.",
  "location": {
    "@type": "VirtualLocation"
  },
  "areaServed": {
    "@type": "Place",
    "name": "Worldwide"
  },
  "contactPoint": {
    "@type": "ContactPoint",
    "contactType": "customer service",
    "url": "https://techstop.pro/contact"
  },
  "sameAs": [
    "https://techstop.pro"
  ]
}
</script>

@if(request()->routeIs('home'))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "TechStop",
  "url": "https://techstop.pro",
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://techstop.pro/blog?search={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>
@endif

@if(request()->routeIs('blog.show'))
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $post->title ?? 'TechStop Blog Post' }}",
  "description": "{{ $post->excerpt ?? 'Read the latest from TechStop' }}",
  "author": {
    "@type": "Organization",
    "name": "TechStop"
  },
  "publisher": {
    "@type": "Organization",
    "name": "TechStop",
    "logo": {
      "@type": "ImageObject",
      "url": "https://techstop.pro/favicon.svg"
    }
  },
  "datePublished": "{{ isset($post) ? $post->published_at->toISOString() : now()->toISOString() }}",
  "dateModified": "{{ isset($post) ? $post->updated_at->toISOString() : now()->toISOString() }}",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  }
}
</script>
@endif