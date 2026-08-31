@extends('layouts.app')

@section('title', 'Riwayat Booking & Status Sewa - KostiN')

@section('content')
<div class="page" style="padding-top: 32px; padding-bottom: 60px;">
    @if(session('success'))
        <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div style="background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
        <div>
            <h1 style="font-size: 24px; font-weight: 800; color: var(--secondary); margin-bottom: 4px; letter-spacing: -0.02em;">
                Riwayat & Status Booking Saya
            </h1>
            <p style="color: var(--text-muted); font-size: 13.5px; margin: 0;">
                Pantau verifikasi pengelola, selesaikan pembayaran setelah di-ACC, dan nikmati hunian kost Anda.
            </p>
        </div>
        <a href="{{ route('explore') }}" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 6px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
            <span>Cari Kost Baru</span>
        </a>
    </div>

    <!-- Filter Tabs -->
    <div class="bookings-filter-tabs" style="display: flex; gap: 8px; overflow-x: auto; padding-bottom: 6px; margin-bottom: 24px;">
        <a href="{{ route('user.bookings') }}" class="booking-tab-link {{ $status == 'all' ? 'active' : '' }}">
            Semua ({{ $stats['total'] }})
        </a>
        <a href="{{ route('user.bookings', ['status' => 'pending']) }}" class="booking-tab-link {{ $status == 'pending' ? 'active' : '' }}">
            Menunggu ACC ({{ $stats['pending'] }})
        </a>
        <a href="{{ route('user.bookings', ['status' => 'confirmed']) }}" class="booking-tab-link {{ $status == 'confirmed' ? 'active' : '' }}">
            Siap Dibayar ({{ $stats['confirmed'] }})
        </a>
        <a href="{{ route('user.bookings', ['status' => 'completed']) }}" class="booking-tab-link {{ $status == 'completed' ? 'active' : '' }}">
            Aktif / Selesai ({{ $stats['completed'] }})
        </a>
        <a href="{{ route('user.bookings', ['status' => 'cancelled']) }}" class="booking-tab-link {{ in_array($status, ['cancelled', 'rejected']) ? 'active' : '' }}">
            Dibatalkan ({{ $stats['cancelled'] }})
        </a>
    </div>

    @if($bookings->isEmpty())
        <div style="background: #ffffff; border: 1px dashed var(--border-light); border-radius: var(--radius-xl); padding: 50px 20px; text-align: center;">
            <div style="color: #94a3b8; margin-bottom: 14px;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <h3 style="font-size: 17px; font-weight: 700; color: var(--secondary); margin-bottom: 6px;">Tidak Ada Pesanan pada Kategori Ini</h3>
            <p style="font-size: 13.5px; color: var(--text-muted); max-width: 400px; margin: 0 auto 20px;">
                Mulai ajukan sewa hunian impianmu dari daftar rekomendasi kost terbaik kami sekarang!
            </p>
            <a href="{{ route('explore') }}" class="btn btn-primary btn-sm">Jelajah Kost Sekarang</a>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 18px;">
            @foreach($bookings as $booking)
                @php
                    $isPaid = ($booking->payment && $booking->payment->status === 'success') || $booking->status === 'completed';
                    
                    $stBadge = match($booking->status) {
                        'completed' => ['bg' => '#e0e7ff', 'color' => '#4338ca', 'label' => 'Aktif & Siap Ditempati (Lunas)'],
                        'confirmed' => ['bg' => '#dcfce7', 'color' => '#15803d', 'label' => 'Disetujui Pengelola • Siap Dibayar'],
                        'rejected' => ['bg' => '#fee2e2', 'color' => '#b91c1c', 'label' => 'Booking Ditolak Pengelola'],
                        'cancelled' => ['bg' => '#fee2e2', 'color' => '#b91c1c', 'label' => 'Dibatalkan (Expired / Batal)'],
                        default => ['bg' => '#fef3c7', 'color' => '#b45309', 'label' => 'Menunggu Konfirmasi Admin (ACC)'],
                    };
                @endphp
                <div class="booking-item-card" style="border: 1px solid var(--border-light); border-radius: 16px; padding: 20px; background: #ffffff; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);">
                    <img src="{{ $booking->kost->photo_url }}" alt="{{ $booking->kost->name }}" class="booking-thumb" style="width: 140px; height: 130px; border-radius: 12px; object-fit: cover;">
                    
                    <div class="booking-details-col" style="flex: 1;">
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px; flex-wrap: wrap;">
                            <span style="background: {{ $stBadge['bg'] }}; color: {{ $stBadge['color'] }}; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: var(--radius-full); text-transform: uppercase; letter-spacing: 0.2px;">
                                {{ $stBadge['label'] }}
                            </span>
                            <span style="font-size: 12px; color: var(--text-subtle); font-family: monospace;">#BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
                            <span style="font-size: 11px; color: var(--text-muted);">• Diajukan {{ $booking->created_at->diffForHumans() }}</span>
                        </div>

                        <h3 style="font-size: 17px; font-weight: 800; color: var(--secondary); margin: 0 0 6px;">{{ $booking->kost->name }}</h3>
                        
                        <div class="booking-meta-row" style="font-size: 12.5px; color: var(--text-muted); display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 8px;">
                            <span>📍 {{ $booking->kost->address }}</span>
                            <span>Tipe: <strong>{{ $booking->kost->type ?? 'Campur' }}</strong></span>
                            <span>Mulai: <strong>{{ date('d M Y', strtotime($booking->start_date)) }}</strong></span>
                            <span>Durasi: <strong>{{ $booking->duration_months }} Bulan</strong></span>
                        </div>

                        <!-- Status Explanation Alert Box -->
                        @if($booking->status == 'pending')
                            <div style="background: #fffbeb; border: 1px solid #fef3c7; border-radius: 10px; padding: 8px 12px; font-size: 12px; color: #92400e; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                <span>Pengajuan sewa Anda sedang ditinjau admin. Instruksi pembayaran akan muncul setelah disetujui (ACC).</span>
                            </div>
                        @elseif($booking->status == 'confirmed' && !$isPaid)
                            <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 10px; padding: 8px 12px; font-size: 12px; color: #065f46; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span><strong>Pemesanan Telah Di-ACC Admin!</strong> Silakan selesaikan pembayaran sebelum batas waktu berakhir.</span>
                            </div>
                        @elseif($booking->status == 'completed')
                            <div style="background: #e0e7ff; border: 1px solid #c7d2fe; border-radius: 10px; padding: 8px 12px; font-size: 12px; color: #3730a3; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                                <span><strong>Kamar Aktif & Siap Ditempati!</strong> Pembayaran lunas. Bawa E-Receipt saat serah terima kunci.</span>
                            </div>
                        @elseif($booking->status == 'rejected')
                            <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 10px; padding: 8px 12px; font-size: 12px; color: #9f1239; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                <span>Pengajuan sewa ditolak oleh pengelola.</span>
                            </div>
                        @elseif($booking->status == 'cancelled')
                            <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 10px; padding: 8px 12px; font-size: 12px; color: #9f1239; margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
                                <span>Pesanan dibatalkan (Batas waktu pembayaran habis / Dibatalkan). Silakan lakukan pemesanan ulang.</span>
                            </div>
                        @endif

                        <div style="font-size: 15px; font-weight: 800; color: var(--primary);">
                            Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            @if($isPaid)
                                <span style="font-size: 12px; font-weight: 700; color: #15803d; margin-left: 6px;">(Lunas via {{ $booking->payment->payment_method ?? 'Transfer' }})</span>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div style="display: flex; flex-direction: column; gap: 8px; justify-content: center; min-width: 175px;">
                        @if($booking->status == 'completed')
                            <a href="{{ route('payment.success', $booking->id) }}" class="btn btn-outline btn-sm" style="text-align: center; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                                <span>E-Receipt</span>
                            </a>
                            @php
                                $alreadyReviewed = \App\Models\Review::where('user_id', auth()->id())
                                    ->where('kost_id', $booking->kost_id)
                                    ->exists();
                            @endphp
                            @if($alreadyReviewed)
                                <a href="{{ route('kost.detail', $booking->kost->id) }}#reviews-section" class="btn btn-sm" style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; font-weight: 700; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    <span>Sudah Diulas</span>
                                </a>
                            @else
                                <a href="{{ route('kost.detail', $booking->kost->id) }}#reviews-section" class="btn btn-sm" style="background: #fef3c7; color: #92400e; border: 1px solid #fde68a; font-weight: 700; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 6px;">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                                    <span>Beri Ulasan</span>
                                </a>
                            @endif
                        @elseif($booking->status == 'confirmed' && !$isPaid)
                            <!-- Tombol Bayar Sekarang Menuju Halaman Pembayaran Resmi / Modal -->
                            <a href="{{ route('payment.show', $booking->id) }}" class="btn btn-primary btn-sm" style="text-align: center; font-weight: 800; padding: 10px; font-size: 14px; box-shadow: 0 4px 12px rgba(22, 117, 209, 0.25); text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span>Bayar Sekarang</span>
                            </a>
                        @elseif($booking->status == 'pending')
                            <button type="button" disabled class="btn btn-sm" style="background: #f1f5f9; color: #94a3b8; border: 1px solid #e2e8f0; cursor: not-allowed; font-size: 12px; font-weight: 700; text-align: center; padding: 8px;">
                                Menunggu ACC Admin
                            </button>
                            <form action="{{ route('booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan booking ini?');" style="margin: 0;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-block" style="background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; font-size: 11.5px; cursor: pointer; padding: 5px;">
                                    ✕ Batalkan Pengajuan
                                </button>
                            </form>
                        @elseif($booking->status == 'rejected' || $booking->status == 'cancelled')
                            <a href="{{ route('explore') }}" class="btn btn-primary btn-sm" style="text-align: center; font-size: 12px;">
                                + Pesan Kost Ulang
                            </a>
                        @endif

                        <a href="{{ route('kost.detail', $booking->kost->id) }}" class="btn btn-outline btn-sm" style="text-align: center; color: var(--text-muted); font-size: 12px;">
                            Detail Kost
                        </a>
                        <a href="{{ route('chat') }}" style="text-align: center; font-size: 12px; color: var(--primary); text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 4px;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                            <span>Chat Pengelola</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Auto-Refresh / Real-Time Status Polling Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentStatuses = {
        @foreach($bookings as $b)
            {{ $b->id }}: '{{ $b->status }}',
        @endforeach
    };

    let isPolling = true;

    function pollBookingStatus() {
        if (!isPolling) return;

        fetch("{{ route('user.bookings.poll') }}", {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success && data.bookings) {
                let statusChanged = false;
                data.bookings.forEach(b => {
                    if (currentStatuses[b.id] !== undefined && currentStatuses[b.id] !== b.status) {
                        statusChanged = true;
                    }
                });

                // Jika status pesanan berubah (misal admin baru saja ACC), auto reload seketika
                if (statusChanged) {
                    isPolling = false;
                    window.location.reload();
                }
            }
        })
        .catch(err => {
            console.log('Status polling paused:', err);
        });
    }

    // Polling setiap 3 detik agar user tidak perlu repot refresh manual
    setInterval(pollBookingStatus, 3000);
});
</script>
@endsection
