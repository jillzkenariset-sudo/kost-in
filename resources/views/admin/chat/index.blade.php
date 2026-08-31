@extends('admin.layout')

@section('title', 'Pusat Pesan & Chat Pengguna')

@section('content')
<div class="admin-chat-app-shell">
    <div class="app-chat-container">
        <div class="backdrop" id="backdrop"></div>

        <!-- Sidebar (Left): Conversations List -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-me">
                    <div class="avatar" style="background: linear-gradient(135deg, var(--primary), #1e3a8a);">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div>
                        <div class="sidebar-title">Pesan Masuk</div>
                        <div class="sidebar-sub">Admin Customer Care</div>
                    </div>
                    <div class="sidebar-tools">
                        @if($totalUnreadAll > 0)
                            <span class="unread-badge" style="height: 24px; min-width: 24px; border-radius: 12px; font-size: 11px;" title="{{ $totalUnreadAll }} Pesan Belum Dibaca">
                                {{ $totalUnreadAll }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="search-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input id="searchInput" type="text" placeholder="Cari percakapan...">
                </div>
            </div>

            <div class="conv-list" id="convList">
                @forelse($conversations as $c)
                    @php
                        $u = $c['user'];
                        $isActive = $activeUser && ($activeUser->id === $u->id);
                        $initials = strtoupper(substr($u->name, 0, 2));
                        $colors = ['#2563eb', '#7c3aed', '#0d9488', '#ea580c', '#db2777', '#0284c7'];
                        $color = $colors[$u->id % count($colors)];
                    @endphp
                    <a href="{{ route('admin.chat.index', $u->id) }}" 
                       class="conv-item {{ $isActive ? 'active' : '' }} {{ $c['unread'] > 0 ? 'unread' : '' }}" 
                       id="convoItem_{{ $u->id }}"
                       data-name="{{ strtolower($u->name) }}" 
                       data-email="{{ strtolower($u->email) }}">
                        <div class="avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center; background: {{ $color }};">
                            @if($u->avatar_url)
                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                {{ $initials }}
                            @endif
                            <span class="status-dot"></span>
                        </div>
                        <div class="conv-meta">
                            <div class="conv-row1">
                                <span class="conv-name">{{ $u->name }}</span>
                                <span class="conv-time">{{ \Carbon\Carbon::parse($c['last_time'])->setTimezone('Asia/Jakarta')->format('H:i') }}</span>
                            </div>
                            <div class="conv-row2">
                                <span class="conv-preview">{{ $c['last_message'] }}</span>
                                @if($c['unread'] > 0)
                                    <span class="unread-badge">{{ $c['unread'] }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="conv-empty">
                        Belum ada percakapan dengan pengguna.
                    </div>
                @endforelse
            </div>
        </aside>

        <!-- Chat Pane (Right) -->
        <main class="chat-pane">
            @if($activeUser)
                @php
                    $initials = strtoupper(substr($activeUser->name, 0, 2));
                    $colors = ['#2563eb', '#7c3aed', '#0d9488', '#ea580c', '#db2777', '#0284c7'];
                    $color = $colors[$activeUser->id % count($colors)];
                @endphp
                <header class="chat-header">
                    <button class="menu-btn" id="menuBtn" type="button" title="Buka Daftar Pesan">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    
                    <div class="chat-contact" id="chatContact">
                        <div class="avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center; background: {{ $color }};">
                            @if($activeUser->avatar_url)
                                <img src="{{ $activeUser->avatar_url }}" alt="{{ $activeUser->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                {{ $initials }}
                            @endif
                        </div>
                        <div class="chat-contact-info">
                            <div class="name">{{ $activeUser->name }}</div>
                            <span class="status online">Penyewa Aktif • {{ $activeUser->email }}</span>
                        </div>
                    </div>

                    <div class="chat-actions">
                        @if($activeUser->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $activeUser->phone) }}" target="_blank" class="icon-btn" title="Chat WhatsApp User">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </a>
                        @endif
                        <a href="{{ route('admin.users.show', $activeUser->id) }}" class="icon-btn" title="Lihat Profil Pengguna">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                        </a>
                    </div>
                </header>

                <!-- Messages Thread -->
                <div class="messages" id="messages">
                    <div class="date-divider">
                        <span>Percakapan dengan {{ $activeUser->name }}</span>
                    </div>

                    @php $lastId = 0; @endphp
                    @foreach($chats as $chat)
                        @php
                            $isMe = ($chat->sender_id == auth()->id());
                            $lastId = max($lastId, $chat->id);
                        @endphp
                        <div class="msg-group {{ $isMe ? 'me' : 'them' }}" data-id="{{ $chat->id }}">
                            <div class="bubble">{{ $chat->message }}</div>
                            <div class="meta-row">
                                <span>{{ $chat->created_at->setTimezone('Asia/Jakarta')->format('H:i') }}</span>
                                @if($isMe)
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="tick-read">
                                        <path d="M2 12l5 5L18 6"/><path d="M9 12l5 5L25 6" transform="translate(-2,0)"/>
                                    </svg>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <!-- 3-Dot Typing Bubble -->
                    <div class="typing-group" id="typingGroup" style="display: none;">
                        <div class="typing-bubble">
                            <span></span><span></span><span></span>
                        </div>
                    </div>
                </div>

                <!-- Scroll to bottom button -->
                <button class="scroll-btn" id="scrollBtn" type="button" title="Gulir ke bawah">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12l7 7 7-7"/></svg>
                    <span class="pending-badge" id="pendingBadge" style="display:none;"></span>
                </button>

                <!-- Quick Admin Preset Responses -->
                <div class="quick-template-bar">
                    <button type="button" class="quick-chip" onclick="quickSend('Halo, terima kasih telah menghubungi kami. Ada yang bisa kami bantu?')">
                        👋 Sapaan Awal
                    </button>
                    <button type="button" class="quick-chip" onclick="quickSend('Kamar kost ini masih tersedia dan siap disewa. Apakah ingin jadwalkan survei?')">
                        🏠 Konfirmasi Tersedia
                    </button>
                    <button type="button" class="quick-chip" onclick="quickSend('Pengajuan booking Anda sedang kami verifikasi. Harap tunggu konfirmasi selanjutnya.')">
                        ⏳ Proses Verifikasi
                    </button>
                </div>

                <!-- Composer Form -->
                <form class="composer" id="composerForm">
                    @csrf
                    <button class="icon-btn" type="button" title="Lampirkan" onclick="alert('Fitur lampiran gambar akan segera hadir.');">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                    </button>
                    <input id="msgInput" type="text" placeholder="Tulis balasan ke {{ Str::words($activeUser->name, 1, '') }}..." autocomplete="off" required>
                    <button class="send-btn" id="sendBtn" type="submit" title="Kirim Pesan">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M2.5 3.5 21 12 2.5 20.5 6 12z"/></svg>
                    </button>
                </form>
            @else
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 32px; text-align: center; color: #64748b;">
                    <div style="font-size: 48px; margin-bottom: 12px;">💬</div>
                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">Pilih Percakapan Pengguna</h3>
                    <p style="font-size: 13.5px; max-width: 380px; margin: 0;">Silakan klik salah satu nama pengguna di daftar sebelah kiri untuk memulai atau membalas percakapan.</p>
                </div>
            @endif
        </main>
    </div>
