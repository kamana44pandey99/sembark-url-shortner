<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\ShortUrl;
use App\Models\Company;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('SuperAdmin')) {
            $urls = ShortUrl::with(['creator','company'])->get();
        } elseif ($user->hasRole('Admin')) {
            $urls = ShortUrl::with(['creator','company'])
                ->where('company_id', $user->company_id)
                ->get();
        } else {
            $urls = ShortUrl::with(['creator','company'])
                ->where('created_by', $user->id)
                ->get();
        }


        return view('short-urls.index', compact('urls'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', ShortUrl::class);

        $request->validate([
            'original_url' => 'required|url'
        ]);

        ShortUrl::create([
            'company_id'   => auth()->user()->company_id,
            'created_by'   => auth()->id(),
            'original_url' => $request->original_url,
            'short_code'   => Str::random(6),
        ]);

        return redirect('/short-urls');
    }

    public function redirect($code)
    {
        $url = ShortUrl::where('short_code', $code)->firstOrFail();
        return redirect()->away($url->original_url);
    }
}
