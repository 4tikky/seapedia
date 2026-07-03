<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — SEAPEDIA</title>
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

    @php
        $activeRole = session('active_role');
        $navItems = match($activeRole) {
            'seller' => [
                ['label' => 'Toko Saya', 'route' => 'seller.store.edit', 'icon' => '🏪'],
                ['label' => 'Produk', 'route' => 'seller.products.index', 'icon' => '📦'],
                ['label' => 'Pesanan Masuk', 'route' => 'seller.orders.index', 'icon' => '🧾'],
            ],
            'buyer' => [
                ['label' => 'Keranjang', 'route' => 'buyer.cart.index', 'icon' => '🛒'],
                ['label' => 'Alamat', 'route' => 'buyer.addresses.index', 'icon' => '📍'],
                ['label' => 'Wallet', 'route' => 'buyer.wallet.index', 'icon' => '💰'],
                ['label' => 'Pesanan Saya', 'route' => 'buyer.orders.index', 'icon' => '📋'],
            ],
            'driver' => [
                ['label' => 'Pekerjaan Tersedia', 'route' => 'driver.jobs.available', 'icon' => '📦'],
                ['label' => 'Pengiriman Aktif', 'route' => 'driver.jobs.active', 'icon' => '🛵'],
                ['label' => 'Riwayat & Pendapatan', 'route' => 'driver.history', 'icon' => '💵'],
            ],
            'admin' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => '📊'],
                ['label' => 'Voucher & Promo', 'route' => 'admin.vouchers.index', 'icon' => '🎫'],
                ['label' => 'Pesanan Overdue', 'route' => 'admin.orders.overdue', 'icon' => '⚠️'],
            ],
            default => [],
        };
    @endphp

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-deep text-white flex flex-col shrink-0">
            <div class="px-6 py-5 border-b border-white/10">
                <a href="{{ route('landing') }}" class="font-display text-xl italic font-semibold">SEAPEDIA</a>
                <p class="text-xs text-white/50 mt-1 capitalize">Panel {{ $activeRole }}</p>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                @foreach($navItems as $item)
                    @php
                        $segments = explode('.', $item['route']);
                        $pattern = $segments[0] . '.' . $segments[1] . '.*';
                    @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs($pattern) || request()->routeIs($item['route']) ? 'bg-white/15 text-white' : 'text-white/70 hover:bg-white/10' }}">
                        <span>{{ $item['icon'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-white/10 space-y-1">
                <a href="{{ route('role.select') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-white/70 hover:bg-white/10 transition">
                    <span>🔄</span> Ganti Peran
                </a>
                <a href="{{ route('landing') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-white/70 hover:bg-white/10 transition">
                    <span>🏠</span> Ke Beranda
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-white/70 hover:bg-white/10 transition">
                        <span>🚪</span> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-black/5 px-8 py-4 flex items-center justify-between">
                <h1 class="font-display text-xl font-semibold">@yield('title', 'Dashboard')</h1>
                <span class="text-sm text-ink/60">{{ auth()->user()->name ?? '' }}</span>
            </header>

            <main class="flex-1 p-8">
                @if(session('success'))
                    <div class="bg-teal/10 border border-teal text-teal px-4 py-3 rounded-lg text-sm mb-6">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-coral/10 border border-coral text-coral px-4 py-3 rounded-lg text-sm mb-6">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-coral/10 border border-coral text-coral px-4 py-3 rounded-lg text-sm mb-6">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>
