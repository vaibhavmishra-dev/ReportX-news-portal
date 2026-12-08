
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ReportX Admin')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1f2937;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #111827;
            color: white;
            padding: 25px 18px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 25px;
            border-bottom: 1px solid #374151;
            margin-bottom: 25px;
        }

        .logo img {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .logo h2 {
            color: white;
            font-size: 22px;
        }

        .logo span {
            color: #ef4444;
        }

        .sidebar a {
            display: block;
            color: #d1d5db;
            text-decoration: none;
            padding: 13px 12px;
            margin-bottom: 8px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #374151;
            color: white;
        }

        /* Main Content */
        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px #0000000d;
        }

        .content {
            padding: 30px;
        }

        .logout-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 180px;
                padding: 18px 10px;
            }

            .content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <div class="logo">
            <!-- ReportX logo will be added here -->
            <img src="{{ asset('images/reportx-logo.webp') }}" alt="ReportX Logo">

            <h2>Report<span>X</span></h2>
        </div>

        <nav>
            <a href="/admin/dashboard">Dashboard</a>
            <a href="{{ route('admin.news.index') }}">Manage News</a>
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            <a href="/">View Website</a>
        </nav>

    </aside>

    <main class="main">

        <header class="topbar">
            <h3>@yield('page-heading', 'Dashboard')</h3>

            <form action="/admin/logout" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>
