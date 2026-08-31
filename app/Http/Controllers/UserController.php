<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display all bookings made by the authenticated user
     */
    public function myBookings(Request $request)
    {
        // 1. Cek dan batalkan otomatis booking confirmed yang melewati payment_deadline
        Booking::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->get()
            ->each(function($b) {
                $b->update(['status' => 'cancelled']);
                if ($b->payment && $b->payment->status !== 'success') {
                    $b->payment->update(['status' => 'failed']);
                }
            });

        $status = $request->get('status', 'all');
        $query = Booking::with(['kost', 'payment'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        if ($status !== 'all') {
            if ($status === 'cancelled') {
                $query->whereIn('status', ['cancelled', 'rejected']);
            } else {
                $query->where('status', $status);
            }
        }

        $bookings = $query->get();

        $stats = [
            'total' => Booking::where('user_id', auth()->id())->count(),
            'pending' => Booking::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'confirmed' => Booking::where('user_id', auth()->id())->where('status', 'confirmed')->count(),
            'completed' => Booking::where('user_id', auth()->id())->where('status', 'completed')->count(),
            'cancelled' => Booking::where('user_id', auth()->id())->whereIn('status', ['cancelled', 'rejected'])->count(),
        ];

        return view('user.bookings', compact('bookings', 'status', 'stats'));
    }

    /**
     * Cancel a pending booking
     */
    public function cancelBooking($booking_id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($booking_id);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya pesanan berstatus Menunggu Verifikasi yang dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);

        if ($booking->payment) {
            $booking->payment->update(['status' => 'failed']);
        }

        return back()->with('success', 'Pesanan sewa kost #' . $booking->id . ' berhasil dibatalkan.');
    }

    /**
     * Batalkan otomatis booking yang sudah habis waktu bayar (AJAX / trigger)
     */
    public function autoCancelExpiredBooking(Request $request, $booking_id)
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($booking_id);

        if ($booking->status === 'confirmed' && $booking->payment_deadline && now()->gt($booking->payment_deadline)) {
            $booking->update(['status' => 'cancelled']);
            if ($booking->payment && $booking->payment->status !== 'success') {
                $booking->payment->update(['status' => 'failed']);
            }
            return response()->json(['success' => true, 'message' => 'Pesanan telah dibatalkan karena batas waktu pembayaran habis.']);
        }

        return response()->json(['success' => false, 'message' => 'Waktu pesanan belum habis atau status tidak sesuai.']);
    }

    /**
     * Polling endpoint for real-time status update in user bookings
     */
    public function checkBookingStatusPoll(Request $request)
    {
        // Cancel expired confirmed bookings first
        Booking::where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->get()
            ->each(function($b) {
                $b->update(['status' => 'cancelled']);
                if ($b->payment && $b->payment->status !== 'success') {
                    $b->payment->update(['status' => 'failed']);
                }
            });

        $bookings = Booking::where('user_id', auth()->id())
            ->select('id', 'status', 'payment_deadline')
            ->get()
            ->map(function($b) {
                return [
                    'id' => $b->id,
                    'status' => $b->status,
                    'deadline' => $b->payment_deadline ? $b->payment_deadline->timestamp : null,
                ];
            });

        return response()->json([
            'success' => true,
            'bookings' => $bookings,
            'confirmed_count' => Booking::where('user_id', auth()->id())->where('status', 'confirmed')->count(),
            'pending_count' => Booking::where('user_id', auth()->id())->where('status', 'pending')->count(),
        ]);
    }

    /**
     * Display user profile
     */
    public function profile()
    {
        $user = auth()->user();
        $bookingsCount = Booking::where('user_id', $user->id)->count();
        $activeRentCount = Booking::where('user_id', $user->id)->where('status', 'confirmed')->count();

        return view('user.profile', compact('user', 'bookingsCount', 'activeRentCount'));
    }

    /**
     * Verifikasi kata sandi sebelum menampilkan foto KTP asli pengguna
     */
    public function verifyKtpPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Silakan masukkan kata sandi akun Anda.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi yang Anda masukkan salah. Akses foto KTP ditolak demi keamanan data.'
            ], 422);
        }

        return response()->json([
            'success' => true,
            'has_ktp' => !empty($user->ktp_image),
            'ktp_url' => $user->ktp_image_url,
            'message' => 'Verifikasi kata sandi berhasil.'
        ]);
    }

    /**
     * Update user profile information or password
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:25',
            'nik' => 'nullable|digits:16',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'occupation' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'nik.digits' => 'Nomor NIK KTP harus terdiri dari tepat 16 digit angka.',
            'gender.in' => 'Pilihan jenis kelamin tidak valid.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'avatar.image' => 'Foto profil harus berupa gambar yang valid (JPG, PNG, WEBP).',
            'avatar.max' => 'Ukuran foto profil maksimal 5MB.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'new_password.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->nik = $request->nik;
        $user->gender = $request->gender;
        $user->birth_place = $request->birth_place;
        $user->birth_date = $request->birth_date;
        $user->occupation = $request->occupation;
        $user->address = $request->address;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $fileName = 'avatar_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/avatars');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
            $user->avatar = 'uploads/avatars/' . $fileName;
        }

        // If updating password
        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini yang Anda masukkan salah.']);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return back()->with('success', 'Profil dan informasi akun berhasil diperbarui!');
    }
}
