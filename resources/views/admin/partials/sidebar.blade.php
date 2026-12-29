<div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-slate-950/40 backdrop-blur-sm lg:hidden"></div>

<aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-white/10 bg-[#17241d] text-white transition-transform duration-200 lg:translate-x-0">
    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
        <div class="grid size-10 place-items-center rounded-2xl bg-lime p-2 text-ink">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6" aria-hidden="true">
                <path d="M4 8.5 12 4l8 4.5-8 4.5-8-4.5Z" />
                <path d="M4 8.5V16l8 4 8-4V8.5M12 13v7" />
            </svg>
        </div>
        <div>
            <p class="font-semibold tracking-tight">atelier<span class="text-lime">.admin</span></p>
            <p class="text-xs text-white/55">Fashion commerce</p>
        </div>
    </div>

    <div class="px-4 py-5">
        <p class="px-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-white/40">Workspace</p>
        <nav class="mt-3 space-y-1" aria-label="Admin navigation">
            @php
                $navigation = [
                    ['label' => 'Overview', 'route' => 'admin.dashboard', 'matches' => 'admin.dashboard', 'icon' => 'M3 3h7v7H3z M14 3h7v4h-7z M14 10h7v11h-7z M3 13h7v8H3z'],
                    ['label' => 'Products', 'route' => 'admin.products.index', 'matches' => 'admin.products.*', 'icon' => 'm12 3 9 5-9 5-9-5 9-5Z M3 8v8l9 5 9-5V8 M12 13v8'],
                    ['label' => 'Variants', 'route' => 'admin.variants.index', 'matches' => 'admin.variants.*', 'icon' => 'M4 5h16v14H4z M8 9h8 M8 13h3 M15 12v5 M12.5 14.5h5'],
                    ['label' => 'Categories', 'route' => 'admin.categories.index', 'matches' => 'admin.categories.*', 'icon' => 'M4 5h16v14H4z M8 9h8 M8 13h5'],
                    ['label' => 'Orders', 'route' => 'admin.orders.index', 'matches' => 'admin.orders.*', 'icon' => 'M5 4h14v16H5z M8 8h8 M8 12h8 M8 16h4'],
                    ['label' => 'Customers', 'route' => 'admin.customers.index', 'matches' => 'admin.customers.*', 'icon' => 'M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-3A4.5 4.5 0 0 0 4 18.5V20 M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M17 4.2a4 4 0 0 1 0 7.6 M20 20v-1.5a4.5 4.5 0 0 0-3-4.25'],
                ];
            @endphp

            @foreach ($navigation as $item)
                <a href="{{ route($item['route']) }}"
                    @class([
                        'group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                        'bg-white/10 text-white' => request()->routeIs($item['matches']),
                        'text-white/65 hover:bg-white/5 hover:text-white' => ! request()->routeIs($item['matches']),
                    ])>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-5 shrink-0" aria-hidden="true">
                        <path d="{{ $item['icon'] }}" />
                    </svg>
                    <span>{{ $item['label'] }}</span>
                    @if ($item['label'] === 'Orders' && isset($pendingOrderCount) && $pendingOrderCount > 0)
                        <span class="ml-auto rounded-full bg-lime px-2 py-0.5 text-[10px] font-bold text-ink">{{ $pendingOrderCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    <div class="mt-auto border-t border-white/10 p-4">
        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 transition hover:bg-white/5">
            <span class="grid size-10 place-items-center rounded-full bg-lime/15 text-sm font-semibold text-lime">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="min-w-0 flex-1">
                <span class="block truncate text-sm font-medium">{{ auth()->user()->name }}</span>
                <span class="block truncate text-xs text-white/50">Administrator</span>
            </span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4 text-white/50" aria-hidden="true"><path d="m9 18 6-6-6-6" /></svg>
        </a>
    </div>
</aside>
