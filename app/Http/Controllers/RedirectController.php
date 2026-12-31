<?php

namespace App\Http\Controllers;

use App\Models\Link;

class RedirectController extends Controller
{
    public function __invoke(string $code)
    {
        $link = Link::where('code', $code)->where('is_active', true)->firstOrFail();

        $link->increment('click_count');

        return redirect()->away($link->original_url);
    }
}