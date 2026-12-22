@extends('admin.layouts.app')
@section('title', 'Site text')
@section('content')
<p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">Site-wide content</p>
<h1 class="mt-1 font-serif text-5xl tracking-tight">Site text</h1>
<p class="mt-2 max-w-2xl text-sm leading-6 text-stone-500">Short editorial lines used across the homepage, About section and contact details. Article, Page and Event content live in their own tabs.</p>
<form method="POST" action="{{ route('admin.settings.update') }}" class="mt-6 space-y-6">
    @csrf @method('PUT')
    @foreach ($groups as $group => $settings)
        <section class="admin-card p-5 md:p-6">
            <h2 class="font-serif text-2xl">{{ ucfirst($group) }}</h2>
            <div class="mt-5 grid gap-5 lg:grid-cols-2">
                @foreach ($settings as $setting)
                    <div class="{{ $setting->input_type === 'textarea' ? 'lg:col-span-2' : '' }}">
                        <label class="field-label" for="setting-{{ $setting->key }}">{{ $setting->label ?: $setting->key }}</label>
                        @if ($setting->input_type === 'textarea')
                            <textarea class="field-input" id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" rows="2">{{ old('settings.'.$setting->key, $setting->value) }}</textarea>
                        @else
                            <input class="field-input" type="{{ in_array($setting->input_type, ['email','url']) ? $setting->input_type : 'text' }}" id="setting-{{ $setting->key }}" name="settings[{{ $setting->key }}]" value="{{ old('settings.'.$setting->key, $setting->value) }}">
                        @endif
                        <p class="field-help"><code>{{ $setting->key }}</code></p>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
    <button class="btn-admin btn-admin--primary" type="submit">Save site text</button>
</form>
@endsection
