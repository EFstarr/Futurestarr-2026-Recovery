{{-- resources/views/vendor/l5-swagger/index.blade.php (typical) --}}
{{-- 2026 hardened: safe defaults, no hardcoded globals, avoids 500s if vars missing --}}
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  @php
    // Safe defaults to avoid undefined-variable 500s
    $docKey = $documentation ?? config('l5-swagger.default', 'default');
    $docTitle = data_get(config("l5-swagger.documentations.$docKey"), 'api.title', 'API Documentation');

    // Required by L5 Swagger; if missing, keep empty string (UI will error gracefully)
    $docsUrl = $urlToDocs ?? '';

    // Optional config params (must be valid JS values)
    $opsSorter   = $operationsSorter ?? null;
    $cfgUrl      = $configUrl ?? null;
    $validator   = $validatorUrl ?? null;

    // oauth callback route can be missing if routes not loaded in some envs
    $oauthRouteName = "l5-swagger.$docKey.oauth2_callback";
    $oauth2Redirect = \Illuminate\Support\Facades\Route::has($oauthRouteName)
      ? route($oauthRouteName)
      : url('/');

    // L5 Swagger asset helper expects ($documentation, $asset)
    $asset = fn ($file) => l5_swagger_asset($docKey, $file);
  @endphp

  <title>{{ $docTitle }}</title>

  {{-- Fonts (keep external; preconnect improves performance) --}}
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700|Source+Code+Pro:300,600|Titillium+Web:400,600,700" rel="stylesheet">

  {{-- Swagger UI CSS --}}
  <link rel="stylesheet" href="{{ $asset('swagger-ui.css') }}">

  {{-- Favicons --}}
  <link rel="icon" type="image/png" href="{{ $asset('favicon-32x32.png') }}" sizes="32x32">
  <link rel="icon" type="image/png" href="{{ $asset('favicon-16x16.png') }}" sizes="16x16">

  {{-- Minimal local styling (safe; can be moved to app-v2.css if you want) --}}
  <style>
    html { box-sizing: border-box; overflow-y: scroll; }
    *, *:before, *:after { box-sizing: inherit; }
    body { margin: 0; background: #fafafa; }
  </style>

  {{--
    NOTE:
    This Swagger page is intentionally kept as a STANDALONE bundle.
    Do NOT include app-v2 (Inertia/Vue) here unless you have a specific reason,
    to avoid double-boot / extra payload / conflicts with SwaggerUI globals.
  --}}
</head>

<body>
  {{-- SVG icons (unchanged) --}}
  <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="position:absolute;width:0;height:0">
    <defs>
      <symbol viewBox="0 0 20 20" id="unlocked">
        <path d="M15.8 8H14V5.6C14 2.703 12.665 1 10 1 7.334 1 6 2.703 6 5.6V6h2v-.801C8 3.754 8.797 3 10 3c1.203 0 2 .754 2 2.199V8H4c-.553 0-1 .646-1 1.199V17c0 .549.428 1.139.951 1.307l1.197.387C5.672 18.861 6.55 19 7.1 19h5.8c.549 0 1.428-.139 1.951-.307l1.196-.387c.524-.167.953-.757.953-1.306V9.199C17 8.646 16.352 8 15.8 8z"></path>
      </symbol>

      <symbol viewBox="0 0 20 20" id="locked">
        <path d="M15.8 8H14V5.6C14 2.703 12.665 1 10 1 7.334 1 6 2.703 6 5.6V8H4c-.553 0-1 .646-1 1.199V17c0 .549.428 1.139.951 1.307l1.197.387C5.672 18.861 6.55 19 7.1 19h5.8c.549 0 1.428-.139 1.951-.307l1.196-.387c.524-.167.953-.757.953-1.306V9.199C17 8.646 16.352 8 15.8 8zM12 8H8V5.199C8 3.754 8.797 3 10 3c1.203 0 2 .754 2 2.199V8z"/>
      </symbol>

      <symbol viewBox="0 0 20 20" id="close">
        <path d="M14.348 14.849c-.469.469-1.229.469-1.697 0L10 11.819l-2.651 3.029c-.469.469-1.229.469-1.697 0-.469-.469-.469-1.229 0-1.697l2.758-3.15-2.759-3.152c-.469-.469-.469-1.228 0-1.697.469-.469 1.228-.469 1.697 0L10 8.183l2.651-3.031c.469-.469 1.228-.469 1.697 0 .469.469.469 1.229 0 1.697l-2.758 3.152 2.758 3.15c.469.469.469 1.229 0 1.698z"/>
      </symbol>

      <symbol viewBox="0 0 20 20" id="large-arrow">
        <path d="M13.25 10L6.109 2.58c-.268-.27-.268-.707 0-.979.268-.27.701-.27.969 0l7.83 7.908c.268.271.268.709 0 .979l-7.83 7.908c-.268.271-.701.27-.969 0-.268-.269-.268-.707 0-.979L13.25 10z"/>
      </symbol>

      <symbol viewBox="0 0 20 20" id="large-arrow-down">
        <path d="M17.418 6.109c.272-.268.709-.268.979 0s.271.701 0 .969l-7.908 7.83c-.27.268-.707.268-.979 0l-7.908-7.83c-.27-.268-.27-.701 0-.969.271-.268.709-.268.979 0L10 13.25l7.418-7.141z"/>
      </symbol>

      <symbol viewBox="0 0 24 24" id="jump-to">
        <path d="M19 7v4H5.83l3.58-3.59L8 6l-6 6 6 6 1.41-1.41L5.83 13H21V7z"/>
      </symbol>

      <symbol viewBox="0 0 24 24" id="expand">
        <path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/>
      </symbol>
    </defs>
  </svg>

  <div id="swagger-ui"></div>

  {{-- Swagger UI JS (defer to avoid render-block) --}}
  <script defer src="{{ $asset('swagger-ui-bundle.js') }}"></script>
  <script defer src="{{ $asset('swagger-ui-standalone-preset.js') }}"></script>

  {{-- Init (defer-safe; runs after scripts loaded) --}}
  <script defer>
    (function () {
      function boot() {
        if (!window.SwaggerUIBundle) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const ui = SwaggerUIBundle({
          dom_id: '#swagger-ui',

          url: @json($docsUrl),
          operationsSorter: @json($opsSorter),
          configUrl: @json($cfgUrl),
          validatorUrl: @json($validator),

          oauth2RedirectUrl: @json($oauth2Redirect),

          requestInterceptor: function (request) {
            if (csrf) request.headers['X-CSRF-TOKEN'] = csrf;
            request.headers['X-Requested-With'] = 'XMLHttpRequest';
            return request;
          },

          presets: [
            SwaggerUIBundle.presets.apis,
            SwaggerUIStandalonePreset
          ],

          plugins: [
            SwaggerUIBundle.plugins.DownloadUrl
          ],

          layout: 'StandaloneLayout'
        });

        window.ui = ui;
      }

      if (document.readyState === 'complete' || document.readyState === 'interactive') {
        // give deferred vendor scripts a tick
        setTimeout(boot, 0);
      } else {
        document.addEventListener('DOMContentLoaded', boot);
      }
    })();
  </script>
</body>
</html>
