@extends('layouts.app')

@section('title', 'Selesaikan Pembayaran - ' . $booking->kost->name)

@section('content')
<div class="page" style="padding-top: 24px; padding-bottom: 60px;">
    <!-- Breadcrumb & Title -->
    <div style="max-width: 1080px; margin: 0 auto 16px;">
        <a href="{{ route('user.bookings') }}" style="font-size: 13px; color: var(--primary); font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 4px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            <span>Kembali ke Riwayat Booking</span>
        </a>
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <h1 style="font-size: 24px; font-weight: 800; color: var(--secondary); margin: 0; letter-spacing: -0.02em;">
                Pembayaran Sewa Kost (Telah di-ACC)
            </h1>
            <span style="background: #dcfce7; color: #15803d; font-size: 12px; font-weight: 800; padding: 6px 14px; border-radius: 9999px; border: 1px solid #bbf7d0; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                <span>Disetujui Pengelola • Siap Dibayar</span>
            </span>
        </div>
    </div>

    <!-- Countdown Timer Banner -->
    <div style="max-width: 1080px; margin: 0 auto 20px;">
        <div class="pay-timer-banner" id="payTimerBanner">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="timer-pulse-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                </div>
                <div>
                    <div style="font-size: 12px; font-weight: 800; color: #92400e; text-transform: uppercase; letter-spacing: 0.5px;">Batas Waktu Pembayaran</div>
                    <div style="font-size: 12.5px; color: #78350f;">Selesaikan transfer sebelum batas waktu berakhir. Jika waktu habis, pemesanan otomatis dibatalkan.</div>
                </div>
            </div>

            <div class="timer-countdown-display">
                <div class="timer-time-box">
                    <span id="timerMinutesVal" class="timer-num">00</span>
                    <span class="timer-unit">Menit</span>
                </div>
                <span class="timer-colon">:</span>
                <div class="timer-time-box">
                    <span id="timerSecondsVal" class="timer-num">20</span>
                    <span class="timer-unit">Detik</span>
                </div>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div style="max-width: 1080px; margin: 0 auto 20px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 12px; padding: 12px 18px; font-size: 13.5px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form action="{{ route('payment.process', $booking->id) }}" method="POST" id="paymentForm" enctype="multipart/form-data" onsubmit="return validatePaymentForm()">
        @csrf
        @php
            $lockedMethod = $booking->payment->payment_method ?? 'BCA Virtual Account';
        @endphp
        <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="{{ $lockedMethod }}">

        <div style="max-width: 1080px; margin: 0 auto; display: grid; grid-template-columns: 1.15fr 1fr; gap: 24px;">
            <!-- Left Column: Instruksi Metode Pembayaran Terkunci (Sesuai Pilihan Saat Booking) -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div class="pay-card-container">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 12px;">
                        <div>
                            <h2 style="font-size: 16px; font-weight: 800; color: var(--secondary); margin: 0 0 2px;">
                                Metode Pembayaran Dipilih
                            </h2>
                            <p style="font-size: 12px; color: var(--text-muted); margin: 0;">
                                Sesuai dengan metode yang Anda pilih sebelum mengajukan sewa.
                            </p>
                        </div>
                        <span style="background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 6px; border: 1px solid #cbd5e1; display: inline-flex; align-items: center; gap: 4px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            Terkunci
                        </span>
                    </div>

                    <!-- Single Active Payment Detail Box -->
                    <div id="paymentDetailBox" class="pay-detail-preview">
                        <!-- Rendered by JS or Blade -->
                    </div>

                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px 14px; margin-top: 16px; font-size: 12px; color: #475569; line-height: 1.5;">
                        <div style="font-weight: 700; color: #0f172a; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                            Panduan Pembayaran
                        </div>
                        <div>1. Transfer sejumlah total tagihan tepat hingga digit terakhir.</div>
                        <div>2. Simpan struk/resi atau tangkapan layar bukti transfer Anda.</div>
                        <div>3. Lampirkan file bukti transfer pada form di sebelah kanan sebelum menekan konfirmasi.</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Rincian Tagihan, Upload Bukti Wajib, & Tombol Bayar -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <div class="pay-card-container">
                    <!-- Kost Mini Info -->
                    <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 16px; padding-bottom: 16px; border-bottom: 1px solid var(--border-light);">
                        <img src="{{ $booking->kost->photo_url }}" alt="{{ $booking->kost->name }}" style="width: 80px; height: 70px; border-radius: 10px; object-fit: cover;">
                        <div>
                            <span style="font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase;">Kost Yang Disewa</span>
                            <h3 style="font-size: 15px; font-weight: 800; color: var(--secondary); margin: 2px 0 2px;">{{ $booking->kost->name }}</h3>
                            <div style="font-size: 12px; color: var(--text-muted);">📍 {{ $booking->kost->address }}</div>
                        </div>
                    </div>

                    <h3 style="font-size: 16px; font-weight: 800; color: var(--secondary); margin: 0 0 14px;">
                        Rincian Tagihan Pembayaran
                    </h3>

                    <div style="font-size: 13px; line-height: 1.8; margin-bottom: 18px;">
                        <div style="display: flex; justify-content: space-between; color: var(--text-muted);">
                            <span>ID Booking:</span>
                            <strong style="color: var(--secondary); font-family: monospace;">#BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--text-muted);">
                            <span>Tanggal Check-in:</span>
                            <strong style="color: var(--secondary);">{{ date('d M Y', strtotime($booking->start_date)) }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--text-muted);">
                            <span>Durasi Sewa:</span>
                            <strong style="color: var(--secondary);">{{ $booking->duration_months }} Bulan</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--text-muted); margin-top: 6px;">
                            <span>Sewa Kamar ({{ $booking->duration_months }} Bulan):</span>
                            <span style="font-weight: 600; color: var(--secondary);">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--text-muted);">
                            <span>Biaya Layanan KostiN:</span>
                            <span style="color: #16a34a; font-weight: 700;">GRATIS (Rp 0)</span>
                        </div>
                    </div>

                    <div style="border-top: 2px dashed var(--border-light); padding-top: 14px; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: baseline;">
                        <span style="font-size: 14px; font-weight: 700; color: var(--secondary);">Total Tagihan:</span>
                        <span style="font-size: 22px; font-weight: 900; color: var(--primary);">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Upload Bukti Pembayaran Section (WAJIB) -->
                    <div style="background: #f8fafc; border: 1.5px dashed #93c5fd; border-radius: 14px; padding: 14px; margin-bottom: 18px;" id="proofUploadContainer">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <label style="font-size: 12.5px; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 6px;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg>
                                <span>Unggah Bukti Transfer <span style="color: #ef4444;">* (Wajib)</span></span>
                            </label>
                            <span style="font-size: 11px; color: #64748b;">Maks 5MB</span>
                        </div>

                        <input type="file" name="proof_image" id="proofImageInput" accept="image/jpeg,image/png,image/jpg,image/webp,application/pdf" style="display: none;" required onchange="handleProofFileSelected(this)">

                        <div id="proofUploadPlaceholder" onclick="document.getElementById('proofImageInput').click()" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 16px; text-align: center; cursor: pointer; transition: all 0.2s ease;">
                            <div style="margin-bottom: 6px; color: #2563eb;">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                            </div>
                            <div style="font-size: 13px; font-weight: 700; color: #2563eb;">Klik untuk Unggah Foto / Berkas Resi Pembayaran</div>
                            <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">Format JPG, PNG, WEBP, atau PDF (Wajib Dilampirkan)</div>
                        </div>

                        <!-- Preview Card after file selected -->
                        <div id="proofFilePreviewCard" style="display: none; background: #ffffff; border: 1px solid #bbf7d0; border-radius: 10px; padding: 10px 12px; align-items: center; justify-content: space-between; gap: 10px;">
                            <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                                <img id="proofPreviewImg" src="" alt="Bukti" style="width: 44px; height: 44px; border-radius: 6px; object-fit: cover; border: 1px solid #e2e8f0; display: none;">
                                <div id="proofPdfIcon" style="width: 44px; height: 44px; border-radius: 6px; background: #fee2e2; color: #b91c1c; display: none; align-items: center; justify-content: center; font-weight: 800; font-size: 11px;">PDF</div>
                                <div style="min-width: 0;">
                                    <div id="proofFileName" style="font-size: 12.5px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">-</div>
                                    <span style="font-size: 11px; color: #16a34a; font-weight: 700; display: inline-flex; align-items: center; gap: 4px;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        Berkas bukti terlampir
                                    </span>
                                </div>
                            </div>
                            <button type="button" onclick="removeProofFile()" style="background: #fee2e2; color: #b91c1c; border: none; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; font-weight: 800; font-size: 12px; flex-shrink: 0;" title="Hapus Berkas">✕</button>
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitPayment" class="btn btn-primary btn-block" style="height: 52px; font-size: 15px; font-weight: 800; letter-spacing: 0.2px; border-radius: 12px; box-shadow: 0 4px 16px rgba(22, 117, 209, 0.3); display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span>Konfirmasi Saya Sudah Bayar</span>
                    </button>

                    <div style="text-align: center; margin-top: 12px;">
                        <span style="font-size: 11.5px; color: var(--text-subtle); display: inline-flex; align-items: center; gap: 4px;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            Pembayaran diverifikasi aman & bergaransi KostiN Protection.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    .pay-card-container {
        background: #ffffff;
        border: 1px solid var(--border-light);
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }

    .pay-timer-banner {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border: 1.5px solid #fde68a;
        border-radius: 16px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.1);
    }

    .timer-pulse-icon {
        width: 38px;
        height: 38px;
        background: #fef08a;
        color: #854d0e;
        border-radius: 50%;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .timer-countdown-display {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .timer-time-box {
        background: #78350f;
        color: #ffffff;
        border-radius: 8px;
        padding: 6px 10px;
        min-width: 52px;
        text-align: center;
    }

    .timer-num {
        display: block;
        font-size: 18px;
        font-weight: 900;
        line-height: 1;
        font-family: monospace;
    }

    .timer-unit {
        display: block;
        font-size: 9px;
        text-transform: uppercase;
        font-weight: 700;
        opacity: 0.8;
        margin-top: 2px;
    }

    .timer-colon {
        font-size: 18px;
        font-weight: 900;
        color: #78350f;
    }

    .pay-detail-preview {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        font-size: 13px;
    }
</style>

<!-- Fullscreen Lightbox / Zoom Modal for QRIS -->
<div id="qrisZoomModal" class="qris-zoom-overlay" style="display: none;" onclick="closeQrisZoom()">
    <div class="qris-zoom-dialog" onclick="event.stopPropagation()">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
            <div>
                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">QRIS Pembayaran KostiN</h4>
                <div style="font-size: 12px; color: #64748b;">Merchant: ezyra • NMID: ID1026576744548</div>
            </div>
            <button type="button" onclick="closeQrisZoom()" style="background: #f1f5f9; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-weight: 800; font-size: 14px;">✕</button>
        </div>

        <div style="text-align: center; background: #f8fafc; padding: 16px; border-radius: 14px; border: 1px solid #e2e8f0;">
            <img src="{{ asset('qris.jpeg') }}" alt="QRIS Large" style="width: 100%; max-width: 380px; height: auto; border-radius: 10px; display: block; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
        </div>

        <div style="display: flex; gap: 10px; justify-content: center; margin-top: 16px; flex-wrap: wrap;">
            <a href="{{ asset('qris.jpeg') }}" download="QRIS-Pembayaran-KostiN.jpeg" class="btn btn-primary btn-sm" style="font-size: 13px; font-weight: 800; padding: 8px 18px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Unduh Gambar QRIS</span>
            </a>
            <button type="button" onclick="closeQrisZoom()" class="btn btn-outline btn-sm" style="font-size: 13px; padding: 8px 16px; border-radius: 8px;">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
    .qris-zoom-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(6px);
        display: grid;
        place-items: center;
        z-index: 10000;
        padding: 20px;
    }

    .qris-zoom-dialog {
        background: #ffffff;
        border-radius: 20px;
        max-width: 480px;
        width: 100%;
        padding: 22px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
    }
</style>

<script>
    function openQrisZoom() {
        document.getElementById('qrisZoomModal').style.display = 'grid';
    }

    function closeQrisZoom() {
        document.getElementById('qrisZoomModal').style.display = 'none';
    }

    function handleProofFileSelected(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const placeholder = document.getElementById('proofUploadPlaceholder');
            const previewCard = document.getElementById('proofFilePreviewCard');
            const fileName = document.getElementById('proofFileName');
            const imgPreview = document.getElementById('proofPreviewImg');
            const pdfIcon = document.getElementById('proofPdfIcon');

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran berkas melebihi 5MB. Silakan pilih berkas yang lebih kecil.');
                input.value = '';
                return;
            }

            fileName.textContent = file.name;
            placeholder.style.display = 'none';
            previewCard.style.display = 'flex';

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                    pdfIcon.style.display = 'none';
                };
                reader.readAsDataURL(file);
            } else {
                imgPreview.style.display = 'none';
                pdfIcon.style.display = 'flex';
            }
        }
    }

    function removeProofFile() {
        const input = document.getElementById('proofImageInput');
        const placeholder = document.getElementById('proofUploadPlaceholder');
        const previewCard = document.getElementById('proofFilePreviewCard');
        const imgPreview = document.getElementById('proofPreviewImg');
        const pdfIcon = document.getElementById('proofPdfIcon');

        input.value = '';
        imgPreview.src = '';
        imgPreview.style.display = 'none';
        pdfIcon.style.display = 'none';
        previewCard.style.display = 'none';
        placeholder.style.display = 'block';
    }

    function validatePaymentForm() {
        const input = document.getElementById('proofImageInput');
        if (!input || !input.files || input.files.length === 0) {
            alert('Wajib melampirkan berkas/foto bukti pembayaran terlebih dahulu sebelum menyelesaikan transaksi.');
            const container = document.getElementById('proofUploadContainer');
            if (container) {
                container.style.borderColor = '#ef4444';
                container.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
        }
        return true;
    }

    // PERSISTENT SERVER DEADLINE COUNTDOWN TIMER (15 Menit)
    (function() {
        const deadlineTimestamp = {{ $booking->payment_deadline ? $booking->payment_deadline->timestamp * 1000 : (now()->addMinutes(15)->timestamp * 1000) }};
        let isExpiredHandled = false;

        function checkExpiry() {
            const now = Date.now();
            const remain = Math.max(0, deadlineTimestamp - now);

            const totalSec = Math.floor(remain / 1000);
            const m = Math.floor(totalSec / 60);
            const s = totalSec % 60;

            const mElem = document.getElementById('timerMinutesVal');
            const sElem = document.getElementById('timerSecondsVal');
            if (mElem) mElem.textContent = String(m).padStart(2, '0');
            if (sElem) sElem.textContent = String(s).padStart(2, '0');

            if (remain <= 0 && !isExpiredHandled) {
                isExpiredHandled = true;
                if (mElem) mElem.textContent = '00';
                if (sElem) sElem.textContent = '00';

                // Trigger auto-cancel di server & redirect
                fetch("{{ route('booking.auto-cancel', $booking->id) }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                }).finally(() => {
                    alert('Batas waktu pembayaran (15 menit) telah habis! Pesanan kost otomatis dibatalkan.');
                    window.location.href = "{{ route('user.bookings') }}";
                });
            }
        }

        checkExpiry();
        setInterval(checkExpiry, 1000);
    })();

    const methodData = {
        'bca': {
            type: 'va',
            title: 'BCA Virtual Account',
            accountNo: '8088 0812 3456 7890',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via BCA mobile, myBCA, KlikBCA, atau ATM BCA.'
        },
        'mandiri': {
            type: 'va',
            title: 'Mandiri Virtual Account',
            accountNo: '8902 2100 9876 5432',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via Livin\' by Mandiri, ATM Mandiri, atau Internet Banking.'
        },
        'bni': {
            type: 'va',
            title: 'BNI Virtual Account',
            accountNo: '9881 2345 6789 0123',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via BNI Mobile Banking, BNI Direct, atau ATM BNI.'
        },
        'bri': {
            type: 'va',
            title: 'BRI BRIVA',
            accountNo: '1280 0812 9876 5432',
            accountName: 'PT KOSTIN HUNIAN INDONESIA',
            inst: 'Transfer via BRImo, ATM BRI, atau Internet Banking BRI.'
        },
        'gopay': {
            type: 'ewallet',
            title: 'GoPay',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL GOPAY',
            inst: 'Buka Gojek / GoPay > Transfer ke Nomor HP 0812-3456-7890.'
        },
        'ovo': {
            type: 'ewallet',
            title: 'OVO',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL OVO',
            inst: 'Buka OVO > Transfer > Ke Sesama OVO 0812-3456-7890.'
        },
        'dana': {
            type: 'ewallet',
            title: 'DANA',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL DANA',
            inst: 'Buka DANA > Kirim > Kirim ke Kontak Telepon 0812-3456-7890.'
        },
        'shopeepay': {
            type: 'ewallet',
            title: 'ShopeePay',
            accountNo: '0812-3456-7890',
            accountName: 'KOSTIN OFFICIAL SHOPEEPAY',
            inst: 'Buka Shopee > ShopeePay > Transfer ke Nomor HP 0812-3456-7890.'
        },
        'qris': {
            type: 'qris',
            title: 'QRIS Standar Nasional',
            merchant: 'ezyra',
            nmid: 'ID1026576744548',
            qrisImg: "{{ asset('qris.jpeg') }}",
            inst: 'Buka aplikasi m-Banking atau E-Wallet apa saja > Scan QR Code di atas.'
        }
    };

    function renderPaymentDetail(key) {
        const p = methodData[key] || methodData['bca'];
        const box = document.getElementById('paymentDetailBox');
        if (!box) return;

        if (p.type === 'qris') {
            box.innerHTML = `
                <div style="display: flex; gap: 16px; align-items: center; flex-wrap: wrap;">
                    <div style="background: #ffffff; padding: 10px; border-radius: 14px; border: 1px solid #e2e8f0; text-align: center;">
                        <img src="${p.qrisImg}" alt="QRIS Code" onclick="openQrisZoom()" style="width: 140px; height: auto; border-radius: 8px; display: block; margin: 0 auto; cursor: zoom-in;" title="Klik untuk perbesar QRIS">
                        <div style="display: flex; gap: 6px; justify-content: center; margin-top: 8px;">
                            <button type="button" onclick="openQrisZoom()" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                                <span>Perbesar</span>
                            </button>
                            <a href="${p.qrisImg}" download="QRIS-Pembayaran-KostiN.jpeg" style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                                <span>Download</span>
                            </a>
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 200px;">
                        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 2px;">Merchant: ${p.merchant}</div>
                        <div style="font-size: 11.5px; color: #64748b; font-family: monospace; margin-bottom: 6px;">NMID: ${p.nmid}</div>
                        <div style="font-size: 12px; color: #16a34a; font-weight: 700; background: #ecfdf5; padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 6px;">
                            Satu QRIS untuk Semua Bank & E-Wallet
                        </div>
                        <div style="font-size: 12px; color: #475569;">${p.inst}</div>
                    </div>
                </div>
            `;
        } else if (p.type === 'va') {
            box.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                    <div>
                        <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">Nomor ${p.title}:</span>
                        <div style="font-size: 18px; font-weight: 900; color: #2563eb; font-family: monospace; letter-spacing: 1px;">${p.accountNo}</div>
                    </div>
                    <button type="button" onclick="navigator.clipboard.writeText('${p.accountNo}'); alert('Nomor Rekening ${p.title} berhasil disalin!');" style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; font-size: 11px; font-weight: 800; padding: 5px 12px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                        <span>Salin No VA</span>
                    </button>
                </div>
                <div style="font-size: 12.5px; color: #334155; margin-bottom: 6px;">
                    Nama Rekening: <strong>${p.accountName}</strong>
                </div>
                <div style="font-size: 11.5px; color: #64748b;">
                    ${p.inst}
                </div>
            `;
        } else {
            box.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                    <div>
                        <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">Nomor Akun ${p.title}:</span>
                        <div style="font-size: 18px; font-weight: 900; color: #0284c7; font-family: monospace; letter-spacing: 1px;">${p.accountNo}</div>
                    </div>
                    <button type="button" onclick="navigator.clipboard.writeText('${p.accountNo}'); alert('Nomor ${p.title} berhasil disalin!');" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 11px; font-weight: 800; padding: 5px 12px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                        <span>Salin No HP</span>
                    </button>
                </div>
                <div style="font-size: 12.5px; color: #334155; margin-bottom: 6px;">
                    Nama Penerima: <strong>${p.accountName}</strong>
                </div>
                <div style="font-size: 11.5px; color: #64748b;">
                    ${p.inst}
                </div>
            `;
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const currentMethod = document.getElementById('selectedPaymentMethod').value;
        if (currentMethod.includes('Mandiri')) renderPaymentDetail('mandiri');
        else if (currentMethod.includes('BNI')) renderPaymentDetail('bni');
        else if (currentMethod.includes('BRI')) renderPaymentDetail('bri');
        else if (currentMethod.includes('GoPay')) renderPaymentDetail('gopay');
        else if (currentMethod.includes('OVO')) renderPaymentDetail('ovo');
        else if (currentMethod.includes('DANA')) renderPaymentDetail('dana');
        else if (currentMethod.includes('ShopeePay')) renderPaymentDetail('shopeepay');
        else if (currentMethod.includes('QRIS')) renderPaymentDetail('qris');
        else renderPaymentDetail('bca');
    });
</script>
@endsection
