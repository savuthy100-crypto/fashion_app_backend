<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Administrator sign in · Atelier</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f6f7f3] font-sans text-ink antialiased dark:bg-[#111814] dark:text-slate-100">
    <main class="mx-auto grid min-h-screen max-w-7xl items-center gap-8 px-4 py-10 lg:grid-cols-[1.05fr_0.95fr] lg:px-10">
        <section class="relative hidden min-h-[660px] overflow-hidden rounded-[2rem] bg-[#17241d] p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-20 -top-20 size-96 rounded-full border border-white/10"></div>
            <div class="absolute -right-6 -top-6 size-72 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-36 -left-20 size-96 rounded-full bg-lime/10 blur-3xl"></div>
            <a href="{{ route('login') }}" class="relative z-10 flex items-center gap-3">
                <span class="grid size-11 place-items-center rounded-2xl bg-lime text-ink">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6" aria-hidden="true"><path d="M4 8.5 12 4l8 4.5-8 4.5-8-4.5Z" /><path d="M4 8.5V16l8 4 8-4V8.5M12 13v7" /></svg>
                </span>
                <span class="text-lg font-semibold tracking-tight">atelier<span class="text-lime">.admin</span></span>
            </a>
            <div class="relative z-10 max-w-xl">
                <p class="mb-5 text-xs font-semibold uppercase tracking-[0.24em] text-lime">The commerce studio</p>
                <h1 class="text-5xl font-semibold leading-[1.08] tracking-tight">A clearer view of your store.</h1>
                <p class="mt-6 max-w-md text-base leading-7 text-white/65">Manage the collection, keep orders moving, and stay close to the numbers that matter.</p>
            </div>
            <p class="relative z-10 text-sm text-white/40">Private workspace · Authorized staff only</p>
        </section>

        <section class="mx-auto w-full max-w-md">
            <a href="{{ route('login') }}" class="mb-12 flex items-center gap-3 lg:hidden">
                <span class="grid size-10 place-items-center rounded-2xl bg-ink text-lime">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5" aria-hidden="true"><path d="M4 8.5 12 4l8 4.5-8 4.5-8-4.5Z" /><path d="M4 8.5V16l8 4 8-4V8.5M12 13v7" /></svg>
                </span>
                <span class="text-lg font-semibold">atelier.admin</span>
            </a>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-moss dark:text-lime">Welcome back</p>
            <h2 class="mt-3 text-3xl font-semibold tracking-tight">Sign in to your workspace</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Use your administrator account to continue.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5 dark:placeholder:text-slate-500"
                        placeholder="you@yourstore.com">
                    @error('email')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5 dark:placeholder:text-slate-500"
                        placeholder="Enter your password">
                    @error('password')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                    <input name="remember" type="checkbox" value="1" class="size-4 rounded border-slate-300 text-moss focus:ring-moss">
                    Keep me signed in
                </label>
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-ink px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-moss focus:outline-none focus:ring-4 focus:ring-moss/20">
                    Sign in
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6" /></svg>
                </button>
            </form>
            <p class="mt-8 text-center text-xs text-slate-400">Access is limited to authorized administrators.</p>
        </section>
    </main>
</body>
</html>
