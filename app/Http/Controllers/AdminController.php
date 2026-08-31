<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Category;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // =========================================================================
    // AUTHENTICATION ADMIN (URL Khusus & Pengecekan Role)
    // =========================================================================

    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $input = trim($request->email);
        $fieldType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        // Check credentials (supports 'admin' or 'admin@gmail.com' or name)
        $user = User::where($fieldType, $input)
            ->orWhere('name', $input)
            ->orWhere(function($q) use ($input) {
                if (strtolower($input) === 'admin') {
                    $q->where('email', 'admin@gmail.com')->orWhere('role', 'admin');
                }
            })
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Username/Email atau kata sandi yang Anda masukkan salah.'])->onlyInput('email');
        }

        // Pengecekan: Akun terdaftar sebagai Admin?
        if ($user->role !== 'admin') {
            return back()->withErrors(['email' => 'Akses Ditolak (Bukan Admin). Akun ini tidak memiliki hak akses sebagai Admin.'])->onlyInput('email');
        }

        // Check if active
        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Akun Admin ini sedang dinonaktifkan.'])->onlyInput('email');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('success', 'Selamat datang kembali di Dashboard Admin KostiN!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Anda telah berhasil keluar dari sistem admin.');
    }

    // =========================================================================
    // DASHBOARD ADMIN
    // =========================================================================

    public function dashboard()
    {
        $totalKost = Kost::count();
        $totalBooking = Booking::count();
        $totalUser = User::where('role', 'user')->count();
        $totalRevenue = Payment::where('status', 'success')->sum('amount');

        $pendingBooking = Booking::where('status', 'pending')->count();
        $confirmedBooking = Booking::where('status', 'confirmed')->count();
        $completedBooking = Booking::where('status', 'completed')->count();
        $cancelledBooking = Booking::whereIn('status', ['cancelled', 'rejected'])->count();

        $recentBookings = Booking::with(['user', 'kost', 'payment'])
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $recentUsers = User::where('role', 'user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // 6 Months Chart Data
        $chartMonths = [];
        $chartCounts = [];
        $chartRevenues = [];

        for ($i = 5; $i >= 0; $i--) {
            $dt = now()->subMonths($i);
            $monthKey = $dt->format('Y-m');
            $monthName = match((int)$dt->format('n')) {
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
                7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', default => 'Des'
            };
            $chartMonths[] = $monthName;

            $bCount = Booking::whereYear('created_at', $dt->year)
                ->whereMonth('created_at', $dt->month)
                ->count();
            $chartCounts[] = (int) $bCount;

            $rev = Payment::where('status', 'success')
                ->whereYear('created_at', $dt->year)
                ->whereMonth('created_at', $dt->month)
                ->sum('amount');
            $chartRevenues[] = (int) $rev;
        }

        return view('admin.dashboard', compact(
            'totalKost',
            'totalBooking',
            'totalUser',
            'totalRevenue',
            'pendingBooking',
            'confirmedBooking',
            'completedBooking',
            'cancelledBooking',
            'recentBookings',
            'recentUsers',
            'chartMonths',
            'chartCounts',
            'chartRevenues'
        ));
    }

    // =========================================================================
    // 1. KELOLA KOST (List, Tambah, Edit, Hapus)
    // =========================================================================

    public function indexKosts(Request $request)
    {
        $query = Kost::with('category')->latest();

        if ($request->filled('q')) {
            $keyword = strtolower($request->q);
            $query->where(function($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(address) LIKE ?', ["%{$keyword}%"]);
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $kosts = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.kosts.index', compact('kosts', 'categories'));
    }

    public function createKost()
    {
        $categories = Category::all();
        $localImages = Kost::getLocalImages();
        return view('admin.kosts.form', compact('categories', 'localImages'));
    }

    public function storeKost(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'price' => 'required|numeric|min:0|max:999999999999',
            'type' => 'nullable|in:Putra,Putri,Campur',
            'category_id' => 'nullable|exists:categories,id',
            'facilities' => 'nullable|string',
            'facility_list' => 'nullable|array',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'is_available' => 'nullable|boolean',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_files' => 'nullable|array',
            'image_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'name.required' => 'Nama kost wajib diisi.',
            'address.required' => 'Alamat kost wajib diisi.',
            'price.required' => 'Harga sewa wajib diisi.',
            'price.numeric' => 'Harga sewa harus berupa angka valid.',
            'price.min' => 'Harga sewa tidak boleh bernilai negatif.',
            'price.max' => 'Harga sewa tidak boleh melebihi Rp 999.999.999.999.',
            'image_files.*.image' => 'Setiap berkas foto harus berupa gambar valid (JPG, PNG, WEBP).',
            'image_files.*.max' => 'Ukuran setiap foto maksimal 5MB.',
        ]);

        // Auto-detect type if not provided
        $type = $request->type;
        if (!$type && $request->category_id) {
            $cat = Category::find($request->category_id);
            if ($cat) {
                if (str_contains(strtolower($cat->name), 'putri') || str_contains(strtolower($cat->slug), 'putri')) {
                    $type = 'Putri';
                } elseif (str_contains(strtolower($cat->name), 'putra') || str_contains(strtolower($cat->slug), 'putra')) {
                    $type = 'Putra';
                } else {
                    $type = 'Campur';
                }
            }
        }
        if (!$type) {
            $type = 'Campur';
        }

        // Handle facilities
        $facilities = $request->facilities;
        if ($request->has('facility_list') && is_array($request->facility_list)) {
            $facilities = implode(', ', $request->facility_list);
        }

        $imagesList = [];

        // 1. Single image file if provided
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('gambarkossementara'), $fileName);
            $imagesList[] = 'gambarkossementara/' . $fileName;
        } elseif ($request->filled('image')) {
            $imagesList[] = $request->image;
        }

        // 2. Multiple image files
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('gambarkossementara'), $fileName);
                $imagesList[] = 'gambarkossementara/' . $fileName;
            }
        }

        $isAvailable = $request->has('is_available') ? (bool)$request->is_available : true;
        $primaryImage = count($imagesList) > 0 ? $imagesList[0] : null;

        Kost::create([
            'name' => $request->name,
            'address' => $request->address,
            'price' => $request->price,
            'type' => $type,
            'category_id' => $request->category_id,
            'facilities' => $facilities,
            'description' => $request->description,
            'rules' => $request->rules,
            'is_available' => $isAvailable,
            'image' => $primaryImage,
            'images' => $imagesList,
        ]);

        return redirect()->route('admin.kosts.index')->with('success', 'Kost baru dengan foto galeri berhasil ditambahkan ke sistem!');
    }

    public function editKost($id)
    {
        $kost = Kost::findOrFail($id);
        $categories = Category::all();
        $localImages = Kost::getLocalImages();
        return view('admin.kosts.form', compact('kost', 'categories', 'localImages'));
    }

    public function updateKost(Request $request, $id)
    {
        $kost = Kost::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'price' => 'required|numeric|min:0|max:999999999999',
            'type' => 'nullable|in:Putra,Putri,Campur',
            'category_id' => 'nullable|exists:categories,id',
            'facilities' => 'nullable|string',
            'facility_list' => 'nullable|array',
            'description' => 'nullable|string',
            'rules' => 'nullable|string',
            'is_available' => 'nullable|boolean',
            'image' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'image_files' => 'nullable|array',
            'image_files.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'existing_images' => 'nullable|array',
        ], [
            'name.required' => 'Nama kost wajib diisi.',
            'address.required' => 'Alamat kost wajib diisi.',
            'price.required' => 'Harga sewa wajib diisi.',
            'price.numeric' => 'Harga sewa harus berupa angka valid.',
            'price.min' => 'Harga sewa tidak boleh bernilai negatif.',
            'price.max' => 'Harga sewa tidak boleh melebihi Rp 999.999.999.999.',
            'image_files.*.image' => 'Setiap berkas foto harus berupa gambar valid (JPG, PNG, WEBP).',
            'image_files.*.max' => 'Ukuran setiap foto maksimal 5MB.',
        ]);

        // Auto-detect type if not provided
        $type = $request->type ?: $kost->type;
        if (!$type && $request->category_id) {
            $cat = Category::find($request->category_id);
            if ($cat) {
                if (str_contains(strtolower($cat->name), 'putri') || str_contains(strtolower($cat->slug), 'putri')) {
                    $type = 'Putri';
                } elseif (str_contains(strtolower($cat->name), 'putra') || str_contains(strtolower($cat->slug), 'putra')) {
                    $type = 'Putra';
                } else {
                    $type = 'Campur';
                }
            }
        }
        if (!$type) {
            $type = 'Campur';
        }

        // Handle facilities
        $facilities = $request->facilities ?: $kost->facilities;
        if ($request->has('facility_list') && is_array($request->facility_list)) {
            $facilities = implode(', ', $request->facility_list);
        }

        // Handle images array (kept existing + new uploads)
        $keptImages = [];
        if ($request->has('existing_images_submitted')) {
            $keptImages = $request->input('existing_images', []);
            if (!is_array($keptImages)) {
                $keptImages = [];
            }
        } else {
            // Fallback if field wasn't sent
            if (!empty($kost->images) && is_array($kost->images)) {
                $keptImages = $kost->images;
            } elseif ($kost->image) {
                $keptImages = [$kost->image];
            }
        }

        // Upload single replacement/additional photo if sent
        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('gambarkossementara'), $fileName);
            $keptImages[] = 'gambarkossementara/' . $fileName;
        } elseif ($request->filled('image') && !in_array($request->image, $keptImages)) {
            $keptImages[] = $request->image;
        }

        // Upload multiple new photos
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('gambarkossementara'), $fileName);
                $keptImages[] = 'gambarkossementara/' . $fileName;
            }
        }

        $isAvailable = $request->has('is_available') ? (bool)$request->is_available : $kost->is_available;
        $primaryImage = count($keptImages) > 0 ? $keptImages[0] : null;

        $kost->update([
            'name' => $request->name,
            'address' => $request->address,
            'price' => $request->price,
            'type' => $type,
            'category_id' => $request->category_id,
            'facilities' => $facilities,
            'description' => $request->description,
            'rules' => $request->rules,
            'is_available' => $isAvailable,
            'image' => $primaryImage,
            'images' => array_values(array_filter($keptImages)),
        ]);

        return redirect()->route('admin.kosts.index')->with('success', 'Data kost dan foto galeri berhasil diperbarui!');
    }

    public function destroyKost($id)
    {
        $kost = Kost::findOrFail($id);
        $name = $kost->name;
        $kost->delete();

        return redirect()->route('admin.kosts.index')->with('success', "Kost '{$name}' berhasil dihapus dari sistem.");
    }

    // =========================================================================
    // 2. KELOLA KATEGORI (List, Tambah, Edit, Hapus)
    // =========================================================================

    public function indexCategories()
    {
        $categories = Category::withCount('kosts')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon ?? '🏠',
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function updateCategory(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:50',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $request->icon ?? $category->icon,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori '{$name}' berhasil dihapus.");
    }

    // =========================================================================
    // 3. KELOLA PESANAN / BOOKING (List, Detail, Ubah Status)
    // =========================================================================

    public function indexBookings(Request $request)
    {
        $query = Booking::with(['user', 'kost', 'payment'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = strtolower($request->q);
            $query->whereHas('user', function($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(email) LIKE ?', ["%{$keyword}%"]);
            })->orWhereHas('kost', function($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$keyword}%"]);
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'confirmed' => Booking::where('status', 'confirmed')->count(),
            'completed' => Booking::where('status', 'completed')->count(),
            'cancelled' => Booking::whereIn('status', ['cancelled', 'rejected'])->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'stats'));
    }

    public function showBooking($id)
    {
        $booking = Booking::with(['user', 'kost', 'payment'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    public function updateBookingStatus(Request $request, $id)
    {
        $booking = Booking::with('payment')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled,rejected',
        ]);

        $booking->status = $request->status;

        // Set payment deadline (15 menit) jika status di-ACC
        if ($request->status === 'confirmed') {
            $booking->payment_deadline = now()->addMinutes(15);
        } elseif ($request->status === 'pending') {
            $booking->payment_deadline = null;
        }

        $booking->save();

        // Sync payment based on status
        if ($request->status === 'completed') {
            if ($booking->payment) {
                $booking->payment->update(['status' => 'success', 'paid_at' => $booking->payment->paid_at ?? now()]);
            } else {
                Payment::create([
                    'booking_id' => $booking->id,
                    'amount' => $booking->total_price,
                    'status' => 'success',
                    'payment_method' => 'Manual Transfer (Admin Confirm)',
                    'paid_at' => now(),
                ]);
            }
        } elseif (in_array($request->status, ['cancelled', 'rejected'])) {
            if ($booking->payment && $booking->payment->status !== 'success') {
                $booking->payment->update(['status' => 'failed']);
            }
        }

        $msgText = match($booking->status) {
            'confirmed' => "Pengajuan booking #{$booking->id} berhasil di-ACC (Disetujui)! Batas waktu pembayaran 20 detik aktif untuk pengetesan.",
            'rejected' => "Pengajuan booking #{$booking->id} telah DITOLAK. User tidak dapat melanjutkan pembayaran.",
            'completed' => "Status booking #{$booking->id} berhasil diubah menjadi SELESAI (Lunas).",
            'cancelled' => "Status booking #{$booking->id} berhasil DIBATALKAN.",
            default => "Status booking #{$booking->id} berhasil diperbarui.",
        };

        return back()->with('success', $msgText);
    }

    // =========================================================================
    // 4. KELOLA USER (List, Detail, Nonaktifkan / Aktifkan)
    // =========================================================================

    public function indexUsers(Request $request)
    {
        $query = User::withCount('bookings')->latest();

        if ($request->filled('q')) {
            $keyword = strtolower($request->q);
            $query->where(function($q) use ($keyword) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(email) LIKE ?', ["%{$keyword}%"])
                  ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$keyword}%"]);
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'admins' => User::where('role', 'admin')->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function showUser($id)
    {
        $user = User::with(['bookings.kost', 'bookings.payment'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $statusStr = $user->is_active ? 'diaktifkan kembali' : 'dinonaktifkan';
        return back()->with('success', "Akun '{$user->name}' berhasil {$statusStr}.");
    }

    // =========================================================================
    // 5. LAPORAN (Pesanan, Pendapatan, Export Dinamis)
    // =========================================================================

    public function reports(Request $request)
    {
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-t'));
        $selectedKostId = $request->get('kost_id');
        $selectedType = $request->get('type');
        $selectedStatus = $request->get('status');

        // 1. Base Booking Query with Dynamic Filters
        $query = Booking::with(['user', 'kost.category', 'payment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if ($request->filled('kost_id')) {
            $query->where('kost_id', $request->kost_id);
        }

        if ($request->filled('type')) {
            $query->whereHas('kost', function($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'cancelled') {
                $query->whereIn('status', ['cancelled', 'rejected']);
            } else {
                $query->where('status', $request->status);
            }
        }

        $bookings = (clone $query)->orderBy('created_at', 'desc')->get();
        $filteredBookingIds = $bookings->pluck('id');

        // 2. Transaction Summary Counts
        $totalTransactions = $bookings->count();
        $successfulBookings = $bookings->whereIn('status', ['confirmed', 'completed'])->count();
        $pendingBookings = $bookings->where('status', 'pending')->count();
        $cancelledBookings = $bookings->whereIn('status', ['cancelled', 'rejected'])->count();

        // 3. Dynamic Total Revenue based on filtered bookings & payments
        $totalRevenue = Payment::whereIn('booking_id', $filteredBookingIds)
            ->where('status', 'success')
            ->sum('amount');

        // 4. Dynamic Occupancy & Kost Stats based on Kost filter
        $kostQuery = Kost::query();
        if ($request->filled('kost_id')) {
            $kostQuery->where('id', $request->kost_id);
        }
        if ($request->filled('type')) {
            $kostQuery->where('type', $request->type);
        }

        $filteredKosts = $kostQuery->get();
        $totalKostsCount = $filteredKosts->count();
        $availableKostsCount = $filteredKosts->where('is_available', true)->count();
        $occupiedKostsCount = $filteredKosts->where('is_available', false)->count();
        $unavailableKostsCount = 0;

        // 5. Dynamic Revenue Line Chart Data (Intervals across selected date range)
        $chartLabels = [];
        $chartRevenues = [];

        $startCarbon = \Carbon\Carbon::parse($startDate)->startOfDay();
        $endCarbon = \Carbon\Carbon::parse($endDate)->endOfDay();
        $diffDays = $startCarbon->diffInDays($endCarbon);

        if ($diffDays <= 45) {
            $intervals = 5;
            $stepDays = max(1, (int)($diffDays / ($intervals - 1)));
            for ($i = 0; $i < $intervals; $i++) {
                $pointStart = (clone $startCarbon)->addDays($i * $stepDays);
                if ($pointStart > $endCarbon) $pointStart = clone $endCarbon;
                $pointEnd = (clone $pointStart)->addDays($stepDays)->subSecond();
                if ($i === $intervals - 1) $pointEnd = clone $endCarbon;

                $chartLabels[] = $pointStart->format('d M');

                $pRev = Payment::whereIn('booking_id', $filteredBookingIds)
                    ->where('status', 'success')
                    ->whereBetween('created_at', [$pointStart, $pointEnd])
                    ->sum('amount');
                $chartRevenues[] = (int) $pRev;
            }
        } else {
            $monthsCount = min(6, $startCarbon->diffInMonths($endCarbon) + 1);
            for ($i = 0; $i < $monthsCount; $i++) {
                $mDt = (clone $startCarbon)->addMonths($i);
                $chartLabels[] = $mDt->format('M Y');
                $pRev = Payment::whereIn('booking_id', $filteredBookingIds)
                    ->where('status', 'success')
                    ->whereYear('created_at', $mDt->year)
                    ->whereMonth('created_at', $mDt->month)
                    ->sum('amount');
                $chartRevenues[] = (int) $pRev;
            }
        }

        // 6. Dynamic Popular Kosts
        $popularKostsQuery = Kost::withCount(['bookings' => function($q) use ($startDate, $endDate) {
            $q->whereDate('created_at', '>=', $startDate)
              ->whereDate('created_at', '<=', $endDate);
        }]);

        if ($request->filled('kost_id')) {
            $popularKostsQuery->where('id', $request->kost_id);
        }
        if ($request->filled('type')) {
            $popularKostsQuery->where('type', $request->type);
        }

        $popularKosts = $popularKostsQuery->orderBy('bookings_count', 'desc')->take(5)->get();

        // 7. Recent Report Bookings (Top 5 filtered)
        $recentReportBookings = (clone $query)->orderBy('created_at', 'desc')->take(5)->get();

        // 8. Monthly Summary Table (Last 4 Months)
        $monthlySummaries = [];
        for ($i = 0; $i < 4; $i++) {
            $dt = now()->subMonths($i);
            $mLabel = match((int)$dt->format('n')) {
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', default => 'Desember'
            } . ' ' . $dt->format('Y');

            // Filter bookings for this month matching active kost / type filters
            $mBookingQuery = Booking::whereYear('created_at', $dt->year)
                ->whereMonth('created_at', $dt->month);

            if ($request->filled('kost_id')) {
                $mBookingQuery->where('kost_id', $request->kost_id);
            }
            if ($request->filled('type')) {
                $mBookingQuery->whereHas('kost', function($q) use ($request) {
                    $q->where('type', $request->type);
                });
            }

            $mBookingIds = $mBookingQuery->pluck('id');
            $mCount = $mBookingIds->count();
            $mRev = (int) Payment::whereIn('booking_id', $mBookingIds)
                ->where('status', 'success')
                ->sum('amount');
            $mAvg = $mCount > 0 ? (int)($mRev / $mCount) : 0;

            $monthlySummaries[] = [
                'month' => $mLabel,
                'revenue' => $mRev,
                'count' => $mCount,
                'average' => $mAvg,
                'method' => $mRev > 0 ? 'QRIS / Transfer' : '-'
            ];
        }

        $allKosts = Kost::orderBy('name')->get();

        return view('admin.reports.index', compact(
            'bookings',
            'startDate',
            'endDate',
            'selectedKostId',
            'selectedType',
            'selectedStatus',
            'totalTransactions',
            'successfulBookings',
            'pendingBookings',
            'cancelledBookings',
            'totalRevenue',
            'totalKostsCount',
            'availableKostsCount',
            'occupiedKostsCount',
            'unavailableKostsCount',
            'chartLabels',
            'chartRevenues',
            'popularKosts',
            'recentReportBookings',
            'monthlySummaries',
            'allKosts'
        ));
    }

    public function exportReport(Request $request)
    {
        $format = $request->get('format', 'print'); // print or csv
        $startDate = $request->get('start_date', date('Y-m-01'));
        $endDate = $request->get('end_date', date('Y-m-t'));

        $query = Booking::with(['user', 'kost', 'payment'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if ($request->filled('kost_id')) {
            $query->where('kost_id', $request->kost_id);
        }

        if ($request->filled('type')) {
            $query->whereHas('kost', function($q) use ($request) {
                $q->where('type', $request->type);
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            if ($request->status === 'cancelled') {
                $query->whereIn('status', ['cancelled', 'rejected']);
            } else {
                $query->where('status', $request->status);
            }
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();
        $filteredBookingIds = $bookings->pluck('id');

        $totalRevenue = Payment::whereIn('booking_id', $filteredBookingIds)
            ->where('status', 'success')
            ->sum('amount');

        if ($format === 'csv') {
            $filename = "laporan-kostin-{$startDate}-sd-{$endDate}.csv";
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function() use ($bookings) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['ID Booking', 'Tanggal', 'Penyewa', 'Email', 'Kost', 'Tipe Kost', 'Durasi (Bln)', 'Total Harga (Rp)', 'Status Booking', 'Metode Bayar']);

                foreach ($bookings as $b) {
                    fputcsv($handle, [
                        '#BK-' . str_pad($b->id, 5, '0', STR_PAD_LEFT),
                        $b->created_at->format('Y-m-d H:i'),
                        $b->user->name ?? '-',
                        $b->user->email ?? '-',
                        $b->kost->name ?? '-',
                        $b->kost->type ?? 'Campur',
                        $b->duration_months,
                        $b->total_price,
                        ucfirst($b->status),
                        $b->payment->payment_method ?? 'Belum Bayar',
                    ]);
                }
                fclose($handle);
            };

            return response()->stream($callback, 200, $headers);
        }

        // Print/HTML View
        return view('admin.reports.print', compact('bookings', 'startDate', 'endDate', 'totalRevenue'));
    }

    public function destroyBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        return back()->with('success', 'Data pesanan booking berhasil dihapus.');
    }

    // =========================================================================
    // 6. NOTIFIKASI
    // =========================================================================

    public function notifications(Request $request)
    {
        $currentTab = $request->get('tab', 'all');
        
        // Auto-mark all notifications as read immediately when admin visits this page
        session(['admin_notif_read_time' => now()]);
        $readTime = session('admin_notif_read_time');

        $allNotifications = [];

        // 1. Bookings from DB
        $bookings = Booking::with(['user', 'kost', 'payment'])->latest()->take(25)->get();
        foreach ($bookings as $b) {
            $isRead = $readTime ? ($b->created_at <= $readTime) : false;
            $allNotifications[] = [
                'id' => 'bk_' . $b->id,
                'type' => 'booking',
                'title' => 'Pesanan ' . ($b->kost->name ?? 'Kost') . ' (' . ucfirst($b->status) . ')',
                'desc' => ($b->user->name ?? 'Penyewa #' . $b->user_id) . ' memesan ' . ($b->kost->name ?? 'Kost') . ' selama ' . $b->duration_months . ' bulan (Rp ' . number_format($b->total_price, 0, ',', '.') . ')',
                'code' => '#BK-' . str_pad($b->id, 5, '0', STR_PAD_LEFT),
                'time' => $b->created_at ? $b->created_at->diffForHumans() : 'Baru saja',
                'timestamp' => $b->created_at ? $b->created_at->timestamp : 0,
                'read' => $isRead,
                'icon_type' => 'booking',
                'url' => route('admin.bookings.show', $b->id),
            ];
        }

        // 2. Payments from DB
        $payments = Payment::with(['booking.user', 'booking.kost'])->latest()->take(25)->get();
        foreach ($payments as $p) {
            $isRead = $readTime ? ($p->created_at <= $readTime) : false;
            $allNotifications[] = [
                'id' => 'pay_' . $p->id,
                'type' => 'payment',
                'title' => ($p->status === 'success' ? 'Pembayaran Berhasil Diterima' : 'Status Pembayaran ' . ucfirst($p->status)),
                'desc' => 'Pembayaran Rp ' . number_format($p->amount, 0, ',', '.') . ' via ' . ($p->payment_method ?? 'Metode Pembayaran') . ' untuk ' . ($p->booking->kost->name ?? 'Kost'),
                'code' => $p->booking_id ? '#BK-' . str_pad($p->booking_id, 5, '0', STR_PAD_LEFT) : null,
                'time' => $p->created_at ? $p->created_at->diffForHumans() : 'Baru saja',
                'timestamp' => $p->created_at ? $p->created_at->timestamp : 0,
                'read' => $isRead,
                'icon_type' => 'payment',
                'url' => $p->booking_id ? route('admin.bookings.show', $p->booking_id) : route('admin.reports.index'),
            ];
        }

        // 3. Registered Users from DB
        $users = User::where('role', 'user')->latest()->take(15)->get();
        foreach ($users as $u) {
            $isRead = $readTime ? ($u->created_at <= $readTime) : false;
            $allNotifications[] = [
                'id' => 'usr_' . $u->id,
                'type' => 'user',
                'title' => 'Pengguna Baru Terdaftar',
                'desc' => $u->name . ' (' . $u->email . ') telah bergabung ke KostiN',
                'code' => 'User #' . $u->id,
                'time' => $u->created_at ? $u->created_at->diffForHumans() : 'Baru saja',
                'timestamp' => $u->created_at ? $u->created_at->timestamp : 0,
                'read' => $isRead,
                'icon_type' => 'user',
                'url' => route('admin.users.show', $u->id),
            ];
        }

        // 4. System Notices
        $allNotifications[] = [
            'id' => 'sys_1',
            'type' => 'system',
            'title' => 'Sistem KostiN Siap Digunakan',
            'desc' => 'Database dan modul admin telah terhubung dengan status aktif dan stabil.',
            'code' => 'v1.0.0 Stable',
            'time' => 'Sistem Aktif',
            'timestamp' => 1,
            'read' => true,
            'icon_type' => 'system',
            'url' => route('admin.settings'),
        ];

        // Sort by timestamp desc
        usort($allNotifications, fn($a, $b) => $b['timestamp'] <=> $a['timestamp']);

        // Count per category
        $tabCounts = [
            'all' => count($allNotifications),
            'booking' => count(array_filter($allNotifications, fn($n) => $n['type'] === 'booking')),
            'payment' => count(array_filter($allNotifications, fn($n) => $n['type'] === 'payment')),
            'user' => count(array_filter($allNotifications, fn($n) => $n['type'] === 'user')),
            'system' => count(array_filter($allNotifications, fn($n) => $n['type'] === 'system')),
        ];

        // Filter by tab
        $notifications = match($currentTab) {
            'booking' => array_values(array_filter($allNotifications, fn($n) => $n['type'] === 'booking')),
            'payment' => array_values(array_filter($allNotifications, fn($n) => $n['type'] === 'payment')),
            'user' => array_values(array_filter($allNotifications, fn($n) => $n['type'] === 'user')),
            'system' => array_values(array_filter($allNotifications, fn($n) => $n['type'] === 'system')),
            default => $allNotifications,
        };

        return view('admin.notifications', compact('notifications', 'currentTab', 'tabCounts'));
    }

    public function markAllNotificationsRead(Request $request)
    {
        session(['admin_notif_read_time' => now()]);
        return back()->with('success', 'Semua notifikasi telah berhasil ditandai sebagai dibaca.');
    }

    // =========================================================================
    // 7. PENGATURAN
    // =========================================================================

    public function settings()
    {
        return view('admin.settings');
    }

    public function saveSettings(Request $request)
    {
        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    // =========================================================================
    // 8. PROFIL ADMIN
    // =========================================================================

    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'avatar.image' => 'Foto profil harus berupa gambar valid (JPG, PNG, WEBP).',
            'avatar.max' => 'Ukuran foto profil maksimal 5MB.',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $fileName = 'admin_avatar_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/avatars');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
            $user->avatar = 'uploads/avatars/' . $fileName;
        }

        $user->save();

        return back()->with('success', 'Informasi profil Admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini yang Anda masukkan salah.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password akun Admin berhasil diubah.');
    }

    // =========================================================================
    // ULASAN & RATING KOST MANAGEMENT
    // =========================================================================

    public function indexReviews(Request $request)
    {
        $query = Review::with(['user', 'kost'])->latest();

        // Search filter
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($qu) use ($search) {
                    $qu->where('name', 'like', "%{$search}%");
                })->orWhereHas('kost', function($qk) use ($search) {
                    $qk->where('name', 'like', "%{$search}%");
                })->orWhere('comment', 'like', "%{$search}%");
            });
        }

        // Kost filter
        if ($request->filled('kost_id')) {
            $query->where('kost_id', $request->kost_id);
        }

        // Star rating filter
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        // Status reply filter
        if ($request->filled('status')) {
            if ($request->status === 'replied') {
                $query->whereNotNull('admin_reply');
            } elseif ($request->status === 'unreplied') {
                $query->whereNull('admin_reply');
            }
        }

        $reviews = $query->paginate(12)->withQueryString();

        // Overall stats
        $totalReviews = Review::count();
        $avgRating = $totalReviews > 0 ? round(Review::avg('rating'), 1) : 0;
        $unrepliedCount = Review::whereNull('admin_reply')->count();
        $allKosts = Kost::orderBy('name')->get();

        return view('admin.reviews.index', compact(
            'reviews',
            'totalReviews',
            'avgRating',
            'unrepliedCount',
            'allKosts'
        ));
    }

    public function replyReview(Request $request, $id)
    {
        $request->validate([
            'admin_reply' => 'required|string|max:1000',
        ]);

        $review = Review::findOrFail($id);
        $review->admin_reply = $request->admin_reply;
        $review->replied_at = now();
        $review->save();

        return back()->with('success', 'Balasan ulasan untuk ' . ($review->user->name ?? 'penyewa') . ' berhasil disimpan dan ditampilkan.');
    }

    public function destroyReview($id)
    {
        $review = Review::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Ulasan pengguna berhasil dihapus.');
    }
}