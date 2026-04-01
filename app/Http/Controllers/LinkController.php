<?php

namespace App\Http\Controllers;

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
}
