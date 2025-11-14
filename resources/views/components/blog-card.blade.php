@props(['post'])

<a href="{{ route('blog.show', $post->slug) }}" class="block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden blog-card cursor-pointer group">
    @if($post->featured_image_url)
    <div class="aspect-w-16 overflow-hidden">
        <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="blog-image" loading="lazy" width="400" height="160" decoding="async" fetchpriority="low">
    </div>
    @endif
    
    <div class="p-6">
        <div class="flex items-center mb-3">
            <span class="px-2 py-1 text-xs font-medium rounded text-white" style="background-color: #156373;">
                {{ $post->category ? (\App\Models\Post::getCategories()[$post->category] ?? 'General') : 'General' }}
            </span>
            <span class="ml-2 text-sm text-gray-500">{{ $post->reading_time }}</span>
            @if($post->is_featured)
            <span class="ml-2 px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded">Featured</span>
            @endif
        </div>
        
        <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-gray-700 transition-colors">
            {{ $post->title }}
        </h3>
        
        <p class="text-gray-600 mb-4 line-clamp-2">{{ $post->excerpt }}</p>
        
        @if($post->tags)
        <div class="flex flex-wrap gap-1 mb-4">
            @foreach(array_slice($post->tags, 0, 3) as $tag)
            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded">{{ $tag }}</span>
            @endforeach
        </div>
        @endif
        
        <div class="flex items-center justify-between text-sm text-gray-500">
            <div class="flex items-center">
                <span>{{ $post->author ?? 'TechStop Team' }}</span>
                <span class="mx-2">•</span>
                <span>{{ $post->published_at->format('M j, Y') }}</span>
            </div>
            <div class="flex items-center">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                </svg>
                {{ $post->views }}
            </div>
        </div>
    </div>
</a>