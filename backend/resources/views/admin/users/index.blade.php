@extends('admin.layouts.app')
@section('title', 'Editorial accounts')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">People &amp; access</p>
        <h1 class="mt-1 font-serif text-5xl tracking-tight">Editorial accounts</h1>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-stone-500">Super admins can add and remove editors, reset passwords and change roles. Admins can manage all site content.</p>
    </div>
</div>

<div class="admin-card mt-6 overflow-hidden">
    <div class="border-b border-stone-100 px-5 py-4"><h2 class="font-serif text-2xl">Current accounts</h2></div>
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead><tr><th>Person</th><th>Role</th><th>Joined</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>
                        <span class="font-medium text-stone-900">{{ $user->name }}</span>
                        @if ($user->is(auth()->user()))<span class="badge badge--green ml-2">You</span>@endif
                        <p class="mt-1 text-xs text-stone-400">{{ $user->email }}</p>
                    </td>
                    <td><span class="badge {{ $user->isSuperAdmin() ? 'badge--red' : 'badge--stone' }}">{{ $user->roleLabel() }}</span></td>
                    <td class="whitespace-nowrap text-xs text-stone-400">{{ $user->created_at?->format('j M Y') }}</td>
                    <td>
                        <div class="flex items-center justify-end gap-3 text-xs font-semibold">
                            <a class="text-forest-800 hover:underline" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                            @if (! $user->is(auth()->user()))
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Remove {{ $user->email }} from the admin? They will no longer be able to sign in.">
                                    @csrf @method('DELETE')
                                    <button class="text-red-700 hover:underline" type="submit">Remove</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<section class="admin-card mt-8 p-5 md:p-6" aria-labelledby="add-account-title">
    <h2 id="add-account-title" class="font-serif text-2xl">Add an editorial account</h2>
    <p class="mt-1 text-sm text-stone-500">They will be able to sign in immediately with the password you set here. Share it with them privately; they can change it under their own account page.</p>
    <form method="POST" action="{{ route('admin.users.store') }}" class="mt-5 grid gap-5 lg:grid-cols-2">
        @csrf
        <div><label class="field-label" for="name">Full name</label><input class="field-input" id="name" name="name" value="{{ old('name') }}" required maxlength="255" placeholder="e.g. Jane Wanjiku"></div>
        <div><label class="field-label" for="email">Email address</label><input class="field-input" type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255" placeholder="editor@innovationreview.co.ke"></div>
        <div>
            <label class="field-label" for="role">Role</label>
            <select class="field-input" id="role" name="role" required>
                <option value="admin" @selected(old('role', 'admin') === 'admin')>Admin — manage all content</option>
                <option value="super_admin" @selected(old('role') === 'super_admin')>Super admin — content + editorial accounts</option>
            </select>
        </div>
        <div><label class="field-label" for="password">Temporary password</label><input class="field-input" type="password" id="password" name="password" required minlength="12" autocomplete="new-password"><p class="field-help">At least 12 characters. A passphrase works well. Confirm it below.</p></div>
        <div><label class="field-label" for="password_confirmation">Confirm password</label><input class="field-input" type="password" id="password_confirmation" name="password_confirmation" required minlength="12" autocomplete="new-password"></div>
        <div class="flex items-end"><button class="btn-admin btn-admin--primary" type="submit">Add account</button></div>
    </form>
</section>
@endsection
