<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShortHub — Link Kamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { cream: '#FEFDEB', navy: '#0F2A55', lime: '#CEF26D', lavender: '#C9CEE6', pink: '#FFC4EC' },
            fontFamily: {
                display: ['"Wix Madefor Display"', 'sans-serif'],
                body: ['"Instrument Sans"', 'sans-serif'],
                mono: ['"Spline Sans Mono"', 'monospace'],
            },
        } } };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@700;800&family=Instrument+Sans:wght@400;600;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined&display=block" rel="stylesheet">
    <style type="text/tailwindcss">
        .pill { @apply inline-flex items-center px-4 py-1 border-2 border-navy rounded-full text-xs font-bold; }
        .icon-btn { @apply inline-flex items-center justify-center w-9 h-9 bg-white border-2 border-navy rounded-full shadow-[3px_3px_0_#0F2A55]; }
        .card { @apply bg-white border-2 border-navy shadow-[4px_4px_0_#0F2A55]; }
    </style>
</head>
<body class="bg-cream text-navy font-body antialiased">
<div class="min-h-screen flex flex-col">
    <header class="w-full max-w-6xl mx-auto px-8 pt-6 pb-4 flex items-center justify-between">
        <a href="/" class="inline-flex items-center gap-2">
            <span class="icon-btn !w-10 !h-10 !bg-lime"><span class="material-symbols-outlined" aria-hidden="true">link</span></span>
            <span class="font-display text-2xl font-bold">ShortHub</span>
        </a>
        <div class="flex items-center gap-4">
            <span class="icon-btn !w-10 !h-10 !bg-lavender text-xs font-bold" title="{{ auth()->user()->name }}">
                {{ \Illuminate\Support\Str::of(auth()->user()->name)->explode(' ')->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="card inline-flex items-center gap-1 px-6 py-2 rounded-full font-bold">
                    <span class="material-symbols-outlined" aria-hidden="true">logout</span> Logout
                </button>
            </form>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-8 py-12 flex flex-col gap-6">
        <div>
            <h1 class="font-display text-3xl font-extrabold">Link Kamu</h1>
            <p>Kelola semua short link, cek jumlah klik, atau atur status aktifnya di sini.</p>
        </div>

        <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach ([
                ['Total Link', $links->count(), 'link', 'bg-lavender'],
                ['Total Klik', $links->sum('click_count'), 'bar_chart', 'bg-lime'],
                ['Link Aktif', $links->where('is_active', true)->where('disabled_by_admin', false)->count(), 'check_circle', 'bg-pink'],
            ] as [$label, $value, $icon, $color])
                <div class="card rounded-3xl p-6 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold">{{ $label }}</p>
                        <p class="font-display text-3xl font-extrabold">{{ number_format($value, 0, ',', '.') }}</p>
                    </div>
                    <span class="inline-flex items-center justify-center w-11 h-11 border-2 border-navy rounded-full {{ $color }}">
                        <span class="material-symbols-outlined" aria-hidden="true">{{ $icon }}</span>
                    </span>
                </div>
            @endforeach
        </section>

        <section class="card rounded-[28px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-lavender border-b-2 border-navy">
                        <tr>
                            <th class="px-6 py-4">Short link</th>
                            <th class="px-6 py-4">Link asli</th>
                            <th class="px-6 py-4">Klik</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-navy/15">
                        @forelse ($links as $link)
                            <tr class="{{ $link->disabled_by_admin ? 'text-navy/70' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap font-mono text-sm">{{ preg_replace('#^https?://#', '', url($link->code)) }}</td>
                                <td class="px-6 py-4 max-w-xs truncate" title="{{ $link->original_url }}">{{ $link->original_url }}</td>
                                <td class="px-6 py-4 font-bold">{{ number_format($link->click_count, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($link->disabled_by_admin)
                                        <span class="pill bg-pink">Diblokir admin</span>
                                    @elseif ($link->is_active)
                                        <span class="pill bg-lime">Aktif</span>
                                    @else
                                        <span class="pill bg-lavender">Off</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ url('qr/'.$link->code) }}" class="icon-btn" aria-label="Lihat QR Code">
                                            <span class="material-symbols-outlined !text-base" aria-hidden="true">qr_code_2</span>
                                        </a>

                                        @php($on = $link->is_active && ! $link->disabled_by_admin)
                                        <form method="POST" action="{{ route('links.toggle', $link) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button role="switch" aria-checked="{{ $on ? 'true' : 'false' }}" aria-label="Aktifkan atau nonaktifkan link"
                                                class="flex items-center w-12 h-7 border-2 border-navy rounded-full disabled:opacity-40 disabled:cursor-not-allowed {{ $on ? 'bg-lime' : 'bg-lavender' }}"
                                                @disabled($link->disabled_by_admin)>
                                                <span class="w-4 h-4 bg-navy rounded-full {{ $on ? 'translate-x-6' : 'translate-x-1' }}"></span>
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('links.destroy', $link) }}" onsubmit="return confirm('Hapus link ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="icon-btn hover:!bg-pink" aria-label="Hapus link">
                                                <span class="material-symbols-outlined !text-base" aria-hidden="true">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center">Belum ada link.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <footer class="px-8 py-6 text-center text-xs font-bold">Shorthub - Makes your link shorter.</footer>
</div>
</body>
</html>