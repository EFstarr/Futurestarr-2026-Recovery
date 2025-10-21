class RightBloggerWebhookController extends Controller
{
    public function store(Request $request)
    {
        // Json comes as { "title": "...", "content": "..." }
        dispatch(new \App\Jobs\ProcessRightBloggerPost($request->all()));

        return response()->json(['status' => 'queued']);
    }
}
