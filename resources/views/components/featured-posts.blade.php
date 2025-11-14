@props(['posts', 'title' => 'Featured Articles', 'subtitle' => 'Hand-picked insights from TechStop expert'])

@if($posts && $posts->count() > 0)
<section class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">{{ $title }}</h2>
            <p class="text-lg text-gray-600">{{ $subtitle }}</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
            <x-blog-card :post="$post" />
            @endforeach
        </div>
    </div>
</section>
@endif