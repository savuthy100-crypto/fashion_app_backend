@extends('admin.layouts.app')

@section('title', 'Order #'.$order->id)
@section('eyebrow', 'Commerce / Order')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
            All orders
        </a>
        <div class="flex items-center gap-2">
            <x-admin.status-badge :status="$order->status" />
            <x-admin.status-badge :status="$order->payment_status" />
        </div>
    </div>
    <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
        <div class="space-y-6">
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6 dark:border-white/10">
                    <div>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Placed {{ $order->created_at?->format('F j, Y · g:i A') }}</p>
                        <h2 class="mt-1 text-xl font-semibold">Order #{{ $order->id }}</h2>
                    </div>
                    <p class="rounded-xl bg-slate-50 px-3 py-2 text-sm font-medium dark:bg-white/[0.04]">{{ $order->items->sum('quantity') }} item{{ $order->items->sum('quantity') === 1 ? '' : 's' }}</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                            <tr><th class="px-5 py-3 sm:px-6">Item</th><th class="px-5 py-3">Unit price</th><th class="px-5 py-3">Quantity</th><th class="px-5 py-3 text-right">Line total</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="px-5 py-4 sm:px-6">
                                        <p class="font-semibold">{{ $item->product_name }}</p>
                                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $item->size }} · {{ $item->color }}</p>
                                    </td>
                                    <td class="px-5 py-4">${{ number_format((float) $item->unit_price, 2) }}</td>
                                    <td class="px-5 py-4">{{ number_format($item->quantity) }}</td>
                                    <td class="px-5 py-4 text-right font-semibold">${{ number_format((float) $item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="ml-auto max-w-sm space-y-3 border-t border-slate-100 px-5 py-5 text-sm sm:px-6 dark:border-white/10">
                    <div class="flex justify-between text-slate-500 dark:text-slate-400"><span>Subtotal</span><span>${{ number_format((float) $order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-slate-500 dark:text-slate-400"><span>Delivery</span><span>${{ number_format((float) $order->delivery_fee, 2) }}</span></div>
                    <div class="flex justify-between border-t border-slate-100 pt-3 text-base font-semibold dark:border-white/10"><span>Total</span><span>${{ number_format((float) $order->total, 2) }}</span></div>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6 dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="font-semibold">Delivery details</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Recipient</p><p class="mt-1 text-sm font-medium">{{ $order->recipient_name }}</p></div>
                    <div><p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Phone</p><p class="mt-1 text-sm font-medium">{{ $order->phone }}</p></div>
                    <div class="sm:col-span-2"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Address</p><p class="mt-1 text-sm leading-6">{{ $order->address_line }}<br>{{ $order->city }}{{ $order->province ? ', '.$order->province : '' }}{{ $order->postal_code ? ' '.$order->postal_code : '' }}</p></div>
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="font-semibold">Customer</h2>
                <a href="{{ $order->user ? route('admin.customers.show', $order->user) : '#' }}" class="mt-4 flex items-center gap-3">
                    <span class="grid size-11 place-items-center rounded-full bg-[#edf4e5] font-semibold text-moss dark:bg-lime/10 dark:text-lime">{{ strtoupper(substr($order->user?->name ?? $order->recipient_name, 0, 1)) }}</span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-semibold">{{ $order->user?->name ?? $order->recipient_name }}</span>
                        <span class="block truncate text-xs text-slate-500 dark:text-slate-400">{{ $order->user?->email ?? 'Guest order' }}</span>
                    </span>
                </a>
            </section>

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="font-semibold">Fulfillment</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Status changes follow the order workflow.</p>
                @php
                    $nextStatuses = [
                        'pending' => ['confirmed', 'cancelled'],
                        'confirmed' => ['processing', 'cancelled'],
                        'processing' => ['shipped', 'cancelled'],
                        'shipped' => ['delivered'],
                    ][$order->status] ?? [];
                @endphp
                @if (count($nextStatuses))
                    <form data-order-status action="{{ url('api/admin/orders/'.$order->id.'/status') }}" class="mt-4 space-y-3">
                        @csrf
                        <label for="order-status" class="block text-sm font-medium">Move to</label>
                        <select id="order-status" name="status" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-moss dark:border-white/10 dark:bg-[#17211b]">
                            @foreach ($nextStatuses as $status)
                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full rounded-xl bg-ink px-4 py-3 text-sm font-semibold text-white hover:bg-moss dark:bg-lime dark:text-ink dark:hover:bg-lime/90">Update status</button>
                    </form>
                @else
                    <p class="mt-4 rounded-xl bg-slate-50 px-3 py-3 text-sm text-slate-600 dark:bg-white/[0.04] dark:text-slate-300">This order is {{ $order->status }} and can no longer be changed.</p>
                @endif
            </section>

            <section class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="font-semibold">Payment</h2>
                <div class="mt-4 flex justify-between text-sm"><span class="text-slate-500 dark:text-slate-400">Method</span><span class="font-medium uppercase">{{ $order->payment_method }}</span></div>
                <div class="mt-3 flex justify-between text-sm"><span class="text-slate-500 dark:text-slate-400">Status</span><x-admin.status-badge :status="$order->payment_status" /></div>
                @if ($order->payment_method === 'cod' && $order->status === 'delivered' && $order->payment_status !== 'paid')
                    <button type="button" data-payment-confirm="{{ url('api/admin/orders/'.$order->id.'/payment-status') }}" class="mt-5 w-full rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800 hover:bg-emerald-100 dark:border-emerald-400/20 dark:bg-emerald-400/10 dark:text-emerald-200 dark:hover:bg-emerald-400/15">Confirm cash received</button>
                @elseif ($order->payment_status === 'paid')
                    <p class="mt-4 text-xs text-emerald-700 dark:text-emerald-300">Payment has been recorded as paid.</p>
                @endif
            </section>
        </aside>
    </div>
@endsection
