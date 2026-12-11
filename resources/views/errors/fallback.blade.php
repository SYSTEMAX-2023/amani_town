<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error {{ $status ?? 500 }}</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; margin:0; display:grid; place-items:center; min-height:100vh; }
        .card { max-width:600px; padding:2rem; border-radius:16px; box-shadow:0 8px 30px rgba(0,0,0,.08); text-align:center; }
        .muted { color:#666; }
        a.button { display:inline-block; padding:.7rem 1rem; border-radius:10px; text-decoration:none; border:1px solid #ddd; margin:.25rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>Oops—something went wrong!</h1>
    <p class="muted">Status code: <strong>{{ $status ?? 500 }}</strong></p>
    @isset($error_id)
        <p class="muted">Reference ID: <code>{{ $error_id }}</code></p>
    @endisset
    <div style="margin-top:1rem">
        <a href="{{ url('dashboard') }}" class="button">Go Home</a>
        <a href="javascript:history.back()" class="button">Go Back</a>
    </div>
</div>
</body>
</html>
