<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>⚡ MOTO-X EV — Premium Electric Motorcycle Performance</title>
    <meta name="description" content="Pusat performa dan kustomisasi sepeda motor listrik masa depan. Teknologi mutakhir, energi bersih, kecepatan tanpa batas.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rajdhani:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <!-- Vendor -->
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">

    <!-- Core CSS -->
    <link href="{{ asset('css/moto.css') }}?v={{ time() }}" rel="stylesheet">

    <!-- Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* ── Cart Nav Button ── */
        .nav-cart-btn {
            display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem 1rem;
            color: var(--neon); background: var(--neon-dim); border-radius: 8px;
            font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 0.95rem;
            letter-spacing: 0.5px; cursor: pointer; border: 1px solid var(--border);
            width: 100%; position: relative; transition: all 0.2s;
        }
        .nav-cart-btn:hover { background: rgba(0, 229, 255, 0.25); }
        .cart-badge {
            position: absolute; top: 6px; right: 10px;
            background: #ff6b00; color: white; font-size: 0.65rem;
            font-weight: 700; width: 18px; height: 18px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            opacity: 0; transform: scale(0); transition: all 0.3s;
        }
        .cart-badge.visible { opacity: 1; transform: scale(1); }

        /* ── Cart Overlay ── */
        .cart-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.6);
            backdrop-filter: blur(4px); z-index: 2000;
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        .cart-overlay.open { opacity: 1; pointer-events: all; }

        /* ── Cart Sidebar ── */
        .cart-sidebar {
            position: fixed; top: 0; right: 0; width: 420px; height: 100vh;
            background: #0a1628; border-left: 1px solid var(--border);
            z-index: 2001; display: flex; flex-direction: column;
            transform: translateX(100%); transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .cart-sidebar.open { transform: translateX(0); }

        .cart-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.5rem 1.75rem; border-bottom: 1px solid var(--border);
        }
        .cart-title { font-family: 'Bebas Neue', sans-serif; font-size: 1.6rem; letter-spacing: 2px; color: #e2e8f0; }
        .cart-title span { color: var(--neon); }
        .cart-close-btn {
            width: 36px; height: 36px; border-radius: 50%; border: 1px solid var(--border);
            background: none; color: #94a3b8; cursor: pointer;
            display: flex; align-items: center; justify-content: center; transition: all 0.2s;
        }
        .cart-close-btn:hover { border-color: var(--neon); color: var(--neon); }

        .cart-items-list { flex: 1; overflow-y: auto; padding: 1rem 1.75rem; }
        .cart-items-list::-webkit-scrollbar { width: 4px; }
        .cart-items-list::-webkit-scrollbar-thumb { background: var(--neon); border-radius: 2px; }

        .cart-empty {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            height: 100%; color: #94a3b8; text-align: center; gap: 1rem;
        }
        .cart-empty p { font-family: 'Rajdhani', sans-serif; font-size: 1.1rem; }

        /* ── Cart Item ── */
        .cart-item {
            display: flex; flex-direction: column;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 1rem 0;
        }
        .cart-item-main { display: flex; gap: 1rem; align-items: center; }
        .cart-item-img {
            width: 64px; height: 64px; border-radius: 8px; overflow: hidden;
            background: rgba(0,229,255,0.05); border: 1px solid var(--border); flex-shrink: 0;
        }
        .cart-item-img img { width: 100%; height: 100%; object-fit: cover; }
        .cart-item-info { flex: 1; min-width: 0; }
        .cart-item-type {
            font-size: 0.65rem; letter-spacing: 2px; text-transform: uppercase;
            color: var(--neon); font-family: 'Rajdhani', sans-serif; font-weight: 600;
        }
        .cart-item-name {
            font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 0.95rem;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #e2e8f0;
        }
        .cart-item-price { font-family: 'Bebas Neue', sans-serif; font-size: 1.05rem; color: var(--neon); }

        .cart-item-qty { display: flex; align-items: center; gap: 0.5rem; }
        .qty-btn {
            width: 26px; height: 26px; border-radius: 4px; border: 1px solid var(--border);
            background: none; color: #e2e8f0; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem; transition: all 0.2s; font-family: 'Rajdhani', sans-serif; font-weight: 700;
        }
        .qty-btn:hover { border-color: var(--neon); color: var(--neon); }
        .qty-value {
            font-family: 'Rajdhani', sans-serif; font-weight: 700;
            font-size: 1rem; min-width: 20px; text-align: center; color: #e2e8f0;
        }
        .cart-item-remove {
            background: none; border: none; color: #94a3b8; cursor: pointer;
            padding: 0.25rem; border-radius: 4px; transition: color 0.2s; flex-shrink: 0;
        }
        .cart-item-remove:hover { color: #ef4444; }

        /* ── Item Actions Row (checkbox + beli sekarang) ── */
        .cart-item-actions {
            display: flex; align-items: center; justify-content: space-between;
            margin-top: 0.65rem; padding-top: 0.65rem;
            border-top: 1px solid rgba(255,255,255,0.04);
        }
        .cart-item-select {
            display: flex; align-items: center; gap: 0.5rem; cursor: pointer;
            font-family: 'Rajdhani', sans-serif; font-size: 0.82rem; color: #94a3b8;
            user-select: none; transition: color 0.2s;
        }
        .cart-item-select:hover { color: #e2e8f0; }
        .cart-item-select input[type="checkbox"] {
            appearance: none; -webkit-appearance: none;
            width: 16px; height: 16px; border-radius: 3px;
            border: 1px solid rgba(0,229,255,0.4); background: transparent;
            cursor: pointer; position: relative; transition: all 0.2s; flex-shrink: 0;
        }
        .cart-item-select input[type="checkbox"]:checked {
            background: var(--neon); border-color: var(--neon);
        }
        .cart-item-select input[type="checkbox"]:checked::after {
            content: ''; position: absolute; top: 2px; left: 5px;
            width: 4px; height: 8px; border: 2px solid #0a1628;
            border-top: none; border-left: none; transform: rotate(45deg);
        }
        .btn-item-checkout {
            padding: 0.35rem 0.85rem; background: transparent; color: var(--neon);
            border: 1px solid var(--neon); border-radius: 4px; cursor: pointer;
            font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 0.78rem;
            letter-spacing: 0.5px; text-transform: uppercase; transition: all 0.2s;
            display: flex; align-items: center; gap: 0.3rem; white-space: nowrap;
        }
        .btn-item-checkout:hover { background: var(--neon); color: #0a1628; }

        /* ── Cart Footer ── */
        .cart-footer { padding: 1.25rem 1.75rem; border-top: 1px solid var(--border); }

        .cart-select-all-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 0.85rem; padding-bottom: 0.85rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .cart-select-all-label {
            display: flex; align-items: center; gap: 0.5rem; cursor: pointer;
            font-family: 'Rajdhani', sans-serif; font-size: 0.85rem; color: #94a3b8;
            user-select: none;
        }
        .cart-select-all-label input[type="checkbox"] {
            appearance: none; -webkit-appearance: none;
            width: 16px; height: 16px; border-radius: 3px;
            border: 1px solid rgba(0,229,255,0.4); background: transparent;
            cursor: pointer; position: relative; transition: all 0.2s; flex-shrink: 0;
        }
        .cart-select-all-label input[type="checkbox"]:checked {
            background: var(--neon); border-color: var(--neon);
        }
        .cart-select-all-label input[type="checkbox"]:checked::after {
            content: ''; position: absolute; top: 2px; left: 5px;
            width: 4px; height: 8px; border: 2px solid #0a1628;
            border-top: none; border-left: none; transform: rotate(45deg);
        }
        .cart-selected-info { font-family: 'Rajdhani', sans-serif; font-size: 0.78rem; color: var(--neon); }

        .cart-subtotal { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.4rem; }
        .cart-subtotal-label { color: #94a3b8; font-size: 0.82rem; }
        .cart-subtotal-value { font-family: 'Bebas Neue', sans-serif; font-size: 1.2rem; color: #e2e8f0; }
        .cart-total-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 1rem; padding-top: 0.6rem; border-top: 1px solid var(--border);
        }
        .cart-total-label { font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 1rem; color: #e2e8f0; }
        .cart-total-value { font-family: 'Bebas Neue', sans-serif; font-size: 1.7rem; color: var(--neon); }

        .btn-checkout {
            width: 100%; padding: 0.9rem; background: var(--neon); color: var(--bg-deep);
            border: none; border-radius: 6px; cursor: pointer;
            font-family: 'Rajdhani', sans-serif; font-weight: 700; font-size: 1rem;
            letter-spacing: 2px; text-transform: uppercase; transition: all 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        }
        .btn-checkout:hover { background: white; box-shadow: 0 8px 25px rgba(0, 229, 255, 0.35); }
        .btn-checkout:disabled { opacity: 0.35; cursor: not-allowed; }
        .btn-checkout:disabled:hover { background: var(--neon); box-shadow: none; }

        .cart-footer-actions { display: flex; gap: 0.5rem; margin-top: 0.5rem; }
        .btn-clear-selected, .btn-clear-cart {
            flex: 1; padding: 0.55rem; background: none; color: #94a3b8;
            border: 1px solid rgba(255,255,255,0.08); border-radius: 6px; cursor: pointer;
            font-family: 'Rajdhani', sans-serif; font-weight: 600; font-size: 0.78rem;
            letter-spacing: 0.5px; text-transform: uppercase; transition: all 0.2s;
        }
        .btn-clear-selected:hover { border-color: #f59e0b; color: #f59e0b; }
        .btn-clear-cart:hover { border-color: #ef4444; color: #ef4444; }

        /* ── Toast ── */
        .toast-container {
            position: fixed; bottom: 2rem; right: 2rem;
            z-index: 3000; display: flex; flex-direction: column; gap: 0.5rem;
        }
        .toast {
            background: rgba(15, 23, 42, 0.95); border: 1px solid var(--neon);
            color: #e2e8f0; padding: 0.85rem 1.25rem; border-radius: 8px;
            font-family: 'Rajdhani', sans-serif; font-weight: 600; font-size: 0.95rem;
            display: flex; align-items: center; gap: 0.6rem; backdrop-filter: blur(10px);
            transform: translateX(120%); transition: transform 0.3s cubic-bezier(0.4,0,0.2,1);
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }
        .toast.show { transform: translateX(0); }

        @keyframes addPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.08); }
            100% { transform: scale(1); }
        }
        .btn-buy.added { animation: addPulse 0.3s ease; }

        @media (max-width: 768px) {
            .cart-sidebar { width: 100%; }
        }
    </style>
</head>

<body>
<div class="moto-container">

    {{-- ==================== SIDE NAV ==================== --}}
    <nav id="header">
        <div class="logo">MOTO<span>X</span></div>

        <ul class="nav-links">
            <li>
                <a href="/">
                    <i data-lucide="home" style="width: 20px; height: 20px;"></i>
                    <span>Home</span>
                </a>
            </li>
            <li>
                <a href="/admin">
                    <i data-lucide="layout-dashboard" style="width: 20px; height: 20px;"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            @if (Auth::check() && Auth::user()->role !== 'Admin')
                <li>
                    <button class="nav-cart-btn" onclick="toggleCart()">
                        <i data-lucide="shopping-cart" style="width: 20px; height: 20px;"></i>
                        <span>Keranjang</span>
                        <span class="cart-badge" id="cartBadge">0</span>
                    </button>
                </li>
            @endif

            @if (!Auth::check())
                <li>
                    <a href="/admin" class="nav-cta">
                        <i data-lucide="log-in" style="width: 20px; height: 20px;"></i>
                        <span>Login</span>
                    </a>
                </li>
                <li>
                    <a href="/register">
                        <i data-lucide="user-plus" style="width: 20px; height: 20px;"></i>
                        <span>Register</span>
                    </a>
                </li>
            @else
                <li>
                    <form method="post" action="{{ route('logout') }}" id="logout-form" style="width: 100%;">
                        @csrf
                        <button type="submit" class="nav-links-btn">
                            <i data-lucide="log-out" style="width: 20px; height: 20px;"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </li>
            @endif
        </ul>
    </nav>

    <div class="main-content">

    {{-- ==================== HERO ==================== --}}
    <section class="hero" style="background: linear-gradient(to bottom, rgba(10,10,10,0.7), var(--bg)), url('/assets/img/hero_ev.png') no-repeat center center; background-size: cover;">
        <div class="hero-visual">
            <div class="hero-image-frame"></div>
        </div>

        <div class="hero-content" data-aos="zoom-out" data-aos-duration="1200">
            <div class="hero-eyebrow">The New Era of Two-Wheeled Performance</div>
            <h1 class="hero-title">
                Electric<br>
                <span>Velocity</span>
            </h1>
            <p class="hero-subtitle">
                Rasakan torsi instan dan efisiensi total. MOTO-X EV menghadirkan ekosistem kustomisasi motor listrik paling mutakhir untuk rider masa depan.
            </p>

            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-value">250+</span>
                    <span class="stat-label">Components</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">99%</span>
                    <span class="stat-label">Efficiency</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">24/7</span>
                    <span class="stat-label">Support</span>
                </div>
            </div>

            <div class="hero-actions">
                <a href="#produk" class="cta-button">
                    <i data-lucide="zap"></i>
                    E-Catalog
                </a>
                <a href="#fitur" class="cta-button-outline">
                    Kenapa Kami?
                </a>
            </div>
        </div>
    </section>

    {{-- ==================== FEATURES BELT ==================== --}}
    <div class="features-belt" data-aos="fade-up" data-aos-duration="600">
        <div class="belt-item">
            <div class="belt-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <div>
                <div class="belt-text-title">Garansi Produk</div>
                <div class="belt-text-sub">Semua produk bergaransi resmi</div>
            </div>
        </div>
        <div class="belt-item">
            <div class="belt-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div>
                <div class="belt-text-title">Pengiriman Cepat</div>
                <div class="belt-text-sub">Estimasi 1–3 hari kerja</div>
            </div>
        </div>
        <div class="belt-item">
            <div class="belt-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 12 20 22 4 22 4 12"/><rect x="2" y="7" width="20" height="5"/><line x1="12" y1="22" x2="12" y2="7"/><path d="M12 7H7.5a2.5 2.5 0 0 1 0-5C11 2 12 7 12 7z"/><path d="M12 7h4.5a2.5 2.5 0 0 0 0-5C13 2 12 7 12 7z"/></svg>
            </div>
            <div>
                <div class="belt-text-title">Bayar di Tempat</div>
                <div class="belt-text-sub">COD tersedia di area tertentu</div>
            </div>
        </div>
        <div class="belt-item">
            <div class="belt-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3H14z"/><path d="M7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"/></svg>
            </div>
            <div>
                <div class="belt-text-title">Kepuasan 100%</div>
                <div class="belt-text-sub">Tidak puas? Kami bantu solusinya</div>
            </div>
        </div>
    </div>

    {{-- ==================== FEATURES SECTION ==================== --}}
    <section class="features-section" id="fitur">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Sustainable Innovation</span>
            <h2 class="section-title">Zero Emission Tech</h2>
            <div class="section-line"></div>
        </div>

        <div class="features">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="50">
                <div class="feature-icon"><i data-lucide="battery-charging"></i></div>
                <h3 class="feature-title">Smart Energy</h3>
                <p class="feature-desc">Teknologi manajemen energi terpintar untuk jangkauan berkendara yang lebih jauh dan efisiensi baterai maksimal.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="150">
                <div class="feature-icon"><i data-lucide="cpu"></i></div>
                <h3 class="feature-title">Future Modul</h3>
                <p class="feature-desc">Kontroler digital generasi terbaru yang dapat diprogram untuk performa instan dan responsivitas kilat.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="250">
                <div class="feature-icon"><i data-lucide="shield-check"></i></div>
                <h3 class="feature-title">Eco Certified</h3>
                <p class="feature-desc">Suku cadang ramah lingkungan dengan standar keamanan internasional tertinggi untuk keamanan perjalanan Anda.</p>
            </div>
        </div>
    </section>

    {{-- ==================== PRODUCTS SECTION ==================== --}}
    <section id="produk" class="products-section">
        <div class="section-header" data-aos="fade-up">
            <span class="section-label">Performance Parts</span>
            <h2 class="section-title">⚡ EV Core Systems</h2>
            <div class="section-line"></div>
        </div>

        <div class="row g-4">
            @foreach ($produk as $p)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 60 }}">
                <div class="product-card">
                    @if($loop->first)
                        <div class="product-badge">Bestseller</div>
                    @endif

                    <div class="product-image-wrapper">
                        <img src="/storage/{{ $p->image }}" alt="{{ $p->nama }}" loading="lazy">
                    </div>

                    <div class="product-body">
                        <div class="product-type">{{ $p->tipe }}</div>
                        <h4 class="product-title">{{ $p->nama }}</h4>

                        @if($p->deskripsi)
                        <p class="product-desc">{{ $p->deskripsi }}</p>
                        @endif

                        <div class="product-footer">
                            <div>
                                <span class="product-price-label">Harga</span>
                                <div class="product-price">Rp{{ number_format($p->harga, 0, ',', '.') }}</div>
                            </div>

                            @if (Auth::check() && Auth::user()->role == 'Admin')
                                <a href="{{ '/admin/produks' }}" class="btn-buy">Kelola</a>
                            @elseif (Auth::check())
                                <div style="display: flex; gap: 0.5rem;">
                                    <button class="btn-buy btn-buy-outline"
                                        onclick="addToCart(
                                            {{ $p->id }},
                                            '{{ addslashes($p->nama) }}',
                                            '{{ addslashes($p->tipe) }}',
                                            {{ $p->harga }},
                                            '{{ asset('storage/' . $p->image) }}'
                                        ); this.classList.add('added'); setTimeout(()=>this.classList.remove('added'), 300)"
                                        title="Tambah ke Keranjang">
                                        <i data-lucide="shopping-cart" style="width:14px;height:14px;"></i>
                                    </button>
                                    <button class="btn-buy"
                                        onclick="buyNow(
                                            {{ $p->id }},
                                            {{ $p->harga }}
                                        )">
                                        Beli Sekarang
                                    </button>
                                </div>
                            @else
                                <a href="/admin" class="btn-buy">Login</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    {{-- ==================== FOOTER ==================== --}}
    <footer class="site-footer">
        <div class="footer-top">
            <div>
                <div class="footer-brand-name">MOTO<span>X</span> EV</div>
                <p class="footer-tagline">Pusat inovasi dan komponen performa sepeda motor listrik premium. Revolusi berkendara dimulai di sini.</p>
                <div class="footer-socials">
                    <a href="#" class="social-link" aria-label="Instagram"><i data-lucide="instagram" style="width:16px;height:16px;"></i></a>
                    <a href="#" class="social-link" aria-label="Facebook"><i data-lucide="facebook" style="width:16px;height:16px;"></i></a>
                    <a href="#" class="social-link" aria-label="Youtube"><i data-lucide="youtube" style="width:16px;height:16px;"></i></a>
                </div>
            </div>
            <div>
                <div class="footer-col-title">Navigasi</div>
                <ul class="footer-links">
                    <li><a href="/">Beranda</a></li>
                    <li><a href="#produk">Katalog Produk</a></li>
                    <li><a href="#fitur">Keunggulan</a></li>
                    <li><a href="/admin">Login Admin</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Kontak</div>
                <ul class="footer-links">
                    <li><a href="#">📍 Jl. Otomotif No. 1, Indonesia</a></li>
                    <li><a href="#">📞 +62 812 3456 7890</a></li>
                    <li><a href="#">✉️ hello@motoparts.id</a></li>
                    <li><a href="#">💬 WhatsApp Support</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p class="footer-copy">&copy; {{ date('Y') }} VOLT EV Indonesia. All rights reserved.</p>
            <p class="footer-copy">Drive into the Future.</p>
        </div>
    </footer>

    </div><!-- /.main-content -->

    {{-- ==================== CART OVERLAY & SIDEBAR ==================== --}}
    @if (Auth::check() && Auth::user()->role !== 'Admin')

    <div class="cart-overlay" id="cartOverlay" onclick="toggleCart()"></div>

    <aside class="cart-sidebar" id="cartSidebar">
        <div class="cart-header">
            <div class="cart-title">KERANJ<span>ANG</span></div>
            <button class="cart-close-btn" onclick="toggleCart()">
                <i data-lucide="x" style="width:16px;height:16px;"></i>
            </button>
        </div>

        <div class="cart-items-list" id="cartItemsList">
            <div class="cart-empty" id="cartEmpty">
                <div style="color: rgba(0,229,255,0.2);">
                    <i data-lucide="shopping-cart" style="width:48px;height:48px;"></i>
                </div>
                <p>Keranjang masih kosong</p>
                <span style="font-size:0.8rem;">Tambahkan komponen EV favoritmu</span>
            </div>
        </div>

        <div class="cart-footer">
            <!-- Select All -->
            <div class="cart-select-all-row" id="selectAllRow" style="display:none;">
                <label class="cart-select-all-label">
                    <input type="checkbox" id="selectAllCheckbox" onchange="toggleSelectAll(this.checked)">
                    Pilih Semua
                </label>
                <span class="cart-selected-info" id="selectedInfo"></span>
            </div>

            <div class="cart-subtotal">
                <span class="cart-subtotal-label">Dipilih (<span id="cartCount">0</span> item)</span>
                <span class="cart-subtotal-value" id="cartSubtotal">Rp0</span>
            </div>
            <div class="cart-total-row">
                <span class="cart-total-label">TOTAL DIPILIH</span>
                <span class="cart-total-value" id="cartTotal">Rp0</span>
            </div>
            <button class="btn-checkout" id="btnCheckout" disabled onclick="handleCheckout()">
                <i data-lucide="zap" style="width:16px;height:16px;"></i>
                Checkout Terpilih
            </button>
            <div class="cart-footer-actions" id="footerActions" style="display:none;">
                <button class="btn-clear-selected" onclick="removeSelected()">Hapus Terpilih</button>
                <button class="btn-clear-cart" onclick="clearCart()">Hapus Semua</button>
            </div>
        </div>
    </aside>

    @endif

    <div class="toast-container" id="toastContainer"></div>

</div><!-- /.moto-container -->

{{-- Form POST ke controller checkout --}}
@if (Auth::check() && Auth::user()->role !== 'Admin')
<form id="checkoutForm" method="POST" action="{{ route('checkout') }}" style="display:none;">
    @csrf
    <input type="hidden" name="items" id="checkoutItems">
</form>
@endif

<script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/assets/vendor/aos/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        lucide.createIcons();
        AOS.init({ duration: 750, once: true, easing: 'ease-out-quart', offset: 30 });
        window.addEventListener('scroll', () => {
            const sideNav = document.getElementById('header');
            if (sideNav) {
                sideNav.style.background = window.scrollY > 100
                    ? 'rgba(2, 6, 23, 0.95)' : 'rgba(15, 23, 42, 0.8)';
            }
        });

        renderCart();

        @if (session('checkout_success'))
            const checkedOutIds = {!! json_encode(session('checked_out_ids', [])) !!};
            if (checkedOutIds.length > 0) {
                cart = cart.filter(i => !checkedOutIds.includes(i.id));
            } else {
                cart = [];
            }
            selected.clear();
            saveCart();
            renderCart();
            showToast('{{ session('checkout_success') }}');
        @endif
    });

    // ══════════════════════════════════════════════
    //  STATE
    // ══════════════════════════════════════════════
    let cart     = JSON.parse(localStorage.getItem('voltev_cart') || '[]');
    let selected = new Set(); // id produk yang dicentang

    function saveCart() {
        localStorage.setItem('voltev_cart', JSON.stringify(cart));
    }

    // ══════════════════════════════════════════════
    //  ADD / REMOVE / QTY
    // ══════════════════════════════════════════════
    function addToCart(id, nama, tipe, harga, image) {
        const existing = cart.find(i => i.id === id);
        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({ id, nama, tipe, harga, image, qty: 1 });
            selected.add(id); // auto-centang item baru
        }
        saveCart();
        renderCart();
        showToast(`${nama} ditambahkan ke keranjang!`);
    }

    function removeFromCart(id) {
        cart = cart.filter(i => i.id !== id);
        selected.delete(id);
        saveCart();
        renderCart();
    }

    function removeSelected() {
        if (selected.size === 0) return;
        if (!confirm(`Hapus ${selected.size} item yang dipilih?`)) return;
        cart = cart.filter(i => !selected.has(i.id));
        selected.clear();
        saveCart();
        renderCart();
    }

    function updateQty(id, delta) {
        const item = cart.find(i => i.id === id);
        if (!item) return;
        item.qty += delta;
        if (item.qty <= 0) removeFromCart(id);
        else { saveCart(); renderCart(); }
    }

    function clearCart() {
        if (!confirm('Hapus semua item dari keranjang?')) return;
        cart = []; selected.clear();
        saveCart(); renderCart();
    }

    // ══════════════════════════════════════════════
    //  SELECTION
    // ══════════════════════════════════════════════
    function toggleItemSelect(id, checked) {
        if (checked) selected.add(id);
        else selected.delete(id);
        updateFooter();
        updateSelectAllCheckbox();
    }

    function toggleSelectAll(checked) {
        if (checked) cart.forEach(i => selected.add(i.id));
        else selected.clear();
        document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = checked);
        updateFooter();
    }

    function updateSelectAllCheckbox() {
        const cb = document.getElementById('selectAllCheckbox');
        if (!cb || cart.length === 0) return;
        cb.indeterminate = false;
        if (selected.size === cart.length)      cb.checked = true;
        else if (selected.size === 0)           cb.checked = false;
        else { cb.checked = false; cb.indeterminate = true; }
    }

    // ══════════════════════════════════════════════
    //  RENDER
    // ══════════════════════════════════════════════
    function formatRp(num) {
        return 'Rp' + num.toLocaleString('id-ID');
    }

    function updateFooter() {
        const selectedItems = cart.filter(i => selected.has(i.id));
        const selectedQty   = selectedItems.reduce((s, i) => s + i.qty, 0);
        const selectedPrice = selectedItems.reduce((s, i) => s + i.qty * i.harga, 0);

        const el = (id) => document.getElementById(id);
        if (el('cartCount'))    el('cartCount').textContent   = selectedQty;
        if (el('cartSubtotal')) el('cartSubtotal').textContent = formatRp(selectedPrice);
        if (el('cartTotal'))    el('cartTotal').textContent    = formatRp(selectedPrice);
        if (el('btnCheckout'))  el('btnCheckout').disabled     = selected.size === 0;
        if (el('selectedInfo')) el('selectedInfo').textContent = selected.size > 0 ? `${selected.size} dipilih` : '';
        if (el('footerActions')) el('footerActions').style.display = cart.length > 0 ? 'flex' : 'none';
    }

    function renderCart() {
        const list         = document.getElementById('cartItemsList');
        const empty        = document.getElementById('cartEmpty');
        const badge        = document.getElementById('cartBadge');
        const selectAllRow = document.getElementById('selectAllRow');

        if (!list) return;

        const totalQty = cart.reduce((s, i) => s + i.qty, 0);
        if (badge) { badge.textContent = totalQty; badge.classList.toggle('visible', totalQty > 0); }

        list.querySelectorAll('.cart-item').forEach(el => el.remove());

        if (cart.length === 0) {
            if (empty)        empty.style.display        = 'flex';
            if (selectAllRow) selectAllRow.style.display = 'none';
            updateFooter();
            return;
        }

        if (empty)        empty.style.display        = 'none';
        if (selectAllRow) selectAllRow.style.display  = 'flex';

        cart.forEach(item => {
            const isChecked = selected.has(item.id);
            const el = document.createElement('div');
            el.className = 'cart-item';
            el.innerHTML = `
                <div class="cart-item-main">
                    <div class="cart-item-img">
                        <img src="${item.image}" alt="${item.nama}">
                    </div>
                    <div class="cart-item-info">
                        <div class="cart-item-type">${item.tipe}</div>
                        <div class="cart-item-name">${item.nama}</div>
                        <div class="cart-item-price">${formatRp(item.harga * item.qty)}</div>
                    </div>
                    <div class="cart-item-qty">
                        <button class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
                        <span class="qty-value">${item.qty}</span>
                        <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                    </div>
                    <button class="cart-item-remove" onclick="removeFromCart(${item.id})" title="Hapus">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                            <path d="M10 11v6M14 11v6"/>
                            <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                        </svg>
                    </button>
                </div>
                <div class="cart-item-actions">
                    <label class="cart-item-select">
                        <input type="checkbox" class="item-checkbox" ${isChecked ? 'checked' : ''}
                            onchange="toggleItemSelect(${item.id}, this.checked)">
                        Pilih untuk checkout
                    </label>
                    <button class="btn-item-checkout" onclick="checkoutSingleItem(${item.id})">
                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        Beli Sekarang
                    </button>
                </div>
            `;
            list.appendChild(el);
        });

        updateFooter();
        updateSelectAllCheckbox();
        lucide.createIcons();
    }

    // ══════════════════════════════════════════════
    //  CHECKOUT
    // ══════════════════════════════════════════════

    // Checkout 1 item langsung tanpa mengubah selection
    function checkoutSingleItem(id) {
        const item = cart.find(i => i.id === id);
        if (!item) return;
        submitCheckout([item]);
    }

    // Checkout semua item yang dicentang
    function handleCheckout() {
        if (selected.size === 0) return;
        const items = cart.filter(i => selected.has(i.id));
        submitCheckout(items);
    }

    function buyNow(id, harga) {
        submitCheckout([{ id, qty: 1, harga }]);
    }

    function submitCheckout(items) {
        const form = document.getElementById('checkoutForm');
        if (!form) return;
        document.getElementById('checkoutItems').value = JSON.stringify(
            items.map(i => ({ id: i.id, qty: i.qty, harga: i.harga }))
        );
        form.submit();
    }

    // ══════════════════════════════════════════════
    //  UI HELPERS
    // ══════════════════════════════════════════════
    function toggleCart() {
        const sidebar = document.getElementById('cartSidebar');
        const overlay = document.getElementById('cartOverlay');
        if (!sidebar) return;
        sidebar.classList.toggle('open');
        overlay.classList.toggle('open');
        document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
    }

    function showToast(message) {
        const container = document.getElementById('toastContainer');
        if (!container) return;
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `<span style="color:var(--neon)">⚡</span>${message}`;
        container.appendChild(toast);
        requestAnimationFrame(() => requestAnimationFrame(() => toast.classList.add('show')));
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 350);
        }, 3000);
    }
</script>
</body>
</html>