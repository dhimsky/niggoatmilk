@extends('layouts.app')

@section('title', 'Kapabilitas Produk')
@section('meta_description', 'Portofolio kapabilitas produk NIG Dairy Manufacturing berbasis susu kambing untuk berbagai segmen pasar.')

@section('content')
    <section class="p-relative border-0 bg-light overflow-hidden m-0 page-header page-header-modern page-header-background z-index-1 lazyload"">
        <div class="custom-hero-bg" data-milk-wave aria-hidden="true">
            <canvas class="milk-wave-canvas"></canvas>
            <div class="custom-hero-bg-overlay"></div>
        </div>
        <span class="custom-circle custom-circle-1 bg-color-light custom-circle-blur appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="400"></span>
        <span class="custom-circle custom-circle-2 bg-color-primary appear-animation" data-appear-animation="zoomIn" data-appear-animation-delay="500"></span>
        <span class="custom-circle custom-circle-3 bg-color-primary appear-animation" data-appear-animation="zoomIn" data-appear-animation-delay="600"></span>
        <div class="container">
            <div class="row mt-5">
                <div class="col">
                    <ul class="breadcrumb breadcrumb-light custom-title-with-icon-primary d-block">
                        <li><a style="color: #1D185B !important" href="{{ route('home') }}">Home</a></li>
                        <li class="active">Produk</li>
                    </ul>
                    <h1 class="custom-text-10 font-weight-bold">Produk</h1>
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
                                        <p >{{ $product->description }}</p>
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

    <section class="nig-section nig-cta-wave">
        <div class="milk-wave-bg" data-milk-wave aria-hidden="true">
            <canvas class="milk-wave-canvas"></canvas>
        </div>
        <div class="container text-center" data-appear-animation="fadeInUpShorter">
            <h2 class="font-unbounded mb-3">Ingin mengembangkan produk dengan merek Anda sendiri?</h2>
            <a href="{{ route('milkworks') }}" class="btn btn-modern btn-light rounded-pill px-4 py-3">{{ $page->cta_label ?? 'Mulai Pengembangan Produk' }} →</a>
        </div>
    </section>

@endsection
