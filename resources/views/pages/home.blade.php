@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', $page->body ?? 'NIG Dairy Manufacturing — teknologi modern untuk susu kambing berkualitas.')

@section('content')

    <section id="home" class="p-relative border-0 bg-light overflow-hidden m-0">
        <div class="custom-hero-bg" data-milk-wave aria-hidden="true">
            <canvas class="milk-wave-canvas"></canvas>
            <div class="custom-hero-bg-overlay"></div>
        </div>
        <div class="container p-relative z-index-3 banner-style-one mt-4">
            <div class="row min-vh-100 align-items-center pd-t-100 pd-b-100">
                <div class="col-lg-8 text-center text-lg-start">
                    <div class="overflow-hidden mb-1">
                        <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration': 1.0, 'toggleActions': 'play none none none'}">
                            <h1 class="font-weight-normal positive-ls-3 text-4-5 line-height-1 line-height-sm-7 mb-0">{{ $page->eyebrow ?? 'Higienis · Terdokumentasi · Terukur' }}</h1>
                        </div>
                    </div>
                    <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <h1 class=" font-weight-bold custom-hero-font-1 pb-2 mb-4">{{ $page->heading ?? 'Teknologi Cerdas, Susu Berkualitas' }}</h1>
                    </div>
                    <div class="d-flex flex-wrap gap-3" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="300">
                        <p class="appear-animation" data-appear-animation="fadeInUpShorterPlus" data-appear-animation-delay="850" style="line-height: 1.3">
                            {{ $page->body ?? 'NIG Dairy Manufacturing memproduksi susu kambing berkualitas secara higienis dan terkendali, serta menghadirkan layanan private label melalui NIG Milkworks.' }}
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start"
                        data-appear-animation="fadeInUpShorter"
                        data-appear-animation-delay="300">

                        <a href="{{ route('products') }}"
                        class="btn btn-modern btn-dark rounded-pill px-4 py-3">
                            {{ $page->cta_label ?? 'Lihat Kapabilitas Produk' }} →
                        </a>

                        <a href="{{ route('milkworks') }}"
                        class="btn btn-modern btn-outline-dark rounded-pill px-4 py-3">
                            Jelajahi Layanan Maklon
                        </a>

                    </div>
                </div>
                <div class="col-lg-3 offset-lg-1">
                    <div class="banner-style-one-right">
                        <div class="dn-top">
                            <ul class="list-style-two">
                                <li>Goat Milk Focus <br>
                                    <p class="appear-animation mb-0" data-appear-animation="fadeInUpShorterPlus" data-appear-animation-delay="850" style="font-size: 14px">Positioning produk utama</p>
                                </li>
                                <li>Smart Batch Control <br>
                                    <p class="appear-animation mb-0" data-appear-animation="fadeInUpShorterPlus" data-appear-animation-delay="850" style="font-size: 14px">Data proses dan identitas batch</p>
                                </li>
                                <li>Private Label Ready <br>
                                    <p class="appear-animation mb-0" data-appear-animation="fadeInUpShorterPlus" data-appear-animation-delay="850" style="font-size: 14px">Dari formula hingga kemasan</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="parallax section section-text-light section-parallax section-center py-0 my-0" data-plugin-parallax data-plugin-options="{'speed': 1.5, 'scrollableParallax': true, 'scrollableParallaxMinWidth': 991, 'startOffset': 10, 'cssProperty': 'width', 'cssValueStart': 40, 'cssValueEnd': 100, 'cssValueUnit': 'vw'}" data-image-src="{{ asset('assets/images/backgrounds/bg-parallax-1.jpeg') }}">
        <div class="d-flex justify-content-center">
            <div class="scrollable-parallax-wrapper">
                <div class="container py-5 my-5">
                    <div class="row justify-content-center py-5 my-5">
                        <div class="col-lg-12 py-5 my-5 text-center">
                            <h1 class="mb-3 font-weight-bold custom-hero-font-2 text-center">Wujudkan Produk Susu Kambing Bersama Kami</h1>
                            <h4 class="mb-0 font-weight-semi-bold custom-hero-font-5 text-center mx-auto">Dari pengembangan formulasi hingga produksi skala komersial, NIG Dairy Manufacturing siap menjadi mitra manufaktur terpercaya untuk menghadirkan produk yang berkualitas dan siap bersaing di pasar.</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pd-t-100 pd-b-100 bg-color-dark project-section">
        <div class="container">

            <div class="row mb-5 align-items-center">
                <div class="col-lg-7">
                    <h2 class="text-color-light font-weight-bold mt-2">
                        Solusi Produk Susu Kambing untuk Berbagai Kebutuhan
                    </h2>
                    <p class="text-color-light opacity-7 mb-0">
                        Dari susu bubuk hingga formulasi khusus, kami membantu brand
                        mengembangkan produk berkualitas melalui proses manufaktur yang
                        higienis dan terstandarisasi.
                    </p>
                </div>

                <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
                    <div class="d-flex justify-content-lg-end justify-content-center flex-wrap gap-2">
                        <button class="nig-filter-chip is-active text-light" data-filter="all">
                            Semua
                        </button>
                        @foreach($categories as $category)
                            <button
                                class="nig-filter-chip text-light"
                                data-filter="{{ $category }}">
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row g-4">

                @forelse($products as $product)

                    <div
                        class="col-lg-4 col-md-6"
                        data-product-category="{{ $product->category }}">
                        <div
                            class="dn-project-box overflow-hidden appear-animation block-appear-animation"
                            data-appear-animation="blockSlide blockSlideLight blockSlideToRight">
                            <div class="block-appear-animation-wrapper">
                                <a href="{{ route('products',$product->slug) }}">
                                    <div class="dn-project-thumb overflow-hidden">
                                        @if($product->icon)
                                            <img
                                                src="{{ asset('public/storage/'.$product->icon) }}" loading="lazy" decoding="async"
                                                class="w-100"
                                                alt="{{ $product->title }}">
                                        @else
                                            <img
                                                src="{{ $product->iconUrl() }}" loading="lazy" decoding="async"
                                                class="w-100"
                                                alt="{{ $product->title }}">
                                        @endif
                                    </div>
                                    <div class="dn-project-content">
                                        <h4 class="text-color-light">
                                            {{ $product->title }}
                                        </h4>
                                        <span class="dn-project-date text-color-light">
                                            {{ $product->category }}
                                            <i class="bi bi-dash"></i>Higienis & Berkualitas
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-color-light">
                            Belum ada produk yang ditambahkan.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="pd-t-100 pd-b-100 bg-color-grey service-section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-9 col-xl-7 col-xxl-6">
                    <div class="gsap-text-wrapper"
                        data-gsap-text-anim-1
                        data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <h3 class="text-color-dark font-weight-bold custom-hero-font-2 pb-2 mb-4">
                            Keunggulan Manufaktur Kami
                        </h3>
                    </div>
                    <p class="text-3 text-color-default opacity-8 mb-0">
                        Setiap produk dikembangkan melalui proses yang terukur, higienis, dan terdokumentasi untuk memastikan kualitas yang konsisten serta memenuhi kebutuhan setiap brand.
                    </p>
                </div>
            </div>
            <div class="row g-4 pd-t-60">
                <div class="col-md-6 col-lg-4 col-xxl-3">
                    <div class="appear-animation block-appear-animation"
                        data-appear-animation="blockSlide blockSlideToLeft">
                        <div class="block-appear-animation-wrapper">
                            <div class="dn-service-box">
                                <div class="dn-iconbox-icon">
                                    <i class="bi bi-bezier2"></i>
                                </div>
                                <div class="dn-iconbox-data">
                                    <div class="dn-iconbox-data-wrapper">
                                        <h4>Formula Development</h4>
                                        <p>
                                            Pengembangan formulasi yang mempertimbangkan rasa,
                                            tekstur, nilai gizi, dan efisiensi biaya sesuai
                                            kebutuhan produk Anda.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 col-xxl-3">
                    <div class="appear-animation block-appear-animation"
                        data-appear-animation="blockSlide blockSlideToLeft"
                        data-appear-animation-delay="150">
                        <div class="block-appear-animation-wrapper">
                            <div class="dn-service-box">
                                <div class="dn-iconbox-icon">
                                    <i class="bi bi-gear-fill"></i>
                                </div>
                                <div class="dn-iconbox-data">
                                    <div class="dn-iconbox-data-wrapper">
                                        <h4>Controlled Processing</h4>
                                        <p>
                                            Proses produksi yang terukur dan terdokumentasi untuk menjaga kualitas serta konsistensi setiap produk.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 col-xxl-3">
                    <div class="appear-animation block-appear-animation"
                        data-appear-animation="blockSlide blockSlideToLeft"
                        data-appear-animation-delay="300">
                        <div class="block-appear-animation-wrapper">
                            <div class="dn-service-box">
                                <div class="dn-iconbox-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>
                                <div class="dn-iconbox-data">
                                    <div class="dn-iconbox-data-wrapper">
                                        <h4>Hygiene System</h4>
                                        <p>
                                            Sistem kebersihan yang mencakup area produksi,
                                            personel, serta sanitasi untuk menjaga keamanan
                                            dan kualitas produk.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 col-xxl-3">
                    <div class="appear-animation block-appear-animation"
                        data-appear-animation="blockSlide blockSlideToLeft"
                        data-appear-animation-delay="450">
                        <div class="block-appear-animation-wrapper">
                            <div class="dn-service-box">
                                <div class="dn-iconbox-icon">
                                    <i class="bi bi-box-seam-fill"></i>
                                </div>
                                <div class="dn-iconbox-data">
                                    <div class="dn-iconbox-data-wrapper">
                                        <h4>Private Label</h4>
                                        <p>
                                            Layanan maklon lengkap untuk membantu Anda
                                            menghadirkan produk susu kambing dengan merek
                                            sendiri, siap dipasarkan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="gsap-section-scale ">
        <div class="custom-section-1-box bg-light custom-border-radius-1 w-100 h-100 p-relative border border-dark">
            <div class="container py-5">
                <div class="row align-items-center">
                    <div class="col-xl-8">
                        <div class="overflow-hidden">
                            <div class="appear-animation"
                                data-appear-animation="fadeInUpShorter">
                                <span class="text-uppercase text-2 font-weight-semibold letter-spacing-2 text-dark">
                                    Corporate Manufacturing Brand
                                </span>
                            </div>
                            <div class="appear-animation" data-appear-animation="maskUp">
                                <h3 class="custom-font-1">
                                    Identitas Manufaktur untuk
                                    <span class="custom-word-highlight-1 d-inline-block p-relative">
                                        <span class="p-relative z-index-2">
                                            Industri Dairy
                                        </span>
                                    </span>
                                </h3>
                            </div>
                        </div>
                        <div class="appear-animation"
                            data-appear-animation="fadeInUpShorter"
                            data-appear-animation-delay="300">
                            <a href="{{ route('technology') }}"
                                class="btn btn-dark btn-modern btn-rounded">
                                Lihat Teknologi Produksi
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-4 pt-4 pt-xl-0">
                        <p class="text-4 mb-0">
                            {{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }}
                            merupakan identitas manufaktur untuk produksi susu kambing,
                            pengendalian proses, quality system,
                            dan kemitraan industri.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="gsap-section-scale">
        <div class="custom-section-1-box bg-dark custom-border-radius-1 w-100 h-100 p-relative">
            <div class="container py-5">
                <div class="row align-items-center">
                    <div class="col-xl-8">
                        <div class="overflow-hidden">
                            <div class="appear-animation" data-appear-animation="maskUp">
                                <span class="text-uppercase text-2 font-weight-semibold letter-spacing-2 text-white">
                                    Private Label & Maklon Dairy Services
                                </span>
                                <h3 class="custom-font-1 text-white">
                                    Bangun Produk
                                    <span class="custom-word-highlight-1 d-inline-block p-relative">
                                        <span class="p-relative z-index-2">
                                            Private Label
                                        </span>
                                    </span>
                                    Anda
                                </h3>
                            </div>
                        </div>
                        <div class="appear-animation"
                            data-appear-animation="fadeInUpShorter"
                            data-appear-animation-delay="300">
                            <a href="{{ route('milkworks') }}"
                                class="btn btn-light btn-modern btn-rounded">
                                Mulai Pengembangan Produk
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-4 pt-4 pt-xl-0">
                        <p class="text-4 mb-0 text-white">
                            Layanan private label dan maklon untuk membantu brand
                            mengembangkan formula, kemasan,
                            proses produksi,
                            hingga produk siap dipasarkan.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-1">
        <div class="row pt-5 mt-3">
            <div class="col text-center">
                <h3 class="text-7 text-transform-none font-weight-semibold my-4 pt-3 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="250">Dipercaya Oleh Berbagai Brand Besar</h3>
            </div>
        </div>
    </div>
    <div class="appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="350">
        <div class="marquee custom-marquee-1 pt-4 d-flex" data-duration="40000" data-gap="10" data-duplicated="true" data-startVisible="true">
            <div class="d-flex align-items-center" data-clone-element="2">
                <div class="px-5 py-1">
                    <img src="{{ asset('assets/images/brands/logo-8.png') }}" loading="lazy" decoding="async" alt="logo-1" class="img-fluid" style="max-width: 90px;">
                </div>
                <div class="px-5 py-1">
                    <img src="{{ asset('assets/images/brands/logo-9.png') }}" loading="lazy" decoding="async" alt="logo-2" class="img-fluid" style="max-width: 140px;">
                </div>
                <div class="px-5 py-1">
                    <img src="{{ asset('assets/images/brands/logo-10.png') }}" loading="lazy" decoding="async" alt="logo-3" class="img-fluid" style="max-width: 140px;">
                </div>
                <div class="px-5 py-1">
                    <img src="{{ asset('assets/images/brands/logo-11.png') }}" loading="lazy" decoding="async" alt="logo-4" class="img-fluid" style="max-width: 140px;">
                </div>
                <div class="px-5 py-1">
                    <img src="{{ asset('assets/images/brands/logo-12.png') }}" loading="lazy" decoding="async" alt="logo-5" class="img-fluid" style="max-width: 100px;">
                </div>
                <div class="px-5 py-1">
                    <img src="{{ asset('assets/images/brands/logo-13.png') }}" loading="lazy" decoding="async" alt="logo-6" class="img-fluid" style="max-width: 100px;">
                </div>
            </div>
        </div>
    </div>

    @if ($latestPosts->isNotEmpty())
    <section class="pd-t-100 pd-b-100 blog-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="gsap-text-wrapper"
                        data-gsap-text-anim-1
                        data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <h3 class="text-color-dark font-weight-bold custom-hero-font-2 pb-2 mb-4">
                            Membangun Kepercayaan Melalui Pengetahuan
                        </h3>
                    </div>
                    <p class="text-3 opacity-7 mb-0">
                        Temukan wawasan seputar industri susu kambing, inovasi produk,
                        proses manufaktur, serta berbagai informasi yang membantu Anda
                        membangun produk berkualitas.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end align-self-end mt-4 mt-lg-0">
                    <a href="{{ route('blog.index') }}"
                        class="dn-link-btn">
                        Lihat Semua Artikel
                        <span>
                            <i class="fa-solid fa-arrow-right arry1"></i>
                            <i class="fa-solid fa-arrow-right arry2"></i>
                        </span>
                    </a>
                </div>
            </div>
            <div class="row g-4 pd-t-60">
                @foreach($latestPosts as $post)
                    <div class="col-md-6 col-lg-4">
                        <div class="appear-animation block-appear-animation"
                            data-appear-animation="blockSlide blockSlideToLeft"
                            data-appear-animation-delay="{{ $loop->iteration * 100 }}">
                            <div class="block-appear-animation-wrapper">
                                <div class="dn-blog-box">
                                    <div class="dn-blog-thumb">
                                        <a href="{{ route('blog.show', $post) }}">
                                            <img
                                                src="{{ $post->coverImageUrl() }}" loading="lazy" decoding="async"
                                                alt="{{ $post->title }}">
                                        </a>
                                    </div>
                                    <div class="dn-blog-content">
                                        <span class="dn-blog-date">
                                            {{ $post->category }}
                                            •
                                            {{ $post->published_at?->format('d M Y') ?? $post->created_at->format('d M Y') }}
                                        </span>
                                        <h4 class="text-color-dark">
                                            <a href="{{ route('blog.show', $post) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h4>
                                        <p class="mt-2 opacity-7">
                                            {{ Str::limit($post->excerpt, 90) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="nig-section nig-cta-wave">
        <div class="milk-wave-bg" data-milk-wave aria-hidden="true">
            <canvas class="milk-wave-canvas"></canvas>
        </div>
        <div class="container text-center" data-appear-animation="fadeInUpShorter">
            <span class="nig-badge-pill">Partnership</span>
            <h2 class="font-unbounded mb-3">Bangun produk dairy Anda bersama NIG.</h2>
            <p class="opacity-90 col-lg-8 mx-auto mb-4">Sampaikan jenis produk, target konsumen, ukuran kemasan, estimasi volume awal, kisaran harga jual, dan target peluncuran untuk memulai diskusi.</p>
            <a href="{{ route('contact') }}" class="btn btn-modern btn-dark rounded-pill px-4 py-3">Kirim Permintaan Konsultasi →</a>
        </div>
    </section>

@endsection