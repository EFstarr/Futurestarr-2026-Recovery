<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('blog_contents', function (Blueprint $table) {
            $table->id();

            // We'll make this nullable for now to avoid errors if the 'talent_catagories' table doesn't exist yet
            $table->unsignedBigInteger('cat_id')->nullable();

            $table->string('title');
            $table->string('slug')->unique();
            $table->string('canonical_url')->nullable();
            $table->string('blog_img')->nullable();
            $table->string('blog_video')->nullable();
            $table->text('content');
            $table->string('author_image')->nullable();
            $table->string('author_first_name');
            $table->string('author_last_name');
            $table->string('meta_tags')->nullable();
            $table->string('alt')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('blog_status')->default(true);
            $table->string('blog_role')->default('guest');
            $table->timestamp('date')->nullable();

            // Make this nullable to avoid foreign key issues on a fresh database
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blog_contents');
    }
};