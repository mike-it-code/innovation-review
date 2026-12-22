@extends('admin.layouts.app')
@section('title', $category->exists ? 'Edit category' : 'New category')
@section('content')
<a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.categories.index') }}">← All categories</a>
<h1 class="mt-2 font-serif text-5xl tracking-tight">{{ $category->exists ? 'Edit category' : 'New category' }}</h1>
<form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="admin-card mt-6 max-w-3xl space-y-5 p-6">
    @csrf @if($category->exists) @method('PUT') @endif
    <div><label class="field-label" for="name">Name</label><input class="field-input" id="name" name="name" value="{{ old('name', $category->name) }}" required></div>
    <div><label class="field-label" for="slug">Slug</label><input class="field-input" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" placeholder="auto-generated from name"><p class="field-help">Used in URLs and search. Lowercase letters, numbers and hyphens.</p></div>
    <div><label class="field-label" for="description">Description <span class="font-normal normal-case tracking-normal">(optional)</span></label><textarea class="field-input" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea></div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div><label class="field-label" for="color_key">Colour key</label><select class="field-input" id="color_key" name="color_key">@foreach(['markets'=>'Red · Banking & markets','policy'=>'Green · Policy & insurance','ideas'=>'Red ink · Leadership & ideas','enterprise'=>'Green · Enterprise','trade'=>'Red · Trade'] as $value=>$label)<option value="{{ $value }}" @selected(old('color_key', $category->color_key) === $value)>{{ $label }}</option>@endforeach</select></div>
        <div><label class="field-label" for="position">Order</label><input class="field-input" type="number" min="0" max="999" id="position" name="position" value="{{ old('position', $category->position) }}" required></div>
    </div>
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_active" value="1" class="h-4 w-4" @checked(old('is_active', $category->is_active))> Active on the public site</label>
    <div class="flex gap-3 border-t border-stone-100 pt-5"><button class="btn-admin btn-admin--primary" type="submit">Save category</button><a class="btn-admin btn-admin--secondary" href="{{ route('admin.categories.index') }}">Cancel</a></div>
</form>
@if($category->exists)
<form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="mt-6" data-confirm="Delete “{{ $category->name }}”?">@csrf @method('DELETE')<button class="btn-admin btn-admin--danger" type="submit">Delete category</button></form>
@endif
@endsection
