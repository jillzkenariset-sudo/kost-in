<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    // =========================================================================
    // 1. SISI USER - HALAMAN CHAT & REALTIME AJAX
    // =========================================================================

    /**
     * Tampilan Halaman Chat User
     */
    public function index()
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@kostin.id'],
                ['name' => 'Customer Care KostiN', 'password' => bcrypt('password123'), 'role' => 'admin', 'is_active' => true]
            );
        }

        $userId = auth()->id();

        // Tandai pesan dari admin yang belum dibaca menjadi dibaca
        Chat::where('sender_id', $admin->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $chatsCount = Chat::where(function($q) use ($userId, $admin) {
            $q->where('sender_id', $userId)->where('receiver_id', $admin->id);
        })->orWhere(function($q) use ($userId, $admin) {
            $q->where('sender_id', $admin->id)->where('receiver_id', $userId);
        })->count();

        // Pesan sambutan awal otomatis
        if ($chatsCount === 0 && $admin->id !== $userId) {
            Chat::create([
                'sender_id' => $admin->id,
                'receiver_id' => $userId,
                'message' => 'Halo ' . auth()->user()->name . '! 👋 Selamat datang di KostiN. Ada yang bisa kami bantu seputar info kamar kost, survei lokasi, atau proses booking hari ini?',
                'is_read' => true,
                'created_at' => now()->subMinutes(1)
            ]);
        }

        $chats = Chat::where(function($q) use ($userId, $admin) {
            $q->where('sender_id', $userId)->where('receiver_id', $admin->id);
        })->orWhere(function($q) use ($userId, $admin) {
            $q->where('sender_id', $admin->id)->where('receiver_id', $userId);
        })->orderBy('created_at', 'asc')->get();

        return view('chat', compact('chats', 'admin'));
    }

    /**
     * Kirim Pesan User (Fallback Non-AJAX)
     */
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $admin = User::where('role', 'admin')->first() ?? User::first();

        Chat::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $admin->id,
            'message' => trim($request->message),
            'is_read' => false
        ]);

        return redirect()->route('chat');
    }

    /**
     * Kirim Pesan User secara AJAX (Instan Tanpa Refresh)
     */
    public function sendAjax(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::first();
        }

        $userId = auth()->id();
        $chat = Chat::create([
            'sender_id' => $userId,
            'receiver_id' => $admin->id,
            'message' => trim($request->message),
            'is_read' => false
        ]);

        // Reset typing status user
        Cache::forget('typing_user_to_admin_' . $userId);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $chat->id,
                'message' => $chat->message,
                'time' => $chat->created_at->setTimezone('Asia/Jakarta')->format('H:i'),
                'is_me' => true
            ]
        ]);
    }

    /**
     * Polling Pesan Baru & Indikator Mengetik untuk User
     */
    public function poll(Request $request)
    {
        $userId = auth()->id();
        $lastId = (int) $request->get('last_id', 0);
        $admin = User::where('role', 'admin')->first() ?? User::first();

        // Ambil pesan baru dari Admin
        $newMessages = Chat::where('sender_id', $admin->id)
            ->where('receiver_id', $userId)
            ->where('id', '>', $lastId)
            ->orderBy('id', 'asc')
            ->get();

        if ($newMessages->isNotEmpty()) {
            Chat::whereIn('id', $newMessages->pluck('id'))->update(['is_read' => true]);
        }

        // Cek apakah Admin sedang mengetik
        $isTyping = Cache::get('typing_admin_to_user_' . $userId, false);

        return response()->json([
            'success' => true,
            'messages' => $newMessages->map(function($m) {
                return [
                    'id' => $m->id,
                    'message' => $m->message,
                    'time' => $m->created_at->setTimezone('Asia/Jakarta')->format('H:i'),
                    'is_me' => false
                ];
            }),
            'is_typing' => (bool)$isTyping,
        ]);
    }

    /**
     * Set Status Mengetik dari User
     */
    public function typing(Request $request)
    {
        $userId = auth()->id();
        $isTyping = $request->boolean('is_typing');

        if ($isTyping) {
            Cache::put('typing_user_to_admin_' . $userId, true, now()->addSeconds(2));
        } else {
            Cache::forget('typing_user_to_admin_' . $userId);
        }

        return response()->json(['success' => true]);
    }


    // =========================================================================
    // 2. SISI ADMIN - PUSAT PESAN & OBROLAN USER
    // =========================================================================

    /**
     * Tampilan Halaman Chat Admin
     */
    public function adminIndex(Request $request, $user_id = null)
    {
        $adminId = auth()->id();

        // Ambil semua ID user yang pernah berinteraksi via chat
        $userIdsWithChat = Chat::where('sender_id', $adminId)
            ->orWhere('receiver_id', $adminId)
            ->pluck('sender_id')
            ->merge(Chat::where('receiver_id', $adminId)->pluck('sender_id'))
            ->merge(Chat::where('sender_id', $adminId)->pluck('receiver_id'))
            ->unique()
            ->reject(fn($id) => $id == $adminId);

        // Ambil semua regular users
        $users = User::where('role', 'user')->get();

        // Buat daftar percakapan
        $conversations = [];
        foreach ($users as $u) {
            $lastMsg = Chat::where(function($q) use ($adminId, $u) {
                $q->where('sender_id', $adminId)->where('receiver_id', $u->id);
            })->orWhere(function($q) use ($adminId, $u) {
                $q->where('sender_id', $u->id)->where('receiver_id', $adminId);
            })->latest()->first();

            $unreadCount = Chat::where('sender_id', $u->id)
                ->where('receiver_id', $adminId)
                ->where('is_read', false)
                ->count();

            // Jika user pernah chat atau ada pesan
            if ($lastMsg || in_array($u->id, $userIdsWithChat->toArray())) {
                $conversations[] = [
                    'user' => $u,
                    'last_message' => $lastMsg ? $lastMsg->message : 'Belum ada pesan',
                    'last_time' => $lastMsg ? $lastMsg->created_at : $u->created_at,
                    'unread' => $unreadCount,
                    'has_chat' => $lastMsg !== null,
                ];
            }
        }

        // Urutkan percakapan dari yang paling baru
        usort($conversations, fn($a, $b) => $b['last_time'] <=> $a['last_time']);

        // Jika tidak ada user terpilih, pilih user pertama yang ada percakapannya
        $activeUser = null;
        if ($user_id) {
            $activeUser = User::where('role', 'user')->find($user_id);
        } elseif (!empty($conversations)) {
            $activeUser = $conversations[0]['user'];
        } elseif ($users->isNotEmpty()) {
            $activeUser = $users->first();
        }

        $chats = collect();
        if ($activeUser) {
            // Tandai pesan dari activeUser sebagai dibaca
            Chat::where('sender_id', $activeUser->id)
                ->where('receiver_id', $adminId)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $chats = Chat::where(function($q) use ($adminId, $activeUser) {
                $q->where('sender_id', $adminId)->where('receiver_id', $activeUser->id);
            })->orWhere(function($q) use ($adminId, $activeUser) {
                $q->where('sender_id', $activeUser->id)->where('receiver_id', $adminId);
            })->orderBy('created_at', 'asc')->get();
        }

        $totalUnreadAll = Chat::where('receiver_id', $adminId)->where('is_read', false)->count();

        return view('admin.chat.index', compact('conversations', 'activeUser', 'chats', 'totalUnreadAll'));
    }

    /**
     * Admin Kirim Pesan ke User secara AJAX
     */
    public function adminSendAjax(Request $request, $user_id)
    {
        $request->validate([
            'message' => 'required|string|max:2000'
        ]);

        $adminId = auth()->id();
        $targetUser = User::findOrFail($user_id);

        $chat = Chat::create([
            'sender_id' => $adminId,
            'receiver_id' => $targetUser->id,
            'message' => trim($request->message),
            'is_read' => false
        ]);

        // Reset typing status admin
        Cache::forget('typing_admin_to_user_' . $user_id);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $chat->id,
                'message' => $chat->message,
                'time' => $chat->created_at->setTimezone('Asia/Jakarta')->format('H:i'),
                'is_me' => true
            ]
        ]);
    }

    /**
     * Polling Pesan Baru & Status Mengetik dari User untuk Admin
     */
    public function adminPoll(Request $request, $user_id)
    {
        $adminId = auth()->id();
        $lastId = (int) $request->get('last_id', 0);

        // Ambil pesan baru dari User
        $newMessages = Chat::where('sender_id', $user_id)
            ->where('receiver_id', $adminId)
            ->where('id', '>', $lastId)
            ->orderBy('id', 'asc')
            ->get();

        if ($newMessages->isNotEmpty()) {
            Chat::whereIn('id', $newMessages->pluck('id'))->update(['is_read' => true]);
        }

        // Cek apakah User sedang mengetik
        $isTyping = Cache::get('typing_user_to_admin_' . $user_id, false);

        return response()->json([
            'success' => true,
            'messages' => $newMessages->map(function($m) {
                return [
                    'id' => $m->id,
                    'message' => $m->message,
                    'time' => $m->created_at->setTimezone('Asia/Jakarta')->format('H:i'),
                    'is_me' => false
                ];
            }),
            'is_typing' => (bool)$isTyping,
        ]);
    }

    /**
     * Set Status Mengetik dari Admin ke User
     */
    public function adminTyping(Request $request, $user_id)
    {
        $isTyping = $request->boolean('is_typing');

        if ($isTyping) {
            Cache::put('typing_admin_to_user_' . $user_id, true, now()->addSeconds(2));
        } else {
            Cache::forget('typing_admin_to_user_' . $user_id);
        }

        return response()->json(['success' => true]);
    }
}