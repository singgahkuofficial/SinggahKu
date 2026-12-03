@extends('layouts.public')

@section('content')
<div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8">
    <h1 class="text-xl font-bold text-slate-900 mb-6">Tambah Agensi Penginapan Baru</h1>
    <form method="POST" action="{{ route('admin.agencies.store') }}" enctype="multipart/form-data" class="space-y-4 text-sm">
        @csrf
        <div>
            <label class="block font-medium text-slate-700 mb-1">Nama Agensi / Penginapan</label>
            <input type="text" name="name" required class="w-full rounded-lg border-slate-300">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium text-slate-700 mb-1">Kota</label>
                <input type="text" name="city" required class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="block font-medium text-slate-700 mb-1">Kategori</label>
                <select name="category" required class="w-full rounded-lg border-slate-300">
                    <option value="Hotel">Hotel</option>
                    <option value="Villa">Villa</option>
                    <option value="Guest House">Guest House</option>
                    <option value="Resort">Resort</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Foto Hotel / Penginapan</label>
            <input type="file" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 text-xs p-2">
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" required class="w-full rounded-lg border-slate-300"></textarea>
        </div>
        <div>
            <label class="block font-medium text-slate-700 mb-1">Deskripsi Singkat</label>
            <textarea name="description" rows="3" class="w-full rounded-lg border-slate-300"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-3">
            <a href="{{ route('admin.agencies.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-medium hover:bg-emerald-700">Simpan Agensi</button>
        </div>
    </form>
</div>
@endsection