<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Editorial desk') · Innovation Review Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="min-h-screen">
    <header class="bg-forest-900 text-white">
        <div class="mx-auto flex max-w-[1500px] flex-wrap items-center justify-between gap-4 px-4 py-4 md:px-8">
            <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-innovation text-sm font-bold text-white">IR</span>
                <span>
                    <span class="block font-serif text-2xl leading-none tracking-tight">Innovation Review</span>
                    <span class="mt-1 block text-[0.62rem] font-semibold uppercase tracking-[0.24em] text-emerald-100/70">Editorial desk</span>
                </span>
            </a>
            @auth
                <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-emerald-50/80">
                    <a href="{{ config('site.frontend_url') }}" target="_blank" rel="noopener" class="underline decoration-white/30 underline-offset-4 transition hover:text-white">View website ↗</a>
                    <a href="{{ route('admin.account.edit') }}" class="hidden underline decoration-white/30 underline-offset-4 transition hover:text-white sm:inline">{{ auth()->user()->email }}</a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-white/25 px-3 py-1.5 text-xs font-medium text-white transition hover:border-white/60">Sign out</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    @auth
        <nav class="border-b border-stone-200 bg-white" aria-label="Admin navigation">
            <div class="mx-auto flex max-w-[1500px] items-center gap-1 overflow-x-auto px-4 py-2 md:px-8">
                @php
                    $navItems = [
                        ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
                        ['admin.articles.index', 'Articles', 'admin.articles.*'],
                        ['admin.categories.index', 'Categories', 'admin.categories.*'],
                        ['admin.media.index', 'Media library', 'admin.media.*'],
                        ['admin.pages.index', 'Pages', 'admin.pages.*'],
                        ['admin.events.index', 'Events', 'admin.events.*'],
                        ['admin.magazines.index', 'Magazines', 'admin.magazines.*'],
                        ['admin.settings.index', 'Site text', 'admin.settings.*'],
                        ['admin.subscribers.index', 'Subscribers', 'admin.subscribers.*'],
                    ];
                    if (auth()->user()->isSuperAdmin()) {
                        $navItems[] = ['admin.users.index', 'Users', 'admin.users.*'];
                    }
                @endphp
                @foreach ($navItems as [$route, $label, $pattern])
                    <a href="{{ route($route) }}" class="admin-nav-link {{ request()->routeIs($pattern) ? 'is-active' : '' }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </div>
        </nav>
    @endauth

    <main class="mx-auto w-full max-w-[1500px] px-4 py-8 md:px-8">
        @if (session('status'))
            <div class="mb-6 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                <span aria-hidden="true" class="mt-0.5 font-bold">✓</span><span>{{ session('status') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                <p class="font-semibold">Please check the form.</p>
                <ul class="mt-1 list-inside list-disc text-xs leading-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
