<!DOCTYPE html>
<html>
<head>
    <title>Video Feed</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="max-w-xl mx-auto py-8">

    <h1 class="text-3xl font-bold text-center mb-8">
        🎬 Video Feed
    </h1>

    @foreach($videos as $video)

    <div class="bg-white rounded-xl shadow-lg p-4 mb-8">

        <div class="flex justify-between items-center mb-3">
            <h2 class="text-xl font-bold">
                {{ $video->title }}
            </h2>

            <span class="text-gray-500">
                👤 {{ $video->user->name }}
            </span>
        </div>

        <p class="text-gray-500 mb-3">
            👁 {{ $video->views }} مشاهدة
        </p>

        <video class="w-full rounded-lg" controls>
            <source src="{{ asset('storage/' . $video->video_path) }}" type="video/mp4">
        </video>

        <div class="mt-4 flex items-center gap-4">

            <form action="/videos/{{ $video->id }}/like" method="POST">
                @csrf

                <button
                    class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    ❤️ إعجاب
                </button>
            </form>

            <span class="font-bold">
                ❤️ {{ $video->videoLikes->count() }}
            </span>

        </div>

        <div class="mt-6">

            <form action="/videos/{{ $video->id }}/comment" method="POST">
                @csrf

                <input
                    type="text"
                    name="content"
                    placeholder="اكتب تعليقاً..."
                    class="border rounded-lg p-2 w-full"
                >

                <button
                    class="mt-2 bg-blue-500 text-white px-4 py-2 rounded-lg">
                    إرسال
                </button>
            </form>
            

            <div class="mt-4">

                @foreach($video->comments as $comment)

                <div class="bg-gray-100 p-2 rounded-lg mb-2">
                    <strong>{{ $comment->user->name }}</strong>
                    <br>
                    {{ $comment->content }}
                </div>

                @endforeach

            </div>

        </div>

    </div>

    @endforeach
    <a href="/register"
               class="bg-orange-500 text-black text-center py-3 rounded-lg">
            العودة ل لوحه التحكم
            </a>

</div>

</body>
</html>