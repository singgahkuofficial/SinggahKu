@extends('layouts.public')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.agencies.index') }}" class="text-sm text-emerald-700 hover:underline">&larr; Kembali ke Daftar Agensi</a>
</div>

<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Data Kamar &mdash; {{ $agency->name }}</h1>
        <p class="text-sm text-slate-500">{{ $agency->city }} &bull; Kelola tipe kamar di dalam agensi ini</p>
    </div>
    <a href="{{ route('admin.agencies.rooms.create', $agency) }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
        + Tambah Tipe Kamar
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Tipe Kamar</th>
                <th class="px-5 py-3.5">Harga / Malam</th>
                <th class="px-5 py-3.5">Kapasitas</th>
                <th class="px-5 py-3.5">Stok</th>
                <th class="px-5 py-3.5">Fasilitas</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rooms as $room)
                <tr>
                    <td class="px-5 py-4 font-semibold text-slate-900">{{ $room->room_type }}</td>
                    <td class="px-5 py-4 font-medium text-emerald-700">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $room->capacity }} Tamu</td>
                    <td class="px-5 py-4 text-slate-600">{{ $room->stock }} Unit</td>
                    <td class="px-5 py-4 text-xs text-slate-500">{{ $room->facilities ?? '-' }}</td>
                    <td class="px-5 py-4 text-right space-x-2">
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('Hapus tipe kamar ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-medium hover:bg-rose-100">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada data kamar pada agensi ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection