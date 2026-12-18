<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TiketWar') - TiketWar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
    rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> {{-- BARU --}}
</head>
<body>
    @include('partials.navbar')
    
    <main class="container mt-4">
        @if (session('success')) {{-- BARU --}}
             <div class="alert alert-success">{{ session('success') }}</div>{{-- BARU --}}
        @endif {{-- BARU --}}

        @if (session('error')) {{-- BARU --}}
            <div class="alert alert-danger">{{ session('error') }}</div> {{-- BARU --}}
        @endif {{-- BARU --}}

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')
    <script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>