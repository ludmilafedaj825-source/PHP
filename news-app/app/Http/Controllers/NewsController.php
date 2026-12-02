<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('user')->latest()->paginate(10);
        return view('news.index', compact('news'));
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
        ]);

        $request->user()->news()->create($data);

        return redirect()->route('news.index');
    }

    public function show(News $news)
    {
        $news->load(['user', 'comments.user']);
        return view('news.show', compact('news'));
    }
}