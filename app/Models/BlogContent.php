<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

// Import related models to ensure Laravel finds them
use App\Models\User;
use App\Models\TalentCatagory;
use App\Models\BlogComment;
use App\Models\Blog_tag;

class BlogContent extends Model
{
    protected $fillable = [
        'cat_id', 
        'title', 
        'slug', 
        'canonical_url', 
        'blog_img', 
        'blog_video', 
        'content',
        'alt', 
        'author_image', 
        'author_first_name',
        'author_last_name',
        'meta_tags', 
        'meta_keywords', 
        'meta_description', 
        'blog_status',
        'blog_role', 
        'date', 
        'views', 
        'created_by', 
        'updated_by'
    ];

    protected $casts = [
        'views' => 'integer',
        'blog_status' => 'boolean',
        'date' => 'datetime',
    ];

    /* -----------------------------------------------------------------
     |  Modern Relationships (Used by New Design & Optimizations)      |
     |-----------------------------------------------------------------*/

    /**
     * The category this blog belongs to.
     * Fixes the "Call to undefined relationship [category]" error.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TalentCatagory::class, 'cat_id');
    }

    /**
     * The author of the blog post.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Active comments for this post.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'blog_id')->where('status', 1);
    }

    /* -----------------------------------------------------------------
     |  Scopes (For Cleaner Controllers)                               |
     |-----------------------------------------------------------------*/

    /**
     * Scope a query to only include published blogs.
     * Usage: BlogContent::published()->get();
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('blog_status', 1);
    }

    /* -----------------------------------------------------------------
     |  Legacy Relationships (Kept for Backward Compatibility)         |
     |-----------------------------------------------------------------*/

    public function getBlogCatagories(): BelongsTo
    {
        return $this->category();
    }

    public function getBlogComments(): HasMany
    {
        return $this->comments();
    }

    public function blogAuthor(): BelongsTo
    {
        return $this->author();
    }

    public function blog_tag(): HasMany
    {
        // Assuming 'Blog_tag' model exists as App\Models\Blog_tag
        return $this->hasMany(Blog_tag::class, 'blog_id', 'id');
    }
}
