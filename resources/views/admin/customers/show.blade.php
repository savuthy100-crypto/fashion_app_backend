@extends('admin.layouts.app')

@section('title', $customer->name)
@section('eyebrow', 'People / Customer')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.customers.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
            All customers
        </a>
    </div>
    <div class="grid gap-6 xl:grid-cols-[340px_minmax(0,1fr)]">
        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <span class="grid size-16 place-items-center rounded-2xl bg-[#edf4e5] text-xl font-semibold text-moss dark:bg-lime/10 dark:text-lime">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                <h2 class="mt-4 text-lg font-semibold">{{ $customer->name }}</h2>
                <p class="mt-1 break-all text-sm text-slate-500 dark:text-slate-400">{{ $customer->email }}</p>
                <div class="mt-5 grid grid-cols-2 gap-3">
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/[0.04]"><p class="text-xs text-slate-500 dark:text-slate-400">Orders</p><p class="mt-1 font-semibold">{{ number_format($customer->orders_count) }}</p></div>
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/[0.04]"><p class="text-xs text-slate-500 dark:text-slate-400">Member since</p><p class="mt-1 font-semibold">{{ $customer->created_at?->format('M Y') }}</p></div>
                </div>
            </section>
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="font-semibold">Saved addresses</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($customer->addresses as $address)
                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-white/[0.04]">
                            <div class="flex items-start justify-between gap-2">
                                <p class="text-sm font-semibold">{{ $address->recipient_name }}</p>
                                @if ($address->is_default)<span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-800 dark:bg-emerald-400/15 dark:text-emerald-200">Default</span>@endif
                            </div>
                            <p class="mt-1 text-xs leading-5 text-slate-500 dark:text-slate-400">{{ $address->address_line }}, {{ $address->city }}{{ $address->province ? ', '.$address->province : '' }} {{ $address->postal_code }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $address->phone }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 dark:text-slate-400">No saved addresses.</p>
                    @endforelse
                </div>
            </section>
        </aside>

        <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
            <div class="border-b border-slate-100 px-5 py-5 dark:border-white/10 sm:px-6">
                <h2 class="font-semibold">Recent orders</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Most recent orders placed by this customer.</p>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-white/10">
                @forelse ($customer->orders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 transition hover:bg-slate-50/70 sm:px-6 dark:hover:bg-white/[0.025]">
                        <span><span class="block text-sm font-semibold">Order #{{ $order->id }}</span><span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">{{ $order->created_at?->format('M j, Y') }} · {{ strtoupper($order->payment_method) }}</span></span>
                        <span class="flex items-center gap-3"><span class="font-semibold">${{ number_format((float) $order->total, 2) }}</span><x-admin.status-badge :status="$order->status" /></span>
                    </a>
                @empty
                    <p class="px-6 py-12 text-center text-sm text-slate-500 dark:text-slate-400">This customer has not placed an order.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
