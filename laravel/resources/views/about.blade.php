<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    @vite(['resources/css/index.css', 'resources/css/general.css', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <div class="flex items-center justify-center min-h-screen bg-rebbecapurple"> 
        <div class="border-4 border-black p-8 w-80 h-80 flex flex-col justify-center shadow-2xl">
            <h1 class="text-xl font-bold mb-4">Sobre este Projeto</h1>
            <p class="mb-6">Site com autenticação desenvolvido com Laravel e Tailwind CSS, com a finalidade de criar, editar e deletar posts.</p>
            <a href="/" class="text-black underline font-bold hover:text-white transition-colors">
                Voltar para Home
            </a>
        </div>
    </div>


<!---   

    <div class="container mt-2 ml-2 p-2">
        <h1>Sobre este Projeto</h1>
        <p>Este site foi desenvolvido com Laravel.</p>
        <a class="underline" href="/">Voltar para Home</a>
    </div>

---->
    
</body>
</html>