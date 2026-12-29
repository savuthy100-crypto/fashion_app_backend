@extends('admin.layouts.app')

@section('title', 'Overview')
@section('eyebrow', 'Overview')

@section('content')
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500 dark:text-slate-400">{{ now()->format('l, F j, Y') }}</p>
            <h2 class="mt-1 text-2xl font-semibold tracking-tight sm:text-3xl">Good to see you, {{ Str::of(auth()->user()->name)->before(' ') }}.</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">Here is what is happening across your store.</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-ink px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-moss dark:bg-lime dark:text-ink dark:hover:bg-lime/90">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="M12 5v14m-7-7h14" /></svg>
            Add product
        </a>
    </div>

    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Store metrics">
        @php
            $cards = [
                ['label' => 'Paid revenue · today', 'value' => '$'.number_format($stats['revenueToday'], 2), 'detail' => '$'.number_format($stats['revenueThisMonth'], 2).' this month', 'symbol' => '$', 'color' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-400/15 dark:text-emerald-200'],
                ['label' => 'Orders today', 'value' => number_format($stats['ordersToday']), 'detail' => number_format($stats['pendingOrders']).' awaiting action', 'symbol' => '↗', 'color' => 'bg-blue-100 text-blue-800 dark:bg-blue-400/15 dark:text-blue-200'],
                ['label' => 'Active products', 'value' => number_format($stats['activeProducts']), 'detail' => number_format($stats['lowStock']).' variants low in stock', 'symbol' => '◈', 'color' => 'bg-violet-100 text-violet-800 dark:bg-violet-400/15 dark:text-violet-200'],
                ['label' => 'Customers', 'value' => number_format($stats['customers']), 'detail' => 'Registered customer accounts', 'symbol' => '◎', 'color' => 'bg-amber-100 text-amber-800 dark:bg-amber-400/15 dark:text-amber-200'],
            ];
        @endphp
        @foreach ($cards as $card)
            <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-900/[0.02] dark:border-white/10 dark:bg-white/[0.04]">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $card['label'] }}</p>
                        <p class="mt-3 text-2xl font-semibold tracking-tight">{{ $card['value'] }}</p>
                    </div>
                    <span class="grid size-10 place-items-center rounded-xl text-lg font-semibold {{ $card['color'] }}">{{ $card['symbol'] }}</span>
                </div>
                <p class="mt-4 text-xs text-slate-500 dark:text-slate-400">{{ $card['detail'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-900/[0.02] sm:p-6 dark:border-white/10 dark:bg-white/[0.04]">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="font-semibold">Paid sales</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Last seven days · confirmed payments only</p>
                </div>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-400/10 dark:text-emerald-200">Revenue</span>
            </div>
            @php($chartMax = max(1, (float) $salesChart->max('revenue')))
            <div class="mt-8 grid h-56 grid-cols-7 items-end gap-2 border-b border-slate-100 pb-8 dark:border-white/10 sm:gap-4">
                @foreach ($salesChart as $day)
                    @php($height = $day['revenue'] > 0 ? max(8, ($day['revenue'] / $chartMax) * 100) : 3)
                    <div class="relative flex h-full flex-col items-center justify-end gap-2">
                        <span class="hidden text-[10px] font-medium text-slate-500 sm:block">${{ number_format($day['revenue'], 0) }}</span>
                        <div class="w-full rounded-t-lg bg-gradient-to-t from-moss to-[#9ac17b] transition-all" style="height: {{ $height }}%" title="{{ $day['date'] }}: ${{ number_format($day['revenue'], 2) }}"></div>
                        <span class="absolute -bottom-7 text-[10px] font-medium text-slate-500 dark:text-slate-400">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 flex items-center justify-between text-xs text-slate-500 dark:text-slate-400">
                <span>{{ $salesChart->first()['date'] }}</span>
                <span>Paid revenue is based on recorded payment status.</span>
                <span>{{ $salesChart->last()['date'] }}</span>
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-900/[0.02] sm:p-6 dark:border-white/10 dark:bg-white/[0.04]">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="font-semibold">Best sellers</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">By units in recorded orders</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-moss hover:underline dark:text-lime">View catalog</a>
            </div>
            <div class="mt-5 divide-y divide-slate-100 dark:divide-white/10">
                @forelse ($topProducts as $index => $product)
                    <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                        <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-white/5 dark:text-slate-300">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0 flex-1 truncate text-sm font-medium">{{ $product->product_name }}</span>
                        <span class="shrink-0 text-xs text-slate-500 dark:text-slate-400">{{ number_format($product->quantity_sold) }} sold</span>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500 dark:text-slate-400">Sales will appear here as orders are recorded.</p>
                @endforelse
            </div>
        </article>
    </section>

    <section class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
        <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02] dark:border-white/10 dark:bg-white/[0.04]">
            <div class="flex items-center justify-between gap-3 px-5 py-5 sm:px-6">
                <div>
                    <h3 class="font-semibold">Recent orders</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Latest activity from your customers</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-moss hover:underline dark:text-lime">All orders</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                        <tr><th class="px-5 py-3 sm:px-6">Order</th><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                        @forelse ($recentOrders as $order)
                            <tr data-order-row="{{ route('admin.orders.show', $order) }}" class="cursor-pointer hover:bg-slate-50/70 dark:hover:bg-white/[0.025]">
                                <td class="px-5 py-4 font-semibold sm:px-6"><a href="{{ route('admin.orders.show', $order) }}" class="hover:text-moss dark:hover:text-lime">#{{ $order->id }}</a></td>
                                <td class="px-5 py-4">{{ $order->user?->name ?? $order->recipient_name }}</td>
                                <td class="px-5 py-4 text-slate-500 dark:text-slate-400">{{ $order->created_at?->format('M j, Y') }}</td>
                                <td class="px-5 py-4 font-medium">${{ number_format((float) $order->total, 2) }}</td>
                                <td class="px-5 py-4"><x-admin.status-badge :status="$order->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400">No orders have been placed yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm shadow-slate-900/[0.02] sm:p-6 dark:border-white/10 dark:bg-white/[0.04]">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 class="font-semibold">Stock watch</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Active variants with five or fewer units</p>
                </div>
                <span class="grid size-9 place-items-center rounded-xl bg-amber-100 text-amber-800 dark:bg-amber-400/15 dark:text-amber-200">!</span>
            </div>
            <div class="mt-5 divide-y divide-slate-100 dark:divide-white/10">
                @forelse ($lowStockVariants as $variant)
                    <div class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-xs font-semibold text-slate-500 dark:bg-white/10 dark:text-slate-300">{{ strtoupper(substr($variant->product?->name ?? '?', 0, 1)) }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-medium">{{ $variant->product?->name }}</span>
                            <span class="block truncate text-xs text-slate-500 dark:text-slate-400">{{ $variant->size }} · {{ $variant->color }}</span>
                        </span>
                        <span class="rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-400/10 dark:text-amber-200">{{ $variant->stock }} left</span>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-slate-500 dark:text-slate-400">All active variants are above the low-stock threshold.</p>
                @endforelse
            </div>
        </article>
    </section>
@endsection
