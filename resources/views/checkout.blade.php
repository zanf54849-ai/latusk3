<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Checkout — VOLT EV</title>
    <meta name="description" content="Selesaikan pesanan komponen EV Anda.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <!-- Vendor -->
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

    <!-- Core CSS -->
    <link href="{{ asset('css/moto.css') }}?v={{ time() }}" rel="stylesheet">

    <!-- Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --neon: #CEFF00;
            --neon-dim: rgba(206, 255, 0, 0.08);
            --bg-deep: #0A0A0A;
            --border: rgba(206, 255, 0, 0.15);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg-deep);
            color: #e2e8f0;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        /* ── Top bar ── */
        .co-topbar {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.25rem 2rem;
            border-bottom: 1px solid var(--border);
            background: rgba(15,23,42,0.9);
            backdrop-filter: blur(10px);
            position: sticky; top: 0; z-index: 100;
        }
        .co-brand { font-family: 'Bebas Neue', sans-serif; font-size: 1.8rem; letter-spacing: 3px; }
        .co-brand span { color: var(--neon); }
        .co-back {
            display: flex; align-items: center; gap: 0.5rem;
            color: #94a3b8; text-decoration: none;
            font-family: 'Rajdhani', sans-serif; font-weight: 600; font-size: 0.9rem;
            letter-spacing: 1px; transition: color 0.2s;
        }
        .co-back:hover { color: var(--neon); }

        /* ── Breadcrumb steps ── */
        .co-steps {
            display: flex; align-items: center; justify-content: center; gap: 0;
            padding: 1.5rem 2rem;
        }
        .co-step {
            display: flex; flex-direction: column; align-items: center; gap: 0.3rem;
            font-family: 'Rajdhani', sans-serif; font-size: 0.8rem; font-weight: 600;
            letter-spacing: 1px; text-transform: uppercase; color: #475569;
        }
        .co-step.active { color: var(--neon); }
        .co-step.done { color: #38bdf8; }
        .co-step-circle {
            width: 32px; height: 32px; border-radius: 50%;
            border: 2px solid #334155;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem; font-weight: 700; transition: all 0.3s;
        }
        .co-step.active .co-step-circle { border-color: var(--neon); color: var(--neon); background: rgba(0,229,255,0.08); }
        .co-step.done .co-step-circle { border-color: #38bdf8; background: rgba(56,189,248,0.1); color: #38bdf8; }
        .co-step-line { width: 60px; height: 1px; background: #334155; flex-shrink: 0; }

        /* ── Layout ── */
        .co-layout {
            max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem 4rem;
            display: grid; grid-template-columns: 1fr 420px; gap: 2rem;
        }
        @media (max-width: 900px) {
            .co-layout { grid-template-columns: 1fr; }
        }

        /* ── Section Card ── */
        .co-card {
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid var(--border);
            border-radius: 12px; padding: 1.75rem;
            backdrop-filter: blur(8px);
        }
        .co-card-title {
            font-family: 'Bebas Neue', sans-serif; font-size: 1.3rem;
            letter-spacing: 2px; color: #e2e8f0; margin-bottom: 1.5rem;
            padding-bottom: 0.75rem; border-bottom: 1px solid var(--border);
        }
        .co-card-title span { color: var(--neon); }

        /* ── Form ── */
        .form-group { margin-bottom: 1.25rem; }
        .form-label {
            display: block; margin-bottom: 0.4rem;
            font-family: 'Rajdhani', sans-serif; font-size: 0.8rem;
            font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase;
            color: #94a3b8;
        }
        .form-input {
            width: 100%; padding: 0.8rem 1rem;
            background: rgba(0, 229, 255, 0.04); border: 1px solid var(--border);
            border-radius: 8px; color: #e2e8f0;
            font-family: 'Inter', sans-serif; font-size: 0.95rem;
            outline: none; transition: border 0.2s, background 0.2s;
        }
        .form-input:focus {
            border-color: var(--neon);
            background: rgba(0, 229, 255, 0.07);
        }
        .form-input::placeholder { color: #475569; }
        textarea.form-input { resize: vertical; min-height: 100px; }

        /* ── Order Summary ── */
        .summary-items { display: flex; flex-direction: column; gap: 0.85rem; margin-bottom: 1.5rem; }
        .summary-item {
            display: flex; align-items: center; gap: 0.85rem;
            padding: 0.85rem; background: rgba(0, 229, 255, 0.03);
            border: 1px solid rgba(0, 229, 255, 0.07);
            border-radius: 8px;
        }
        .summary-item-img {
            width: 54px; height: 54px; border-radius: 6px; overflow: hidden;
            flex-shrink: 0; background: rgba(0,229,255,0.05);
            border: 1px solid var(--border);
        }
        .summary-item-img img { width: 100%; height: 100%; object-fit: cover; }
        .summary-item-info { flex: 1; min-width: 0; }
        .summary-item-name {
            font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 0.95rem;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #e2e8f0;
        }
        .summary-item-meta {
            font-size: 0.75rem; color: #64748b; margin-top: 0.15rem;
        }
        .summary-item-price {
            font-family: 'Bebas Neue', sans-serif; font-size: 1.05rem;
            color: var(--neon); white-space: nowrap;
        }

        .summary-divider { border: none; border-top: 1px solid var(--border); margin: 1rem 0; }

        .summary-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 0.5rem;
        }
        .summary-row-label { color: #94a3b8; font-size: 0.85rem; }
        .summary-row-value { font-family: 'Rajdhani', sans-serif; font-weight: 700; color: #e2e8f0; }
        .summary-total-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--border);
        }
        .summary-total-label {
            font-family: 'Rajdhani', sans-serif; font-weight: 700;
            font-size: 1rem; color: #e2e8f0; letter-spacing: 1px;
        }
        .summary-total-value {
            font-family: 'Bebas Neue', sans-serif; font-size: 1.8rem; color: var(--neon);
        }

        /* ── Submit Button ── */
        .btn-place-order {
            width: 100%; padding: 1rem 1.5rem;
            background: var(--neon); color: var(--bg-deep);
            border: none; border-radius: 8px; cursor: pointer;
            font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 1.05rem;
            letter-spacing: 2px; text-transform: uppercase; margin-top: 1.25rem;
            display: flex; align-items: center; justify-content: center; gap: 0.6rem;
            transition: all 0.2s;
        }
        .btn-place-order:hover { background: white; box-shadow: 0 8px 30px rgba(0,229,255,0.3); }
        .btn-place-order:disabled { opacity: 0.4; cursor: not-allowed; }
        .btn-place-order:disabled:hover { background: var(--neon); box-shadow: none; }

        /* ── Security badges ── */
        .security-badges {
            display: flex; justify-content: center; gap: 1.25rem; margin-top: 1rem;
            padding-top: 1rem; border-top: 1px solid var(--border);
        }
        .badge-item {
            display: flex; align-items: center; gap: 0.35rem;
            font-family: 'Rajdhani', sans-serif; font-size: 0.75rem;
            font-weight: 600; letter-spacing: 0.5px; color: #475569;
        }

        /* ── Alert ── */
        .co-alert {
            padding: 0.85rem 1.25rem; border-radius: 8px; margin-bottom: 1.5rem;
            font-family: 'Rajdhani', sans-serif; font-size: 0.95rem; font-weight: 600;
            display: flex; align-items: center; gap: 0.6rem;
        }
        .co-alert-error { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3); color: #fca5a5; }

        /* Neon glow bg decoration */
        body::before {
            content: '';
            position: fixed; top: -200px; right: -200px;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(0,229,255,0.04) 0%, transparent 70%);
            pointer-events: none;
        }
    </style>
</head>
<body>

    <!-- Top bar -->
    <div class="co-topbar">
        <div class="co-brand">MOTO<span>X</span></div>
        <a href="/" class="co-back">
            <i data-lucide="arrow-left" style="width:16px;height:16px;"></i>
            Kembali ke Katalog
        </a>
    </div>

    <!-- Steps -->
    <div class="co-steps">
        <div class="co-step done">
            <div class="co-step-circle">✓</div>
            Keranjang
        </div>
        <div class="co-step-line"></div>
        <div class="co-step active">
            <div class="co-step-circle">2</div>
            Checkout
        </div>
        <div class="co-step-line"></div>
        <div class="co-step">
            <div class="co-step-circle">3</div>
            Konfirmasi
        </div>
    </div>

    <!-- Main layout -->
    <div class="co-layout">

        <!-- LEFT: Shipping form -->
        <div>
            @if ($errors->any())
                <div class="co-alert co-alert-error">
                    <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <div class="co-card">
                <div class="co-card-title">Data <span>Pengiriman</span></div>

                <form id="checkoutForm" method="POST" action="{{ route('checkout.process') }}">
                    @csrf
                    <!-- Pass items back to process function -->
                    <input type="hidden" name="items" value="{{ json_encode($items) }}">

                    <div class="form-group">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="nama_penerima" class="form-input"
                               placeholder="Nama lengkap penerima"
                               value="{{ old('nama_penerima', Auth::user()->name ?? '') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="telepon" class="form-input"
                               placeholder="Contoh: 08123456789"
                               value="{{ old('telepon') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea name="alamat" class="form-input"
                                  placeholder="Jalan, nomor rumah, kecamatan, kota, provinsi, kode pos"
                                  required>{{ old('alamat') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea name="catatan" class="form-input"
                                  placeholder="Instruksi tambahan untuk kurir..."
                                  style="min-height:70px;"></textarea>
                    </div>

                    <button type="submit" class="btn-place-order" id="btnPlaceOrder">
                        <i data-lucide="package-check" style="width:18px;height:18px;"></i>
                        Buat Pesanan
                    </button>

                    <div class="security-badges">
                        <div class="badge-item">
                            <i data-lucide="shield-check" style="width:13px;height:13px;color:#00e5ff;"></i>
                            Aman & Terenkripsi
                        </div>
                        <div class="badge-item">
                            <i data-lucide="truck" style="width:13px;height:13px;color:#00e5ff;"></i>
                            Pengiriman 1–3 hari
                        </div>
                        <div class="badge-item">
                            <i data-lucide="refresh-cw" style="width:13px;height:13px;color:#00e5ff;"></i>
                            Garansi Resmi
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- RIGHT: Order summary -->
        <div>
            <div class="co-card">
                <div class="co-card-title">Ringkasan <span>Pesanan</span></div>

                <div id="summaryItems" class="summary-items">
                    @foreach ($items as $item)
                    <div class="summary-item">
                        <div class="summary-item-img">
                            <img src="{{ $item['image'] }}" alt="{{ $item['nama'] }}" onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2254%22 height=%2254%22 fill=%22%234b5563%22 viewBox=%220 0 24 24%22><rect width=%2224%22 height=%2224%22 fill=%22%230f172a%22/></svg>'">
                        </div>
                        <div class="summary-item-info">
                            <div class="summary-item-name">{{ $item['nama'] }}</div>
                            <div class="summary-item-meta">{{ $item['tipe'] }} · Qty: {{ $item['qty'] }}</div>
                        </div>
                        <div class="summary-item-price">Rp{{ number_format($item['total'], 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>

                <hr class="summary-divider">

                <div class="summary-row">
                    <span class="summary-row-label">Subtotal</span>
                    <span class="summary-row-value">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-row-label">Pengiriman</span>
                    <span class="summary-row-value" style="color:#38bdf8;">GRATIS</span>
                </div>

                <div class="summary-total-row">
                    <span class="summary-total-label">TOTAL</span>
                    <span class="summary-total-value">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

    </div><!-- /.co-layout -->

<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        lucide.createIcons();
    });
</script>
</body>
</html>
