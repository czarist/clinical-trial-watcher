<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    {{-- Applies the saved theme before the page draws (resources/js/theme.ts keeps it afterwards). --}}
    <script>
        (function () {
            var choice = null;
            try { choice = localStorage.getItem('ctw.theme'); } catch (e) {}
            var dark = choice === 'dark' || (choice !== 'light' && window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
        })();
    </script>
    <link rel="icon" type="image/svg+xml" href="/logo.svg">
    <link rel="preload" href="/fonts/public-sans/public-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.ts'])
</head>
<body>
    <div id="app">
        {{-- Shown until the web app starts (Vue replaces it), so a slow start never looks frozen. --}}
        <div class="grid min-h-dvh place-items-center" aria-busy="true">
            <div class="flex flex-col items-center gap-5">
                <img src="/logo.svg" alt="{{ config('app.name') }}" width="56" height="56" class="rounded-xl">
                <span class="size-7 animate-spin rounded-full border-3 border-line border-t-mint"></span>
            </div>
        </div>
    </div>
    <noscript>Clinical Trial Watcher needs JavaScript enabled.</noscript>
</body>
</html>
