<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'MediCare Clinic')
    </title>

    <meta name="description"
        content="@yield('description', 'Professional healthcare and clinic appointment services.')">

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])
</head>

<body>

    @include('components.public-navbar')

    <main>
        @yield('content')
    </main>

    @include('components.public-footer')

</body>

</html>