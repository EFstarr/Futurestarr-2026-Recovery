{{-- resources/views/feed.blade.php (or similar) --}}
{{-- 2026: No @vite here (RSS/XML). Keep output strict XML, no PHP short tags, no HTML center tags. --}}

@if(!empty($mess))
    {{-- If you must show an error, keep it XML-safe --}}
    {!! '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL !!}
    <rss version="2.0">
        <channel>
            <title><![CDATA[futurestarr.com]]></title>
            <link><![CDATA[https://www.futurestarr.com/feed]]></link>
            <description><![CDATA[Talent Marketplace: Buy or Sell - Mp3s,Mp4s,Photos.]]></description>
            <language>en</language>
            <pubDate>{{ now()->toRfc2822String() }}</pubDate>
            <item>
                <title><![CDATA[Feed Notice]]></title>
                <description><![CDATA[{{ $mess }}]]></description>
                <guid isPermaLink="false"><![CDATA[notice-{{ now()->timestamp }}]]></guid>
                <pubDate>{{ now()->toRfc2822String() }}</pubDate>
            </item>
        </channel>
    </rss>
@else
    {!! '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL !!}
    <rss version="2.0">
        <channel>
            <title><![CDATA[futurestarr.com]]></title>
            <link><![CDATA[https://www.futurestarr.com/feed]]></link>
            <description><![CDATA[Talent Marketplace: Buy or Sell - Mp3s,Mp4s,Photos: Sell your talent on FutureStarr.]]></description>
            <language>en</language>
            <pubDate>{{ now()->toRfc2822String() }}</pubDate>
            <lastBuildDate>{{ now()->toRfc2822String() }}</lastBuildDate>

            @php
                // Group by blog_id to avoid broken <item> nesting and repeated <comments> misuse.
                $grouped = collect($posts ?? [])->filter(fn($p) => !empty($p->blog_id))->groupBy('blog_id');
            @endphp

            @foreach($grouped as $blogId => $items)
                @php
                    $first = $items->first();
                    $link  = $first->status ?? 'https://www.futurestarr.com';
                    $messages = $items->pluck('message')->filter()->values();
                    $desc = $messages->isNotEmpty()
                        ? $messages->implode(" \n")
                        : 'New post on FutureStarr.';
                    $pub = $first->created_at ?? now();
                @endphp

                <item>
                    <title><![CDATA[{{ $blogId }}]]></title>
                    <link><![CDATA[{{ $link }}]]></link>
                    <guid isPermaLink="false"><![CDATA[blog-{{ $blogId }}]]></guid>
                    <pubDate>{{ \Illuminate\Support\Carbon::parse($pub)->toRfc2822String() }}</pubDate>
                    <description><![CDATA[{!! $desc !!}]]></description>
                </item>
            @endforeach
        </channel>
    </rss>
@endif
