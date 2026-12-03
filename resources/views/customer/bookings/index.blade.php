@extends('layouts.public')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Riwayat Pemesanan & Pembayaran</h1>
    <p class="text-sm text-slate-500">Selesaikan pembayaran dalam waktu 24 jam sejak pemesanan agar reservasi tidak otomatis dibatalkan</p>
</div>

<div class="bg-white border border-slate-200 rounded-2xl p-5 mb-6">
    <h2 class="text-sm font-bold text-slate-900 mb-1">Metode & Tujuan Pembayaran SinggahKu (Tenggat 24 Jam)</h2>
    <p class="text-xs text-slate-500 mb-4">Untuk metode transfer bank, pilih file bukti pembayaran lalu klik tombol <strong>Kirim Bukti Pembayaran</strong>.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <span class="inline-block text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-blue-100 text-blue-800">Transfer Bank BCA</span>
            <span class="block font-mono text-base font-bold text-slate-900 mt-2">099xxxxxx</span>
            <span class="block text-slate-600 mt-0.5">a.n. NAMA_PEMILIK_REKENING</span>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <span class="inline-block text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-sky-100 text-sky-800">Transfer Bank BRI</span>
            <span class="block font-mono text-base font-bold text-slate-900 mt-2">054xxxxxxxxxxx</span>
            <span class="block text-slate-600 mt-0.5">a.n. NAMA_PEMILIK_REKENING</span>
        </div>

        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
            <span class="inline-block text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Bayar Langsung di Tempat</span>
            <span class="block font-semibold text-sm text-slate-900 mt-2">Resepsionis Penginapan</span>
            <span class="block text-slate-600 mt-0.5">Tunjukkan kode invoice maksimal 24 jam setelah booking.</span>
        </div>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Kode Invoice</th>
                <th class="px-5 py-3.5">Penginapan & Kamar</th>
                <th class="px-5 py-3.5">Jadwal & Tenggat Bayar</th>
                <th class="px-5 py-3.5">Total Biaya</th>
                <th class="px-5 py-3.5">Status Pembayaran</th>
                <th class="px-5 py-3.5 text-right">Bukti & Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($bookings as $booking)
                <tr>
                    <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-900">{{ $booking->booking_code }}</td>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-900">{{ $booking->room->agency->name }}</div>
                        <div class="text-xs text-slate-500">{{ $booking->room->room_type }} ({{ $booking->room_quantity }} kamar)</div>
                    </td>
                    <td class="px-5 py-4 text-xs text-slate-600">
                        <div>Inap: {{ $booking->check_in }} s/d {{ $booking->check_out }} ({{ $booking->total_nights }} malam)</div>
                        @if($booking->payment_deadline && $booking->payment_status === 'pending')
                            <div class="mt-1 font-semibold text-rose-600">
                                Batas Bayar: {{ $booking->payment_deadline->format('d M Y, H:i') }} WIB
                            </div>
                        @endif
                    </td>
                    <td class="px-5 py-4 font-bold text-slate-900">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4 text-xs">
                        <div class="font-medium text-slate-700 mb-1">{{ $booking->payment_method }}</div>
                        @if($booking->payment_status === 'paid')
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Lunas (Terverifikasi)</span>
                        @elseif($booking->payment_status === 'cancelled')
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 font-semibold">Dibatalkan</span>
                        @elseif($booking->payment_method === 'Bayar Langsung di Tempat')
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-semibold">Menunggu Pembayaran di Tempat</span>
                        @elseif($booking->payment_proof)
                            <span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 font-semibold">Menunggu Verifikasi Admin</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 font-semibold">Belum Kirim Bukti</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-right">
                        @if($booking->payment_proof)
                            <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="inline-block mb-2 text-xs font-medium text-emerald-700 underline">
                                Lihat Bukti Terkirim
                            </a>
                        @endif

                        @if($booking->payment_status === 'pending' && $booking->payment_method !== 'Bayar Langsung di Tempat')
                            <form method="POST" action="{{ route('customer.bookings.pay', $booking) }}" enctype="multipart/form-data" class="flex flex-col items-end gap-2">
                                @csrf
                                <input type="file" name="payment_proof" accept="image/*" required class="text-[11px] text-slate-600 max-w-[210px]">
                                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                    Kirim Bukti Pembayaran
                                </button>
                            </form>
                        @elseif($booking->payment_status === 'pending' && $booking->payment_method === 'Bayar Langsung di Tempat')
                            <span class="block text-xs text-slate-600">Bayar di resepsionis sebelum tenggat waktu.</span>
                        @elseif($booking->payment_status === 'paid')
                            <span class="block text-xs font-medium text-emerald-700">Pembayaran Lunas</span>
                        @else
                            <span class="block text-xs text-slate-400">Transaksi Dibatalkan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">
                        Belum ada riwayat pemesanan. <a href="{{ route('home') }}" class="text-emerald-600 font-medium underline">Cari penginapan sekarang</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection