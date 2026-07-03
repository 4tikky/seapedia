<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SEAPEDIA') — Pasar Laut Digital</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        deep: '#0B3B45',
                        teal: '#12707D',
                        seafoam: '#EAF4F2',
                        coral: '#FF6A4D',
                        sand: '#E7DFC9',
                        ink: '#0E2429',
                    },
                    fontFamily: {
                        display: ['Fraunces', 'serif'],
                        body: ['Manrope', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Manrope', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Fraunces', serif; }
    </style>
</head>
<body class="bg-seafoam text-ink antialiased">

    <!-- Navbar -->
    <header class="bg-deep text-white sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex items-center justify-between gap-4">
            <a href="{{ route('landing') }}" class="font-display text-2xl font-semibold tracking-tight italic">
                SEAPEDIA
            </a>

            <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex flex-1 max-w-md">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari udang, ikan, cumi..."
                    class="w-full rounded-l-full px-4 py-2 text-ink text-sm focus:outline-none focus:ring-2 focus:ring-coral">
                <button class="bg-coral hover:bg-orange-500 transition rounded-r-full px-4 text-sm font-semibold">
                    Cari
                </button>
            </form>

            <nav class="flex items-center gap-3 text-sm font-medium">
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-sand transition">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="bg-white/10 hover:bg-white/20 transition px-4 py-2 rounded-full">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-sand transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-coral hover:bg-orange-500 transition px-4 py-2 rounded-full font-semibold">
                        Daftar
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-4">
            <div class="bg-teal/10 border border-teal text-teal px-4 py-3 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 mt-4">
            <div class="bg-coral/10 border border-coral text-coral px-4 py-3 rounded-lg text-sm">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="bg-deep text-white/70 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 text-sm flex flex-col md:flex-row justify-between gap-4">
            <p class="font-display italic text-white text-lg">SEAPEDIA</p>
            <p>&copy; {{ date('Y') }} SEAPEDIA — Pasar laut digital, dari nelayan ke meja kamu.</p>
        </div>
    </footer>

</body>
</html>
