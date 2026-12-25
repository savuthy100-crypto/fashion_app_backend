@extends('admin.layouts.app')

@section('title', 'Profile')
@section('eyebrow', 'Account')

@section('content')
    <div class="mb-6">
        <p class="text-sm text-slate-500 dark:text-slate-400">Update your administrator details and password.</p>
    </div>
    <form data-axios-form action="{{ route('admin.profile.update') }}" data-method="patch" method="POST" class="max-w-3xl space-y-6">
        @csrf
        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/[0.04]">
            <div class="flex items-center gap-4">
                <span class="grid size-14 place-items-center rounded-2xl bg-[#edf4e5] text-xl font-semibold text-moss dark:bg-lime/10 dark:text-lime">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                <div><h2 class="font-semibold">Personal information</h2><p class="mt-1 text-sm text-slate-500 dark:text-slate-400">This information is associated with your admin account.</p></div>
            </div>
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium">Full name</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                </div>
                <div>
                    <label for="email" class="mb-2 block text-sm font-medium">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" maxlength="255" required class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                </div>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/[0.04]">
            <h2 class="font-semibold">Change password</h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Leave blank to keep your current password.</p>
            <div class="mt-6 grid gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="current_password" class="mb-2 block text-sm font-medium">Current password</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                </div>
                <div>
                    <label for="password" class="mb-2 block text-sm font-medium">New password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                </div>
            </div>
        </section>
        <div class="flex justify-end">
            <button type="submit" class="rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-moss dark:bg-lime dark:text-ink dark:hover:bg-lime/90">Save profile</button>
        </div>
    </form>
@endsection
