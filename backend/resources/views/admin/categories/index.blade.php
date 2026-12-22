@extends('admin.layouts.app')
@section('title', 'Categories')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">Taxonomy</p><h1 class="mt-1 font-serif text-5xl tracking-tight">Categories</h1><p class="mt-2 text-sm text-stone-500">Desks group articles, drive the homepage filter and set the category colour.</p></div>
    <a class="btn-admin btn-admin--primary" href="{{ route('admin.categories.create') }}">+ New category</a>
</div>
<div class="admin-card mt-6 overflow-hidden">
    <div class="overflow-x-auto"><table class="admin-table">
        <thead><tr><th>Name</th><th>Slug</th><th>Colour</th><th>Articles</th><th>Order</th><th>Active</th><th></th></tr></thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td><a class="font-medium hover:text-forest-700" href="{{ route('admin.categories.edit', $category) }}">{{ $category->name }}</a>@if($category->description)<p class="mt-1 max-w-md text-xs leading-5 text-stone-400">{{ $category->description }}</p>@endif</td>
                <td class="font-mono text-xs text-stone-500">{{ $category->slug }}</td>
                <td><span class="badge {{ $category->color_key === 'policy' ? 'badge--green' : 'badge--red' }}">{{ $category->color_key }}</span></td>
                <td>{{ $category->articles_count }}</td><td>{{ $category->position }}</td>
                <td><span class="badge {{ $category->is_active ? 'badge--green' : 'badge--stone' }}">{{ $category->is_active ? 'Active' : 'Hidden' }}</span></td>
                <td><div class="flex justify-end gap-3 text-xs font-semibold"><a class="text-forest-800 hover:underline" href="{{ route('admin.categories.edit', $category) }}">Edit</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete the {{ $category->name }} category?"><button class="text-red-700 hover:underline">Delete</button></form></div></td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-8 text-center text-stone-500">No categories yet.</td></tr>
        @endforelse
        </tbody></table></div>
</div>
@endsection
