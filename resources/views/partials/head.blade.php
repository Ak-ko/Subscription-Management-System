<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<script>
    window.__theme = {
        server: @json(auth()->user()?->prefer_theme?->value),
        saveUrl: @json(auth()->check() ? route('user.prefer-theme.update') : null),
    };
</script>

<title>
    {{ filled($title ?? null) ? $title . ' - ' . config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" href="{{ asset('favicon.webp') }}" type="image/webp">
<link rel="apple-touch-icon" href="{{ asset('subscription-dark-logo.webp') }}">

@fonts

@include('partials.theme-bootstrap')

@vite('resources/css/app.css')
@fluxAppearance
