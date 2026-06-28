<!DOCTYPE html>
<html>
<head>
    <title>Upload Video</title>
</head>
<body>

<h2>Upload Video</h2>

<form action="/upload" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" placeholder="Video Title">
    <br><br>

    <input type="file" name="video">
    <br><br>

    <button type="submit">Upload</button>
</form>
<a href="/register"
               class="bg-orange-500 text-black text-center py-3 rounded-lg">
            العودة ل لوحه التحكم
            </a>

</body>
</html>