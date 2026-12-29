<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShortHub — Login</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#FEFDEB',
                        navy: '#0F2A55',
                        orange: '#CEF26D',
                        lavender: '#C9CEE6',
                        pink: '#FFC4EC',
                    },
                    spacing: {
                        'gutter-xs': '4px',
                        'gutter-sm': '8px',
                        'gutter-md': '16px',
                        'gutter-lg': '24px',
                        'gutter-xl': '32px',
                        'section': '48px',
                        'page-margin': '32px',
                    },
                    fontFamily: {
                        display: ['"Wix Madefor Display"', 'sans-serif'],
                        body: ['"Instrument Sans"', 'sans-serif'],
                    },
                    fontSize: {
                        'display-lg': ['56px', { lineHeight: '62px', letterSpacing: '-1.5px', fontWeight: '800' }],
                        'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.75px', fontWeight: '800' }],
                        'headline-md': ['24px', { lineHeight: '30px', letterSpacing: '-0.25px', fontWeight: '700' }],
                        'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
                        'body-md': ['15px', { lineHeight: '22px', fontWeight: '400' }],
                        'label-lg': ['15px', { lineHeight: '20px', fontWeight: '700' }],
                        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '700' }],
                    },
                },
            },
        };
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@700;800&family=Instrument+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">

    <style>
        .btn-tactile { box-shadow: 4px 4px 0 #0F2A55; transition: transform 120ms ease-out, box-shadow 120ms ease-out; }
        .btn-tactile:hover { transform: translate(2px, 2px); box-shadow: 2px 2px 0 #0F2A55; }
        .btn-tactile:active { transform: translate(4px, 4px); box-shadow: 0 0 0 #0F2A55; }
    </style>
</head>
<body class="bg-cream text-navy font-body antialiased selection:bg-pink">
<div class="min-h-screen flex flex-col">

    <header class="w-full max-w-6xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
        <a href="/" class="inline-flex items-center gap-gutter-sm group">
            <span class="inline-flex items-center justify-center w-10 h-10 bg-orange border-2 border-navy rounded-full shadow-[3px_3px_0_#0F2A55] transition-transform group-hover:-rotate-6">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0F2A55" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path>
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>
                </svg>
            </span>
            <span class="font-display text-headline-md">ShortHub</span>
        </a>

        <a href="/" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm bg-white border-2 border-navy rounded-full btn-tactile">
            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
            <span class="text-label-lg">Back to home</span>
        </a>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-page-margin py-section flex items-center">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 items-center gap-gutter-xl">

            <section class="lg:col-span-6 flex justify-center">
                <img src="{{ asset('images/loginvector.png') }}" alt="Dua karakter bersorak dan melakukan tos bersama" class="w-full max-w-lg h-auto object-contain">
            </section>

            <section class="lg:col-span-6 flex flex-col items-start gap-gutter-lg lg:pl-gutter-xl">
                <div class="flex flex-col gap-gutter-md">
                    <h1 class="font-display text-display-lg-mobile md:text-display-lg">Your links, your rules.</h1>
                    <p class="text-body-lg max-w-md">Login untuk menggunakan semua fitur kelola link:</p>
                </div>

                <ul class="flex flex-col gap-gutter-sm">
                    <li class="flex items-center gap-gutter-sm">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-lavender border-2 border-navy rounded-full">
                            <span class="material-symbols-outlined !text-[16px]" aria-hidden="true">folder</span>
                        </span>
                        <span class="text-body-md !font-semibold">Semua link tersimpan rapi</span>
                    </li>
                    <li class="flex items-center gap-gutter-sm">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-pink border-2 border-navy rounded-full">
                            <span class="material-symbols-outlined !text-[16px]" aria-hidden="true">bar_chart</span>
                        </span>
                        <span class="text-body-md !font-semibold">Cek jumlah klik</span>
                    </li>
                    <li class="flex items-center gap-gutter-sm">
                        <span class="inline-flex items-center justify-center w-8 h-8 bg-[#F36509] border-2 border-navy rounded-full">
                            <span class="material-symbols-outlined !text-[16px]" aria-hidden="true">toggle_on</span>
                        </span>
                        <span class="text-body-md !font-semibold">On/off link kapan aja</span>
                    </li>
                </ul>

                <div class="w-full max-w-sm flex flex-col gap-gutter-md">
                    @if (session('error'))
                        <p role="alert" class="rounded-2xl border-2 border-navy bg-pink px-gutter-md py-gutter-sm text-body-md">{{ session('error') }}</p>
                    @endif

                    <a href="{{ route('google.redirect') }}" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md bg-orange border-2 border-navy rounded-full btn-tactile">
                        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" class="shrink-0">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"></path>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
                        </svg>
                        <span class="text-label-lg">Login dengan Google</span>
                    </a>

                    <p class="text-body-md">Belum punya akun? Otomatis dibuatin kok.</p>
                </div>
            </section>
        </div>
    </main>

    <footer class="px-page-margin py-gutter-lg text-center">
        <p class="text-label-sm">Shorthub - Makes your link shorter.</p>
    </footer>
</div>
</body>
</html>