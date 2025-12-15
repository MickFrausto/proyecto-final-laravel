<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-3xl font-bold mb-4">
            Bienvenido a la plataforma
        </h1>

        <p class="mb-6 text-gray-600">
            Inicia sesión o regístrate para continuar
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">
                Iniciar sesión
            </a>

            <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-300 rounded">
                Registrarse
            </a>
        </div>
    </div>
</body>
</html>
