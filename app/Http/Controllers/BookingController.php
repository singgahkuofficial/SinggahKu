<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Mail\PaymentConfirmedMail;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    private function cancelExpiredBookings(): void
    {
        $expiredBookings = Booking::with('room')
            ->where('payment_status', 'pending')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->whereNull('payment_proof')
            ->get();

        foreach ($expiredBookings as $booking) {
            if ($booking->room) {
                $booking->room->increment('stock', $booking->room_quantity);
            }
            $booking->update(['payment_status' => 'cancelled']);
        }
    }

    public function index()
    {
        $this->cancelExpiredBookings();

        $bookings = Booking::with(['room.agency'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('customer.bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date|after_or_equal:today',
            'check_out' => 'required|date|after:check_in',
            'room_quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:Transfer Bank BCA,Transfer Bank BRI,Bayar Langsung di Tempat',
        ]);

        $room = Room::findOrFail($validated['room_id']);
        if ($room->stock < $validated['room_quantity']) {
            return back()->withErrors(['room_quantity' => 'Stok kamar tidak mencukupi.'])->withInput();
        }

        $nights = max(1, Carbon::parse($validated['check_in'])->diffInDays(Carbon::parse($validated['check_out'])));
        $totalPrice = $nights * $room->price_per_night * $validated['room_quantity'];
        $deadline = now()->addHours(24);

        $booking = Booking::create([
            'booking_code' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => auth()->id(),
            'room_id' => $room->id,
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'total_nights' => $nights,
            'room_quantity' => $validated['room_quantity'],
            'total_price' => $totalPrice,
            'payment_method' => $validated['payment_method'],
            'payment_deadline' => $deadline,
            'payment_status' => 'pending',
        ]);

        $room->decrement('stock', $validated['room_quantity']);

        $message = $validated['payment_method'] === 'Bayar Langsung di Tempat'
            ? 'Pemesanan ' . $booking->booking_code . ' berhasil. Selesaikan pembayaran langsung di tempat sebelum ' . $deadline->format('d M Y H:i') . ' WIB (batas 24 jam).'
            : 'Pemesanan ' . $booking->booking_code . ' berhasil. Transfer dan unggah bukti pembayaran sebelum ' . $deadline->format('d M Y H:i') . ' WIB (batas 24 jam).';

        return redirect()->route('customer.bookings.index')->with('success', $message);
    }

    public function pay(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        if ($booking->payment_status === 'paid') {
            return back()->with('success', 'Transaksi ' . $booking->booking_code . ' sudah berstatus Lunas.');
        }

        if ($booking->payment_status === 'cancelled' || ($booking->payment_deadline && $booking->payment_deadline->isPast() && !$booking->payment_proof)) {
            return back()->withErrors(['payment_proof' => 'Batas waktu pembayaran 24 jam untuk kode ' . $booking->booking_code . ' telah berakhir.']);
        }

        $validated = $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payment-proofs', 'public');

        $booking->update([
            'payment_proof' => $path,
            'payment_status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Bukti transfer untuk ' . $booking->booking_code . ' berhasil diunggah. Status saat ini: Menunggu Verifikasi Admin.'
        );
    }

    public function adminIndex()
    {
        $this->cancelExpiredBookings();

        $bookings = Booking::with(['user', 'room.agency'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,cancelled',
        ]);

        $oldStatus = $booking->payment_status;
        $newStatus = $validated['payment_status'];

        if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
            $booking->room->increment('stock', $booking->room_quantity);
        } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
            if ($booking->room->stock < $booking->room_quantity) {
                return back()->withErrors(['payment_status' => 'Stok kamar tidak cukup untuk mengaktifkan ulang transaksi ini.']);
            }
            $booking->room->decrement('stock', $booking->room_quantity);
        }

        $booking->update(['payment_status' => $newStatus]);

        if ($oldStatus !== 'paid' && $newStatus === 'paid') {
            $booking->load(['user', 'room.agency']);
            Mail::to($booking->user->email)->send(new PaymentConfirmedMail($booking));
        }

        return back()->with('success', 'Status transaksi ' . $booking->booking_code . ' berhasil diperbarui menjadi ' . strtoupper($newStatus) . '.');
    }

    public function destroy(Booking $booking)
    {
        if ($booking->payment_status !== 'cancelled' && $booking->room) {
            $booking->room->increment('stock', $booking->room_quantity);
        }

        if ($booking->payment_proof) {
            Storage::disk('public')->delete($booking->payment_proof);
        }

        $code = $booking->booking_code;
        $booking->delete();

        return back()->with('success', 'Data pesanan ' . $code . ' berhasil dihapus permanen.');
    }
}