{{-- resources/views/search/index.blade.php (example path) --}}
@extends('layouts.app-v2')

@section('title', 'Starr Search')

@section('content')
  <main class="container py-5" data-module="nav">
    <header class="mb-4">
      <h1 class="h2 mb-2">Starr Search</h1>
      <p class="text-muted mb-0">Search for music artists, models, influencers, and rising talent.</p>
    </header>

    {{-- 2026-ready: SEO-safe, fast, and scalable search UI shell --}}
    <section aria-label="Search" class="card p-3">
      <form
        method="GET"
        action="{{ route('search.index') }}"
        class="row g-2 align-items-center"
        role="search"
      >
        <div class="col-12 col-md-8">
          <label for="q" class="visually-hidden">Search</label>
          <input
            id="q"
            name="q"
            value="{{ request('q') }}"
            class="form-control"
            type="search"
            inputmode="search"
            autocomplete="off"
            placeholder="Search by name, category, or keyword…"
            aria-label="Search Starr Search"
          >
        </div>

        <div class="col-8 col-md-3">
          <label for="category" class="visually-hidden">Category</label>
          <select id="category" name="category" class="form-select" aria-label="Category">
            <option value="">All categories</option>
            <option value="music"  @selected(request('category')==='music')>Music</option>
            <option value="models" @selected(request('category')==='models')>Models</option>
            <option value="influencers" @selected(request('category')==='influencers')>Influencers</option>
            <option value="fitness" @selected(request('category')==='fitness')>Fitness</option>
          </select>
        </div>

        <div class="col-4 col-md-1 d-grid">
          <button class="btn btn-primary" type="submit">Go</button>
        </div>
      </form>

      <div class="mt-3 small text-muted">
        Tip: Use specific keywords (e.g., “rapper Atlanta”, “fashion model”, “voiceover”).
      </div>
    </section>

    {{-- Results placeholder (server-rendered or progressively enhanced) --}}
    <section class="mt-4" aria-label="Results">
      @if(request()->filled('q') || request()->filled('category'))
        <div class="d-flex align-items-center justify-content-between mb-2">
          <h2 class="h5 mb-0">Results</h2>
          <a class="small" href="{{ route('search.index') }}">Clear</a>
        </div>

        {{-- Keep this server-rendered for SEO; enhance with JS later if needed --}}
        @isset($results)
          @if($results->count())
            <div class="list-group">
              @foreach($results as $item)
                <a class="list-group-item list-group-item-action"
                   href="{{ $item->url ?? '#' }}">
                  <div class="d-flex w-100 justify-content-between">
                    <strong class="mb-1">{{ $item->name ?? 'Talent' }}</strong>
                    @if(!empty($item->category))
                      <span class="badge bg-secondary">{{ $item->category }}</span>
                    @endif
                  </div>
                  @if(!empty($item->subtitle))
                    <div class="small text-muted">{{ $item->subtitle }}</div>
                  @endif
                </a>
              @endforeach
            </div>

            @if(method_exists($results, 'links'))
              <div class="mt-3">
                {{ $results->links() }}
              </div>
            @endif
          @else
            <div class="alert alert-light border mt-3">
              No results found. Try different keywords.
            </div>
          @endif
        @else
          <div class="alert alert-light border mt-3">
            Search is ready. Wire your controller to pass <code>$results</code>.
          </div>
        @endisset
      @else
        <div class="alert alert-light border mt-3">
          Start typing above to find talent.
        </div>
      @endif
    </section>
  </main>
@endsection
