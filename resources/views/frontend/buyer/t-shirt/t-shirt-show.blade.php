{{-- 2026-optimized Product (T-Shirts) Blade screen — safer defaults, cleaner markup, Vite/Ziggy friendly --}}
@extends('layouts.talent')

@section('content')
@php
  $product = $product ?? null;
  $variant = $variant ?? [];

  $genders = (array) data_get($variant, 'gender', []);
  $types   = (array) data_get($variant, 'type', []);
  $colors  = (array) data_get($variant, 'color', []);
  $sizes   = (array) data_get($variant, 'size', []);

  $price = data_get($product, 'price', 0);
  $money = fn ($v) => '$' . number_format(is_numeric($v) ? (float)$v : 0.0, 2, '.', ',');
@endphp

{{-- 2026 note:
   Fonts should ideally be loaded once in the base layout (layouts.talent) not per-page.
   Keeping here for compatibility; move to layout when ready. --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Play:wght@700&family=Russo+One&display=swap" rel="stylesheet">

<section
  class="wow fadeIn cover-background background-position-top top-space t-shirts-head"
  style="background-image:url('{{ asset('/assets/images/tshirt/fututure_tsirt.jpg') }}');"
>
  <div class="opacity-medium bg-extra-dark-gray"></div>
  <div class="container">
    <div class="row">
      <div class="col-12 display-table page-title-large">
        <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
          <h1 class="alt-font text-white font-weight-700 mb-2">FUTURE STARR</h1>
          <span class="display-block text-white alt-font">T-SHIRTS AVAILABLE</span>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="t-shirts" aria-label="T-shirt product">
  <div class="container">
    <div class="row inner-t-s">

      {{-- Product images --}}
      <div class="col-md-7 col-12">
        <div class="row">
          <div class="col-md-6 col-12 mb-3 mb-md-0">
            <img class="p-img img-fluid"
                 src="{{ asset('/assets/images/tshirt/tshirt-front-left.png') }}"
                 alt="T-shirt front view">
          </div>
          <div class="col-md-6 col-12">
            <img class="p-img img-fluid"
                 src="{{ asset('/assets/images/tshirt/tshirt-back-right.png') }}"
                 alt="T-shirt back view">
          </div>
        </div>
      </div>

      {{-- Product details / selectors --}}
      <div class="col-md-5 col-12 shirt-col-outer">
        <h2 class="head">{{ data_get($product, 'name', 'T-Shirt') }}</h2>

        @if(!empty(data_get($product,'product_info')))
          <p class="desc-h">
            <span class="font-weight-700">Details :</span>
            {{ data_get($product,'product_info') }}
          </p>
        @endif

        @if(!empty(data_get($product,'description')))
          <p class="desc-h">
            <span class="font-weight-700">Product :</span>
            {{ data_get($product,'description') }}
          </p>
        @endif

        <p class="desc-h">
          <span class="font-weight-700">Price :</span>
          <span class="t-shirt-price">{{ $money($price) }}</span>
        </p>

        {{-- 2026: wrap selections in a form for progressive enhancement --}}
        <form id="tshirt-order-form" class="swatch" method="POST" action="{{ url('buyer/t-shirt-order') }}">
          @csrf

          {{-- Hidden values for server + JS --}}
          <input type="hidden" name="product_id" value="{{ data_get($product,'id') }}">
          <input type="hidden" name="gender" id="sel-gender" value="">
          <input type="hidden" name="type" id="sel-type" value="">
          <input type="hidden" name="color" id="sel-color" value="">
          <input type="hidden" name="size" id="sel-size" value="">

          {{-- Gender --}}
          <div class="sel">
            <p class="swa-head"><span class="font-weight-700">Select</span></p>

            @if(count($genders))
              <ul class="swa-body swa-select" role="list">
                @foreach($genders as $gender)
                  <li>
                    <button type="button"
                            class="swa-btn"
                            data-select="gender"
                            data-value="{{ $gender }}"
                            aria-pressed="false">
                      {{ ucfirst($gender) }}
                    </button>
                  </li>
                @endforeach
              </ul>
            @else
              <p class="text-muted">No gender options available.</p>
            @endif
          </div>

          {{-- Type --}}
          <div class="sel">
            <p class="swa-head"><span class="font-weight-700">Choose Type</span></p>

            @if(count($types))
              <ul class="swa-body swa-neck" role="list">
                @foreach($types as $type)
                  @php
                    $img = $type === 'v_neck'
                      ? asset('/assets/images/tshirt/t-v-neck.png')
                      : asset('/assets/images/tshirt/t-round-neck.png');
                    $label = $type === 'v_neck' ? 'V-Neck' : 'Round Neck';
                  @endphp
                  <li>
                    <button type="button"
                            class="swa-btn"
                            data-select="type"
                            data-value="{{ $type }}"
                            aria-pressed="false"
                            aria-label="Select {{ $label }}">
                      <img src="{{ $img }}" alt="{{ $label }} icon">
                    </button>
                  </li>
                @endforeach
              </ul>
            @else
              <p class="text-muted">No type options available.</p>
            @endif
          </div>

          {{-- Color --}}
          <div class="sel">
            <p class="swa-head"><span class="font-weight-700">Color</span></p>

            @if(count($colors))
              <ul class="swa-body swa-color" role="list">
                @foreach($colors as $color)
                  <li>
                    <button type="button"
                            class="swa-color-btn"
                            data-select="color"
                            data-value="{{ $color }}"
                            aria-pressed="false"
                            aria-label="Select color {{ $color }}">
                      <span class="color-swatch" style="background: {{ $color }};"></span>
                    </button>
                  </li>
                @endforeach
              </ul>
            @else
              <p class="text-muted">No color options available.</p>
            @endif
          </div>

          {{-- Size --}}
          <div class="sel">
            <p class="swa-head"><span class="font-weight-700">Select Size</span></p>

            @if(count($sizes))
              <ul class="swa-body swa-size" role="list">
                @foreach($sizes as $size)
                  <li>
                    <button type="button"
                            class="swa-btn"
                            data-select="size"
                            data-value="{{ $size }}"
                            aria-pressed="false">
                      {{ strtoupper($size) }}
                    </button>
                  </li>
                @endforeach
              </ul>
            @else
              <p class="text-muted">No sizes available.</p>
            @endif
          </div>

          <div class="mt-3">
            <button type="submit"
                    class="order-shirt"
                    data-product-id="{{ data_get($product,'id') }}"
                    @disabled(empty(data_get($product,'id')))>
              Order Shirt
            </button>
          </div>
        </form>

        {{-- Minimal JS (no jQuery) to support selection UI --}}
        <script>
          (function () {
            const form = document.getElementById('tshirt-order-form');
            if (!form) return;

            const setPressed = (group, value) => {
              form.querySelectorAll(`[data-select="${group}"]`).forEach(btn => {
                const active = btn.getAttribute('data-value') === value;
                btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                btn.classList.toggle('is-selected', active);
              });
            };

            const setHidden = (group, value) => {
              const map = {
                gender: 'sel-gender',
                type: 'sel-type',
                color: 'sel-color',
                size: 'sel-size',
              };
              const input = document.getElementById(map[group]);
              if (input) input.value = value || '';
            };

            form.addEventListener('click', (e) => {
              const btn = e.target.closest('button[data-select]');
              if (!btn) return;

              e.preventDefault();
              const group = btn.getAttribute('data-select');
              const value = btn.getAttribute('data-value');

              setHidden(group, value);
              setPressed(group, value);
            });

            // Prevent submit if required selections missing (optional)
            form.addEventListener('submit', (e) => {
              const required = ['sel-gender', 'sel-type', 'sel-color', 'sel-size'];
              const missing = required.filter(id => !document.getElementById(id)?.value);
              if (missing.length) {
                e.preventDefault();
                alert('Please select gender, type, color, and size.');
              }
            });
          })();
        </script>

      </div>
    </div>
  </div>
</section>
@endsection
