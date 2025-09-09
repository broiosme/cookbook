<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>CookBook - Dashboard Pengguna</title>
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
            --sidebar-width: 260px;
            --header-height: 70px;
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

        /*hero*/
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

        /* =================== LAYOUT DASHBOARD =================== */
        .dashboard-container {
            display: flex;
            min-height: calc(100vh - 80px);
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: white;
            border-right: 1px solid rgba(100, 116, 139, 0.15);
            padding: 24px 0;
            position: fixed;
            height: calc(100vh - 80px);
            overflow-y: auto;
        }

        .sidebar-header {
            padding: 0 24px 24px;
            border-bottom: 1px solid rgba(100, 116, 139, 0.15);
            margin-bottom: 24px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-800));
            display: grid;
            place-items: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #0f172a;
        }

        .user-role {
            font-size: 12px;
            color: #64748b;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 16px;
        }

        .menu-item {
            margin-bottom: 8px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 10px;
            text-decoration: none;
            color: #64748b;
            transition: all 0.2s ease;
        }

        .menu-link:hover,
        .menu-link.active {
            background: rgba(34, 197, 94, 0.1);
            color: var(--primary-700);
        }

        .menu-link.active {
            font-weight: 600;
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            display: grid;
            place-items: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 24px;
        }

        .content-section {
            display: none;
        }

        .content-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }

        /* =================== DASHBOARD STYLES =================== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(34, 197, 94, 0.1);
            color: var(--primary);
            font-size: 20px;
        }

        .stat-content {
            flex: 1;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 14px;
            color: #64748b;
        }

        /* Recent Activity */
        .activity-list {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(100, 116, 139, 0.1);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: rgba(34, 197, 94, 0.1);
            color: var(--primary);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .activity-time {
            font-size: 12px;
            color: #64748b;
        }

        /* =================== RESEP STYLES =================== */
        .categories-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .category-card {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
            color: inherit;
        }

        .category-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1);
        }

        .category-card .thumb {
            position: relative;
            height: 120px;
            overflow: hidden;
        }

        .category-card .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .category-card .content {
            padding: 16px;
            text-align: center;
        }

        .category-card .title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.4;
            margin-bottom: 8px;
        }

        .category-card .count {
            font-size: 12px;
            color: #64748b;
        }

        .recipes-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .recipe-card {
            background: white;
            border: 1px solid rgba(100, 116, 139, 0.15);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .recipe-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1);
        }

        .recipe-card .thumb {
            position: relative;
            height: 160px;
            overflow: hidden;
        }

        .recipe-card .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recipe-card .content {
            padding: 16px;
        }

        .recipe-card .title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.4;
            margin-bottom: 8px;
        }

        .recipe-card .excerpt {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .recipe-card .meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: #94a3b8;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            background: rgba(34, 197, 94, 0.1);
            color: var(--primary-700);
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        /* =================== RESPONSIVE =================== */
        @media (max-width: 1024px) {

            .categories-grid,
            .recipes-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 999;
                background: white;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
                position: fixed;
                bottom: 20px;
                right: 20px;
                z-index: 1000;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                background: var(--primary);
                color: white;
                display: grid;
                place-items: center;
                box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
            }
        }

        @media (max-width: 640px) {

            .categories-grid,
            .recipes-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .nav-links {
                display: none;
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
                <a href="#" data-section="beranda">Beranda</a>
                <a href="#" data-section="resep">Resep</a>
                <a href="#" data-section="kategori">Kategori</a>
                <a href="#" data-section="tentang">Tentang</a>
            </div>
            @if (Route::has('login'))
                <div class="auth-actions">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ url('/admin/dashboard') }}" class="btn">Dashboard Admin</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline-block">
                                @csrf
                                <button type="submit" class="btn btn-primary">Logout</button>
                            </form>
                        @else
                            <a href="{{ url('/user/dashboard') }}" class="btn">Dashboard Saya</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline-block">
                                @csrf
                                <button type="submit" class="btn btn-primary">Logout</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn">Log in</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <!-- =================== DASHBOARD LAYOUT =================== -->
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="user-details">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">Anggota CookBook</div>
                    </div>
                </div>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="#dashboard" class="menu-link active" data-section="dashboard">
                        <span class="menu-icon">📊</span>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#resep" class="menu-link" data-section="resep">
                        <span class="menu-icon">🍽️</span>
                        <span>Resep Saya</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#favorit" class="menu-link" data-section="favorit">
                        <span class="menu-icon">❤️</span>
                        <span>Favorit</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#buat-resep" class="menu-link" data-section="buat-resep">
                        <span class="menu-icon">➕</span>
                        <span>Buat Resep</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="#pengaturan" class="menu-link" data-section="pengaturan">
                        <span class="menu-icon">⚙️</span>
                        <span>Pengaturan</span>
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- =================== HERO =================== -->
            <section class="hero">
                <div class="container hero-grid">
                    <div>
                        <h1 class="hero-title">Temukan & Bagikan <em>Resep Masakan</em> Favoritmu</h1>
                        <p class="hero-subtitle">Dari masakan rumahan hingga kuliner internasional—jelajahi ribuan resep
                            yang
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
                        @foreach($recipes as $recipe)
                            <article class="card">
                                <div class="thumb">
                                    <img src="{{ $recipe->thumbnail ? asset('storage/' . $recipe->thumbnail) : 'https://via.placeholder.com/300x200?text=No+Image' }}"
                                        alt="{{ $recipe->title }}">
                                    <span class="badge">{{ $recipe->difficulty }}</span>
                                </div>
                                <div class="content">
                                    <div class="title">{{ $recipe->title }}</div>
                                    <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}
                                    </div>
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
                                    <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}
                                    </div>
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
                                    <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}
                                    </div>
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
                                    <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}
                                    </div>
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
                                    <div class="meta">{{ $recipe->duration_minutes }}mnt • {{ $recipe->category->name }}
                                    </div>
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
            <!-- Dashboard Section -->
            <section id="dashboard-section" class="content-section active">
                <div class="page-header">
                    <h1 class="page-title">Dashboard Saya</h1>
                    <span class="badge">Anggota sejak: {{ Auth::user()->created_at->format('M Y') }}</span>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">📝</div>
                        <div class="stat-content">
                            <div class="stat-value">12</div>
                            <div class="stat-label">Resep Dibuat</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">❤️</div>
                        <div class="stat-content">
                            <div class="stat-value">47</div>
                            <div class="stat-label">Resep Disukai</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-content">
                            <div class="stat-value">128</div>
                            <div class="stat-label">Pengikut</div>
                        </div>
                    </div>
                </div>

                <h2>Aktivitas Terbaru</h2>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon">📝</div>
                        <div class="activity-content">
                            <div class="activity-title">Anda membuat resep "Nasi Goreng Special"</div>
                            <div class="activity-time">2 jam yang lalu</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">❤️</div>
                        <div class="activity-content">
                            <div class="activity-title">Anda menyukai resep "Rendang Sapi"</div>
                            <div class="activity-time">1 hari yang lalu</div>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">👥</div>
                        <div class="activity-content">
                            <div class="activity-title">5 orang mengikuti Anda</div>
                            <div class="activity-time">2 hari yang lalu</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Resep Section -->
            <section id="resep-section" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">Resep Saya</h1>
                    <a href="#buat-resep" class="btn btn-primary" data-section="buat-resep">Buat Resep Baru</a>
                </div>

                <h2>Kategori Resep</h2>
                <div class="categories-grid">
                    <a href="#" class="category-card">
                        <div class="thumb">
                            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=600&auto=format&fit=crop"
                                alt="Makanan Indonesia">
                        </div>
                        <div class="content">
                            <h3 class="title">Makanan Indonesia</h3>
                            <p class="count">8 Resep</p>
                        </div>
                    </a>

                    <a href="#" class="category-card">
                        <div class="thumb">
                            <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?q=80&w=600&auto=format&fit=crop"
                                alt="Makanan Italia">
                        </div>
                        <div class="content">
                            <h3 class="title">Makanan Italia</h3>
                            <p class="count">3 Resep</p>
                        </div>
                    </a>

                    <a href="#" class="category-card">
                        <div class="thumb">
                            <img src="https://images.unsplash.com/photo-1563245372-f21724e3856d?q=80&w=600&auto=format&fit=crop"
                                alt="Kue & Dessert">
                        </div>
                        <div class="content">
                            <h3 class="title">Kue & Dessert</h3>
                            <p class="count">5 Resep</p>
                        </div>
                    </a>

                    <a href="#" class="category-card">
                        <div class="thumb">
                            <img src="https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=600&auto=format&fit=crop"
                                alt="Minuman">
                        </div>
                        <div class="content">
                            <h3 class="title">Minuman</h3>
                            <p class="count">4 Resep</p>
                        </div>
                    </a>
                </div>

                <h2>Resep Terbaru</h2>
                <div class="recipes-grid">
                    <article class="recipe-card">
                        <div class="thumb">
                            <img src="https://images.unsplash.com/photo-1585937421612-70a008356fbe?q=80&w=600&auto=format&fit=crop"
                                alt="Rendang Sapi">
                        </div>
                        <div class="content">
                            <span class="badge">Masakan Indonesia</span>
                            <h3 class="title">Rendang Sapi</h3>
                            <p class="excerpt">Rendang sapi khas Padang dengan bumbu rempah yang kaya rasa dan tekstur
                                yang empuk.</p>
                            <div class="meta">
                                <span>⏱️ 120 menit</span>
                                <span>⭐ 4.9 (128)</span>
                            </div>
                        </div>
                    </article>

                    <article class="recipe-card">
                        <div class="thumb">
                            <img src="https://images.unsplash.com/photo-1598866592122-6eeaba6f4c8a?q=80&w=600&auto=format&fit=crop"
                                alt="Pasta Carbonara">
                        </div>
                        <div class="content">
                            <span class="badge">Masakan Italia</span>
                            <h3 class="title">Pasta Carbonara</h3>
                            <p class="excerpt">Pasta creamy dengan saus telur, keju parmesan, dan daging asap yang
                                gurih.</p>
                            <div class="meta">
                                <span>⏱️ 30 menit</span>
                                <span>⭐ 4.7 (95)</span>
                            </div>
                        </div>
                    </article>

                    <article class="recipe-card">
                        <div class="thumb">
                            <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=600&auto=format&fit=crop"
                                alt="Red Velvet Cake">
                        </div>
                        <div class="content">
                            <span class="badge">Dessert</span>
                            <h3 class="title">Red Velvet Cake</h3>
                            <p class="excerpt">Kue lembut berwarna merah dengan lapisan cream cheese frosting yang manis
                                dan lembut.</p>
                            <div class="meta">
                                <span>⏱️ 90 menit</span>
                                <span>⭐ 4.8 (142)</span>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            <!-- Other sections would go here -->
            <section id="favorit-section" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">Resep Favorit</h1>
                </div>
                <p>Halaman untuk menampilkan resep favorit Anda.</p>
            </section>

            <section id="buat-resep-section" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">Buat Resep Baru</h1>
                </div>
                <p>Form untuk membuat resep baru akan ditampilkan di sini.</p>
            </section>

            <section id="pengaturan-section" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">Pengaturan Akun</h1>
                </div>
                <p>Form pengaturan akun akan ditampilkan di sini.</p>
            </section>
        </main>
    </div>

    <!-- Mobile Menu Toggle -->
    <button class="menu-toggle" id="menuToggle" style="display: none;">☰</button>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Handle sidebar menu clicks
            const menuLinks = document.querySelectorAll('.menu-link');
            const contentSections = document.querySelectorAll('.content-section');
            const navLinks = document.querySelectorAll('.nav-links a, .logo');

            // Fungsi untuk mengubah section aktif
            function setActiveSection(sectionId) {
                // Update active menu item di sidebar
                menuLinks.forEach(item => {
                    if (item.getAttribute('data-section') === sectionId) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                });

                // Show the target section
                contentSections.forEach(section => {
                    section.classList.remove('active');
                    if (section.id === `${sectionId}-section`) {
                        section.classList.add('active');
                    }
                });

                // Close sidebar on mobile after selection
                if (window.innerWidth <= 768) {
                    document.getElementById('sidebar').classList.remove('active');
                }

                // Update URL hash
                window.location.hash = sectionId;
            }

            // Menangani klik pada menu sidebar
            menuLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetSection = this.getAttribute('data-section');
                    setActiveSection(targetSection);
                });
            });

            // Menangani klik pada navbar
            navLinks.forEach(link => {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const targetSection = this.getAttribute('data-section');

                    // Jika target section ada, tampilkan
                    if (document.getElementById(`${targetSection}-section`)) {
                        setActiveSection(targetSection);
                    }
                });
            });

            // Handle mobile menu toggle
            const menuToggle = document.getElementById('menuToggle');
            const sidebar = document.getElementById('sidebar');

            if (window.innerWidth <= 768) {
                menuToggle.style.display = 'grid';
            }

            menuToggle.addEventListener('click', function () {
                sidebar.classList.toggle('active');
            });

            // Handle window resize
            window.addEventListener('resize', function () {
                if (window.innerWidth <= 768) {
                    menuToggle.style.display = 'grid';
                } else {
                    menuToggle.style.display = 'none';
                    sidebar.classList.remove('active');
                }
            });

            // Check URL hash on page load
            if (window.location.hash) {
                const targetSection = window.location.hash.substring(1);
                if (document.getElementById(`${targetSection}-section`)) {
                    setActiveSection(targetSection);
                }
            }
        });
    </script>
</body>

</html>