<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShortHub — Your links, shorter</title>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&family=Wix+Madefor+Display:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-cream font-body text-navy">
    <header class="mx-auto flex w-full max-w-6xl items-center justify-between p-6">
        <a href="/" class="font-display text-2xl font-extrabold">ShortHub</a>
        <a href="{{ auth()->check() ? url('/dashboard') : url('/login') }}" class="login_btn bg-navy text-white">{{ auth()->check() ? 'Dashboard' : 'Masuk' }}</a>
    </header>

    <main class="mx-auto flex w-full max-w-2xl flex-1 flex-col items-center gap-8 px-6 py-10">
        <div class="flex flex-col items-center gap-4 text-center">
            <span class="-rotate-2 rounded-full border-2 border-navy bg-pink px-4 py-1 text-xs font-bold shadow-[3px_3px_0_var(--color-navy)]">100% Gratis &amp; Instan</span>
            <h1 class="font-display text-4xl font-extrabold md:text-6xl">Your links, shorter</h1>
            <p class="text-lg">Paste, klik, share. Short links, fast work.</p>
        </div>

        <div class="w-full rounded-[28px] border-2 border-navy bg-white p-6 shadow-[6px_6px_0_var(--color-navy)] md:p-8" x-data="{ tab: 'shorten' }">
            <div class="mb-6 inline-flex flex-wrap gap-1 rounded-full border-2 border-navy bg-lavender p-1">
                <button type="button" x-on:click="tab = 'shorten'" :class="tab === 'shorten' && 'bg-lime !border-navy'" class="rounded-full border-2 border-transparent px-5 py-2 font-bold">Shorten URL</button>
                <button type="button" x-on:click="tab = 'qr'" :class="tab === 'qr' && 'bg-lime !border-navy'" class="rounded-full border-2 border-transparent px-5 py-2 font-bold">QR Generator</button>
            </div>
            <div x-show="tab === 'shorten'"><livewire:shorten-form /></div>
            <div x-show="tab === 'qr'" x-cloak><livewire:qr-form /></div>
        </div>
    </main>

    <footer class="p-6 text-center text-xs font-bold">Shorthub - Makes your link shorter.</footer>
    @livewireScripts
</body>
</html>