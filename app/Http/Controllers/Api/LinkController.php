<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;
use App\Models\Link;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function store(StoreLinkRequest $request)
    {
        $data = $request->validated();
        $code = $data['alias'] ?? null;

        if (! $code) {
            do {
                $code = Str::random(7);
            } while (Link::withTrashed()->where('code', $code)->exists());
        }

        try {
            $link = Link::create([
                'original_url' => $data['original_url'],
                'code' => $code,
            ]);
        } catch (UniqueConstraintViolationException) {
            return response()->json(['message' => 'ALIAS_TAKEN'], 422);
        }

        return response()->json(['message' => 'LINK_CREATED', 'data' => $link], 201);
    }

    public function show(Link $link)
    {
        return response()->json(['data' => $link]);
    }

    public function update(UpdateLinkRequest $request, Link $link)
    {
        $data = $request->validated();

        if ($link->disabled_by_admin && $request->boolean('is_active')) {
            return response()->json(['message' => 'LINK_DISABLED_BY_ADMIN'], 403);
        }

        $link->update($data);

        return response()->json(['message' => 'LINK_UPDATED', 'data' => $link]);
    }

    public function destroy(Link $link)
    {
        $link->delete();

        return response()->json(['message' => 'LINK_DELETED']);
    }
}