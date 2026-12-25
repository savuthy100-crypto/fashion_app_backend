@extends('admin.layouts.app')

@section('title', 'Products')
@section('eyebrow', 'Catalog')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500 dark:text-slate-400">Manage the items available in your store.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-ink px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-moss dark:bg-lime dark:text-ink dark:hover:bg-lime/90">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="M12 5v14m-7-7h14" /></svg>
            New product
        </a>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02] dark:border-white/10 dark:bg-white/[0.04]">
        <form method="GET" action="{{ route('admin.products.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-[minmax(0,1fr)_200px_160px_auto_auto] sm:items-center dark:border-white/10">
            <label class="relative">
                <span class="sr-only">Search products</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search products..."
                    class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
            </label>
            <select name="category_id" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-moss dark:border-white/10 dark:bg-[#17211b]">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-moss dark:border-white/10 dark:bg-[#17211b]">
                <option value="">Any status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="px-2 py-2 text-center text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[790px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5 sm:px-6">Product</th>
                        <th class="px-5 py-3.5">Category</th>
                        <th class="px-5 py-3.5">Price</th>
                        <th class="px-5 py-3.5">Variants</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.025]">
                            <td class="px-5 py-4 sm:px-6">
                                <a href="{{ route('admin.products.show', $product) }}" class="flex items-center gap-3">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="" class="size-11 rounded-xl object-cover">
                                    @else
                                        <span class="grid size-11 place-items-center rounded-xl bg-slate-100 text-slate-400 dark:bg-white/10">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="size-5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" /><circle cx="8.5" cy="8.5" r="1.5" /><path d="m21 15-5-5L5 21" /></svg>
                                        </span>
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block max-w-64 truncate font-semibold text-ink hover:text-moss dark:text-white dark:hover:text-lime">{{ $product->name }}</span>
                                        <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">Added {{ $product->created_at?->format('M j, Y') }}</span>
                                    </span>
                                </a>
                            </td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $product->category?->name ?? '—' }}</td>
                            <td class="px-5 py-4 font-medium">${{ number_format((float) $product->price, 2) }}</td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $product->variants_count }}</td>
                            <td class="px-5 py-4"><x-admin.status-badge :status="$product->is_active ? 'active' : 'inactive'" /></td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-moss hover:bg-emerald-50 dark:text-lime dark:hover:bg-white/5">Edit</a>
                                    <button type="button" data-axios-delete="{{ url('api/products/'.$product->id) }}" data-redirect="{{ route('admin.products.index') }}" data-confirm="Delete {{ $product->name }}? Products with variants cannot be deleted." class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 disabled:opacity-50 dark:text-rose-300 dark:hover:bg-rose-500/10">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-16 text-center">
                            <p class="font-medium">No products match these filters.</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Try a different search or add your first product.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-white/10">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
