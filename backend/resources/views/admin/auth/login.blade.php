<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Sign in · Innovation Review Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ivory">
<main class="mx-auto flex min-h-screen w-full max-w-[1500px] items-center px-4 py-10 md:px-8">
    <div class="grid w-full overflow-hidden rounded-[2rem] border border-stone-200 bg-white shadow-2xl shadow-forest-950/10 lg:grid-cols-[1.05fr_0.95fr]">
        <section class="relative hidden overflow-hidden bg-forest-900 p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full border border-white/10"></div>
            <div class="absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-forest-800/70"></div>
            <div class="relative">
                <p class="text-[0.66rem] font-semibold uppercase tracking-[0.28em] text-emerald-100/70">Innovation Review</p>
                <h1 class="mt-6 max-w-md font-serif text-6xl font-normal leading-[0.98] tracking-[-0.03em]">The editorial<br><em class="font-normal text-emerald-100">desk.</em></h1>
                <p class="mt-6 max-w-sm text-sm leading-7 text-emerald-50/75">Publish the main story, file reports by desk, add images and media, and keep the homepage fresh.</p>
            </div>
            <p class="relative text-xs leading-6 text-emerald-100/55">Showcasing Africa’s Novelty.</p>
        </section>
        <section class="flex items-center p-7 sm:p-12">
            <div class="mx-auto w-full max-w-sm">
                <p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">Admin access</p>
                <h2 class="mt-3 font-serif text-4xl tracking-tight">Welcome back.</h2>
                <p class="mt-2 text-sm leading-6 text-stone-500">Sign in with your editorial account to manage the site.</p>
                @if ($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('admin.login.store') }}" class="mt-7 space-y-4">
                    @csrf
                    <div>
                        <label class="field-label" for="email">Email address</label>
                        <input class="field-input" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@innovationreview.co.ke">
                    </div>
                    <div>
                        <label class="field-label" for="password">Password</label>
                        <input class="field-input" type="password" id="password" name="password" required autocomplete="current-password">
                    </div>
                    <label class="flex items-center gap-2 text-xs text-stone-600"><input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-stone-300"> Remember me on this device</label>
                    <button type="submit" class="btn-admin btn-admin--primary w-full py-3">Sign in →</button>
                </form>
                <p class="mt-6 text-xs leading-5 text-stone-400">Authorised editors only. All sign-ins and content changes are logged.</p>
            </div>
        </section>
    </div>
</main>
</body>
</html>
