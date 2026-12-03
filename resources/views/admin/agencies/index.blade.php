@extends('layouts.public')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Panel Admin &mdash; Kelola Agensi Penginapan</h1>
        <p class="text-sm text-slate-500">Tambah, ubah, atau kelola tipe kamar di setiap agensi</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50">
            Data Transaksi
        </a>
        <a href="{{ route('admin.agencies.create') }}" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700">
            + Tambah Agensi
        </a>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-2xl overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-5 py-3.5">Nama Agensi</th>
                <th class="px-5 py-3.5">Kota</th>
                <th class="px-5 py-3.5">Kategori</th>
                <th class="px-5 py-3.5">Jumlah Tipe Kamar</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($agencies as $agency)
                <tr>
                    <td class="px-5 py-4">
                        <div class="font-semibold text-slate-900">{{ $agency->name }}</div>
                        <div class="text-xs text-slate-500">{{ $agency->address }}</div>
                    </td>
                    <td class="px-5 py-4 text-slate-600">{{ $agency->city }}</td>
                    <td class="px-5 py-4"><span class="px-2.5 py-0.5 rounded bg-slate-100 text-xs font-medium">{{ $agency->category }}</span></td>
                    <td class="px-5 py-4 font-semibold text-emerald-700">{{ $agency->rooms_count }} Tipe Kamar</td>
                    <td class="px-5 py-4 text-right space-x-2">
                        <a href="{{ route('admin.agencies.rooms.index', $agency) }}" class="inline-block px-3 py-1.5 rounded-lg bg-slate-900 text-white text-xs font-medium hover:bg-slate-800">
                            Kelola Kamar
                        </a>
                        <a href="{{ route('admin.agencies.edit', $agency) }}" class="inline-block px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-50">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.agencies.destroy', $agency) }}" class="inline" onsubmit="return confirm('Hapus agensi ini beserta seluruh kamarnya?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 text-xs font-medium hover:bg-rose-100">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection