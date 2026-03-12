<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\SchoolEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LmsDashboardController extends Controller
{
    /** School news feed */
    public function news()
    {
        $news = News::latest('published_at')->paginate(10);
        return view('lms.news.index', compact('news'));
    }

    public function newsShow(News $news)
    {
        return view('lms.news.show', compact('news'));
    }

    /** Academic calendar */
    public function calendar()
    {
        $events = SchoolEvent::orderBy('start_date')->get()->map(fn($e) => [
            'id'    => $e->id,
            'title' => $e->title,
            'start' => $e->start_date,
            'end'   => $e->end_date,
            'color' => $e->color ?? '#cc0000',
            'description' => $e->description ?? '',
        ]);
        return view('lms.calendar', compact('events'));
    }
}
