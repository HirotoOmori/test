<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Greeting App')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-950 to-slate-900 text-white">

    {{-- ナビゲーション --}}
    <nav class="border-b border-white/10 backdrop-blur-sm bg-white/5">
        <div class="max-w-4xl mx-auto px-6 py-4 flex items-center gap-8">
            <span class="text-xl font-bold tracking-tight text-purple-300">Greeting App</span>
            <a href="{{ route('persons.index') }}"
               class="text-sm text-white/70 hover:text-white transition-colors {{ request()->routeIs('persons.*') ? 'text-white font-semibold' : '' }}">
                人一覧
            </a>
            <a href="{{ route('greetings.index') }}"
               class="text-sm text-white/70 hover:text-white transition-colors {{ request()->routeIs('greetings.*') ? 'text-white font-semibold' : '' }}">
                挨拶一覧
            </a>
        </div>
    </nav>

    {{-- メインコンテンツ --}}
    <main class="max-w-4xl mx-auto px-6 py-10">
        @yield('content')
    </main>

</body>
</html>
