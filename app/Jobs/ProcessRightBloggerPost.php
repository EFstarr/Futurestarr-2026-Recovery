class ProcessRightBloggerPost implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private array $data) {}

    public function handle(): void
    {
        // 1.  Create Post model
        $post = \App\Models\Post::create([
            'title'   => $this->data['title'],
            'content' => \App\Helpers\AdSense::inject($this->data['content']),
            'status'  => 'draft'
        ]);

        // 2.  Run SEO optimiser module
        app(\App\BLOT\Modules\SEO\GoogleNewsOptimizer::class)->handle($post);

        // 3.  Auto-publish if CPC high
        if (app(\App\BLOT\Modules\Analytics\CPCSmartBoost::class)->shouldPublish($post)) {
            $post->update(['status' => 'published']);
        }

        Log::info("RightBlogger post imported (#{$post->id}).");
    }
}
