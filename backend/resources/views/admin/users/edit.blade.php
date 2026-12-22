@extends('admin.layouts.app')
@section('title', 'Edit editorial account')
@section('content')
<a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.users.index') }}">← All editorial accounts</a>
<h1 class="mt-2 font-serif text-5xl tracking-tight">{{ $user->name }}</h1>
<p class="mt-2 text-sm text-stone-500">{{ $user->email }} · <span class="badge {{ $user->isSuperAdmin() ? 'badge--red' : 'badge--stone' }}">{{ $user->roleLabel() }}</span></p>

<form method="POST" action="{{ route('admin.users.update', $user) }}" class="admin-card mt-6 max-w-3xl space-y-5 p-5 md:p-6">
    @csrf @method('PUT')
    <div class="grid gap-5 md:grid-cols-2">
        <div><label class="field-label" for="name">Full name</label><input class="field-input" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"></div>
        <div><label class="field-label" for="email">Email address</label><input class="field-input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255"></div>
        <div>
            <label class="field-label" for="role">Role</label>
            <select class="field-input" id="role" name="role" required>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin — manage all content</option>
                <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Super admin — content + editorial accounts</option>
            </select>
            @if ($user->is(auth()->user()))
                <p class="field-help">You cannot remove your own super admin role.</p>
            @endif
        </div>
        <div><label class="field-label" for="password">New password <span class="font-normal normal-case tracking-normal">(leave blank to keep current)</span></label><input class="field-input" type="password" id="password" name="password" minlength="12" autocomplete="new-password"><p class="field-help">At least 12 characters. Confirm below.</p></div>
        <div><label class="field-label" for="password_confirmation">Confirm new password</label><input class="field-input" type="password" id="password_confirmation" name="password_confirmation" minlength="12" autocomplete="new-password"></div>
    </div>
    <div class="flex gap-3 border-t border-stone-100 pt-5">
        <button class="btn-admin btn-admin--primary" type="submit">Save account</button>
        <a class="btn-admin btn-admin--secondary" href="{{ route('admin.users.index') }}">Cancel</a>
    </div>
</form>

@if (! $user->is(auth()->user()))
    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-6" data-confirm="Remove {{ $user->email }}? They will no longer be able to sign in.">
        @csrf @method('DELETE')
        <button class="btn-admin btn-admin--danger" type="submit">Remove this account</button>
    </form>
@endif
@endsection
