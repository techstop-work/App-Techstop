<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class Post extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'tags',
        'category',
        'meta_title',
        'meta_description',
        'author',
        'views',
        'reading_time',
        'is_featured',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'tags' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            if (empty($post->published_at) && $post->is_published) {
                $post->published_at = now();
            }
        });
        
        static::updating(function ($post) {
            if ($post->isDirty('is_published') && $post->is_published && !$post->published_at) {
                $post->published_at = now();
            }
        });
        
        static::deleting(function ($post) {
            if ($post->featured_image && Storage::disk('s3')->exists($post->featured_image)) {
                Storage::disk('s3')->delete($post->featured_image);
            }
        });
    }
    
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
                    ->where(function($q) {
                        $q->where('published_at', '<=', now())
                          ->orWhereNull('published_at');
                    });
    }
    
    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('is_published', false);
    }
    
    public function getReadingTimeAttribute(): string
    {
        if ($this->attributes['reading_time']) {
            return $this->attributes['reading_time'] . ' min read';
        }
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200);
        return $minutes . ' min read';
    }
    
    public function incrementViews()
    {
        $this->increment('views');
    }
    
    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
    
    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }
    
    public function scopeByTag(Builder $query, string $tag): Builder
    {
        return $query->whereJsonContains('tags', $tag);
    }
    
    public function getTagsListAttribute(): string
    {
        return $this->tags ? implode(', ', $this->tags) : '';
    }
    
    public static function getCategories(): array
    {
        return [
            'web-development' => 'Web Development',
            'cloud-solutions' => 'Cloud Solutions',
            'virtual-assistance' => 'Virtual Assistance',
            'it-consulting' => 'IT Consulting',
            'data-management' => 'Data Management',
            'digital-transformation' => 'Digital Transformation',
            'cybersecurity' => 'Cybersecurity',
            'automation' => 'Automation',
            'ai-ml' => 'AI & Machine Learning',
            'mobile-development' => 'Mobile Development',
        ];
    }
    
    public static function getServiceTags(): array
    {
        return [
            'Laravel', 'PHP', 'JavaScript', 'React', 'Vue.js', 'Node.js',
            'AWS', 'Azure', 'Google Cloud', 'Docker', 'Kubernetes',
            'API Development', 'Database Design', 'DevOps', 'CI/CD',
            'E-commerce', 'CMS', 'SaaS', 'Mobile Apps', 'Progressive Web Apps',
            'SEO', 'Performance Optimization', 'Security', 'Scalability',
            'Microservices', 'Serverless', 'Machine Learning', 'AI Integration',
            'Business Intelligence', 'Data Analytics', 'Automation Tools',
            'Project Management', 'Agile Development', 'Quality Assurance'
        ];
    }
    
    public function getExcerptAttribute($value): string
    {
        if ($value) {
            return $value;
        }
        return Str::limit(strip_tags($this->content), 150);
    }
    
    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) {
            return null;
        }
        
        $disk = Storage::disk('s3');
        
        if (method_exists($disk, 'temporaryUrl')) {
            return $disk->temporaryUrl($this->featured_image, now()->addHours(1));
        }
        
        return Storage::url($this->featured_image);
    }
}
