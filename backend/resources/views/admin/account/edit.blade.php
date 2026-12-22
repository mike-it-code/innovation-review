@extends('admin.layouts.app')
@section('title', 'My account')
@section('content')
<a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.dashboard') }}">← Dashboard</a>
<h1 class="mt-2 font-serif text-5xl tracking-tight">My account</h1>
<p class="mt-2 text-sm text-stone-500">{{ $user->email }} · {{ $user->roleLabel() }}</p>

<form method="POST" action="{{ route('admin.account.update') }}" class="admin-card mt-6 max-w-3xl space-y-5 p-5 md:p-6">
    @csrf @method('PUT')
    <div class="grid gap-5 md:grid-cols-2">
        <div><label class="field-label" for="name">Full name</label><input class="field-input" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="255"></div>
        <div><label class="field-label" for="email">Email address</label><input class="field-input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255"></div>
        <div class="md:col-span-2">
            <label class="field-label" for="current_password">Current password</label>
            <input class="field-input" type="password" id="current_password" name="current_password" required autocomplete="current-password">
            <p class="field-help">Required to save any change on this page.</p>
        </div>
        <div><label class="field-label" for="password">New password <span class="font-normal normal-case tracking-normal">(optional)</span></label><input class="field-input" type="password" id="password" name="password" minlength="12" autocomplete="new-password"><p class="field-help">Leave blank to keep the current password. At least 12 characters.</p></div>
        <div><label class="field-label" for="password_confirmation">Confirm new password</label><input class="field-input" type="password" id="password_confirmation" name="password_confirmation" minlength="12" autocomplete="new-password"></div>
    </div>
    <div class="flex gap-3 border-t border-stone-100 pt-5">
        <button class="btn-admin btn-admin--primary" type="submit">Save my account</button>
        <a class="btn-admin btn-admin--secondary" href="{{ route('admin.dashboard') }}">Cancel</a>
    </div>
</form>
@endsection
