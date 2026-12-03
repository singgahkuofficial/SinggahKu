@extends('layouts.public')

@section('content')
<div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-slate-900">Edit Agensi Penginapan</h1>
        <a href="{{ route('admin.agencies.rooms.index', $agency) }}" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-slate-900 text-white">
            Kelola Kamar ({{ $agency->rooms->count() }})
        </a>
    </div>
    <form method="POST" action="{{ route('admin.agencies.update', $agency) }}" enctype="multipart/form-data" class="space-y-4 text-sm">
        @csrf @method('PUT')
        <div>
            <label class="block font-medium text-slate-700 mb-1">Nama Agensi / Penginapan</label>
            <input type="text" name="name" value="{{ old('name', $agency->name) }}" required class="w-full rounded-lg border-slate-300">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 mb-1">Kota</label>
                <input type="text" name="city" value="{{ old('city', $agency->city) }}" required class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Kategori</label>
                <select name="category" required class="w-full rounded-lg border-slate-300">
                    @foreach(['Hotel', 'Villa', 'Guest House', 'Resort'] as $cat)
                        <option value="{{ $cat }}" @selected($agency->category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Foto Hotel / Penginapan</label>
            @if($agency->image)
                <img src="{{ Storage::url($agency->image) }}" alt="{{ $agency->name }}" class="w-48 h-28 object-cover rounded-lg mb-2 border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 text-xs p-2">
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" required class="w-full rounded-lg border-slate-300">{{ old('address', $agency->address) }}</textarea>
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300">{{ old('description', $agency->description) }}</textarea>
        </div>
        <div class="flex justify-end gap-2 pt-3">
            <a href="{{ route('admin.agencies.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700">Perbarui Agensi</button>
        </div>
    </form>
</div>
@endsection