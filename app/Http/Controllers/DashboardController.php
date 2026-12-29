<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function index()
    {
        $links = Link::where('user_id', auth()->id())->latest()->get();

        return view('dashboard', ['links' => $links]);
    }

    public function toggle(Link $link)
    {
        Gate::authorize('toggle', $link);
        $link->update(['is_active' => ! $link->is_active]);

        return back();
    }

    public function destroy(Link $link)
    {
        Gate::authorize('delete', $link);
        $link->delete();

        return back();
    }
}