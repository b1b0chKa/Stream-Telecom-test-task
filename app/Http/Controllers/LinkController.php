<?php

namespace App\Http\Controllers;

use App\Models\Click;
use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required|url',
        ]);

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
        $link = Link::where('short_code', $code)->firstOrFail();

        Click::create([
            'link_id' => $link->id,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect($link->original_url);
    }
}
