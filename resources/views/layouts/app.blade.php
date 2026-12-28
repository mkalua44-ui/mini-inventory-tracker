<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Mini Inventory Tracker')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('items.index') }}" class="logo">Mini Inventory Tracker</a>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>
</body>

</html>
