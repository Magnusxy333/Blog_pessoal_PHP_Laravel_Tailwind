<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  @vite(['resources/css/index.css', 'resources/css/general.css', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

  @auth
  

  <div class="flex flex-col gap-2 items-center justify-center">
  <h1 class="text-2xl mt-2 ml-2">Areá de posts</h1>
  <div class="border-4 rounded-xl border-black p-8 w-80 h-auto flex flex-col justify-center shadow-2xl">
    <h2 class="mt-2 mb-2 ml-2">Create a New Post</h2>
    <form action="/create-post" method="POST">
      @csrf
      <input class="border-2 rounded-xl pl-2 mt-2 ml-2" type="text" name="title" placeholder="post title"><br>
      <textarea class="border-2 rounded-xl align-text-top pl-2 pb-15 mt-2 ml-2" name="body" placeholder="body content..."></textarea><br>
      <button class="border-2 mt-2 ml-2 mb-2 rounded-lg p-1 hover:bg-[#7a41b8] active:bg-[#52297a] transition-colors cursor-pointer">Save Post</button><br>
    </form>
  </div>

  <div class="border-4 rounded-xl border-black mt-2 max-w-7xl p-6">        
    <h1 class="text-2xl mt-2 ml-2">Seus posts ficam aqui!</h1>
    @foreach ($posts as $post)
    <div class="bg-purple-400 border-2 rounded-xl mb-5 pb-4 max-w-5xl mx-auto ">
      <div class="flex flex-row gap-4 relative">
        <h3 class="mr-4 p-4 text-2xl">{{$post['title']}} by {{$post->user->name}}</h3>   
        <div class="absolute right-0">
          <form action="/delete-post/{{$post->id}}" method="POST">
          @csrf
          @method('DELETE')
          <button onclick="return confirm('Certeza que deseja excluir esse post? :3');" class="bg-purple-800 border-2 pl-1 pr-1 mb-2 mr-2 mt-2 rounded-lg hover:bg-[#7a41b8] active:bg-[#52297a] transition-colors cursor-pointer" > X </button>
        </form>
        </div>
      </div>
      
      <p class="ml-2 mb-1">{{$post['body']}}</p>
      <p><a class="bg-pink-400 border-2 ml-2 mb-2 p-0.5 rounded-lg hover:bg-pink-500 active:bg-pink-600 transition-colors" href="/edit-post/{{$post->id}}">Edit</a></p>
      
    </div>
    @endforeach
  </div>

  <form action="/logout" method="POST">
    @csrf
    <button class="border-3 mt-2 ml-2 rounded-lg p-1 hover:bg-[#7a41b8] active:bg-[#52297a] transition-colors cursor-pointer">E X I T</button>
  </form>
    
  </div>

  @else
    <div class="flex flex-col items-center justify-center min-h-screen bg-rebbecapurple p-4">
    
    <h1 class="text-4xl font-bold mb-6">Projeto simples de blog pessoal</h1>

    <div class="flex flex-row flex-wrap items-center justify-center gap-5">
        
        <div class="border-4 rounded-xl border-black p-8 w-80 h-auto flex flex-col justify-center shadow-2xl">
            <h2 class="text-xl font-bold mb-4">Auth form</h2>
            <form action="/register" method="POST">
                @csrf
                <label>Your name:</label><br>
                <input class="border-2 p-0.5 w-full mb-2 text-black" name="name" type="text" placeholder="name"><br>
                <label>Your email:</label><br>
                <input class="border-2 p-0.5 w-full mb-2 text-black" name="email" type="text" placeholder="email"><br>
                <label>Your password:</label><br>
                <input class="border-2 p-0.5 w-full mb-4 text-black" name="password" type="password" placeholder="password"><br>
                <button class="border-2 border-black text-black px-4 py-1 rounded-lg hover:bg-[#7a41b8] active:bg-[#52297a] transition-colors cursor-pointer">Register</button>
            </form>
        </div>

        <div class="border-4 rounded-xl border-black p-8 w-80 h-auto flex flex-col justify-center shadow-2xl">
            <h2 class="text-xl font-bold mb-4">Login form</h2>
            <form action="/login" method="POST">
                @csrf
                <label>Your name:</label><br>
                <input class="border-2 p-0.5 w-full mb-2 text-black" name="loginname" type="text" placeholder="name"><br>
                <label>Your password:</label><br>
                <input class="border-2 p-0.5 w-full mb-4 text-black" name="loginpassword" type="password" placeholder="password"><br>
                <button class="border-2 border-black text-black px-4 py-1 rounded-lg hover:bg-[#7a41b8] active:bg-[#52297a] transition-colors cursor-pointer">Log in</button>
            </form>
        </div>
        
    </div>

    <a class="underline text-2xl mt-8 hover:text-gray-300 transition-colors" href="{{ route('about') }}">
        SOBRE O SITE
    </a>

</div>

  @endauth

</body>
</html>