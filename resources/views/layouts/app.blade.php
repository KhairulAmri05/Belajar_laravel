<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            background-color: #121212;
            color: #f5f5f5;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        .content {
            flex: 1 0 auto; /* konten bisa mengembang, dorong footer ke bawah */
        }
        footer {
            flex-shrink: 0;
            background-color: #1b1b1b;
            text-align: center;
            padding: 1rem;
        }
        .card, .table { background-color: #1e1e1e; }
        a.nav-link:hover { color: #ffd700 !important; }
        .navbar { background-color: #1b1b1b; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">My Laravel App</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Users</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container content mt-4">
    @yield('content')
</div>

<footer>
    &copy; 2025 My Laravel App
</footer>

</body>
</html>
