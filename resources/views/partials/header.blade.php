@php
    $navItems = [
        // ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Perusahaan', 'route' => 'company'],
        ['label' => 'Produk', 'route' => 'products'],
        // ['label' => 'Teknologi', 'route' => 'technology'],
        // ['label' => 'NIG Milkworks', 'route' => 'milkworks'],
        ['label' => 'Insight', 'route' => 'blog.index'],
        ['label' => 'Kontak', 'route' => 'contact'],
    ];
@endphp
<header id="header" class="header-transparent header-effect-shrink" data-plugin-options="{'stickyEnabled': true, 'stickyEffect': 'shrink', 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': false, 'stickyChangeLogo': true, 'stickyStartAt': 30, 'stickyHeaderContainerHeight': 70}">
    <div class="header-body border-top-0 header-body-bottom-border">
        <div class="header-container container">
            <div class="header-row">
                <div class="header-column">
                    <div class="header-row">
                        <div class="header-logo">
                            <a href="{{ route('home') }}" class="header-logo-text header-logo-img" aria-label="{{ $siteSettings['brand_manufacturing'] ?? 'NIG Dairy' }}">
                                {{-- Letakkan logo di public/assets/img/logo.png. Jika file belum ada, teks otomatis tampil sebagai cadangan. --}}
                                <img src="{{ asset('assets/images/logo-header.png') }}" alt="{{ $siteSettings['brand_manufacturing'] ?? 'NIG Dairy' }}" class="header-logo-image" height="44" decoding="async" onerror="this.closest('a').classList.add('logo-missing')">
                                <span class="brand-name">{{ $siteSettings['brand_manufacturing'] ?? 'NIG ' }}</span>
                                <span class="brand-tagline">{{ $siteSettings['tagline'] ?? 'Dairy Technology & Manufacturing' }}</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="header-column justify-content-end">
                    <div class="header-row">
                        <div class="header-nav header-nav-links order-2 order-lg-1">
                            <div class="header-nav-main header-nav-main-clone-items header-nav-main-slide header-nav-main-square header-nav-main-effect-2 header-nav-main-sub-effect-1">
                                <nav class="collapse" id="nigMainNav">
                                    <div class="nig-nav-head d-lg-none">
                                        <span class="nig-nav-title">Menu</span>
                                        <button type="button" class="nig-nav-close" data-bs-toggle="collapse" data-bs-target=".header-nav-main nav" aria-label="Tutup menu"><i class="fas fa-times"></i></button>
                                    </div>
                                    <ul class="nav nav-pills" id="mainNav">
                                        @foreach ($navItems as $item)
                                            <li>
                                                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['route']) || (($item['route'] === 'blog.index') && request()->routeIs('blog.show')) ? 'active' : '' }}">{{ $item['label'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </nav>
                            </div>
                            <button class="btn header-btn-collapse-nav" data-bs-toggle="collapse" data-bs-target=".header-nav-main nav">
                                <i class="fas fa-bars"></i>
                            </button>
                        </div>
                        <div class="header-nav-features header-nav-features-no-border header-nav-features-lg-show-border order-1 order-lg-2">
                            <div class="header-nav-feature d-none d-lg-inline-flex">
                                <a href="{{ route('contact') }}" class="btn btn-modern btn-dark rounded-pill px-4">Mulai Produk Anda</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>