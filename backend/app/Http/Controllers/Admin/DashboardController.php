<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Event;
use App\Models\Media;
use App\Models\NewsletterSubscriber;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'articles' => Article::count(), 'published' => Article::where('status', 'published')->count(),
                'categories' => Category::count(), 'media' => Media::count(), 'events' => Event::count(),
                'subscribers' => NewsletterSubscriber::count(),
            ],
            'recent' => Article::with('category')->latest('updated_at')->take(6)->get(),
            'upcoming' => Event::orderBy('starts_at')->take(4)->get(),
        ]);
    }
}
