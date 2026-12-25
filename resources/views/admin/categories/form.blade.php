@extends('admin.layouts.app')

@section('title', $isEditing ? 'Edit category' : 'New category')
@section('eyebrow', 'Catalog')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
            Back to categories
        </a>
    </div>
    <form data-axios-form action="{{ $isEditing ? url('api/categories/'.$category->id) : url('api/categories') }}"
        data-method="{{ $isEditing ? 'patch' : 'post' }}" data-success-url="{{ route('admin.categories.index') }}"
        method="POST" class="max-w-3xl rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/[0.04]">
        @csrf
        <h2 class="text-base font-semibold">Category information</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">A category name must be unique in the catalog.</p>
        <div class="mt-6 space-y-5">
            <div>
                <label for="name" class="mb-2 block text-sm font-medium">Name <span class="text-rose-500">*</span></label>
                <input id="name" name="name" value="{{ old('name', $category->name) }}" maxlength="255" required placeholder="e.g. New arrivals"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
            </div>
            <div>
                <label for="description" class="mb-2 block text-sm font-medium">Description</label>
                <textarea id="description" name="description" rows="5" placeholder="A short note about this collection..."
                    class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">{{ old('description', $category->description) }}</textarea>
            </div>
        </div>
        <div class="mt-7 flex gap-3">
            <button type="submit" class="rounded-xl bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-moss dark:bg-lime dark:text-ink dark:hover:bg-lime/90">{{ $isEditing ? 'Save changes' : 'Create category' }}</button>
            <a href="{{ route('admin.categories.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5">Cancel</a>
        </div>
    </form>
@endsection
