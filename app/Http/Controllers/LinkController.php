<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Models\Click;
use App\Models\Link;
use App\Services\ShortCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function store(StoreLinkRequest $request)
    {
        do {
            $code = Str::random(6);
        } while (Link::where('short_url', $code)->exists());

        $link = Link::create([
            'original_url' => $request->url,
            'short_url'    => $code,
        ]);

        return response()->json([
            'short_url' => url('/' . $link->short_url),
        ], 201);
    }


    public function redirect($code, Request $request)
    {
        $link = Link::where('short_url', $code)->firstOrFail();

        Click::create([
            'link_id' => $link->id,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect($link->original_url);
    }
}
