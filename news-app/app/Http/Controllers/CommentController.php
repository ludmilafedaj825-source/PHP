<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, News $news)
    {
        $data = $request->validate([
            'body' => 'required|max:1000',
        ]);

        $news->comments()->create($data + ['user_id' => $request->user()->id]);

        return back();
    }
}