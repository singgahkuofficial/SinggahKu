@extends('layouts.public')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Monitoring & Verifikasi Transaksi</h1>
        <p class="text-sm text-slate-500">Periksa bukti pembayaran pelanggan, ubah status lunas, atau hapus riwayat pesanan</p>
    </div>
    <a href="{{ route('admin.agencies.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">
        &larr; Kembali ke Agensi
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Kode</th>
                <th class="px-5 py-3.5">Pemesan</th>
                <th class="px-5 py-3.5">Penginapan & Kamar</th>
                <th class="px-5 py-3.5">Total & Metode</th>
                <th class="px-5 py-3.5">Bukti Pembayaran</th>
                <th class="px-5 py-3.5">Verifikasi & Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($bookings as $booking)
                <tr>
                    <td class="px-5 py-4 font-mono text-xs font-semibold">{{ $booking->booking_code }}</td>
                    <td class="px-5 py-4">
                        <div class="font-medium text-slate-900">{{ $booking->user->name }}</div>
                        <div class="text-xs text-slate-500">{{ $booking->user->email }}</div>
                    </td>
                    <td class="px-5 py-4 text-xs">
                        <div class="font-semibold text-slate-800">{{ $booking->room->agency->name }}</div>
                        <div class="text-slate-500">{{ $booking->room->room_type }} ({{ $booking->room_quantity }} kamar &bull; {{ $booking->check_in }} - {{ $booking->check_out }})</div>
                        @if($booking->payment_deadline && $booking->payment_status === 'pending')
                            <div class="text-rose-600 font-medium mt-0.5">Tenggat: {{ $booking->payment_deadline->format('d M Y H:i') }} WIB</div>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-bold text-slate-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                        <div class="text-xs text-slate-500">{{ $booking->payment_method }}</div>
                    </td>
                    <td class="px-5 py-4 text-xs">
                        @if($booking->payment_method === 'Bayar Langsung di Tempat')
                            <span class="px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 font-medium">Bayar di Lokasi</span>
                        @elseif($booking->payment_proof)
                            <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="inline-block">
                                <img src="{{ asset('storage/' . $booking->payment_proof) }}" alt="Bukti {{ $booking->booking_code }}" class="w-20 h-14 object-cover rounded-lg border border-slate-200 mb-1">
                                <span class="block text-[11px] font-semibold text-sky-700 underline">Buka Penuh</span>
                            </a>
                        @else
                            <span class="text-slate-400">Belum dikirim</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <select name="payment_status" class="rounded-lg border-slate-300 text-xs">
                                    <option value="pending" @selected($booking->payment_status === 'pending')>Pending</option>
                                    <option value="paid" @selected($booking->payment_status === 'paid')>Paid (Lunas)</option>
                                    <option value="cancelled" @selected($booking->payment_status === 'cancelled')>Cancelled</option>
                                </select>
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800">Simpan</button>
                            </form>

                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" onsubmit="return confirm('Hapus permanen data pesanan {{ $booking->booking_code }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-medium hover:bg-rose-700">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada transaksi pemesanan masuk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection