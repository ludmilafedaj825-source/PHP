<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news'; // щоб Laravel не шукав таблицю "news" з іншою назвою
    protected $fillable = ['user_id', 'title', 'content'];

    public function user() { return $this->belongsTo(User::class); }
    public function comments() { return $this->hasMany(Comment::class); }
}