<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Riau Berbagi</title>
    <link rel="icon" type="image/png" href="/img/logodonasi.png">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @routes
   
    @vite('resources/js/app.jsx')
    @inertiaHead

    <link rel="manifest" href="/manifest.webmanifest">
    <meta name="theme-color" content="#059669">
    <link rel="apple-touch-icon" href="/pwa-icons/icon-192.png">

</head>

<body class="frontend font-sans antialiased">
    @inertia
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js', {
                        scope: '/'
                    })
                    .catch(console.error);
            });
        }
    </script>
</body>

</html>
