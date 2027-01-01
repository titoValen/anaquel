<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anaquel</title>

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/header.css') }}">
</head>

<body>
    <x-header />

    <main>
        {{ $slot }}
    </main>

    <x-footer />
</body>

</html>