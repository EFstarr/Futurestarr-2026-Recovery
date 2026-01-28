<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

// Import models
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
     |  Relationships
     |-----------------------------------------------------------------*/

    /**
     * The category this blog belongs to.
     * Note: We use 'cat_id' as the foreign key.
     */
    public function category(): BelongsTo
    {
        // If you ever migrate the live server to use PostCategory, change this class.
        // For now, we stick to TalentCatagory to match your local migrations.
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

    /**
     * Blog tags.
     */
    public function blog_tag(): HasMany
    {
        return $this->hasMany(Blog_tag::class, 'blog_id', 'id');
    }

    /* -----------------------------------------------------------------
     |  Scopes
     |-----------------------------------------------------------------*/

    /**
     * Scope a query to only include published blogs.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('blog_status', 1);
    }

    /* -----------------------------------------------------------------
     |  Legacy Methods (Aliases for Backward Compatibility)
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
}
