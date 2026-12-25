@props(['status'])

@php
    $classes = match ($status) {
        'pending' => 'bg-amber-100 text-amber-800 dark:bg-amber-400/15 dark:text-amber-200',
        'confirmed', 'processing' => 'bg-sky-100 text-sky-800 dark:bg-sky-400/15 dark:text-sky-200',
        'shipped' => 'bg-violet-100 text-violet-800 dark:bg-violet-400/15 dark:text-violet-200',
        'delivered', 'paid', 'active' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-400/15 dark:text-emerald-200',
        'cancelled', 'unpaid', 'inactive' => 'bg-rose-100 text-rose-800 dark:bg-rose-400/15 dark:text-rose-200',
        default => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-200',
    };
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize', $classes]) }}>
    {{ str_replace('_', ' ', $status) }}
</span>
