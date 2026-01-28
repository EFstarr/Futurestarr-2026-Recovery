public function up(): void
{
    if (Schema::hasTable('blog_contents')) {
        // Table already exists; don't attempt to recreate it.
        return;
    }

    Schema::create('blog_contents', function (Blueprint $table) {
        $table->id();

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
        $table->unsignedBigInteger('created_by')->nullable();
        $table->timestamps();
    });
}
