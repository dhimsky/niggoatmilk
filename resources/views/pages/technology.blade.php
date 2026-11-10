@extends('layouts.app')

@section('title', 'Teknologi Produksi')
@section('meta_description', 'Sistem kendali proses, sanitasi, quality gate, dan ketertelusuran batch pada fasilitas NIG Dairy Manufacturing.')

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
                        <li class="active">Teknologi</li>
                    </ul>
                    <h1 class="custom-text-10 font-weight-bold">Teknologi Produksi</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="pd-t-100 pd-b-50 bg-color-light testimonial-section">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-9 col-xl-8 col-xxl-6">
                    <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration':2.0,'toggleActions':'play none none none'}">
                        <h3 class="text-color-dark font-weight-bold custom-hero-font-2 mb-2">{{ $page->heading ?? 'Teknologi bukan sekadar mesin. Teknologi adalah sistem kendali.' }}</h3>
                    </div>
                </div>
            </div>

            <div class="row mrt-10">
                <div class="col appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                    <div>
                        <div>
                            <p class="text-color-dark text-4 line-height-8 mb-4">
                                {{ $page->body ?? 'NIG membangun kesan manufaktur modern melalui keterhubungan antara proses produksi, pengendalian mutu, sanitasi, dan dokumentasi batch.' }}
                            </p>

                            <p class="mb-0">
                                <strong class="text-color-dark font-unbounded">{{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }}</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                                <span class="text-grey text-2 text-uppercase">Process Control</span>
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Parameter Produksi</h4>
                                <p class="text-3-5 text-grey mb-4">Suhu, waktu, tahapan, dan status proses dicatat untuk membantu menjaga konsistensi hasil.</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="text-lg-start">
                                <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                                    <strong class="custom-highlight-text-1">02</strong>
                                </div>
                            </div>
                            <div class="p-relative z-index-1">
                                <span class="text-grey text-2 text-uppercase">Hygiene Control</span>
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Sanitasi &amp; CIP</h4>
                                <p class="text-3-5 text-grey mb-4">Program kebersihan peralatan dan area produksi dikelola melalui prosedur, jadwal, dan bukti pelaksanaan.</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="text-lg-start">
                                <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="400">
                                    <strong class="custom-highlight-text-1">03</strong>
                                </div>
                            </div>
                            <div class="p-relative z-index-1">
                                <span class="text-grey text-2 text-uppercase">Quality Control</span>
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Quality Gate</h4>
                                <p class="text-3-5 text-grey mb-4">Pemeriksaan dilakukan sejak bahan datang, proses berlangsung, hingga produk siap dilepas.</p>
                            </div>
                        </div>

                        <div class="col-lg-6 col-xl-3">
                            <div class="text-lg-start">
                                <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="600">
                                    <strong class="custom-highlight-text-1">04</strong>
                                </div>
                            </div>
                            <div class="p-relative z-index-1">
                                <span class="text-grey text-2 text-uppercase">Traceability</span>
                                <h4 class="text-light mb-3 text-6 ls-0 line-height-1">Batch Records</h4>
                                <p class="text-3-5 text-grey mb-4">Identitas bahan, proses, kemasan, dan hasil pemeriksaan dihubungkan untuk mendukung ketertelusuran.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="nig-section bg-color-dark text-color-light">
        <div class="container text-center" data-appear-animation="fadeInUpShorter">
            <h2 class="font-unbounded mb-3 text-light">Diskusikan kebutuhan produksi Anda bersama tim kami.</h2>
            <a href="{{ route('milkworks') }}" class="btn btn-modern btn-light rounded-pill px-4 py-3">{{ $page->cta_label ?? 'Ajukan Konsep Produk' }} →</a>
        </div>
    </section>

@endsection
