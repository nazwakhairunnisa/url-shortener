<div class="flex flex-col gap-6">
    <form wire:submit="make" class="flex flex-col gap-4 sm:flex-row sm:items-end" novalidate>
        <label class="flex flex-1 flex-col gap-1 font-bold">
            Link tujuan
            <input wire:model="link" type="url" placeholder="Paste link apa aja" class="field font-normal">
        </label>
        <button class="btn bg-lime" wire:loading.attr="disabled">Bikin QR</button>
    </form>

    @error('link')
        <span class="error">{{ ['URL_REQUIRED' => 'Isi link dulu.', 'URL_TOO_LONG' => 'Link maksimal 2048 karakter.'][$message] ?? 'Link harus diawali http:// atau https://.' }}</span>
    @enderror

    @if ($qr)
        <div class="panel flex flex-col items-center gap-4">
            <div class="rounded-3xl border-2 border-navy bg-white p-4">{!! $qr !!}</div>
            <button type="button" wire:click="download" class="btn bg-white">Download SVG</button>
        </div>
    @endif

    <p class="rounded-2xl border-2 border-navy bg-cream px-4 py-3">QR ini langsung ke link asli, jadi gak disimpan dan kliknya gak dihitung.</p>
</div>