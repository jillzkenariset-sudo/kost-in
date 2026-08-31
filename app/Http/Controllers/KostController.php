<?php
namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Review;
use Illuminate\Http\Request;

class KostController extends Controller {
    public function index() {
        $kosts = Kost::with('reviews')->where('is_available', true)->get();
        return view('home', compact('kosts'));
    }

    public function explore(Request $request) {
        $query = Kost::with('reviews')->where('is_available', true);

        // Search Keyword (Name or Address)
        if ($request->filled('q')) {
            $keyword = strtolower($request->q);
            $query->where(function($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(address) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(facilities) LIKE ?', ["%{$keyword}%"]);
            });
        }

        // City filter
        if ($request->filled('city')) {
            $city = strtolower($request->city);
            $query->whereRaw('LOWER(address) LIKE ?', ["%{$city}%"]);
        }

        // Type filter (Putri, Putra, Campur)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Category filter (by ID or Slug)
        if ($request->filled('category')) {
            $catVal = $request->category;
            $query->whereHas('category', function($q) use ($catVal) {
                $q->where('slug', $catVal)->orWhere('name', $catVal);
            });
        } elseif ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Price filter
        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->max_price);
        }

        // Facilities filter
        if ($request->filled('facility')) {
            $fac = strtolower($request->facility);
            $query->whereRaw('LOWER(facilities) LIKE ?', ["%{$fac}%"]);
        }

        // Sorting
        $sort = $request->get('sort', 'recommended');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } elseif ($sort === 'rating_desc') {
            $query->withAvg('reviews', 'rating')->orderByDesc('reviews_avg_rating');
        } else {
            $query->orderBy('id', 'asc');
        }

        $kosts = $query->get();
        $categories = \App\Models\Category::all();
        return view('explore', compact('kosts', 'categories'));
    }

    public function show($id) {
        $kost = Kost::with(['reviews.user', 'category'])->findOrFail($id);
        $otherKosts = Kost::with('reviews')->where('id', '!=', $id)->where('is_available', true)->take(3)->get();
        $userReview = auth()->check() ? $kost->reviews->firstWhere('user_id', auth()->id()) : null;
        return view('detail', compact('kost', 'otherKosts', 'userReview'));
    }

    /**
     * Halaman Review & Konfirmasi Booking Sebelum Diajukan (Cek Detail Kost & Biodata KTP)
     */
    public function reviewBooking(Request $request, $kost_id)
    {
        $kost = Kost::with('category')->findOrFail($kost_id);

        $startDate = $request->get('start_date', date('Y-m-d', strtotime('+1 day')));
        $duration = (int) $request->get('duration', 1);
        if ($duration < 1) $duration = 1;

        $totalPrice = $kost->price * $duration;
        $user = auth()->user();

        return view('booking_confirm', compact('kost', 'startDate', 'duration', 'totalPrice', 'user'));
    }

    /**
     * Simpan Pengajuan Booking Kost (Status: Pending / Menunggu Verifikasi Pengelola)
     */
    public function storeBooking(Request $request, $kost_id)
    {
        $request->validate([
            'start_date' => 'required|date|after_or_equal:today',
            'duration' => 'required|integer|min:1|max:60'
        ], [
            'start_date.required' => 'Tanggal mulai sewa wajib dipilih.',
            'start_date.after_or_equal' => 'Tanggal mulai sewa tidak boleh sebelum hari ini.',
            'duration.required' => 'Durasi sewa wajib diisi.',
            'duration.min' => 'Durasi sewa minimal 1 bulan.'
        ]);

        $kost = Kost::findOrFail($kost_id);
        $duration = (int) $request->duration;
        
        $totalPrice = $kost->price * $duration;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'kost_id' => $kost_id,
            'start_date' => $request->start_date,
            'duration_months' => $duration,
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $totalPrice,
            'status' => 'unpaid',
            'payment_method' => $request->get('payment_method', 'BCA Virtual Account'),
        ]);

        return redirect()->route('user.bookings')
            ->with('success', 'Pengajuan booking kamar berhasil dikirim! Pengelola kost akan memverifikasi data diri Anda terlebih dahulu. Silakan cek status secara berkala di halaman ini.');
    }

    public function storeReview(Request $request, $id) {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ], [
            'rating.required' => 'Silakan pilih bintang rating (1 - 5).',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        $kost = Kost::findOrFail($id);

        // Cek apakah user sudah pernah memberi rating/ulasan untuk kost ini
        $existingReview = Review::where('user_id', auth()->id())
            ->where('kost_id', $kost->id)
            ->first();

        if ($existingReview) {
            return redirect()->route('kost.detail', $kost->id . '#reviews-section')
                ->with('error', 'Anda sudah memberikan ulasan untuk hunian kost ini. Ulasan bersifat permanen dan tidak dapat diubah kembali.');
        }

        Review::create([
            'user_id' => auth()->id(),
            'kost_id' => $kost->id,
            'rating' => $request->rating,
            'comment' => $request->comment ? trim($request->comment) : null,
        ]);

        return redirect()->route('kost.detail', $kost->id . '#reviews-section')
                         ->with('success', 'Terima kasih! Rating dan ulasan Anda berhasil disimpan secara permanen.');
    }
}