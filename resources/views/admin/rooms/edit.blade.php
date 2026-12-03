@extends('layouts.public')

@section('content')
<div class="max-w-xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
    <h1 class="text-xl font-bold text-slate-900 mb-1">Edit Tipe Kamar</h1>
    <p class="text-xs text-slate-500 mb-6">Agensi: {{ $room->agency->name }}</p>

    <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data" class="space-y-4 text-sm">
        @csrf @method('PUT')
        <div>
            <label class="block font-medium text-slate-700 mb-1">Nama Tipe Kamar</label>
            <input type="text" name="room_type" value="{{ old('room_type', $room->room_type) }}" required class="w-full rounded-lg border-slate-300">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block font-medium text-slate-700 mb-1">Harga / Malam (Rp)</label>
                <input type="number" name="price_per_night" value="{{ old('price_per_night', (int)$room->price_per_night) }}" min="10000" required class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Kapasitas (Orang)</label>
                <input type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1" required class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Stok Kamar</label>
                <input type="number" name="stock" value="{{ old('stock', $room->stock) }}" min="0" required class="w-full rounded-lg border-slate-300">
            </div>
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Foto Kamar</label>
            @if($room->image)
                <img src="{{ Storage::url($room->image) }}" alt="{{ $room->room_type }}" class="w-48 h-28 object-cover rounded-lg mb-2 border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 text-xs p-2">
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Fasilitas Kamar</label>
            <textarea name="facilities" rows="2" class="w-full rounded-lg border-slate-300">{{ old('facilities', $room->facilities) }}</textarea>
        </div>
        <div class="flex justify-end gap-2 pt-3">
            <a href="{{ route('admin.agencies.rooms.index', $room->agency_id) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700">Perbarui Kamar</button>
        </div>
    </form>
</div>
@endsection