</div>

<style>
  :root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --primary-light: #dbeafe;
    --primary-softest: #eff6ff;
    --ink: #0f172a;
    --ink-soft: #334155;
    --mid: #64748b;
    --line: #e2e8f0;
    --surface: #f8fafc;
    --white: #ffffff;
    --online: #22c55e;
    --shadow: 0 10px 30px rgba(15,23,42,.10);
  }

  .admin-chat-app-shell {
    width: 100%;
    margin-bottom: 24px;
  }

  .app-chat-container {
    display: flex;
    height: calc(100vh - 140px);
    min-height: 600px;
    max-height: 820px;
    width: 100%;
    background: var(--white);
    box-shadow: 0 4px 20px rgba(15,23,42,.05);
    border-radius: 20px;
    border: 1px solid var(--line);
    overflow: hidden;
    position: relative;
  }

  /* ---------- sidebar ---------- */
  .sidebar {
    width: 340px;
    flex-shrink: 0;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: var(--white);
    border-right: 1px solid var(--line);
    z-index: 30;
    transition: transform .28s cubic-bezier(.4,0,.2,1);
  }
  .sidebar-header {
    flex-shrink: 0;
    padding: 18px 16px 14px;
    border-bottom: 1px solid var(--line);
  }
  .sidebar-me {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 14px;
  }
  .sidebar-title {
    font-weight: 800;
    font-size: 1.05rem;
    letter-spacing: -.01em;
    color: var(--ink);
  }
  .sidebar-sub {
    font-size: .72rem;
    color: var(--mid);
    margin-top: 1px;
  }
  .sidebar-tools {
    margin-left: auto;
    display: flex;
    gap: 6px;
  }
  .icon-btn {
    width: 34px; height: 34px;
    border-radius: 10px;
    background: var(--surface);
    color: var(--ink-soft);
    display: flex; align-items: center; justify-content: center;
    transition: .15s;
    flex-shrink: 0;
    border: none;
    cursor: pointer;
    text-decoration: none;
  }
  .icon-btn:hover { background: var(--primary-light); color: var(--primary-dark); }
  .icon-btn svg { width: 17px; height: 17px; }

  .search-box { position: relative; }
  .search-box svg {
    position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
    width: 16px; height: 16px; color: var(--mid); pointer-events: none;
  }
  .search-box input {
    width: 100%;
    padding: 9px 14px 9px 36px;
    border: 1px solid var(--line);
    background: var(--surface);
    border-radius: 12px;
    font-size: .84rem;
    color: var(--ink);
    outline: none;
    transition: .15s;
    box-sizing: border-box;
  }
  .search-box input:focus {
    border-color: var(--primary);
    background: var(--white);
    box-shadow: 0 0 0 3px var(--primary-light);
  }

  .conv-list {
    flex: 1;
    overflow-y: auto;
    padding: 8px;
  }
  .conv-empty {
    padding: 30px 16px;
    text-align: center;
    color: var(--mid);
    font-size: .85rem;
  }
  .conv-item {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    text-align: left;
    padding: 10px 12px;
    border-radius: 14px;
    transition: .12s;
    margin-bottom: 3px;
    border: none;
    background: transparent;
    text-decoration: none;
    box-sizing: border-box;
  }
  .conv-item:hover { background: var(--surface); }
  .conv-item.active { background: var(--primary-light); }
  .conv-item.active .conv-name { color: var(--primary-dark); }

  .avatar {
    width: 44px; height: 44px;
    border-radius: 50%;
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    color: #fff;
    font-weight: 800;
    font-size: .85rem;
    position: relative;
  }
  .status-dot {
    position: absolute; bottom: -1px; right: -1px;
    width: 11px; height: 11px;
    border-radius: 50%;
    background: var(--online);
    border: 2px solid var(--white);
  }

  .conv-meta { flex: 1; min-width: 0; }
  .conv-row1 { display: flex; align-items: baseline; justify-content: space-between; gap: 8px; }
  .conv-name { font-weight: 700; font-size: .88rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: var(--ink); }
  .conv-time { font-size: .68rem; color: var(--mid); flex-shrink: 0; }
  .conv-row2 { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-top: 2px; }
  .conv-preview { font-size: .78rem; color: var(--mid); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .conv-item.unread .conv-preview { color: var(--ink); font-weight: 700; }
  .conv-item.unread .conv-time { color: var(--primary); font-weight: 800; }
  .unread-badge {
    background: var(--primary);
    color: #fff;
    font-size: .68rem;
    font-weight: 800;
    min-width: 19px; height: 19px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    padding: 0 5px;
    flex-shrink: 0;
  }

  /* ---------- chat pane ---------- */
  .chat-pane {
    flex: 1;
    min-width: 0;
    height: 100%;
    display: flex;
    flex-direction: column;
    background: var(--surface);
    position: relative;
  }
  .chat-header {
    flex-shrink: 0;
    height: 64px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 20px;
    background: var(--white);
    border-bottom: 1px solid var(--line);
  }
  .menu-btn { display: none; width: 36px; height: 36px; border-radius: 10px; align-items: center; justify-content: center; color: var(--ink-soft); flex-shrink: 0; border: none; background: transparent; cursor: pointer; }
  .menu-btn:hover { background: var(--surface); }
  .menu-btn svg { width: 19px; height: 19px; }
  .chat-contact { display: flex; align-items: center; gap: 11px; min-width: 0; }
  .chat-contact-info { min-width: 0; }
  .chat-contact-info .name { font-weight: 800; font-size: .94rem; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .chat-contact-info .status { font-size: .74rem; color: var(--mid); display: flex; align-items: center; gap: 5px; margin-top: 1px; }
  .status.online::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: var(--online); flex-shrink: 0; }
  .chat-actions { margin-left: auto; display: flex; gap: 6px; flex-shrink: 0; }

  .messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px 24px 14px;
    display: flex;
    flex-direction: column;
    scroll-behavior: smooth;
    gap: 8px;
  }
  .messages::-webkit-scrollbar { width: 6px; }
  .messages::-webkit-scrollbar-thumb { background: var(--primary-light); border-radius: 8px; }
  .messages::-webkit-scrollbar-thumb:hover { background: #bfdbfe; }

  .date-divider { display: flex; align-items: center; justify-content: center; margin: 4px 0 12px; }
  .date-divider span {
    background: var(--primary-softest);
    color: var(--primary-dark);
    font-size: .7rem;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 20px;
  }

  .msg-group { display: flex; flex-direction: column; max-width: 65%; margin-bottom: 6px; }
  .msg-group.me { align-self: flex-end; align-items: flex-end; }
  .msg-group.them { align-self: flex-start; align-items: flex-start; }

  .bubble {
    padding: 10px 14px;
    font-size: .88rem;
    line-height: 1.5;
    border-radius: 16px;
    word-wrap: break-word;
    white-space: pre-wrap;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
  }
  .msg-group.me .bubble { background: var(--primary); color: #fff; border-bottom-right-radius: 4px; }
  .msg-group.them .bubble { background: var(--white); color: var(--ink); border: 1px solid var(--line); border-bottom-left-radius: 4px; }

  .meta-row { display: flex; align-items: center; gap: 4px; font-size: .68rem; color: var(--mid); margin-top: 4px; padding: 0 2px; }
  .meta-row svg { width: 14px; height: 14px; }
  .tick-read { color: #ffffff; }

  /* 3-Dot Bounce Animation Typing Indicator */
  .typing-group { align-self: flex-start; margin-bottom: 8px; }
  .typing-bubble {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 16px; border-bottom-left-radius: 4px;
    padding: 12px 16px;
    display: flex; gap: 4px;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
  }
  .typing-bubble span {
    width: 6px; height: 6px; border-radius: 50%;
    background: var(--primary);
    opacity: .35;
    animation: bounceDot 1.2s infinite ease-in-out;
  }
  .typing-bubble span:nth-child(2) { animation-delay: .15s; }
  .typing-bubble span:nth-child(3) { animation-delay: .3s; }
  @keyframes bounceDot { 0%,60%,100%{opacity:.35;transform:translateY(0);} 30%{opacity:1;transform:translateY(-4px);} }

  .scroll-btn {
    position: absolute;
    right: 20px; bottom: 95px;
    width: 38px; height: 38px;
    border-radius: 50%;
    background: var(--white);
    border: 1px solid var(--line);
    box-shadow: var(--shadow);
    display: flex; align-items: center; justify-content: center;
    color: var(--primary);
    opacity: 0; pointer-events: none;
    transform: translateY(8px) scale(.9);
    transition: .18s;
    z-index: 5;
    cursor: pointer;
  }
  .scroll-btn.show { opacity: 1; pointer-events: auto; transform: translateY(0) scale(1); }
  .scroll-btn svg { width: 18px; height: 18px; }
  .scroll-btn .pending-badge {
    position: absolute; top: -5px; right: -5px;
    background: var(--primary); color: #fff;
    font-size: .62rem; font-weight: 700;
    min-width: 17px; height: 17px; border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    padding: 0 4px;
  }

  /* Quick Template Bar */
  .quick-template-bar {
    padding: 6px 18px;
    background: var(--surface);
    display: flex;
    gap: 8px;
    overflow-x: auto;
    white-space: nowrap;
    border-top: 1px solid var(--line);
  }
  .quick-template-bar::-webkit-scrollbar { display: none; }
  .quick-chip {
    padding: 5px 12px;
    background: var(--white);
    border: 1px solid #cbd5e1;
    border-radius: 20px;
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .quick-chip:hover {
    background: var(--primary-light);
    border-color: #93c5fd;
    color: var(--primary-dark);
  }

  .composer {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    background: var(--white);
    border-top: 1px solid var(--line);
  }
  .composer input {
    flex: 1;
    border: 1px solid var(--line);
    background: var(--surface);
    border-radius: 22px;
    padding: 11px 18px;
    font-size: .88rem;
    color: var(--ink);
    outline: none;
    transition: .15s;
    min-width: 0;
  }
  .composer input:focus {
    border-color: var(--primary);
    background: var(--white);
    box-shadow: 0 0 0 3px var(--primary-light);
  }
  .send-btn {
    width: 42px; height: 42px;
    border-radius: 50%;
    background: var(--primary);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: .15s;
    border: none;
    cursor: pointer;
  }
  .send-btn svg { width: 17px; height: 17px; margin-left: -1px; }
  .send-btn:hover { background: var(--primary-dark); transform: scale(1.05); }

  .backdrop {
    display: none;
    position: fixed; inset: 0;
    background: rgba(15,23,42,.42);
    z-index: 25;
    opacity: 0; pointer-events: none;
    transition: opacity .2s;
  }
  .backdrop.show { opacity: 1; pointer-events: auto; }

  @media (max-width: 820px) {
    .app-chat-container { height: calc(100vh - 120px); border-radius: 14px; }
    .menu-btn { display: flex; }
    .sidebar { position: absolute; left: 0; top: 0; bottom: 0; width: 85%; max-width: 320px; transform: translateX(-100%); }
    .sidebar.open { transform: translateX(0); box-shadow: 20px 0 44px rgba(15,23,42,.18); }
    .backdrop { display: block; }
    .msg-group { max-width: 85%; }
    .messages { padding: 14px 14px 8px; }
    .composer { padding: 10px 14px; }
    .chat-header { padding: 0 14px; }
  }
</style>

@if($activeUser)
<script>
document.addEventListener('DOMContentLoaded', function() {
    let lastMsgId = {{ $lastId }};
    let isSending = false;
    let pendingNewCount = 0;
    let typingTimeout = null;
    const activeUserId = {{ $activeUser->id }};

    const messagesEl = document.getElementById('messages');
    const composerForm = document.getElementById('composerForm');
    const msgInput = document.getElementById('msgInput');
    const typingIndicator = document.getElementById('typingGroup');
    const scrollBtn = document.getElementById('scrollBtn');
    const pendingBadge = document.getElementById('pendingBadge');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('backdrop');
    const menuBtn = document.getElementById('menuBtn');
    const searchInput = document.getElementById('searchInput');

    function esc(s) {
        const d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    function isNearBottom() {
        return messagesEl.scrollHeight - messagesEl.scrollTop - messagesEl.clientHeight < 80;
    }

    function scrollToBottom(smooth = false) {
        messagesEl.scrollTo({ top: messagesEl.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
    }

    function updateScrollBtn() {
        const show = !isNearBottom();
        scrollBtn.classList.toggle('show', show);
        if (!show) {
            pendingNewCount = 0;
            pendingBadge.style.display = 'none';
        }
    }

    // Append Message to Thread
    function appendMessage(text, time, isMe, id = null) {
        const group = document.createElement('div');
        group.className = 'msg-group ' + (isMe ? 'me' : 'them');
        if (id) group.setAttribute('data-id', id);

        const checkSvg = isMe ? `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" class="tick-read"><path d="M2 12l5 5L18 6"/><path d="M9 12l5 5L25 6" transform="translate(-2,0)"/></svg>` : '';

        group.innerHTML = `
            <div class="bubble">${esc(text)}</div>
            <div class="meta-row">
                <span>${time}</span>
                ${checkSvg}
            </div>
        `;

        if (typingIndicator) {
            messagesEl.insertBefore(group, typingIndicator);
        } else {
            messagesEl.appendChild(group);
        }

        // Update active sidebar item snippet
        const convoItem = document.getElementById('convoItem_' + activeUserId);
        if (convoItem) {
            const preview = convoItem.querySelector('.conv-preview');
            const timeEl = convoItem.querySelector('.conv-time');
            if (preview) preview.textContent = (isMe ? 'Kamu: ' : '') + (text.length > 30 ? text.substring(0, 30) + '...' : text);
            if (timeEl) timeEl.textContent = time;
        }
    }

    // Send Message AJAX (Instant, Zero Lag)
    function sendMessage(text) {
        text = text.trim();
        if (!text || isSending) return;

        isSending = true;
        const now = new Date();
        const timeStr = String(now.getHours()).padStart(2, '0') + ':' + String(now.getMinutes()).padStart(2, '0');

        // Reset typing indicator immediately
        if (typingTimeout) clearTimeout(typingTimeout);
        fetch("{{ route('admin.chat.typing', $activeUser->id) }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ is_typing: false })
        }).catch(() => {});

        // Optimistic UI append immediately
        appendMessage(text, timeStr, true);
        scrollToBottom(true);
        msgInput.value = '';

        fetch("{{ route('admin.chat.send.ajax', $activeUser->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ message: text })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.message) {
                lastMsgId = Math.max(lastMsgId, data.message.id);
            }
        })
        .catch(err => console.error('Admin send error:', err))
        .finally(() => {
            isSending = false;
        });
    }

    // Preset responses
    window.quickSend = function(txt) {
        msgInput.value = txt;
        sendMessage(txt);
    };

    if (composerForm) {
        composerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            sendMessage(msgInput.value);
        });
    }

    // Realtime Typing Notification to Backend (Instant ping)
    let lastTypingPing = 0;
    if (msgInput) {
        msgInput.addEventListener('input', function() {
            const now = Date.now();
            if (now - lastTypingPing > 800) {
                lastTypingPing = now;
                fetch("{{ route('admin.chat.typing', $activeUser->id) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ is_typing: true })
                }).catch(() => {});
            }

            if (typingTimeout) clearTimeout(typingTimeout);
            typingTimeout = setTimeout(() => {
                fetch("{{ route('admin.chat.typing', $activeUser->id) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ is_typing: false })
                }).catch(() => {});
            }, 1500);
        });
    }

    // High-Frequency Polling (Every 700ms for realtime responsiveness)
    let isPolling = false;
    function pollMessages() {
        if (isPolling) {
            setTimeout(pollMessages, 700);
            return;
        }

        isPolling = true;
        fetch(`{{ route('admin.chat.poll', $activeUser->id) }}?last_id=${lastMsgId}`, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Show/hide 3-dot bounce typing animation instantly
                if (data.is_typing) {
                    if (typingIndicator.style.display !== 'flex') {
                        typingIndicator.style.display = 'flex';
                        if (isNearBottom()) scrollToBottom(true);
                    }
                } else {
                    typingIndicator.style.display = 'none';
                }

                if (data.messages && data.messages.length > 0) {
                    typingIndicator.style.display = 'none';
                    const wasNear = isNearBottom();

                    data.messages.forEach(m => {
                        lastMsgId = Math.max(lastMsgId, m.id);
                        appendMessage(m.message, m.time, m.is_me, m.id);
                    });

                    if (wasNear) {
                        scrollToBottom(true);
                    } else {
                        pendingNewCount += data.messages.length;
                        pendingBadge.textContent = pendingNewCount;
                        pendingBadge.style.display = 'flex';
                        scrollBtn.classList.add('show');
                    }
                }
            }
        })
        .catch(() => {})
        .finally(() => {
            isPolling = false;
            setTimeout(pollMessages, 700);
        });
    }

    // Scroll button listener
    if (messagesEl && scrollBtn) {
        messagesEl.addEventListener('scroll', updateScrollBtn);
        scrollBtn.addEventListener('click', () => {
            scrollToBottom(true);
            pendingNewCount = 0;
            pendingBadge.style.display = 'none';
        });
    }

    // Initial Scroll
    scrollToBottom(false);

    // Start background poll
    setTimeout(pollMessages, 1500);
});
</script>
@endif

<script>
    // Search input filter in conversation sidebar
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const convItems = document.querySelectorAll('.conv-item');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const val = this.value.toLowerCase().trim();
                convItems.forEach(item => {
                    const name = item.getAttribute('data-name') || '';
                    const email = item.getAttribute('data-email') || '';
                    if (name.includes(val) || email.includes(val)) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        // Mobile drawer toggling
        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('backdrop');

        if (menuBtn && sidebar && backdrop) {
            menuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            });
            backdrop.addEventListener('click', () => {
                sidebar.classList.remove('open');
                backdrop.classList.remove('show');
            });
        }
    });
</script>
@endsection
