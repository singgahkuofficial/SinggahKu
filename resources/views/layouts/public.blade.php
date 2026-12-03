<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SinggahKu - Pemesanan Hotel & Penginapan</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">
    <nav class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-emerald-600 text-white font-extrabold flex items-center justify-center text-base shadow-sm">S</span>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Singgah<span class="text-emerald-600">Ku</span></span>
            </a>

            <div class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-700 transition">Beranda</a>
                <a href="{{ route('home') }}#katalog" class="hover:text-emerald-700 transition">Penginapan</a>
                <a href="{{ route('home') }}#ulasan" class="hover:text-emerald-700 transition">Ulasan</a>
            </div>

            <div class="flex items-center gap-2 sm:gap-2.5">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.agencies.index') }}" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800 transition">
                            Kelola Agensi
                        </a>
                        <a href="{{ route('admin.bookings.index') }}" class="hidden sm:inline-block px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700 transition">
                            Transaksi
                        </a>
                    @else
                        <a href="{{ route('customer.bookings.index') }}" class="hidden sm:inline-block px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-semibold hover:bg-emerald-100 transition">
                            Riwayat Pesanan
                        </a>
                    @endif

                    <a href="{{ route('customer.profile') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white text-slate-800 text-xs font-semibold hover:border-emerald-500 hover:text-emerald-700 transition">
                        Profil ({{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }})
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 text-xs font-medium hover:bg-rose-50 hover:text-rose-700 hover:border-rose-200 transition">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium text-slate-700 hover:bg-slate-100 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs sm:text-sm font-semibold hover:bg-emerald-700 transition shadow-sm">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>

        @auth
            <div class="flex md:hidden items-center justify-around border-t border-slate-100 bg-slate-50/90 py-2 px-2 text-xs font-medium text-slate-700">
                <a href="{{ route('home') }}" class="px-2 py-1 rounded hover:text-emerald-700">Beranda</a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.bookings.index') }}" class="px-2 py-1 rounded hover:text-emerald-700">Transaksi</a>
                @else
                    <a href="{{ route('customer.bookings.index') }}" class="px-2 py-1 rounded hover:text-emerald-700">Pesanan</a>
                @endif
                <a href="{{ route('customer.profile') }}" class="px-2 py-1 rounded font-semibold text-emerald-700">Profil Saya</a>
            </div>
        @endauth
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} <strong class="text-slate-700">SinggahKu</strong>. Platform Informasi & Pemesanan Penginapan.</p>
            <p>Responsif Desktop &amp; Mobile &bull; Verifikasi Pembayaran 24 Jam</p>
        </div>
    </footer>
</body>
</html>