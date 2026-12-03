<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgencyController extends Controller
{
    public function index()
    {
        $agencies = Agency::withCount('rooms')->latest()->get();
        return view('admin.agencies.index', compact('agencies'));
    }

    public function create()
    {
        return view('admin.agencies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'city' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('agencies', 'public');
        }

        Agency::create($validated);

        return redirect()->route('admin.agencies.index')->with('success', 'Data agensi berhasil ditambahkan.');
    }

    public function show(Agency $agency)
    {
        $agency->load('rooms');
        return view('admin.agencies.show', compact('agency'));
    }

    public function edit(Agency $agency)
    {
        $agency->load('rooms');
        return view('admin.agencies.edit', compact('agency'));
    }

    public function update(Request $request, Agency $agency)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'city' => 'required|string|max:100',
            'category' => 'required|string|max:50',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($agency->image) {
                Storage::disk('public')->delete($agency->image);
            }
            $validated['image'] = $request->file('image')->store('agencies', 'public');
        }

        $agency->update($validated);

        return redirect()->route('admin.agencies.index')->with('success', 'Data agensi berhasil diperbarui.');
    }

    public function destroy(Agency $agency)
    {
        if ($agency->image) {
            Storage::disk('public')->delete($agency->image);
        }
        $agency->delete();

        return redirect()->route('admin.agencies.index')->with('success', 'Data agensi berhasil dihapus.');
    }
}