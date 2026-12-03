@extends('layouts.public')

@section('content')
<div class="bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-900 text-white rounded-3xl p-6 sm:p-8 mb-7 shadow-sm">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-emerald-500 text-slate-950 font-extrabold text-xl flex items-center justify-center shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold">{{ $user->name }}</h1>
                    <span class="text-[11px] font-semibold uppercase px-2.5 py-0.5 rounded-full bg-emerald-400/20 text-emerald-200 border border-emerald-400/30">
                        {{ $user->role }}
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-300 mt-0.5">{{ $user->email }}</p>
                <p class="text-[11px] text-slate-400 mt-1">Bergabung sejak {{ $user->created_at?->format('d M Y') ?? '-' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs sm:text-sm font-medium transition">
                Cari Penginapan
            </a>
            <a href="{{ route('customer.bookings.index') }}" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs sm:text-sm font-semibold transition">
                Kelola Pembayaran
            </a>
            <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded-xl border border-white/25 hover:bg-white/10 text-xs sm:text-sm font-medium transition">
                Pengaturan Akun
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5">
        <span class="text-xs text-slate-500">Total Pemesanan</span>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['total_bookings'] }}</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5">
        <span class="text-xs text-slate-500">Menunggu Bayar / Verif</span>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_bookings'] }}</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5">
        <span class="text-xs text-slate-500">Pesanan Lunas</span>
        <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['paid_bookings'] }}</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5">
        <span class="text-xs text-slate-500">Total Transaksi Lunas</span>
        <p class="text-lg sm:text-xl font-bold text-slate-900 mt-1.5">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden mb-8">
    <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-2">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Riwayat Pemesanan Saya</h2>
            <p class="text-xs text-slate-500">Pantau status pembayaran, tenggat 24 jam, dan bukti transfer</p>
        </div>
        <a href="{{ route('customer.bookings.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
            Buka Halaman Pembayaran &rarr;
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm min-w-[640px]">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Invoice</th>
                    <th class="px-5 py-3">Penginapan & Kamar</th>
                    <th class="px-5 py-3">Check-in / Out</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs font-semibold text-slate-900">{{ $booking->booking_code }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-slate-900">{{ $booking->room->agency->name }}</div>
                            <div class="text-xs text-slate-500">{{ $booking->room->room_type }} ({{ $booking->room_quantity }} kamar &bull; {{ $booking->payment_method }})</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">
                            <div>{{ $booking->check_in }} s/d {{ $booking->check_out }}</div>
                            @if($booking->payment_deadline && $booking->payment_status === 'pending')
                                <div class="text-rose-600 font-medium mt-0.5">Batas: {{ $booking->payment_deadline->format('d M Y H:i') }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            @if($booking->payment_status === 'paid')
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Lunas</span>
                            @elseif($booking->payment_status === 'cancelled')
                                <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 font-semibold">Dibatalkan</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-semibold">Menunggu / Verifikasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">
                            Anda belum memiliki riwayat pemesanan. <a href="{{ route('home') }}" class="text-emerald-700 font-semibold underline">Pesan kamar sekarang</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
    <h2 class="text-lg font-bold text-slate-900 mb-1">Ulasan yang Pernah Saya Kirim ({{ $stats['total_reviews'] }})</h2>
    <p class="text-xs text-slate-500 mb-4">Penilaian Anda membantu tamu lain memilih penginapan terbaik</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($reviews as $review)
            <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/50">
                <div class="flex items-center justify-between text-xs mb-1">
                    <span class="font-bold text-slate-900">{{ $review->agency->name }}</span>
                    <span class="font-semibold text-amber-600">&#9733; {{ $review->rating }}/5</span>
                </div>
                <p class="text-sm text-slate-600 mt-1.5">"{{ $review->comment }}"</p>
            </div>
        @empty
            <p class="text-sm text-slate-500 col-span-full">Belum ada ulasan yang dikirim.</p>
        @endforelse
    </div>
</div>
@endsection