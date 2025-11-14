@extends('layouts.app')

@php
$seoTitle = 'Blog | TechStop';
$seoDescription = 'Latest technology insights, articles and best practices for modern web development, cloud computing and digital innovation.';
$seoKeywords = 'technology insights blog, web development best practices, cloud architecture guides, digital transformation strategies, business technology trends, software development tutorials';
@endphp

@section('content')
<!-- Hero Section -->
<div class="bg-gray-50 py-16 sm:py-24">
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-4xl text-center">
            <h1 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-6xl scroll-animate" data-delay="0">
                Discover the Future of
                <span class="block" style="color: #156373;">Technology</span>
            </h1>
            
            <p class="mt-6 text-lg leading-8 text-gray-600 max-w-3xl mx-auto scroll-animate" data-delay="80">
                Stay ahead with expert insights, industry analysis, and practical guidance from TechStop professionals.
            </p>
            
            <div class="mt-10 max-w-md mx-auto scroll-animate" data-delay="160">
                <form method="GET" action="{{ route('blog') }}" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search articles..." class="w-full rounded-lg border-gray-300 pl-10 pr-4 py-3 focus:border-transparent focus:ring-2" style="focus:ring-color: #156373;">
                    <svg class="absolute left-3 top-3.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>
            </div>
            
            <div class="mt-8 flex flex-wrap justify-center gap-3 scroll-animate" data-delay="240">
                <a href="{{ route('blog') }}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors tag-link {{ !request('category') && !request('search') ? 'text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}" @if(!request('category') && !request('search')) style="background-color: #156373;" @endif>
                    All Posts
                </a>
                @foreach(\App\Models\Post::getCategories() as $key => $category)
                <a href="{{ route('blog', ['category' => $key]) }}" class="px-4 py-2 rounded-full text-sm font-medium transition-colors tag-link {{ request('category') === $key ? 'text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}" @if(request('category') === $key) style="background-color: #156373;" @endif>
                    {{ $category }}
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Featured Posts -->
<x-featured-posts :posts="$featuredPosts ?? collect()" />

<!-- All Posts -->
<section class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Posts Grid -->
            <div class="lg:col-span-2">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @forelse($posts as $post)
                    <x-blog-card :post="$post" />
                    @empty
                    <div class="col-span-2 text-center py-12">
                        <p class="text-gray-500">No posts found.</p>
                    </div>
                    @endforelse
                </div>
                
                <!-- Pagination -->
                @if($posts->hasPages())
                <div class="mt-12">
                    {{ $posts->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <!-- Popular Tags -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8 sidebar-card scroll-animate" data-delay="120">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Popular Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(\App\Models\Post::getServiceTags() as $tag)
                        <a href="{{ route('blog', ['tag' => $tag]) }}" class="px-3 py-1 text-sm bg-white text-gray-700 rounded-full hover:bg-gray-100 transition-colors tag-link">
                            {{ $tag }}
                        </a>
                        @endforeach
                    </div>
                </div>
                
                <!-- Recent Posts -->
                @if(isset($recentPosts) && $recentPosts->count() > 0)
                <div class="bg-gray-50 rounded-xl p-6 sidebar-card scroll-animate" data-delay="160">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Recent Posts</h3>
                    <div class="space-y-4">
                        @foreach($recentPosts as $post)
                        <div class="flex space-x-3">
                            @if($post->featured_image_url)
                            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }} - TechStop blog post" class="w-16 h-16 object-cover rounded" loading="lazy" width="64" height="64" decoding="async">
                            @endif
                            <div class="flex-1">
                                <h4 class="text-sm font-medium text-gray-900 line-clamp-2">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-gray-700">{{ $post->title }}</a>
                                </h4>
                                <p class="text-xs text-gray-500 mt-1">{{ $post->published_at->format('M j, Y') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection