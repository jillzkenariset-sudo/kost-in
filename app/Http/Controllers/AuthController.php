<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function showLogin() {
        if (Auth::check()) {
            return Auth::user()->role === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('home');
        }
        return view('layout.auth.login.login');
    }

    public function showRegister() {
        if (Auth::check()) {
            return redirect()->route('home');
        }
        return view('layout.auth.register.register');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $input = $request->email;
        $fieldType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $user = User::where($fieldType, $input)->orWhere('name', $input)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['email' => 'Email/Nomor HP atau kata sandi yang kamu masukkan salah.'])->onlyInput('email');
        }

        // Cek status aktif
        if (!$user->is_active) {
            return back()->withErrors(['email' => 'Akun Anda telah dinonaktifkan oleh Admin. Silakan hubungi Customer Service KostiN.'])->onlyInput('email');
        }

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang di Panel Admin KostiN!');
        }

        return redirect()->route('home')->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:25',
            'nik' => 'nullable|digits:16',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'occupation' => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
            'ktp_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => 'Alamat email ini sudah terdaftar. Silakan gunakan email lain atau masuk.',
            'nik.digits' => 'Nomor NIK KTP harus terdiri dari tepat 16 digit angka.',
            'gender.in' => 'Pilihan jenis kelamin tidak valid.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'ktp_image.image' => 'File KTP harus berupa gambar (JPG, PNG, WEBP).',
            'ktp_image.max' => 'Ukuran foto KTP maksimal 5MB.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal terdiri dari 6 karakter.',
        ]);

        $ktpPath = null;
        if ($request->hasFile('ktp_image')) {
            $file = $request->file('ktp_image');
            $fileName = 'ktp_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/ktp');
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $fileName);
            $ktpPath = 'uploads/ktp/' . $fileName;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'nik' => $request->nik,
            'gender' => $request->gender,
            'birth_place' => $request->birth_place,
            'birth_date' => $request->birth_date,
            'occupation' => $request->occupation,
            'address' => $request->address,
            'ktp_image' => $ktpPath,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'is_active' => true,
        ]);

        Auth::login($user);
        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return redirect()->route('home')->with('success', 'Pendaftaran berhasil! Selamat datang di KostiN.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar akun.');
    }
}