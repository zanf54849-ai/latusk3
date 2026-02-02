<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>MOTO PARTS | High Performance Garage</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;900&family=Inter:wght@100..900&display=swap" rel="stylesheet">
    
    <!-- Vendor CSS Files -->
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
    
    <!-- Main CSS -->
    <link href="{{ asset('css/moto.css') }}" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>
    <div class="moto-container">
        <!-- Header -->
        <nav id="header">
            <div class="logo" style="font-family: 'Orbitron', sans-serif;">MOTO PARTS</div>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="#produk">Spare Parts</a></li>
                @if (!Auth::check())
                    <li><a href="/admin">Login</a></li>
                    <li><a href="/register">Register</a></li>
                @else
                    <li><a href="/admin">Dashboard</a></li>
                    <li>
                        <form method="post" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" style="background:none; border:none; color:var(--text-main); cursor:pointer; text-transform:uppercase; font-size:0.85rem; letter-spacing:2px; font-weight: 700;">Logout</button>
                        </form>
                    </li>
                @endif
            </ul>
        </nav>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content" data-aos="fade-right">
                <span class="hero-tagline">Engineered for Performance</span>
                <h1 class="hero-title" style="font-family: 'Orbitron', sans-serif;">HIGH<br>PERFORMANCE</h1>
                <p class="hero-description">
                    Upgrade your ride with premium, genuine motorcycle spare parts. From racing exhausts to high-end braking systems, we have everything you need to dominate the road.
                </p>
                <div class="hero-actions">
                    <a href="#produk" class="cta-button">Browse Collection</a>
                </div>
            </div>

            <div class="hero-image-container" data-aos="zoom-out" data-aos-delay="200">
                <div class="glow-effect"></div>
                <!-- Note: Using the temporary absolute path or a placeholder if asset() isn't set up yet for this specific image -->
                <img src="/assets/img/moto-hero.png" alt="High Performance Parts" class="moto-img">
            </div>
        </section>

        <!-- Features Section -->
        <section class="features">
            <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-icon" style="font-size: 2.5rem;"><i data-lucide="shield-check"></i></div>
                <h3 class="feature-title">Genuine Quality</h3>
                <p class="feature-desc">100% original and certified parts from trusted global manufacturers.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon" style="font-size: 2.5rem;"><i data-lucide="gauge"></i></div>
                <h3 class="feature-title">Max Performance</h3>
                <p class="feature-desc">Engineered to push your machine to its absolute limits safely.</p>
            </div>
            <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon" style="font-size: 2.5rem;"><i data-lucide="wrench"></i></div>
                <h3 class="feature-title">Expert Support</h3>
                <p class="feature-desc">Professional technical guidance for all your installation needs.</p>
            </div>
        </section>

        <!-- Product Section -->
        <section id="produk" style="padding: 8rem 0;">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 style="font-family: 'Orbitron', sans-serif; font-size: 3rem; color: white;">Parts Catalog</h2>
                <div style="width: 80px; height: 5px; background: var(--primary-color); margin: 0 auto; border-top: 2px solid var(--primary-color);"></div>
            </div>

            <div class="row g-4">
                @foreach ($produk as $p)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="product-card">
                            <div class="product-image-wrapper">
                                <img src="/storage/{{ $p->image }}" class="img-fluid" alt="{{ $p->nama }}" style="max-height: 200px;">
                            </div>
                            <h4 class="product-title" style="font-family: 'Orbitron', sans-serif;">{{ $p->nama }}</h4>
                            <p style="color: var(--accent-color); font-weight: 800; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem;">{{ $p->tipe }}</p>
                            
                            @if($p->deskripsi)
                                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                    {{ $p->deskripsi }}
                                </p>
                            @endif

                            <p class="product-price">Rp. {{ number_format($p->harga, 0, ',', '.') }}</p>
                            
                            <div style="margin-top: auto;">
                                @if (Auth::check() && Auth::user()->role == 'Guest')
                                    <button type="button" class="cta-button w-100 py-3" data-bs-toggle="modal" data-bs-target="#ModalTambahpembelian{{ $p->kode }}">
                                        BUY NOW
                                    </button>
                                @else
                                    <a href="/admin/produks" class="cta-button w-100 py-3 text-center" style="display: block;">{{ Auth::check() ? 'EDIT PART' : 'Sign in to Purchase' }}</a>
                                @endif
                            </div>
                        </div>

                        <!-- Modal -->
                        <div class="modal fade" id="ModalTambahpembelian{{ $p->kode }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="background: #1a1a1a; border: 1px solid var(--primary-color); color: white;">
                                    <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                                        <h5 class="modal-title" style="font-family: 'Orbitron', sans-serif;">Confirm Order</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row align-items-center">
                                            <div class="col-md-5">
                                                <img src="/storage/{{ $p->image }}" class="img-fluid rounded" alt="{{ $p->nama }}">
                                            </div>
                                            <div class="col-md-7">
                                                <h3 style="font-family: 'Orbitron', sans-serif; font-size: 1.2rem;">{{ $p->nama }}</h3>
                                                <p class="text-muted small mb-2">{{ $p->jenis }} | {{ $p->tipe }}</p>
                                                
                                                @if($p->deskripsi)
                                                    <div class="mb-3" style="font-size: 0.85rem; color: rgba(255,255,255,0.7); line-height: 1.6; border-left: 2px solid var(--primary-color); padding-left: 1rem;">
                                                        {{ $p->deskripsi }}
                                                    </div>
                                                @endif

                                                <h4 style="color: var(--primary-color);">Rp. {{ number_format($p->harga, 0, ',', '.') }}</h4>
                                                
                                                <form action="/pembelian/storeinput" method="post" class="mt-4">
                                                    @csrf
                                                    <input type="hidden" name="kodeproduk" value="{{ $p->id }}">
                                                    <input type="hidden" name="harga" value="{{ $p->harga }}">
                                                    <div class="mb-3">
                                                        <label class="form-label small text-muted">Quantity</label>
                                                        <input type="number" name="banyak" value="1" min="1" max="{{ $p->stok }}" required class="form-control" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.2); color: white;">
                                                    </div>
                                                    <button type="submit" class="cta-button w-100">ORDER NOW</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Footer -->
        <footer style="padding: 4rem 0; border-top: 1px solid var(--glass-border); margin-top: 4rem;">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-4 mb-md-0">
                    <p style="font-size: 0.9rem; color: var(--text-muted);">&copy; {{ date('Y') }} MOTO PARTS. Performance for the Bold.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div style="display: flex; gap: 2rem; justify-content: center; justify-content: flex-end;">
                        <a href="#"><i data-lucide="instagram" style="color: white; width: 20px;"></i></a>
                        <a href="#"><i data-lucide="twitter" style="color: white; width: 20px;"></i></a>
                        <a href="#"><i data-lucide="youtube" style="color: white; width: 20px;"></i></a>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Vendor JS Files -->
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/aos/aos.js"></script>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic'
        });
    </script>
</body>
</html>
