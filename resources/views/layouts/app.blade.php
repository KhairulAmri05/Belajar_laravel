<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'App')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #0d1117;
            color: #e6edf3;
        }

        a { color: #58a6ff; text-decoration: none; }
        a:hover { text-decoration: underline; }

        .container {
            width: 90%;
            max-width: 900px;
            margin: auto;
            padding-top: 2rem;
        }

        nav {
            background: #161b22;
            padding: 1rem;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        nav a {
            margin-right: 1rem;
            font-weight: 600;
        }

        .card {
            background: #161b22;
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 1rem;
            border: 1px solid #30363d;
        }

        input, textarea {
            width: 100%;
            background: #0d1117;
            border: 1px solid #30363d;
            color: #e6edf3;
            border-radius: 8px;
            padding: .75rem;
            margin-bottom: 1rem;
        }

        button {
            background: #238636;
            color: white;
            padding: .75rem 1.5rem;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }

        button:hover {
            background: #2ea043;
        }

        .row {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1rem;
        }

        .muted {
            color: #8b949e;
        }

        hr { border-color: #30363d; margin: 1rem 0; }
    </style>
</head>

<body>
    <div class="container">
        @include('partials.nav')
        @yield('content')
    </div>
</body>
</html>
