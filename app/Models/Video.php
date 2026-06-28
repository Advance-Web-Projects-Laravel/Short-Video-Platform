<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Video extends Model
{
    protected $fillable = [
        'title',
        'video_path',
        'user_id',
        'views',
        'likes'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
   public function videoLikes()
{
    return $this->hasMany(Like::class);
}
public function comments()
{
    return $this->hasMany(Comment::class);
}
}