<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
  @vite(['resources/css/index.css', 'resources/css/general.css', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

  <div class="flex flex-wrap items-center justify-center mt-10">
    <div class="border-4 rounded-xl border-black p-8 w-80 h-auto flex flex-col justify-center shadow-2xl">
      <h1 class="text-2xl mt-2 mb-2 ml-2 text-center">Edit post</h1>
      <form action="/edit-post/{{$post->id}}" method="POST">
        @csrf
        @method('PUT')
        <input class="border-2 rounded-xl pl-2 mt-2 ml-2" type="text" name="title" value="{{$post->title}}"> <br>
        <textarea class="border-2 rounded-xlalign-text-top pl-2 pb-15 mt-2 ml-2" name="body">{{$post->body}}</textarea><br>
        <button class="border-2 mt-2 ml-2 mb-2 rounded-lg p-1 cursor-pointer">Save Changes</button>
        </form>
    </div>
  </div>

  
</body>
</html>