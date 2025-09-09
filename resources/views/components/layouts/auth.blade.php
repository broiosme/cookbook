<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CookBook - Auth</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: url("https://images.unsplash.com/photo-1600891964599-f61ba0e24092?auto=format&fit=crop&w=1920&q=80")
                        no-repeat center center fixed;
            background-size: cover;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center font-inter relative">

    <!-- Overlay supaya teks/form tetap jelas -->
    <div class="absolute inset-0 bg-black/40"></div>

    <!-- Container form dengan efek blur -->
   <div class="relative z-10 w-full max-w-md 
            bg-white shadow-2xl rounded-2xl p-8 
            border border-gray-200 text-gray-900 ">
    {{-- Konten halaman login/register --}}
    {{ $slot }}
</div>

</body>
</html>
