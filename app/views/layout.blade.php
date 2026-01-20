<!DOCTYPE html>
<html>
<head>
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="assets/app.css" />
</head>
<body>
    <div class="container">
        <header class="header">
            <h2 class="title">Simple Employee CRUD</h2>
        </header>
        <main class="card">
            @yield('content')
        </main>
        <footer class="footer">
            <small>MVC + Blade Workshop</small>
        </footer>
    </div>
</body>
</html>
