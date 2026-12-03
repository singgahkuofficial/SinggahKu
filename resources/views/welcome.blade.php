@extends('layouts.public')

@section('content')
<section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 mb-10 shadow-sm">
    <div class="max-w-2xl mb-6">
        <span class="inline-block text-xs font-semibold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full mb-3">
            Resmi & Terverifikasi
        </span>
        <h1 class="text-2xl sm:text-4xl font-bold text-slate-900 leading-tight">
            Temukan tempat inap nyaman untuk perjalanan dinas dan liburan Anda
        </h1>
        <p class="text-slate-600 mt-2 text-sm sm:text-base">
            Bandingkan pilihan hotel, vila, resor, dan guest house lengkap dengan tipe kamar, transaksi transparan, serta ulasan tamu.
        </p>
    </div>

    <form method="GET" action="{{ route('home') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama penginapan atau kota..."
               class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">

        <select name="city" class="rounded-lg border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            <option value="">Semua Kota</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
            @endforeach
        </select>

        <button type="submit" class="rounded-lg bg-slate-900 text-white text-sm font-medium py-2.5 px-4 hover:bg-slate-800">
            Cari Penginapan
        </button>
    </form>
</section>

<section id="katalog" class="mb-14">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-slate-900">Daftar Agensi Penginapan</h2>
            <p class="text-sm text-slate-500">Menampilkan {{ $agencies->count() }} mitra tempat inap tersedia</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse($agencies as $agency)
            @php
                $minPrice = $agency->rooms->min('price_per_night');
                $avgRating = $agency->reviews_avg_rating ? number_format($agency->reviews_avg_rating, 1) : 'Baru';
            @endphp
            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between hover:border-emerald-500 transition">
                <div>
                    @if($agency->image)
                        <img src="{{ Storage::url($agency->image) }}" alt="{{ $agency->name }}" class="w-full h-40 object-cover">
                    @else
                        <div class="w-full h-40 bg-slate-100 flex items-center justify-center text-xs text-slate-400">
                            Belum ada foto penginapan
                        </div>
                    @endif

                    <div class="p-5">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span class="font-medium px-2.5 py-0.5 rounded bg-slate-100 text-slate-700">{{ $agency->category }}</span>
                            <span class="font-semibold text-amber-600">&#9733; {{ $avgRating }} ({{ $agency->reviews_count }})</span>
                        </div>
                        <h3 class="font-bold text-slate-900 text-base">{{ $agency->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $agency->city }} &bull; {{ $agency->rooms->count() }} jenis kamar</p>
                        <p class="text-xs text-slate-600 mt-3 line-clamp-2">{{ $agency->description }}</p>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        <span class="block text-[11px] text-slate-400">Mulai dari</span>
                        <span class="text-sm font-bold text-emerald-700">
                            {{ $minPrice ? 'Rp ' . number_format($minPrice, 0, ',', '.') : 'Hubungi Admin' }}
                        </span>
                    </div>
                    <a href="{{ route('agencies.show', $agency) }}" class="text-xs font-medium px-3 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">
                        Lihat Kamar
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-500">
                Data penginapan tidak ditemukan.
            </div>
        @endforelse
    </div>
</section>

<section id="ulasan" class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
    <div class="mb-6">
        <h2 class="text-xl font-bold text-slate-900">Rating & Ulasan Pengunjung</h2>
        <p class="text-sm text-slate-500">Penilaian langsung dari pengguna layanan SinggahKu</p>
    </div>

    @auth
        @if(auth()->user()->role === 'customer')
            <form method="POST" action="{{ route('customer.reviews.store') }}" class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-8 grid grid-cols-1 md:grid-cols-4 gap-3">
                @csrf
                <select name="agency_id" required class="rounded-lg border-slate-300 text-sm">
                    <option value="">Pilih Agensi Inap</option>
                    @foreach($agencies as $ag)
                        <option value="{{ $ag->id }}">{{ $ag->name }}</option>
                    @endforeach
                </select>
                <select name="rating" required class="rounded-lg border-slate-300 text-sm">
                    <option value="5">5 Bintang - Sangat Memuaskan</option>
                    <option value="4">4 Bintang - Memuaskan</option>
                    <option value="3">3 Bintang - Cukup</option>
                    <option value="2">2 Bintang - Kurang</option>
                    <option value="1">1 Bintang - Buruk</option>
                </select>
                <input type="text" name="comment" required placeholder="Tulis ulasan Anda..." class="rounded-lg border-slate-300 text-sm">
                <button type="submit" class="rounded-lg bg-emerald-600 text-white text-sm font-medium px-4 py-2 hover:bg-emerald-700">
                    Kirim Ulasan
                </button>
            </form>
        @endif
    @endauth

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($reviews as $review)
            <div class="border border-slate-200 rounded-xl p-4">
                <div class="flex items-center justify-between text-xs mb-1.5">
                    <span class="font-semibold text-slate-900">{{ $review->user->name }}</span>
                    <span class="font-semibold text-amber-600">&#9733; {{ $review->rating }}/5</span>
                </div>
                <p class="text-xs font-medium text-emerald-700 mb-2">{{ $review->agency->name }}</p>
                <p class="text-sm text-slate-600">"{{ $review->comment }}"</p>
            </div>
        @empty
            <p class="text-sm text-slate-500 col-span-full">Belum ada ulasan yang ditampilkan.</p>
        @endforelse
    </div>
</section>
@endsection