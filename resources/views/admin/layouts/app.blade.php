<!doctype html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') · Atelier Admin</title>
    <script>
        if (localStorage.getItem('admin-theme') === 'dark') document.documentElement.classList.add('dark');
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#f6f7f3] font-sans text-ink antialiased dark:bg-[#111814] dark:text-slate-100">
    @include('admin.partials.sidebar')

    <div class="min-h-screen lg:pl-72">
        <header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200/80 bg-white/90 px-4 backdrop-blur-xl dark:border-white/10 dark:bg-[#111814]/90 sm:px-7 lg:px-10">
            <div class="flex min-w-0 items-center gap-3">
                <button id="sidebar-toggle" type="button" class="grid size-10 shrink-0 place-items-center rounded-xl border border-slate-200 text-slate-600 lg:hidden dark:border-white/10 dark:text-slate-200" aria-label="Open navigation">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <div class="min-w-0">
                    <p class="truncate text-xs font-medium text-slate-500 dark:text-slate-400">Atelier / <span class="text-moss dark:text-lime">@yield('eyebrow', 'Workspace')</span></p>
                    <h1 class="truncate text-lg font-semibold tracking-tight sm:text-xl">@yield('title', 'Overview')</h1>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <button id="theme-toggle" type="button" class="grid size-10 place-items-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-50 dark:border-white/10 dark:text-slate-200 dark:hover:bg-white/5" aria-label="Toggle dark mode">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5 dark:hidden" aria-hidden="true"><path d="M12 3v2m0 14v2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42M3 12h2m14 0h2M5.64 18.36l1.42-1.42m9.88-9.88 1.42-1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" /></svg>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="hidden size-5 dark:block" aria-hidden="true"><path d="M20.2 15.1A8.5 8.5 0 0 1 8.9 3.8 8.5 8.5 0 1 0 20.2 15.1Z" /></svg>
                </button>
                <a href="{{ route('admin.profile.edit') }}" class="hidden items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 sm:flex dark:border-white/10 dark:text-slate-200 dark:hover:bg-white/5">
                    <span class="grid size-7 place-items-center rounded-full bg-lime/60 text-xs font-semibold text-ink">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="max-w-32 truncate">{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-xl px-3 py-2 text-sm font-medium text-slate-500 transition hover:bg-rose-50 hover:text-rose-700 dark:text-slate-300 dark:hover:bg-rose-500/10 dark:hover:text-rose-200">Sign out</button>
                </form>
            </div>
        </header>

        <main class="mx-auto w-full max-w-[1600px] px-4 py-7 sm:px-7 sm:py-9 lg:px-10">
            @if (session('status'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-400/20 dark:bg-emerald-400/10 dark:text-emerald-200">{{ session('status') }}</div>
            @endif
            @yield('content')
        </main>
    </div>

    <div id="admin-toast" role="status" aria-live="polite" class="fixed bottom-5 right-5 z-50 hidden max-w-sm rounded-2xl px-5 py-3 text-sm font-medium text-white shadow-xl"></div>
</body>
</html>
