{{-- resources/views/feed/rss.blade.php (example path) --}}
@php
    // Ensure XML-safe output + avoid invalid characters in RSS
    $siteName = config('app.name', 'FutureStarr');
    $siteUrl  = url('/');
    $feedUrl  = url('/feed');

    // RFC-2822 dates required by RSS 2.0
    $feedPubDate = now()->toRfc2822String();
@endphp
{!! '<?xml version="1.0" encoding="UTF-8"?>' . "\n" !!}
<rss version="2.0" xmlns:media="http://search.yahoo.com/mrss/">
  <channel>
    <title><![CDATA[ {{ $siteName }} ]]></title>
    <link><![CDATA[ {{ $feedUrl }} ]]></link>
    <description><![CDATA[
      Talent Marketplace: Buy or Sell - Mp3s, Mp4s, Photos. Discover and monetize talent on FutureStarr.
    ]]></description>
    <language>en</language>
    <pubDate>{{ $feedPubDate }}</pubDate>

    {{-- Optional but recommended --}}
    <lastBuildDate>{{ $feedPubDate }}</lastBuildDate>
    <generator><![CDATA[Laravel]]></generator>

    @foreach($posts as $post)
      @php
          // Prefer canonical_url when present; fall back safely
          $itemUrl = !empty($post->canonical_url) ? $post->canonical_url : $siteUrl;

          // RSS requires RFC-2822 date string
          $itemDate = !empty($post->date)
              ? \Carbon\Carbon::parse($post->date)->toRfc2822String()
              : now()->toRfc2822String();

          // Make GUID stable and unique; if you have a real canonical permalink, use that with isPermaLink=true.
          $guid = 'futurestarr-blog-' . $post->id;

          // Media thumbnail URL must be absolute for best compatibility
          $thumbUrl = null;
          if (!empty($post->blog_img)) {
              $thumbUrl = str_starts_with($post->blog_img, 'http')
                  ? $post->blog_img
                  : asset($post->blog_img);
          }

          // Avoid dumping full HTML if not needed; RSS readers can break on malformed HTML.
          // Keep a short summary; store full content on the post page.
          $plain = trim(strip_tags($post->content ?? ''));
          $summary = \Illuminate\Support\Str::limit($plain, 300);
      @endphp

      <item>
        <title><![CDATA[ {{ $post->title ?? 'Untitled' }} ]]></title>
        <link><![CDATA[ {{ $itemUrl }} ]]></link>

        {{-- Summary only to reduce RSS parsing issues --}}
        <description><![CDATA[ {{ $summary }} ]]></description>

        <category><![CDATA[ News ]]></category>
        <author><![CDATA[ {{ trim(($post->author_first_name ?? '').' '.($post->author_last_name ?? '')) }} ]]></author>

        <guid isPermaLink="false"><![CDATA[ {{ $guid }} ]]></guid>
        <pubDate>{{ $itemDate }}</pubDate>

        @if($thumbUrl)
          <media:thumbnail url="{{ $thumbUrl }}" />
        @endif
      </item>
    @endforeach
  </channel>
</rss>
