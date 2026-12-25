@extends('admin.layouts.app')

@section('title', 'Customers')
@section('eyebrow', 'People')

@section('content')
    <div class="mb-6">
        <p class="text-sm text-slate-500 dark:text-slate-400">Customer accounts and their order history.</p>
    </div>
    <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row dark:border-white/10">
            <label class="relative flex-1">
                <span class="sr-only">Search customers</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" aria-hidden="true"><circle cx="11" cy="11" r="7" /><path d="m20 20-4-4" /></svg>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Search name or email..." class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm outline-none focus:border-moss dark:border-white/10 dark:bg-white/5">
            </label>
            <button type="submit" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5">Search</button>
            <a href="{{ route('admin.customers.index') }}" class="px-2 py-2.5 text-center text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">Reset</a>
        </form>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-medium uppercase tracking-wide text-slate-500 dark:bg-white/[0.03] dark:text-slate-400">
                    <tr><th class="px-5 py-3.5 sm:px-6">Customer</th><th class="px-5 py-3.5">Joined</th><th class="px-5 py-3.5">Orders</th><th class="px-5 py-3.5 text-right">Details</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-white/10">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-white/[0.025]">
                            <td class="px-5 py-4 sm:px-6">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="flex items-center gap-3">
                                    <span class="grid size-10 place-items-center rounded-full bg-[#edf4e5] font-semibold text-moss dark:bg-lime/10 dark:text-lime">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                    <span class="min-w-0"><span class="block truncate font-semibold">{{ $customer->name }}</span><span class="mt-1 block truncate text-xs text-slate-500 dark:text-slate-400">{{ $customer->email }}</span></span>
                                </a>
                            </td>
                            <td class="px-5 py-4 text-slate-500 dark:text-slate-400">{{ $customer->created_at?->format('M j, Y') }}</td>
                            <td class="px-5 py-4">{{ number_format($customer->orders_count) }}</td>
                            <td class="px-5 py-4 text-right"><a href="{{ route('admin.customers.show', $customer) }}" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-moss hover:bg-emerald-50 dark:text-lime dark:hover:bg-white/5">View customer</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-6 py-16 text-center">
                            <p class="font-medium">No customers found.</p>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Customers will appear here after they register.</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($customers->hasPages())
            <div class="border-t border-slate-100 px-5 py-4 dark:border-white/10">{{ $customers->links() }}</div>
        @endif
    </section>
@endsection
