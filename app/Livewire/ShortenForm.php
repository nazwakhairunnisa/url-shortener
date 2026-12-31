<?php

namespace App\Livewire;

use App\Http\Requests\StoreLinkRequest;
use App\Models\Link;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;
use Livewire\Component;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ShortenForm extends Component
{
    public string $original_url = '';
    public string $alias = '';
    public ?string $code = null;

    public function shorten(): void
    {
        $this->original_url = trim($this->original_url);
        $this->alias = trim($this->alias);

        // Aturan dan pesan yang sama dengan API
        $request = new StoreLinkRequest;
        $this->validate($request->rules(), $request->messages());

        $code = $this->alias;
        if ($code === '') {
            do {
                $code = Str::random(7);
            } while (Link::withTrashed()->where('code', $code)->exists());
        }

        $link = new Link(['original_url' => $this->original_url, 'code' => $code]);
        $link->user_id = auth()->id();

        try {
            $link->save();
        } catch (UniqueConstraintViolationException) {
            $this->addError('alias', 'ALIAS_TAKEN');
            return;
        }

        $this->code = $code;
    }

    public function download()
    {
        $svg = $this->qr();

        return response()->streamDownload(fn () => print $svg, "qr-{$this->code}.svg");
    }

    public function again(): void
    {
        $this->reset();
    }

    private function qr(): string
    {
        return (string) QrCode::size(150)->margin(1)->color(15, 42, 85)->generate(url($this->code));
    }

    public function render()
    {
        return view('livewire.shorten-form', ['qr' => $this->code ? $this->qr() : null]);
    }
}