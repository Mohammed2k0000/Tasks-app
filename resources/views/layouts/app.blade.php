<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      dir="{{ in_array(app()->getLocale(), ['ar', 'fa', 'ckb', 'ku']) ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light dark">
    <title>@yield('title', config('app.name'))</title>

    {{-- Apply the saved theme before first paint, so there is no flash --}}
    <script>
        try {
            var t = localStorage.getItem('theme');
            if (t === 'light' || t === 'dark') document.documentElement.dataset.theme = t;
        } catch (e) {}
    </script>

    {{-- Inlined from resources/ so the styles ship with the views (no asset URL to fail on device) --}}
    <style>{!! file_get_contents(resource_path('css/ui.css')) !!}</style>
</head>
<body @hasSection('hide-tabs') class="no-tabs" @endif>

    <main class="screen">
        @yield('content')
    </main>

    @unless (View::hasSection('hide-tabs'))
        <x-tab-bar />
    @endunless

    <div class="toast" data-toast role="status" aria-live="polite"></div>

    <script>{!! file_get_contents(resource_path('js/ui.js')) !!}</script>
</body>
</html>
