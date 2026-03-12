<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\Club;
use App\Models\News;

class WelcomeController extends Controller
{
    public function index()
    {
        // Cache active clubs for 60 seconds
        $clubs = Cache::remember('welcome_active_clubs', 60, function () {
            return Club::where('status', 'active')->limit(3)->get();
        });

        // Cache latest news for 60 seconds
        $news = Cache::remember('welcome_latest_news', 60, function () {
            return News::latest('published_at')->limit(3)->get();
        });

        return view('welcome', compact('clubs', 'news'));
    }
}
