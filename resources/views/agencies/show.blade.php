@extends('layouts.public')

@section('content')
<div class="mb-6">
    <a href="{{ route('home') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Daftar Penginapan</a>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-hidden mb-8">
    @if($agency->image)
        <img src="{{ Storage::url($agency->image) }}" alt="{{ $agency->name }}" class="w-full h-64 sm:h-80 object-cover">
    @endif
    <div class="p-6 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">{{ $agency->category }}</span>
            <span class="text-sm font-semibold text-amber-600">
                &#9733; {{ $agency->reviews->avg('rating') ? number_format($agency->reviews->avg('rating'), 1) : 'Belum ada rating' }} ({{ $agency->reviews->count() }} ulasan)
            </span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $agency->name }}</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $agency->address }} &bull; {{ $agency->city }}</p>
        <p class="text-sm text-slate-600 mt-4 leading-relaxed">{{ $agency->description }}</p>
    </div>
</div>

<h2 class="text-xl font-bold text-slate-900 mb-4">Pilihan Tipe Kamar</h2>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
    @foreach($agency->rooms as $room)
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden flex flex-col justify-between">
            <div>
                @if($room->image)
                    <img src="{{ Storage::url($room->image) }}" alt="{{ $room->room_type }}" class="w-full h-44 object-cover">
                @else
                    <div class="w-full h-44 bg-slate-100 flex items-center justify-center text-xs text-slate-400">
                        Belum ada foto kamar
                    </div>
                @endif

                <div class="p-6 pb-2">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-bold text-lg text-slate-900">{{ $room->room_type }}</h3>
                        <span class="text-xs px-2.5 py-0.5 rounded bg-slate-100 text-slate-700">Sisa: {{ $room->stock }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mb-3">Kapasitas: {{ $room->capacity }} Tamu</p>
                    <p class="text-xs text-slate-600 mb-4">Fasilitas: {{ $room->facilities ?? '-' }}</p>
                    <p class="text-lg font-bold text-emerald-700 mb-4">
                        Rp {{ number_format($room->price_per_night, 0, ',', '.') }} <span class="text-xs font-normal text-slate-500">/ malam</span>
                    </p>
                </div>
            </div>

            <div class="px-6 pb-6">
                @auth
                    @if(auth()->user()->role === 'customer')
                        @if($room->stock > 0)
                            <form method="POST" action="{{ route('customer.bookings.store') }}" class="space-y-3 border-t border-slate-100 pt-4 text-xs">
                                @csrf
                                <input type="hidden" name="room_id" value="{{ $room->id }}">
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-slate-600 mb-1">Check-in</label>
                                        <input type="date" name="check_in" min="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-slate-300 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-slate-600 mb-1">Check-out</label>
                                        <input type="date" name="check_out" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full rounded-lg border-slate-300 text-xs">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-slate-600 mb-1">Jumlah Kamar</label>
                                        <input type="number" name="room_quantity" value="1" min="1" max="{{ $room->stock }}" required class="w-full rounded-lg border-slate-300 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-slate-600 mb-1">Metode Pembayaran</label>
                                        <select name="payment_method" required class="w-full rounded-lg border-slate-300 text-xs">
                                            <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                            <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                                            <option value="Bayar Langsung di Tempat">Bayar Langsung di Tempat</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="submit" class="w-full py-2.5 rounded-lg bg-emerald-600 text-white font-semibold hover:bg-emerald-700">
                                    Pesan Kamar Sekarang
                                </button>
                            </form>
                        @else
                            <button disabled class="w-full py-2 rounded-lg bg-slate-200 text-slate-500 text-xs font-medium">Kamar Penuh</button>
                        @endif
                    @else
                        <p class="text-xs text-slate-500 border-t pt-3">Login sebagai customer untuk memesan kamar.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="block text-center py-2.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800">
                        Masuk untuk Memesan
                    </a>
                @endauth
            </div>
        </div>
    @endforeach
</div>
@endsection