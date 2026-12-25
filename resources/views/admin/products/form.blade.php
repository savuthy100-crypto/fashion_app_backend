@extends('admin.layouts.app')

@section('title', $isEditing ? 'Edit product' : 'New product')
@section('eyebrow', 'Catalog')

@section('content')
    <div class="mb-6">
        <a href="{{ $isEditing ? route('admin.products.show', $product) : route('admin.products.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-ink dark:text-slate-400 dark:hover:text-white">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true"><path d="m15 18-6-6 6-6" /></svg>
            {{ $isEditing ? 'Back to product' : 'Back to products' }}
        </a>
    </div>

    <form data-axios-form action="{{ $isEditing ? url('api/products/'.$product->id) : url('api/products') }}"
        data-method="{{ $isEditing ? 'patch' : 'post' }}"
        data-redirect="{{ $isEditing ? route('admin.products.show', $product) : url('admin/products/:id') }}"
        method="POST" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
        @csrf
        <section class="space-y-6">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="text-base font-semibold">Product details</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Keep the title and description clear for customers.</p>
                <div class="mt-6 space-y-5">
                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium">Product name <span class="text-rose-500">*</span></label>
                        <input id="name" name="name" required maxlength="255" value="{{ old('name', $product->name) }}" placeholder="e.g. Linen relaxed-fit shirt"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">
                    </div>
                    <div>
                        <label for="description" class="mb-2 block text-sm font-medium">Description</label>
                        <textarea id="description" name="description" rows="6" placeholder="Describe the materials, fit, and details..."
                            class="w-full resize-y rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-white/5">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-7 dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="text-base font-semibold">Pricing & classification</h2>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="price" class="mb-2 block text-sm font-medium">Price <span class="text-rose-500">*</span></label>
                        <div class="flex overflow-hidden rounded-xl border border-slate-200 focus-within:border-moss focus-within:ring-4 focus-within:ring-moss/10 dark:border-white/10">
                            <span class="grid place-items-center border-r border-slate-200 bg-slate-50 px-3 text-sm text-slate-500 dark:border-white/10 dark:bg-white/5">$</span>
                            <input id="price" name="price" type="number" min="0" step="0.01" value="{{ old('price', $product->price) }}" required
                                class="w-full bg-white px-3 py-3 text-sm outline-none dark:bg-transparent">
                        </div>
                    </div>
                    <div>
                        <label for="category_id" class="mb-2 block text-sm font-medium">Category <span class="text-rose-500">*</span></label>
                        <select id="category_id" name="category_id" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-moss focus:ring-4 focus:ring-moss/10 dark:border-white/10 dark:bg-[#17211b]">
                            <option value="">Choose a category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @if ($categories->isEmpty())
                            <p class="mt-2 text-xs text-amber-700 dark:text-amber-300">Create a category before adding products. <a href="{{ route('admin.categories.create') }}" class="font-semibold underline">Add category</a></p>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="font-semibold">Product image</h2>
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="mt-4 aspect-square w-full rounded-xl bg-slate-100 object-cover dark:bg-white/5">
                    <label class="mt-3 flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                        <input type="checkbox" name="_clear_image" value="1" class="size-4 rounded border-slate-300 text-moss focus:ring-moss">
                        Remove current image
                    </label>
                @else
                    <div class="mt-4 grid aspect-square place-items-center rounded-xl border border-dashed border-slate-300 bg-slate-50 text-slate-400 dark:border-white/15 dark:bg-white/[0.02]">
                        <div class="text-center">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mx-auto size-9" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3" /><circle cx="8.5" cy="8.5" r="1.5" /><path d="m21 15-5-5L5 21" /></svg>
                            <span class="mt-2 block text-xs">No image uploaded</span>
                        </div>
                    </div>
                @endif
                <label for="image" class="mt-4 block text-sm font-medium">{{ $product->image ? 'Replace image' : 'Upload an image' }}</label>
                <input id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="mt-2 block w-full cursor-pointer rounded-xl border border-slate-200 bg-white text-xs text-slate-500 file:mr-3 file:border-0 file:bg-slate-100 file:px-3 file:py-2.5 file:text-xs file:font-semibold file:text-ink hover:file:bg-slate-200 dark:border-white/10 dark:bg-white/5 dark:text-slate-300 dark:file:bg-white/10 dark:file:text-white"
                    data-image-input>
                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">JPG, PNG, or WebP · up to 2 MB</p>
            </div>

            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-white/10 dark:bg-white/[0.04]">
                <h2 class="font-semibold">Visibility</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Inactive items are hidden from the public catalog.</p>
                <input type="hidden" name="is_active" value="0">
                <label class="mt-4 flex items-center justify-between gap-3 rounded-xl bg-slate-50 p-3 dark:bg-white/[0.04]">
                    <span class="text-sm font-medium">Active in store</span>
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true)) class="size-5 rounded border-slate-300 text-moss focus:ring-moss">
                </label>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 rounded-xl bg-ink px-4 py-3 text-sm font-semibold text-white transition hover:bg-moss disabled:cursor-wait disabled:opacity-60 dark:bg-lime dark:text-ink dark:hover:bg-lime/90">{{ $isEditing ? 'Save changes' : 'Create product' }}</button>
                <a href="{{ $isEditing ? route('admin.products.show', $product) : route('admin.products.index') }}" class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold hover:bg-slate-50 dark:border-white/10 dark:hover:bg-white/5">Cancel</a>
            </div>
        </aside>
    </form>
@endsection
