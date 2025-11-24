<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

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
        'author_first_name', // Added missing field from fillable based on controller usage
        'author_last_name',  // Added missing field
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
     |  Modern Relationships (Used by New Design)                      |
     |-----------------------------------------------------------------*/

    /**
     * The category this blog belongs to.
     * Usage: BlogContent::with('category')->get();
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

    public function getBlogCatagories() 
    {
        return $this->category();
    }

    public function getBlogComments() 
    {
        return $this->comments();
    }

    public function blogAuthor() 
    {
        return $this->author();
    }

    public function blog_tag() 
    {
        return $this->hasMany(Blog_tag::class, 'blog_id', 'id');
    }
}
