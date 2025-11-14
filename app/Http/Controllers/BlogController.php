<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::published()->latest('published_at');
        
        if ($request->has('category')) {
            $query->byCategory($request->category);
        }
        
        if ($request->has('tag')) {
            $query->byTag($request->tag);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }
        
        $featuredPosts = Post::published()->featured()->latest('published_at')->take(3)->get();
        
        // Exclude featured posts from main posts list to avoid duplication
        if ($featuredPosts->isNotEmpty()) {
            $query->whereNotIn('id', $featuredPosts->pluck('id'));
        }
        
        $posts = $query->paginate(6);
        $recentPosts = Post::published()->latest('published_at')->take(5)->get();
        
        return view('blog', compact('posts', 'featuredPosts', 'recentPosts'));
    }
    
    public function show($slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();
        
        $post->incrementViews();
        
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->latest('published_at')
            ->take(3)
            ->get();
            
        if ($relatedPosts->count() < 3) {
            $additionalPosts = Post::published()
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id'))
                ->latest('published_at')
                ->take(3 - $relatedPosts->count())
                ->get();
            $relatedPosts = $relatedPosts->merge($additionalPosts);
        }
        
        return view('blog.show', compact('post', 'relatedPosts'));
    }
}