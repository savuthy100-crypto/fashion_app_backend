@extends('admin.layouts.app')

@section('title', $product->name)
@section('eyebrow', 'Catalog / Product')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.products.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
            All products
        </a>
        <div class="flex gap-2">
            <a href="{{ route('admin.products.edit', $product) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-white dark:border-white/10 dark:hover:bg-white/5">Edit product</a>
            <button type="button" data-axios-delete="{{ url('api/products/'.$product->id) }}" data-redirect="{{ route('admin.products.index') }}" data-confirm="Delete this product? It can only be deleted after all variants are removed." class="rounded-xl border border-rose-200 px-4 py-2.5 text-sm font-semibold text-rose-600 hover:bg-rose-50 dark:border-rose-400/20 dark:text-rose-300 dark:hover:bg-rose-500/10">Delete</button>
        </div>
    </div>

    <section class="grid gap-6 lg:grid-cols-[320px_minmax(0,1fr)]">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
            @if ($product->image)
                <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="aspect-[4/5] w-full rounded-xl bg-slate-100 object-cover dark:bg-white/5">
            @else
                <div class="grid aspect-[4/5] place-items-center rounded-xl bg-slate-100 text-slate-400 dark:bg-white/5">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" class="size-12" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" /><circle cx="8.5" cy="8.5" r="1.5" /><path d="m21 15-5-5L5 21" /></svg>
                </div>
            @endif
            <div class="mt-5 flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="truncate text-lg font-semibold">{{ $product->name }}</h2>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $product->category?->name ?? 'Uncategorized' }}</p>
                </div>
                <x-admin.status-badge :status="$product->is_active ? 'active' : 'inactive'" />
            </div>
            <p class="mt-4 text-2xl font-semibold">${{ number_format((float) $product->price, 2) }}</p>
            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/[0.04]">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Variants</p>
                    <p class="mt-1 font-semibold">{{ number_format($product->variants->count()) }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/[0.04]">
                    <p class="text-xs text-slate-500 dark:text-slate-400">Total stock</p>
                    <p class="mt-1 font-semibold">{{ number_format($product->variants->sum('stock')) }}</p>
                </div>
            </div>
            <div class="mt-5 border-t border-slate-100 pt-4 dark:border-white/10">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Description</p>
                <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $product->description ?: 'No product description has been added.' }}</p>
            </div>
        </div>

        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-5 sm:px-6">
                    <div>
                        <h2 class="font-semibold">Variants & inventory</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Manage sizes, colors, and stock available for this product.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600 dark:bg-white/10 dark:text-slate-300">{{ $product->variants->count() }} variants</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[560px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                            <tr><th class="px-5 py-3 sm:px-6">Size</th><th class="px-5 py-3">Color</th><th class="px-5 py-3">Stock</th><th class="px-5 py-3 text-right">Actions</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                            @forelse ($product->variants as $variant)
                                <tr>
                                    <td class="px-5 py-4 font-medium sm:px-6">{{ $variant->size }}</td>
                                    <td class="px-5 py-4"><span class="inline-flex items-center gap-2"><span class="size-2 rounded-full bg-slate-300"></span>{{ $variant->color }}</span></td>
                                    <td class="px-5 py-4"><span @class(['font-semibold', 'text-amber-700 dark:text-amber-300' => $variant->stock <= 5])>{{ number_format($variant->stock) }}</span></td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <button type="button" data-variant-edit data-variant-id="{{ $variant->id }}" data-size="{{ $variant->size }}" data-color="{{ $variant->color }}" data-stock="{{ $variant->stock }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-moss hover:bg-emerald-50 dark:text-lime dark:hover:bg-white/5">Edit</button>
                                            <button type="button" data-axios-delete="{{ url('api/products/'.$product->id.'/variants/'.$variant->id) }}" data-reload="true" data-confirm="Remove this variant? Variants referenced in carts or orders cannot be deleted." class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-300 dark:hover:bg-rose-500/10">Remove</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">No variants yet. Add the available size and color combinations below.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6 dark:border-white/10 dark:bg-white/[0.04]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 id="variant-form-title" class="font-semibold">Add a variant</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Each size and color combination must be unique.</p>
                    </div>
                    <button id="variant-cancel" type="button" class="hidden rounded-lg px-2.5 py-1.5 text-xs font-semibold text-slate-500 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-white/5">Cancel edit</button>
                </div>
                <form id="variant-form" data-axios-form data-method="post" data-variant-base="{{ url('api/products/'.$product->id.'/variants') }}" action="{{ url('api/products/'.$product->id.'/variants') }}" data-reload="true" method="POST" class="mt-5 grid gap-4 sm:grid-cols-[1fr_1fr_140px_auto] sm:items-end">
                    @csrf
                    <div>
                        <label for="variant-size" class="mb-2 block text-sm font-medium">Size</label>
                        <input id="variant-size" name="size" maxlength="20" required placeholder="e.g. M" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                    </div>
                    <div>
                        <label for="variant-color" class="mb-2 block text-sm font-medium">Color</label>
                        <input id="variant-color" name="color" maxlength="50" required placeholder="e.g. Olive" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                    </div>
                    <div>
                        <label for="variant-stock" class="mb-2 block text-sm font-medium">Stock</label>
                        <input id="variant-stock" name="stock" type="number" min="0" step="1" value="0" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                    </div>
                    <button type="submit" class="rounded-xl bg-ink px-4 py-2.5 text-sm font-semibold text-white hover:bg-moss dark:bg-lime dark:text-ink dark:hover:bg-lime/90">Save variant</button>
                </form>
            </section>
        </div>
    </section>
@endsection
