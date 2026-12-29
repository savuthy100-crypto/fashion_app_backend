@extends('admin.layouts.app')

@section('title', 'Orders')
@section('eyebrow', 'Commerce')

@section('content')
    <div class="mb-6">
        <p class="text-sm text-slate-500 dark:text-slate-400">Track fulfillment, review customer orders, and confirm delivered COD payments.</p>
    </div>
    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm shadow-slate-900/[0.02] dark:border-white/10 dark:bg-white/[0.04]">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid gap-3 border-b border-slate-100 p-4 sm:grid-cols-[minmax(0,1fr)_170px_150px_150px_auto_auto] sm:items-center dark:border-white/10">
            <label class="relative">
                <span class="sr-only">Search orders</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Order, customer, email..." class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm outline-none focus:border-moss dark:border-white/10 dark:bg-white/5">
            </label>
            <select name="status" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none dark:border-white/10 dark:bg-[#17211b]">
                <option value="">All statuses</option>
                @foreach (['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <input type="date" name="from" value="{{ request('from') }}" aria-label="From date" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none dark:border-white/10 dark:bg-[#17211b]">
            <input type="date" name="to" value="{{ request('to') }}" aria-label="To date" class="rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm outline-none dark:border-white/10 dark:bg-[#17211b]">
            <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="px-2 py-2 text-center text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">Reset</a>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                    <tr><th class="px-5 py-3.5 sm:px-6">Order</th><th class="px-5 py-3.5">Customer</th><th class="px-5 py-3.5">Date</th><th class="px-5 py-3.5">Items</th><th class="px-5 py-3.5">Total</th><th class="px-5 py-3.5">Payment</th><th class="px-5 py-3.5">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                    @forelse ($orders as $order)
                        <tr data-order-row="{{ route('admin.orders.show', $order) }}" class="cursor-pointer hover:bg-slate-50/70 dark:hover:bg-white/[0.025]">
                            <td class="px-5 py-4 font-semibold sm:px-6"><a href="{{ route('admin.orders.show', $order) }}" class="hover:text-moss dark:hover:text-lime">#{{ $order->id }}</a></td>
                            <td class="px-5 py-4">
                                <span class="block font-medium">{{ $order->user?->name ?? $order->recipient_name }}</span>
                                <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">{{ $order->user?->email ?? $order->phone }}</span>
                            </td>
                            <td class="px-5 py-4 text-slate-500 dark:text-slate-400">{{ $order->created_at?->format('M j, Y · g:i A') }}</td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-300">{{ $order->items_count }}</td>
                            <td class="px-5 py-4 font-semibold">${{ number_format((float) $order->total, 2) }}</td>
                            <td class="px-5 py-4"><x-admin.status-badge :status="$order->payment_status" /></td>
                            <td class="px-5 py-4">
                                <x-admin.status-badge :status="$order->status" />
                                @php($nextStatuses = $order->availableStatusTransitions())
                                @if (count($nextStatuses))
                                    <form data-order-status action="{{ url('api/admin/orders/'.$order->id.'/status') }}" class="mt-2 flex items-center gap-2">
                                        @csrf
                                        <label for="order-status-{{ $order->id }}" class="sr-only">Update status for order #{{ $order->id }}</label>
                                        <select id="order-status-{{ $order->id }}" name="status" class="min-w-0 rounded-lg border border-slate-200 bg-white px-2 py-1.5 text-xs outline-none focus:border-moss dark:border-white/10 dark:bg-[#17211b]">
                                            @foreach ($nextStatuses as $status)
                                                <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="shrink-0 rounded-lg border border-slate-200 px-2 py-1.5 text-xs font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5" aria-label="Update status for order #{{ $order->id }}">Update</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-16 text-center">
                            <p class="font-medium">No orders found.</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Try changing the search or filters.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($orders->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-white/10">{{ $orders->links() }}</div>
        @endif
    </section>
@endsection
