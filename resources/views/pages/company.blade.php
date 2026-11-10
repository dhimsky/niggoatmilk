@extends('layouts.app')

@section('title', 'Perusahaan')
@section('meta_description', 'Tentang PT Nusatama Indolacto Gemilang — perusahaan induk NIG Dairy Manufacturing dan NIG Milkworks.')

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
                        <li class="active">Perusahaan</li>
                    </ul>
                    <h1 class="custom-text-10 font-weight-bold">Tentang Perusahaan</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="gsap-section-scale custom-section-1">
        <div class="custom-section-1-box custom-border-radius-1 w-100 h-100 p-relative">
            <div class="container py-5">
                <div class="row text-center text-xl-start align-items-center">
                    <div class="col-xl-8">
                        <div class="overflow-hidden">
                            <div class="appear-animation" data-appear-animation="fadeInUpShorter">
                            </div>
                            <div class="appear-animation" data-appear-animation="maskUp" data-appear-animation-delay="200">
                                <h3 class="custom-font-1 text-dark mt-3">{{ $page->heading ?? 'Dairy manufacturing yang dibangun untuk kepercayaan.' }}</h3>
                            </div>
                        </div>

                        <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="500">
                            <a href="{{ route('contact') }}" class="btn btn-modern btn-effect-4 btn-rounded btn-dark text-transform-none text-3 font-weight-medium mt-2 mb-2 z-index-2 p-relative">
                                Hubungi Kami <i class="fas fa-arrow-right rotate-l-45 ms-2"></i>
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-4 pt-5 pt-xl-0">
                        <div class="appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="800">
                            @if($page->subheading)
                                <p class="fw-semibold mb-3 text-color-dark">{{ $page->subheading }}</p>
                            @endif

                            @foreach(explode("\n\n", $page->body ?? '') as $paragraph)
                                @if(trim($paragraph) !== '')
                                    <p class="text-4 mb-3 text-color-dark opacity-8">{{ trim($paragraph) }}</p>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-dark pt-5">
        <div class="container py-4 py-lg-5">
            <div class="row text-center text-lg-start py-lg-5">
                <div class="col pb-4 pt-4 mt-5">
                    <div class="row">

                        <div class="col-lg-6 col-xl-3">
                            <div class="text-lg-start">
                                <div class="appear-animation" data-appear-animation="fadeInUpShorter">
                                    <strong class="custom-highlight-text-1">01</strong>
                                </div>
                            </div>
                            <div class="p-relative z-index-1">
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Corporate Manufacturing</h4>
                                <p class="text-3-5 text-grey mb-4 pe-4">
                                    {{ $siteSettings['brand_manufacturing'] ?? 'NIG Dairy Manufacturing' }} untuk kapabilitas manufaktur, pengendalian proses, dan kemitraan industri B2B.
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="text-lg-start">
                                <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                                    <strong class="custom-highlight-text-1">02</strong>
                                </div>
                            </div>
                            <div class="p-relative z-index-1">
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Maklon & Private Label</h4>
                                <p class="text-3-5 text-grey mb-4 pe-4">
                                    {{ $siteSettings['brand_milkworks'] ?? 'NIG Milkworks' }} membantu pengembangan formula, produksi, hingga komersialisasi produk pelanggan.
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="text-lg-start">
                                <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
                                    <strong class="custom-highlight-text-1">03</strong>
                                </div>
                            </div>
                            <div class="p-relative z-index-1">
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Goat Milk Expertise</h4>
                                <p class="text-3-5 text-grey mb-4 pe-4">
                                    Berfokus pada pengembangan dan formulasi produk berbasis susu kambing dengan standar kualitas yang konsisten.
                                </p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="text-lg-start">
                                <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="600">
                                    <strong class="custom-highlight-text-1">04</strong>
                                </div>
                            </div>
                            <div class="p-relative z-index-1">
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Data-Driven Control</h4>
                                <p class="text-3-5 text-grey mb-4 pe-4">
                                    Monitoring proses produksi, batch, mutu, dan kualitas produk melalui sistem yang terdokumentasi.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="nig-section nig-cta-wave">
        <div class="milk-wave-bg" data-milk-wave aria-hidden="true">
            <canvas class="milk-wave-canvas"></canvas>
        </div>
        <div class="container text-center" data-appear-animation="fadeInUpShorter">
            <h2 class="font-unbounded mb-3">Ingin tahu lebih jauh tentang kapabilitas produksi kami?</h2>
            <a href="{{ route('technology') }}" class="btn btn-modern btn-light rounded-pill px-4 py-3">Lihat Teknologi Produksi →</a>
        </div>
    </section>

@endsection
