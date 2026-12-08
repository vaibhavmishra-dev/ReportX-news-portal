
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'ReportX - Latest News')</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/reportx-logo.webp') }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #e3ebf5;
            color: #1f2937;
        }

        header {
            background: #111827;
            color: white;
            padding: 18px 7%;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .logo span {
            color: #ef4444;
        }

        nav {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        nav a:hover {
            color: #ef4444;
        }

        .container {
            width: 86%;
            max-width: 1200px;
            margin: 30px auto;
            min-height: 60vh;
        }

        footer {
            background: #111827;
            color: #d1d5db;
            text-align: center;
            padding: 25px;
            margin-top: 40px;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px 5%;
            }

            .header-container {
                flex-direction: column;
                align-items: flex-start;
            }

            .container {
                width: 92%;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="header-container">

            <a href="/" class="logo">
                Report<span>X</span>
            </a>

            <nav>
                <a href="/">Home</a>
                
               <a href="/#categories">Categories</a>
               <a href="{{ route('about') }}">About</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="/admin/login">Admin Login</a>
            </nav>

        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        <p>© {{ date('Y') }} ReportX. All Rights Reserved.</p>
        <p style="margin-top:8px;">Your News, Your World.</p>
    </footer>

</body>
</html>
