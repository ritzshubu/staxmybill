<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="X-CSRF-TOKEN" content="{{ csrf_token() }}">
    <title>Client Portal | {{ optional($app_settings ?? null)->app_name ?? config('app.name') }}</title>
    <link rel="icon" href="{{ global_asset(upload_path('settings') . '/' . (optional($app_settings ?? null)->favicon ?? 'favicon.ico')) }}">
    <link rel="stylesheet" href="{{ global_asset('css/master.css') }}">
    <link rel="stylesheet" href="{{ global_asset('css/portal.css') }}">
</head>
<body>
  <div id="portal-app">
    <div class="portal-loading">
      <span>Loading...</span>
      <p class="portal-fallback" id="portal-fallback">If the portal does not load, run <code>npm run dev</code> or <code>npm run production</code> to build the portal assets.</p>
    </div>
  </div>
  <script>window.__PORTAL_CSRF__ = '{{ csrf_token() }}';</script>
  <script src="{{ asset('assets_super/js/portal.js') }}"></script>
  <script src="{{ global_asset('js/portal.min.js') }}"></script>
</body>
</html>
