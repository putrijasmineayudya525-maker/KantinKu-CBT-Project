<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'KantinKu')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        amber: {
                            50: '#f1f6ee',
                            100: '#dcebd5',
                            200: '#c5ddb9',
                            300: '#a9c99a',
                            400: '#4D8B31',
                            500: '#4D8B31',
                            600: '#407527',
                            700: '#35611f',
                            800: '#2b4f1a',
                            900: '#234315',
                            950: '#172d0d'
                        },
                        emerald: {
                            100: '#dcebd5',
                            300: '#a9c99a',
                            700: '#35611f',
                            800: '#234315'
                        }
                    }
                }
            }
        };
    </script>

    <!-- Font Poppins -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-white text-gray-800">

    @yield('content')

    @stack('scripts')

</body>

</html>