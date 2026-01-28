{{-- 2026 OPTIMIZED: search-results partial (NO @vite here; layout already loads app-v2)
   Goals:
   - remove inline styles + <br> layout hacks
   - prevent 500s from file_exists() on non-local paths
   - add accessibility + consistent markup
   - keep routes unchanged
--}}

<li class="search-results-heading" role="presentation">
    <span class="sr-only">Section:</span> Seller
    <span class="search-result-counts">({{ (int) $sellersCount }})</span>
</li>

@forelse($sellers as $user)
    @php
        $name = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
        $profileUrl = route('seller-public-profile', $user['public_profile']);

        // SAFE IMAGE RESOLVE:
        // - do NOT call file_exists() on URLs or storage paths not on local disk
        // - prefer storage/public urls; fallback to default
        $defaultAvatar = asset('assets/images/buyer/b-acount.png');

        $pic = $user->profile_pic ?? null;
        $picUrl = $defaultAvatar;

        if (!empty($pic)) {
            // If it's already a URL, use it directly; otherwise treat as public path.
            $isUrl = filter_var($pic, FILTER_VALIDATE_URL);
            $picUrl = $isUrl ? $pic : asset($pic);
        }
    @endphp

    <li class="search-results-item search-results-item--user" data-type="seller" data-user-id="{{ $user->id ?? '' }}">
        <a class="search-results-link"
           href="{{ $profileUrl }}"
           target="_blank"
           rel="noopener"
           title="{{ $name !== '' ? $name : 'Seller profile' }}">
            <span class="search-results-avatar">
                <img
                    src="{{ $picUrl }}"
                    alt="{{ $name !== '' ? $name : 'Seller' }}"
                    loading="lazy"
                    width="50"
                    height="50"
                    onerror="this.onerror=null;this.src='{{ $defaultAvatar }}';"
                >
            </span>

            <span class="search-results-label">
                {{ $name !== '' ? $name : 'Unnamed Seller' }}
            </span>
        </a>
    </li>
@empty
    <li class="search-results-error">No sellers found.</li>
@endforelse


<li class="search-results-heading" role="presentation">
    Buyer
    <span class="search-result-counts">({{ (int) $buyersCount }})</span>
</li>

@forelse($buyers as $user)
    @php
        $name = trim(($user->first_name ?? '').' '.($user->last_name ?? ''));
        $profileUrl = route('buyer-public-profile', $user['public_profile']);

        $defaultAvatar = asset('assets/images/buyer/b-acount.png');

        $pic = $user->profile_pic ?? null;
        $picUrl = $defaultAvatar;

        if (!empty($pic)) {
            $isUrl = filter_var($pic, FILTER_VALIDATE_URL);
            $picUrl = $isUrl ? $pic : asset($pic);
        }
    @endphp

    <li class="search-results-item search-results-item--user" data-type="buyer" data-user-id="{{ $user->id ?? '' }}">
        <a class="search-results-link"
           href="{{ $profileUrl }}"
           target="_blank"
           rel="noopener"
           title="{{ $name !== '' ? $name : 'Buyer profile' }}">
            <span class="search-results-avatar">
                <img
                    src="{{ $picUrl }}"
                    alt="{{ $name !== '' ? $name : 'Buyer' }}"
                    loading="lazy"
                    width="50"
                    height="50"
                    onerror="this.onerror=null;this.src='{{ $defaultAvatar }}';"
                >
            </span>

            <span class="search-results-label">
                {{ $name !== '' ? $name : 'Unnamed Buyer' }}
            </span>
        </a>
    </li>
@empty
    <li class="search-results-error">No buyers found.</li>
@endforelse


<li class="search-results-heading" role="presentation">
    Talents
    <span class="search-result-counts">({{ (int) $talentCount }})</span>
</li>

@forelse($talents as $talent)
    <li class="search-results-item search-results-item--talent" data-type="talent" data-slug="{{ $talent->slug ?? '' }}">
        <a class="search-results-link"
           href="{{ route('talent.productInfo', $talent->slug) }}"
           target="_blank"
           rel="noopener">
            <span class="search-results-label">
                {{ $talent->title ?? 'Untitled Talent' }}
            </span>
        </a>
    </li>
@empty
    <li class="search-results-error">No results found.</li>
@endforelse


<li class="search-results-heading" role="presentation">
    Categories
    <span class="search-result-counts">({{ (int) $categoriescount }})</span>
</li>

@forelse($categories as $category)
    <li class="search-results-item search-results-item--category" data-type="category" data-slug="{{ $category->slug ?? '' }}">
        <a class="search-results-link"
           href="{{ route('talent.show', $category->slug) }}"
           target="_blank"
           rel="noopener">
            <span class="search-results-label">
                {{ $category->name ?? 'Unnamed Category' }}
            </span>
        </a>
    </li>
@empty
    <li class="search-results-error">No categories found.</li>
@endforelse
