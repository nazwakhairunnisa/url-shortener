<?php

namespace App\Livewire;

use Livewire\Component;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrForm extends Component
{
    public string $link = '';
    public ?string $result = null;

    public function make(): void
    {
        $this->link = trim($this->link);
        $this->result = null;

        $this->validate(['link' => 'bail|required|max:2048|url:http,https'], [
            'link.required' => 'URL_REQUIRED',
            'link.max' => 'URL_TOO_LONG',
            'link.url' => 'URL_INVALID',
        ]);

        $this->result = $this->link;
    }

    public function download()
    {
        $svg = $this->qr();

        return response()->streamDownload(fn () => print $svg, 'qr.svg');
    }

    private function qr(): string
    {
        return (string) QrCode::size(190)->margin(1)->color(15, 42, 85)->generate($this->result);
    }

    public function render()
    {
        return view('livewire.qr-form', ['qr' => $this->result ? $this->qr() : null]);
    }
}