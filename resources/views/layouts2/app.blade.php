<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#06100b">
    <meta name="description" content="@yield('meta_description', 'SPINCRASHAPK - Explore Android game APKs, referral codes, offers and Telegram updates.')">
    <title>@yield('title', 'SPINCRASHAPK')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            300: '#7ceaa5',
                            400: '#3cd67b',
                            500: '#18bb60',
                            600: '#0c974b',
                            700: '#0d773d',
                            950: '#062b18'
                        }
                    },
                    boxShadow: {
                        glow: '0 0 50px rgba(24,187,96,.18)'
                    }
                }
            }
        }
    </script>

    <style>
        body { background:#050e09; color:#ecfdf5; }
        .glass { background:rgba(255,255,255,.055); backdrop-filter:blur(16px); border:1px solid rgba(255,255,255,.09); }
        .grid-bg { background-image:linear-gradient(rgba(255,255,255,.022) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.022) 1px,transparent 1px); background-size:36px 36px; }
        .game-card { transition:.28s ease; }
        .game-card:hover { transform:translateY(-5px); border-color:rgba(60,214,123,.38); box-shadow:0 18px 60px rgba(0,0,0,.28); }
        .banner-image { transition:transform .7s ease; }
        .banner-wrap:hover .banner-image { transform:scale(1.025); }
        .ticker { display:flex; width:max-content; animation:ticker 34s linear infinite; }
        .ticker:hover { animation-play-state:paused; }
        @keyframes ticker { to { transform:translateX(-50%); } }
    </style>

    @stack('styles')
</head>
<body class="selection:bg-brand-500/30 selection:text-white">
    <div class="fixed inset-0 -z-10 grid-bg"></div>
    <div class="fixed -top-40 left-1/2 -z-10 h-[30rem] w-[30rem] -translate-x-1/2 rounded-full bg-brand-500/15 blur-3xl"></div>

    @include('partials2.header')

    <main>
        @yield('content')
    </main>

    @include('partials2.footer')

    @stack('scripts')
</body>
</html>
