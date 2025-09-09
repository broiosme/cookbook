<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CookBook - Resep Masakan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --primary: #22c55e;
            --primary-600: #16a34a;
            --primary-700: #15803d;
            --primary-800: #166534;
            --dark: #0f172a;
            --light: #f8fafc;
            --muted: #64748b;
            --bg: #0b1220;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #0f172a;
            background: #f8fafc;
            overflow-x: hidden;
        }

        .container {
            width: min(1120px, 90%);
            margin: 0 auto;
        }

        /* =================== NAVBAR =================== */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: saturate(180%) blur(10px);
            background: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid rgba(100, 116, 139, 0.15);
        }

        .nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: white;
            font-weight: 800;
            box-shadow: 0 10px 20px rgba(34, 197, 94, 0.25);
        }

        .logo-text {
            font-weight: 700;
            font-size: 20px;
            color: #0f172a;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-links a {
            text-decoration: none;
            color: #334155;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-links a:hover {
            color: var(--primary-700);
        }

        .auth-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            padding: 10px 16px;
            border-radius: 10px;
            border: 1px solid rgba(100, 116, 139, 0.25);
            background: white;
            color: #0f172a;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.08);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            border: none;
            box-shadow: 0 10px 20px rgba(34, 197, 94, 0.2);
        }

        .btn-primary:hover {
            background: var(--primary-700);
        }

        /* =================== HERO =================== */
        .hero {
            padding: 72px 0 40px;
            background: linear-gradient(180deg, rgba(34, 197, 94, 0.06), transparent);
            border-bottom: 1px solid rgba(100, 116, 139, 0.15);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 40px;
            align-items: center;
        }

        .hero-title {
            font-size: clamp(28px, 3.6vw, 48px);
            font-weight: 800;
            line-height: 1.1;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .hero-title em {
            color: var(--primary-700);
            font-style: normal;
            position: relative;
        }

        .hero-title em::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 100%;
            height: 12px;
            background: linear-gradient(90deg, rgba(34, 197, 94, 0.15), rgba(34, 197, 94, 0.03));
            border-radius: 8px;
            z-index: -1;
        }

        .hero-subtitle {
            margin-top: 14px;
            color: #475569;
            font-size: clamp(14px, 1.6vw, 16px);
        }

        .hero-actions {
            margin-top: 24px;
            display: flex;
            gap: 12px;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-top: 28px;
        }

        .stat {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            padding: 16px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 6px 12px rgba(15, 23, 42, 0.05);
        }

        .stat .num {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
        }

        .stat .label {
            color: #64748b;
            font-size: 12px;
        }

        .hero-image {
            position: relative;
            height: 380px;
            border-radius: 24px;
            overflow: hidden;
            background: radial-gradient(60% 60% at 20% 20%, rgba(255, 255, 255, 0.25), transparent), url('https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=1974&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            box-shadow: 0 40px 120px rgba(34, 197, 94, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.15);
        }

        .hero-badge {
            position: absolute;
            top: 16px;
            left: 16px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(100, 116, 139, 0.2);
            padding: 8px 12px;
            border-radius: 16px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08);
        }

        .hero-card {
            position: absolute;
            bottom: 16px;
            right: 16px;
            width: 56%;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(100, 116, 139, 0.2);
            padding: 12px;
            border-radius: 14px;
            display: grid;
            grid-template-columns: 64px 1fr;
            gap: 12px;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.1);
        }

        .hero-card img {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid rgba(100, 116, 139, 0.15);
        }

        .hero-card .title {
            font-weight: 700;
            font-size: 14px;
            color: #0f172a;
        }

        .hero-card .meta {
            font-size: 12px;
            color: #64748b;
        }

        /* =================== SEARCH =================== */
        .search {
            margin-top: 28px;
            display: flex;
            gap: 12px;
            align-items: center;
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            border-radius: 14px;
            padding: 10px 12px;
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.05);
        }

        .search input {
            flex: 1;
            border: none;
            outline: none;
            padding: 10px 12px;
            font-size: 14px;
            background: transparent;
        }

        /* =================== CATEGORIES =================== */
        .section {
            padding: 36px 0;
        }

        .section h2 {
            font-size: 22px;
            margin-bottom: 16px;
            letter-spacing: 0.2px;
        }

        .categories {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
        }

        .category {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            border-radius: 14px;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .category:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }

        .category .icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: #f1f8f5;
            color: var(--primary-700);
            font-weight: 800;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .category .name {
            font-weight: 700;
            font-size: 14px;
            color: #0f172a;
        }

        .category .count {
            font-size: 12px;
            color: #64748b;
        }

        /* =================== GRID =================== */
        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .card {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
        }

        .card .thumb {
            position: relative;
            height: 170px;
            overflow: hidden;
        }

        .card .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge {
            position: absolute;
            left: 12px;
            top: 12px;
            background: rgba(255, 255, 255, 0.9);
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            border: 1px solid rgba(100, 116, 139, 0.2);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.1);
        }

        .card .content {
            padding: 14px;
        }

        .title {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: 0.15px;
        }

        .meta {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 12px;
        }

        .actions .btn {
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 12px;
        }

        .like {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #64748b;
        }

        /* =================== NEWSLETTER =================== */
        .newsletter {
            background: linear-gradient(180deg, rgba(34, 197, 94, 0.08), transparent);
            padding: 36px 0;
            border-top: 1px solid rgba(100, 116, 139, 0.15);
            border-bottom: 1px solid rgba(100, 116, 139, 0.15);
        }

        .newsletter-card {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            padding: 16px;
            border-radius: 16px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 20px;
            align-items: center;
        }

        .newsletter h3 {
            font-size: 20px;
        }

        .newsletter p {
            color: #64748b;
            font-size: 14px;
            margin-top: 4px;
        }

        .newsletter form {
            display: flex;
            gap: 8px;
        }

        .newsletter input {
            flex: 1;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid rgba(100, 116, 139, 0.25);
        }

        /* =================== FOOTER =================== */
        footer {
            background: #0b1220;
            color: #cbd5e1;
            margin-top: 48px;
            border-top: 1px solid rgba(100, 116, 139, 0.15);
        }

        .footer-top {
            padding: 28px 0;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 16px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
        }

        .footer-logo .logo-icon {
            background: #22c55e;
        }

        .footer-col h4 {
            color: white;
            margin-bottom: 10px;
        }

        .footer-col a {
            color: #94a3b8;
            text-decoration: none;
            display: block;
            margin: 6px 0;
            font-size: 14px;
        }

        .footer-bottom {
            padding: 14px 0;
            border-top: 1px solid rgba(148, 163, 184, 0.2);
            font-size: 13px;
            color: #94a3b8;
        }

        /* =================== RESPONSIVE =================== */
        @media (max-width: 1024px) {
            .hero-grid {
                grid-template-columns: 1fr;
            }

            .hero-image {
                height: 280px;
            }

            .categories {
                grid-template-columns: repeat(3, 1fr);
            }

            .grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .newsletter-card {
                grid-template-columns: 1fr;
            }

            .footer-top {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 640px) {
            .nav-links {
                display: none;
            }

            .hero {
                padding-top: 24px;
            }

            .hero-stats {
                grid-template-columns: 1fr 1fr;
            }

            .categories {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .footer-top {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- =================== NAVBAR =================== -->
    <nav class="navbar">
        <div class="container nav-wrapper">
            <a href="#" class="logo">
                <div class="logo-icon">🍳</div>
                <span class="logo-text">CookBook</span>
            </a>
            <div class="nav-links">
                <a href="#">Beranda</a>
                <a href="#">Resep</a>
                <a href="#">Kategori</a>
                <a href="#">Tentang</a>
            </div>
            @if (Route::has('login'))
                <div class="p-6 text-right">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <div class="auth-actions">
                                <a href="{{ url('/admin/dashboard') }}">Dashboard Admin</a>
                                <form method="POST" action="{{ route('logout') }}" class="inline-block ml-3">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        Logout
                                    </button>
                                </form>
                            </div>
                           
                        @else
                            <div class="auth-actions">
                                <a href="{{ url('welcome') }}" class="btn">Dashboard User</a>
                                <form method="POST" action="{{ route('logout') }}" class="inline-block ml-3">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">
                                        Logout
                                    </button>
                                </form>
                            </div>

                        @endif
                    @else
                        <div class="auth-actions">
                            <a href="{{ route('login') }}" class="btn">Log in</a>
                            <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                        </div>

                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- =================== HERO =================== -->
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <h1 class="hero-title">Temukan & Bagikan <em>Resep Masakan</em> Favoritmu</h1>
                <p class="hero-subtitle">Dari masakan rumahan hingga kuliner internasional—jelajahi ribuan resep yang
                    sudah dikurasi, lengkap dengan langkah, bahan, dan tips suksesnya.</p>
                <div class="hero-actions">
                    <a href="#" class="btn btn-primary">Jelajahi Resep</a>
                    <a href="#" class="btn">Buat Resep</a>
                </div>
                <div class="hero-stats">
                    <div class="stat">
                        <div class="icon">🍽️</div>
                        <div>
                            <div class="num">1.2k+</div>
                            <div class="label">Resep Tersedia</div>
                        </div>
                    </div>
                    <div class="stat">
                        <div class="icon">👩🏻‍🍳</div>
                        <div>
                            <div class="num">3.8k+</div>
                            <div class="label">Koki Berbagi</div>
                        </div>
                    </div>
                    <div class="stat">
                        <div class="icon">⭐</div>
                        <div>
                            <div class="num">4.9</div>
                            <div class="label">Rating Komunitas</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <span class="hero-badge">Trending minggu ini</span>
                <div class="hero-card">
                    <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=1974&auto=format&fit=crop"
                        alt="Nasi Goreng Spesial">
                    <div>
                        <div class="title">Nasi Goreng Spesial</div>
                        <div class="meta">20mnt • 4 bahan • Indonesia</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <form class="search" action="#" method="GET">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Z" stroke="#64748b"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <input type="text" name="q" placeholder="Cari resep: 'rendang', 'ayam bakar', 'brownies'..." />
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>
        </div>
    </section>

    <!-- =================== CATEGORIES =================== -->
    <section class="section">
        <div class="container">
            <h2>Kategori Populer</h2>
            <div class="categories">
                <div class="category">
                    <div class="icon">🍜</div>
                    <div>
                        <div class="name">Mie & Pasta</div>
                        <div class="count">98 resep</div>
                    </div>
                </div>
                <div class="category">
                    <div class="icon">🍛</div>
                    <div>
                        <div class="name">Masakan Nusantara</div>
                        <div class="count">230 resep</div>
                    </div>
                </div>
                <div class="category">
                    <div class="icon">🍗</div>
                    <div>
                        <div class="name">Olahan Ayam</div>
                        <div class="count">186 resep</div>
                    </div>
                </div>
                <div class="category">
                    <div class="icon">🥗</div>
                    <div>
                        <div class="name">Sehat & Diet</div>
                        <div class="count">74 resep</div>
                    </div>
                </div>
                <div class="category">
                    <div class="icon">🍰</div>
                    <div>
                        <div class="name">Kue & Dessert</div>
                        <div class="count">120 resep</div>
                    </div>
                </div>
                <div class="category">
                    <div class="icon">🥘</div>
                    <div>
                        <div class="name">One-Pot</div>
                        <div class="count">60 resep</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =================== LATEST RECIPES =================== -->
    <section class="section">
        <div class="container">
            <h2>Resep Terbaru</h2>
            <div class="grid">
                <!-- Card 1 -->
                <article class="card">
                    <div class="thumb">
                        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?q=80&w=2080&auto=format&fit=crop"
                            alt="Spaghetti Aglio e Olio" />
                        <span class="badge">Mudah</span>
                    </div>
                    <div class="content">
                        <div class="title">Spaghetti Aglio e Olio</div>
                        <div class="meta">15mnt • 6 bahan • Italia</div>
                        <div class="actions">
                            <a href="#" class="btn">Lihat</a>
                            <div class="like">❤️ 214</div>
                        </div>
                    </div>
                </article>

                <!-- Card 2 -->
                <article class="card">
                    <div class="thumb">
                        <img src="https://images.unsplash.com/photo-1565557623262-b51c2513a641?q=80&w=1887&auto=format&fit=crop"
                            alt="Ayam Bakar Madu" />
                        <span class="badge">Favorit</span>
                    </div>
                    <div class="content">
                        <div class="title">Ayam Bakar Madu</div>
                        <div class="meta">45mnt • 8 bahan • Indonesia</div>
                        <div class="actions">
                            <a href="#" class="btn">Lihat</a>
                            <div class="like">❤️ 389</div>
                        </div>
                    </div>
                </article>

                <!-- Card 3 -->
                <article class="card">
                    <div class="thumb">
                        <img src="https://images.unsplash.com/photo-1601050690597-9d3b2c0f3bb8?q=80&w=1974&auto=format&fit=crop"
                            alt="Salad Quinoa" />
                        <span class="badge">Sehat</span>
                    </div>
                    <div class="content">
                        <div class="title">Salad Quinoa</div>
                        <div class="meta">20mnt • 9 bahan • Fusion</div>
                        <div class="actions">
                            <a href="#" class="btn">Lihat</a>
                            <div class="like">❤️ 142</div>
                        </div>
                    </div>
                </article>

                <!-- Card 4 -->
                <article class="card">
                    <div class="thumb">
                        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?q=80&w=1974&auto=format&fit=crop"
                            alt="Rendang Padang" />
                        <span class="badge">Premium</span>
                    </div>
                    <div class="content">
                        <div class="title">Rendang Padang</div>
                        <div class="meta">120mnt • 12 bahan • Indonesia</div>
                        <div class="actions">
                            <a href="#" class="btn">Lihat</a>
                            <div class="like">❤️ 512</div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- =================== POPULAR =================== -->
    <section class="section">
        <div class="container">
            <h2>Paling Disukai</h2>

            <div class="grid">
                <!-- Card 1 -->
                @foreach($recipes as $recipe)
                    <article class="card">
                        <div class="thumb">
                            <img src="{{ $recipe->thumbnail ? asset('storage/' . $recipe->thumbnail) : 'https://...default.jpg' }}"
                                alt="{{ $recipe->title }}">
                            <span class="badge">{{ $recipe->difficulty }}</span>
                        </div>
                        <div class="content">
                            <div class="title">{{ $recipe->title }}</div>
                            <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}</div>
                            <div class="actions">
                                <a href="{{ route('recipes.show', $recipe) }}" class="btn">Lihat</a>
                                <div class="like">❤️ {{ $recipe->likes ?? 0 }}</div>
                            </div>
                        </div>
                    </article>
                @endforeach


                <!-- Card 2 -->
                @foreach($recipes as $recipe)
                    <article class="card">
                        <div class="thumb">
                            <img src="{{ $recipe->thumbnail ? asset('storage/' . $recipe->thumbnail) : 'https://...default.jpg' }}"
                                alt="{{ $recipe->title }}">
                            <span class="badge">{{ $recipe->difficulty }}</span>
                        </div>
                        <div class="content">
                            <div class="title">{{ $recipe->title }}</div>
                            <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}</div>
                            <div class="actions">
                                <a href="{{ route('recipes.show', $recipe) }}" class="btn">Lihat</a>
                                <div class="like">❤️ {{ $recipe->likes ?? 0 }}</div>
                            </div>
                        </div>
                    </article>
                @endforeach


                <!-- Card 3 -->
                @foreach($recipes as $recipe)
                    <article class="card">
                        <div class="thumb">
                            <img src="{{ $recipe->thumbnail ? asset('storage/' . $recipe->thumbnail) : 'https://...default.jpg' }}"
                                alt="{{ $recipe->title }}">
                            <span class="badge">{{ $recipe->difficulty }}</span>
                        </div>
                        <div class="content">
                            <div class="title">{{ $recipe->title }}</div>
                            <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}</div>
                            <div class="actions">
                                <a href="{{ route('recipes.show', $recipe) }}" class="btn">Lihat</a>
                                <div class="like">❤️ {{ $recipe->likes ?? 0 }}</div>
                            </div>
                        </div>
                    </article>
                @endforeach


                <!-- Card 4 -->
                @foreach($recipes as $recipe)
                    <article class="card">
                        <div class="thumb">
                            <img src="{{ $recipe->thumbnail ? asset('storage/' . $recipe->thumbnail) : 'https://...default.jpg' }}"
                                alt="{{ $recipe->title }}">
                            <span class="badge">{{ $recipe->difficulty }}</span>
                        </div>
                        <div class="content">
                            <div class="title">{{ $recipe->title }}</div>
                            <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}</div>
                            <div class="actions">
                                <a href="{{ route('recipes.show', $recipe) }}" class="btn">Lihat</a>
                                <div class="like">❤️ {{ $recipe->likes ?? 0 }}</div>
                            </div>
                        </div>
                    </article>
                @endforeach



            </div>
        </div>
    </section>

    <!-- =================== NEWSLETTER =================== -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-card">
                <div>
                    <h3>Berlangganan Update Resep</h3>
                    <p>Dapatkan inspirasi masakan setiap minggu langsung ke email kamu. Gratis, tanpa spam.</p>
                </div>
                <form>
                    <input type="email" placeholder="Masukkan email kamu" />
                    <button class="btn btn-primary" type="submit">Langganan</button>
                </form>
            </div>
        </div>
    </section>

    <!-- =================== FOOTER =================== -->
    <footer>
        <div class="container footer-top">
            <div>
                <a href="#" class="footer-logo">
                    <div class="logo-icon">🍳</div>
                    <span class="logo-text">CookBook</span>
                </a>
                <p style="margin-top: 8px; color:#94a3b8; max-width: 460px;">Platform berbagi resep modern untuk
                    semua—dengan antarmuka yang rapi, koleksi resep yang tertata, dan komunitas yang hangat.</p>
            </div>
            <div class="footer-col">
                <h4>Menu</h4>
                <a href="#">Beranda</a>
                <a href="#">Resep</a>
                <a href="#">Kategori</a>
                <a href="#">Tentang</a>
            </div>
            <div class="footer-col">
                <h4>Bantuan</h4>
                <a href="#">FAQ</a>
                <a href="#">Dukungan</a>
                <a href="#">Kebijakan Privasi</a>
                <a href="#">Syarat & Ketentuan</a>
            </div>
            <div class="footer-col">
                <h4>Ikuti Kami</h4>
                <a href="#">Instagram</a>
                <a href="#">YouTube</a>
                <a href="#">TikTok</a>
                <a href="#">Newsletter</a>
            </div>
        </div>
        <div class="container footer-bottom">
            © 2025 CookBook. Dibuat dengan ❤️ di Indonesia.
        </div>
    </footer>

    <script>
        // Placeholder interaksi - nanti diganti aksi nyata via Laravel
        document.querySelectorAll('.category').forEach(el => {
            el.addEventListener('click', () => alert('Nanti diarahkan ke halaman kategori terkait.'))
        })
    </script>
</body>

</html>