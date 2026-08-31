<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Menampilkan Halaman Pembayaran (Hanya jika booking sudah di-ACC oleh Admin/Pengelola)
     */
    public function showPayment($booking_id)
    {
        $booking = Booking::with(['kost', 'payment', 'user'])->findOrFail($booking_id);

        // Keamanan akses pemesan
        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke halaman pembayaran ini.');
        }

        // Cek jika status masih pending (belum di-ACC)
        if ($booking->status === 'pending') {
            return redirect()->route('user.bookings')->with('error', 'Pengajuan booking ini masih menunggu verifikasi dan persetujuan (ACC) dari pengelola kost.');
        }

        // Cek jika batas waktu pembayaran sudah habis (Expired Auto-Cancel)
        if ($booking->status === 'confirmed' && $booking->payment_deadline && now()->gt($booking->payment_deadline)) {
            $booking->update(['status' => 'cancelled']);
            if ($booking->payment && $booking->payment->status !== 'success') {
                $booking->payment->update(['status' => 'failed']);
            }
            return redirect()->route('user.bookings')->with('error', 'Batas waktu pembayaran telah habis. Pemesanan kost ini otomatis dibatalkan oleh sistem.');
        }

        // Cek jika status ditolak atau dibatalkan
        if (in_array($booking->status, ['rejected', 'cancelled'])) {
            return redirect()->route('user.bookings')->with('error', 'Pengajuan booking ini telah ditolak/dibatalkan sehingga tidak dapat dibayar.');
        }

        // Jika sudah lunas / selesai
        if ($booking->status === 'completed' || ($booking->payment && $booking->payment->status === 'success')) {
            return redirect()->route('payment.success', $booking->id);
        }

        return view('payment', compact('booking'));
    }

    /**
     * Memproses Pembayaran Sewa Kost
     */
    public function processPayment(Request $request, $booking_id)
    {
        $booking = Booking::with('payment')->findOrFail($booking_id);

        // Keamanan akses pemesan
        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan.');
        }

        // Cek jika batas waktu pembayaran sudah habis (Expired Auto-Cancel)
        if ($booking->status === 'confirmed' && $booking->payment_deadline && now()->gt($booking->payment_deadline)) {
            $booking->update(['status' => 'cancelled']);
            if ($booking->payment && $booking->payment->status !== 'success') {
                $booking->payment->update(['status' => 'failed']);
            }
            return redirect()->route('user.bookings')->with('error', 'Batas waktu pembayaran telah habis. Pemesanan kost ini otomatis dibatalkan oleh sistem.');
        }

        // Pastikan hanya booking confirmed yang bisa dibayar
        if ($booking->status !== 'confirmed') {
            return redirect()->route('user.bookings')->with('error', 'Status pesanan tidak valid untuk dilakukan pembayaran.');
        }

        $request->validate([
            'proof_image' => 'required|file|mimes:jpeg,png,jpg,webp,pdf|max:5120',
        ], [
            'proof_image.required' => 'Wajib melampirkan file/foto bukti pembayaran terlebih dahulu sebelum menyelesaikan pembayaran.',
            'proof_image.file' => 'Berkas bukti pembayaran tidak valid.',
            'proof_image.mimes' => 'Bukti pembayaran harus berupa gambar (JPG, PNG, WEBP) atau PDF.',
            'proof_image.max' => 'Ukuran berkas bukti pembayaran maksimal 5MB.',
        ]);

        $proofPath = null;

        if ($request->hasFile('proof_image')) {
            $file = $request->file('proof_image');
            $fileName = 'proof_' . $booking->id . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/payments');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
            $proofPath = 'uploads/payments/' . $fileName;
        }

        // Kunci metode pembayaran sesuai yang dipilih saat booking
        $paymentMethod = $booking->payment->payment_method ?? ($request->payment_method ?? 'BCA Virtual Account');

        // Pembayaran berhasil diverifikasi & tercatat rapi
        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount' => $booking->total_price,
                'status' => 'success',
                'payment_method' => $paymentMethod,
                'proof_image' => $proofPath,
                'paid_at' => now()
            ]
        );

        // Update status booking menjadi completed (Lunas & Aktif Sewa)
        $booking->update(['status' => 'completed']);

        return redirect()->route('payment.success', $booking->id)
            ->with('success', 'Pembayaran dan berkas bukti sewa kost berhasil dikirim dan diverifikasi lunas!');
    }

    /**
     * Menampilkan Kwitansi Digital / E-Receipt Sukses
     */
    public function paymentSuccess($id)
    {
        $booking = Booking::with(['payment', 'kost', 'user'])->findOrFail($id);

        // Keamanan akses
        if ($booking->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan.');
        }

        return view('payment_sucses', compact('booking'));
    }
}