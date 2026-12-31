<div>
    @php
        $pesan = [
            'URL_REQUIRED' => 'Isi link panjangnya dulu.',
            'URL_INVALID' => 'Link harus diawali http:// atau https://.',
            'URL_TOO_LONG' => 'Link maksimal 2048 karakter.',
            'URL_OWN_DOMAIN' => 'Link ShortHub tidak bisa dipendekkan lagi.',
            'ALIAS_TOO_SHORT' => 'Alias minimal 3 karakter.',
            'ALIAS_TOO_LONG' => 'Alias maksimal 30 karakter.',
            'ALIAS_INVALID_FORMAT' => 'Pakai huruf, angka, - atau _ saja.',
            'ALIAS_FORBIDDEN' => 'Alias ini tidak boleh dipakai.',
            'ALIAS_TAKEN' => 'Alias sudah dipakai, coba yang lain.',
        ];
    @endphp

    @if (! $code)
        <form wire:submit="shorten" class="flex flex-col gap-6" novalidate>
            <label class="flex flex-col gap-1 font-bold">
                Link panjang
                <input wire:model="original_url" type="url" placeholder="Paste link panjangmu di sini" class="field font-normal">
                @error('original_url') <span class="error">{{ $pesan[$message] ?? $message }}</span> @enderror
            </label>

            <label class="flex flex-col gap-1 font-bold">
                Custom alias
                <span class="flex overflow-hidden rounded-2xl border-2 border-navy focus-within:ring-2 focus-within:ring-lime">
                    <span class="flex items-center border-r-2 border-navy bg-lavender px-4 font-mono text-sm">{{ request()->getHttpHost() }}/</span>
                    <input wire:model="alias" type="text" placeholder="Boleh kosong" class="w-full min-w-0 px-4 py-4 font-normal outline-none">
                </span>
                @error('alias') <span class="error">{{ $pesan[$message] ?? $message }}</span> @enderror
            </label>

            <button class="btn bg-lime sm:self-end sm:px-16" wire:loading.attr="disabled">Shorten!</button>
        </form>
    @else
        <div class="flex flex-col gap-4">
            <button type="button" wire:click="again" class="self-end rounded-full border-2 border-navy bg-cream px-4 py-1 text-xs font-bold">+ Shorten lagi</button>
            <p class="truncate rounded-2xl border-2 border-navy bg-cream px-4 py-3">{{ $original_url }}</p>

            <div class="panel grid items-center gap-6 md:grid-cols-[1fr_auto]">
                <div class="flex min-w-0 flex-col items-start gap-4" x-data="{ copied: false }">
                    <h2 class="font-display text-2xl font-bold">Yay, link kamu udah jadi!</h2>
                    <a href="{{ url($code) }}" target="_blank" class="w-full break-all rounded-2xl border-2 border-navy bg-white p-4 font-mono text-sm">{{ url($code) }}</a>
                    <button type="button" class="btn bg-lime"
                        x-on:click="navigator.clipboard.writeText(@js(url($code))); copied = true; setTimeout(() => copied = false, 1500)"
                        x-text="copied ? 'Copied!' : 'Copy'">Copy</button>
                </div>
                <div class="flex flex-col items-center gap-4">
                    <div class="rounded-3xl border-2 border-navy bg-white p-3">{!! $qr !!}</div>
                    <button type="button" wire:click="download" class="btn bg-white">Download QR</button>
                </div>
            </div>
        </div>
    @endif
</div>