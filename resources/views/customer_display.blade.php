<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Customer Display</title>
    <link rel="icon" href="{{ global_asset(upload_path('settings') . '/' . (($app_settings->favicon ?? null) ?: 'favicon.ico')) }}">
    <link rel="stylesheet" href="{{ url('css/customer-display.css') }}">
</head>
<body class="cd-shell-page">
  <div id="customer-display" class="cd-root">
    <!-- Vue app mounts here -->
  </div>
  <script>
    window.__APP_LOGO__ = '{{ global_asset(upload_path('settings') . '/' . (($app_settings->logo ?? null) ?: 'logo.png')) }}';
  </script>
  <script src="/js/customer-display.min.js"></script>
</body>
</html>


