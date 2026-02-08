<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'CRUD Simple bae')</title>
    <link rel="stylesheet" href = "{{ asset('css/bootstrap.min.css') }}">

    @yield('styles')
</head>
<body class="d-flex flex-column min-vh-100">
        <main class="flex-fill">
                @yield('content')
        </main>
        
         <footer class="bg-dark text-white py-3 mt-auto">
        <div class="container text-center">
            
        <p class="mb-0">© {{ date('Y') }} Crud simple. All rights reserved.</p>
        </div>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>