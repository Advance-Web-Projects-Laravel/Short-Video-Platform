<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Video;
 use App\Models\Like;

class VideoController extends Controller
{
    public function create()
    {
        return view('videos.upload');
    }


public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'video' => 'required|mimes:mp4,mov,avi|max:51200'
    ]);

    $path = $request->file('video')->store('videos', 'public');

    Video::create([
        'title' => $request->title,
        'video_path' => $path,
        'user_id' => auth()->id(),
    ]);

    return redirect('/dashboard');
}
public function index()
{
    $videos = Video::with([
        'user',
        'videoLikes',
        'comments.user'
    ])->latest()->get();

    return view('videos.index', compact('videos'));
}
public function like(Video $video)
{
    Like::firstOrCreate([
        'user_id' => auth()->id(),
        'video_id' => $video->id,
    ]);

    return back();
}
}