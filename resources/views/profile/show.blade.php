<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h1>{{ $user->name }}</h1>

<p>Email: {{ $user->email }}</p>

<h2>فيديوهات المستخدم</h2>

@foreach($user->videos as $video)

    <h3>{{ $video->title }}</h3>

    <video width="300" controls>
        <source src="{{ asset('storage/' . $video->video_path) }}">
    </video>

@endforeach

</body>
</html>