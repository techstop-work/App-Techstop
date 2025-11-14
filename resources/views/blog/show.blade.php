@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title . ' | TechStop Blog')
@section('meta_description', $post->meta_description ?: $post->excerpt)

@section('content')
<article class="py-16 bg-white">
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
            <!-- Main Content -->
            <div class="lg:col-span-3">
        <nav class="mb-8">
            <ol class="flex items-center space-x-2 text-sm text-gray-500">
                <li><a href="{{ route('home') }}" class="hover:text-gray-700">Home</a></li>
                <li><span class="mx-2">/</span></li>
                <li><a href="{{ route('blog') }}" class="hover:text-gray-700">Blog</a></li>
                <li><span class="mx-2">/</span></li>
                <li class="text-gray-900">{{ $post->title }}</li>
            </ol>
        </nav>
        
        <div class="mb-8">
            <div class="flex items-center mb-4">
                <span class="px-3 py-1 text-sm font-medium rounded-full" style="background-color: #156373; color: white;">
                    {{ $post->category ? (\App\Models\Post::getCategories()[$post->category] ?? 'General') : 'General' }}
                </span>
                @if($post->is_featured)
                <span class="ml-2 px-3 py-1 text-sm font-medium bg-yellow-100 text-yellow-800 rounded-full">Featured</span>
                @endif
            </div>
            
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">{{ $post->title }}</h1>
            
            <div class="flex items-center justify-between text-gray-600 mb-6">
                <div class="flex items-center space-x-4">
                    <span class="font-medium">{{ $post->author ?? 'TechStop Team' }}</span>
                    <span>•</span>
                    <time>{{ $post->published_at->format('F j, Y') }}</time>
                    <span>•</span>
                    <span>{{ $post->reading_time }}</span>
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/>
                        <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/>
                    </svg>
                    {{ $post->views }} views
                </div>
            </div>
            
            @if($post->excerpt)
            <p class="text-xl text-gray-600 leading-relaxed">{{ $post->excerpt }}</p>
            @endif
        </div>
        
        @if($post->featured_image_url)
        <div class="mb-12">
            <img src="{{ $post->featured_image_url }}" alt="{{ $post->title }}" class="w-full h-96 object-cover rounded-xl shadow-lg featured-image" loading="eager" fetchpriority="high" width="1024" height="384" decoding="async">
        </div>
        @endif
        
        <div class="prose prose-lg max-w-none article-content">
            {!! $post->content !!}
        </div>
        
        <!-- CTA Section -->
        <div class="mt-12 p-8 bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl border border-gray-200">
            <div class="text-center">
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Ready to Transform Your Business?</h3>
                <p class="text-gray-600 mb-6 max-w-2xl mx-auto">Let TechStop help you implement the latest technology solutions to drive growth and innovation for your business.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 text-white font-semibold rounded-lg transition-colors" style="background-color: #156373;" onmouseover="this.style.backgroundColor='#124a57'" onmouseout="this.style.backgroundColor='#156373'">
                        Get Started Today
                    </a>
                    <a href="{{ route('services') }}" class="inline-flex items-center px-6 py-3 text-gray-700 font-semibold bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        View  Services
                    </a>
                </div>
            </div>
        </div>
        
                @if($post->tags)
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($post->tags as $tag)
                        <a href="{{ route('blog', ['tag' => $tag]) }}" class="px-3 py-1 text-sm bg-gray-100 text-gray-700 rounded-full hover:bg-gray-200 transition-colors tag-link">{{ $tag }}</a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-24 space-y-6">
                    <!-- Article Info Card -->
                    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background-color: #156373;">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"/>
                                    <path fill-rule="evenodd" d="M4 5a2 2 0 012-2h8a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 1a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="ml-3 text-lg font-semibold text-gray-900">Article Details</h3>
                        </div>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-sm text-gray-600">Reading Time</span>
                                <span class="text-sm font-medium text-gray-900">{{ $post->reading_time }}</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-sm text-gray-600">Published</span>
                                <span class="text-sm font-medium text-gray-900">{{ $post->published_at->format('M j, Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-sm text-gray-600">Author</span>
                                <span class="text-sm font-medium text-gray-900">{{ $post->author ?? 'TechStop Team' }}</span>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <a href="{{ route('blog') }}" class="inline-flex items-center text-sm font-medium hover:text-gray-700 transition-colors" style="color: #156373;">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                </svg>
                                Back to Blog
                            </a>
                        </div>
                    </div>
                    
                    <!-- Related Posts -->
                    @if(isset($relatedPosts) && $relatedPosts->count() > 0)
                    <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Related Articles</h3>
                        <div class="space-y-4">
                            @foreach($relatedPosts->take(3) as $relatedPost)
                            <article class="group">
                                <h4 class="text-sm font-medium text-gray-900 mb-2 line-clamp-2 group-hover:text-gray-700 transition-colors">
                                    <a href="{{ route('blog.show', $relatedPost->slug) }}">{{ $relatedPost->title }}</a>
                                </h4>
                                <div class="flex items-center text-xs text-gray-500 mb-2">
                                    <time>{{ $relatedPost->published_at->format('M j, Y') }}</time>
                                    <span class="mx-2">•</span>
                                    <span>{{ $relatedPost->reading_time }}</span>
                                </div>
                                @if($relatedPost->excerpt)
                                <p class="text-xs text-gray-600 line-clamp-2">{{ Str::limit($relatedPost->excerpt, 80) }}</p>
                                @endif
                            </article>
                            @if(!$loop->last)
                            <hr class="border-gray-100">
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                    


                </div>
            </div>
        </div>
    </div>
</article>


@endsection