<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'CookBook - Resep Masakan')</title>

    <!-- Fonts & Tailwind -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body class="font-poppins bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <!-- 🌐 Navbar -->
    <header class="bg-white dark:bg-gray-800 shadow-md">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">CookBook</a>
            
            <nav class="space-x-6">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <a href="{{ route('resep') }}" class="hover:text-indigo-600">Resep</a>
                <a href="" class="hover:text-indigo-600">Tentang</a>
                <a href="" class="hover:text-indigo-600">Kontak</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                    
                    <!-- Tombol Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="ml-4 bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-indigo-600">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- 🌟 Konten Halaman -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- 📌 Footer -->
    <footer class="bg-gray-100 dark:bg-gray-800 py-6 mt-10">
        <div class="container mx-auto text-center text-gray-600 dark:text-gray-400">
            <p>&copy; {{ date('Y') }} CookBook. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
