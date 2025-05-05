<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title inertia>{{ config('app.name', 'FutureStarr') }}</title>

    @if (app()->environment('local'))
        <script type="module" src="http://localhost:5173/resources/js/app.js"></script>
        <link rel="stylesheet" href="http://localhost:5173/resources/css/app.css">
    @else
        <link rel="stylesheet" href="{{ asset('build/assets/app.css') }}">
        <script type="module" src="{{ asset('build/assets/app.js') }}"></script>
    @endif

    @inertiaHead
    
    <script>
      (function () {
        var ua = window.navigator.userAgent;
        var isIE = ua.indexOf('MSIE ') > -1 || ua.indexOf('Trident/') > -1;

        if (isIE) {
          document.write(`
            <div style="
              background: #f87171;
              color: white;
              padding: 12px;
              font-family: sans-serif;
              font-size: 16px;
              text-align: center;
            ">
              🚫 FutureStarr does not support Internet Explorer.
              Please use a modern browser like Chrome, Firefox, or Edge.
            </div>
          `);
        }
      })();
    </script>
</head>
<body class="font-sans antialiased">
    @inertia
</body>
</html>