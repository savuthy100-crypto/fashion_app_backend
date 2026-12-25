@extends('admin.layouts.app')

@section('title', 'Categories')
@section('eyebrow', 'Catalog')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <p class="text-sm text-slate-500 dark:text-slate-400">Organize products into clear, browsable collections.</p>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-ink px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-moss dark:bg-lime dark:text-ink dark:hover:bg-lime/90">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="M12 5v14m-7-7h14" /></svg>
            New category
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02] dark:border-white/10 dark:bg-white/[0.04]">
        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row dark:border-white/10">
            <label class="relative flex-1">
                <span class="sr-only">Search categories</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search categories..." class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
            </label>
            <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5">Search</button>
            <a href="{{ route('admin.categories.index') }}" class="px-2 py-2.5 text-center text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">Reset</a>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                    <tr><th class="px-5 py-3.5 sm:px-6">Category</th><th class="px-5 py-3.5">Products</th><th class="px-5 py-3.5">Updated</th><th class="px-5 py-3.5 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.025]">
                            <td class="px-5 py-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-10 place-items-center rounded-xl bg-[#edf4e5] text-moss dark:bg-lime/10 dark:text-lime">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5" aria-hidden="true"><path d="M4 5h16v14H4z M8 9h8 M8 13h5" /></svg>
                                    </span>
                                    <span>
                                        <span class="block font-semibold">{{ $category->name }}</span>
                                        <span class="mt-1 block max-w-lg truncate text-xs text-slate-500 dark:text-slate-400">{{ $category->description ?: 'No description' }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ number_format($category->products_count) }}</td>
                            <td class="px-5 py-4 text-slate-500 dark:text-slate-400">{{ $category->updated_at?->format('M j, Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-moss hover:bg-emerald-50 dark:text-lime dark:hover:bg-white/5">Edit</a>
                                    <button type="button" data-axios-delete="{{ url('api/categories/'.$category->id) }}" data-redirect="{{ route('admin.categories.index') }}" data-confirm="Delete {{ $category->name }}? Categories with products cannot be deleted." class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-300 dark:hover:bg-rose-500/10">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-16 text-center">
                            <p class="font-medium">No categories found.</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Add categories to keep the catalog organized.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-white/10">{{ $categories->links() }}</div>
        @endif
    </section>
@endsection
