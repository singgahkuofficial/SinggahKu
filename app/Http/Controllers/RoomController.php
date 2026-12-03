<?php

namespace App\Http\Controllers;

use App\Models\Agency;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Agency $agency)
    {
        $rooms = $agency->rooms()->latest()->get();
        return view('admin.rooms.index', compact('agency', 'rooms'));
    }

    public function create(Agency $agency)
    {
        return view('admin.rooms.create', compact('agency'));
    }

    public function store(Request $request, Agency $agency)
    {
        $validated = $request->validate([
            'room_type' => 'required|string|max:120',
            'price_per_night' => 'required|numeric|min:10000',
            'capacity' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $agency->rooms()->create($validated);

        return redirect()->route('admin.agencies.rooms.index', $agency)->with('success', 'Data kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $room->load('agency');
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_type' => 'required|string|max:120',
            'price_per_night' => 'required|numeric|min:10000',
            'capacity' => 'required|integer|min:1',
            'stock' => 'required|integer|min:0',
            'facilities' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($room->image) {
                Storage::disk('public')->delete($room->image);
            }
            $validated['image'] = $request->file('image')->store('rooms', 'public');
        }

        $room->update($validated);

        return redirect()->route('admin.agencies.rooms.index', $room->agency_id)->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $agencyId = $room->agency_id;
        if ($room->image) {
            Storage::disk('public')->delete($room->image);
        }
        $room->delete();

        return redirect()->route('admin.agencies.rooms.index', $agencyId)->with('success', 'Data kamar berhasil dihapus.');
    }
}