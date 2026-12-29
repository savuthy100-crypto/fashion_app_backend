@extends('admin.layouts.app')

@section('title', 'Variants')
@section('eyebrow', 'Catalog')

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <p class="text-sm text-slate-500 dark:text-slate-400">Manage sizes, colors, and stock across every product.</p>
        <a href="{{ route('admin.products.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-white dark:border-white/10 dark:hover:bg-white/5">View products</a>
    </div>

    
    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
        <form method="GET" action="{{ route('admin.variants.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-[minmax(0,1fr)_240px_auto_auto] sm:items-center dark:border-white/10">
            <label class="relative">
                <span class="sr-only">Search variants</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search product, size, or color..."
                    class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
            </label>
            <select name="product_id" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-moss dark:border-white/10 dark:bg-[#17211b]">
                <option value="">All products</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected((string) request('product_id') === (string) $product->id)>{{ $product->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5">Filter</button>
            <a href="{{ route('admin.variants.index') }}" class="px-2 py-2 text-center text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                    <tr>
                        <th class="px-5 py-3.5 sm:px-6">Product</th>
                        <th class="px-5 py-3.5">Size</th>
                        <th class="px-5 py-3.5">Color</th>
                        <th class="px-5 py-3.5">Stock</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                    @forelse ($variants as $variant)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.025]">
                            <td class="px-5 py-4 sm:px-6">
                                <a href="{{ route('admin.products.show', $variant->product) }}" class="font-semibold text-ink hover:text-moss dark:text-white dark:hover:text-lime">{{ $variant->product->name }}</a>
                                <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">{{ $variant->product->category?->name ?? 'Uncategorized' }}</span>
                            </td>
                            <td class="px-5 py-4 font-medium">{{ $variant->size }}</td>
                            <td class="px-5 py-4">{{ $variant->color }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'rounded-full px-2.5 py-1 text-xs font-semibold',
                                    'bg-rose-100 text-rose-700 dark:bg-rose-400/15 dark:text-rose-200' => $variant->stock === 0,
                                    'bg-amber-100 text-amber-800 dark:bg-amber-400/15 dark:text-amber-200' => $variant->stock > 0 && $variant->stock <= 5,
                                    'bg-emerald-100 text-emerald-800 dark:bg-emerald-400/15 dark:text-emerald-200' => $variant->stock > 5,
                                ])>{{ number_format($variant->stock) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <button type="button" data-variant-edit data-variant-id="{{ $variant->id }}" data-product-id="{{ $variant->product_id }}" data-variant-base="{{ url('api/products/'.$variant->product_id.'/variants') }}" data-size="{{ $variant->size }}" data-color="{{ $variant->color }}" data-stock="{{ $variant->stock }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-moss hover:bg-emerald-50 dark:text-lime dark:hover:bg-white/5">Edit</button>
                                    <button type="button" data-axios-delete="{{ url('api/products/'.$variant->product_id.'/variants/'.$variant->id) }}" data-reload="true" data-confirm="Remove this variant? Variants referenced in carts or orders cannot be deleted." class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-300 dark:hover:bg-rose-500/10">Remove</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <p class="font-medium">No variants found.</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Choose a product below to add its first size and color combination.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($variants->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-white/10">{{ $variants->links() }}</div>
        @endif
    </section>

    
@endsection
