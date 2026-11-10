@extends('layouts.app')

@section('title', 'NIG Milkworks — Maklon & Private Label')
@section('meta_description', 'NIG Milkworks membantu brand owner membangun produk private label dairy dari konsep hingga siap dipasarkan.')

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
                        <li class="active">Milkworks</li>
                    </ul>
                    <h1 class="custom-text-10 font-weight-bold">NIG Milkworks</h1>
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
                            <div class="appear-animation" data-appear-animation="maskUp">
                                <h3 class="custom-font-1">{{ $page->heading ?? 'Kami produksi. Anda membangun mereknya.' }}</h3>
                            </div>
                        </div>

                        @if($page->subheading)
                            <p class="text-4 fw-semibold mt-0 mb-0 appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="150">{{ $page->subheading }}</p>
                        @endif

                        <div class="appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="500">
                            <a href="{{ route('contact') }}" class="btn btn-modern btn-effect-4 btn-rounded btn-dark text-transform-none text-3 font-weight-medium mt-4 mb-2">{{ $page->cta_label ?? 'Ajukan Konsep Produk' }} <i class="fas fa-arrow-right rotate-l-45 ms-2"></i></a>
                        </div>
                    </div>

                    <div class="col-xl-4 pt-5 pt-xl-0">
                        <div class="appear-animation" data-appear-animation="fadeIn" data-appear-animation-delay="300">
                            @foreach(explode("\n\n", $page->body ?? '') as $paragraph)
                                @if(trim($paragraph) !== '')
                                    <p class="text-4 mb-3 text-color-dark">{{ trim($paragraph) }}</p>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $steps = [
            [
                'no' => 'STEP 01',
                'title' => 'Product Brief',
                'desc' => 'Menetapkan target konsumen, konsep, kisaran harga, dan kebutuhan pasar.',
                'items' => ['Target Konsumen', 'Konsep Produk', 'Analisis Pasar']
            ],
            [
                'no' => 'STEP 02',
                'title' => 'Formula & Sample',
                'desc' => 'Mengembangkan formula, evaluasi rasa, tekstur, serta kesesuaian biaya.',
                'items' => ['Formulasi', 'Sample Produk', 'Evaluasi Rasa']
            ],
            [
                'no' => 'STEP 03',
                'title' => 'Cost & Packaging',
                'desc' => 'Menyusun simulasi HPP, volume produksi, ukuran, dan material kemasan.',
                'items' => ['HPP', 'Kemasan', 'Volume Produksi']
            ],
            [
                'no' => 'STEP 04',
                'title' => 'Production Readiness',
                'desc' => 'Menyiapkan formula final, material, dokumen, jadwal, dan parameter batch.',
                'items' => ['Dokumen', 'Material', 'Jadwal Produksi']
            ],
            [
                'no' => 'STEP 05',
                'title' => 'Manufacturing',
                'desc' => 'Produksi, pengendalian proses, pengemasan, serta pencatatan batch.',
                'items' => ['Produksi', 'Quality Control', 'Batch Record']
            ],
            [
                'no' => 'STEP 06',
                'title' => 'Release & Scale-Up',
                'desc' => 'Evaluasi hasil, kesiapan distribusi, dan rencana peningkatan volume.',
                'items' => ['Distribusi', 'Evaluasi', 'Scale Up']
            ],
        ];
    @endphp

    <section id="extra" class="section border-0 bg-color-grey m-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mb-5">
                    <h3 class="font-weight-bold">Tahapan Pengembangan Produk</h3>
                    <p class="text-4 opacity-75 mb-0">Mulai dari ide produk hingga siap diproduksi dan dipasarkan melalui proses yang terstruktur.</p>
                </div>
            </div>

            @foreach($steps as $step)
                <div class="row mb-5 align-items-start appear-animation" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="{{ $loop->index * 100 }}">
                    <div class="col-lg-3">
                        <span class="custom-date-1 text-color-dark font-weight-bold">{{ $step['no'] }}</span>
                    </div>

                    <div class="col-lg-6 mt-3 mt-lg-0">
                        <p class="custom-font-1 text-8 font-weight-semi-bold text-color-dark font-unbounded mb-3">
                            {{ $step['title'] }}
                        </p>
                        <p class="text-4 line-height-7 pe-lg-5 mb-0">
                            {{ $step['desc'] }}
                        </p>
                    </div>

                    <div class="col-lg-3 mt-4 mt-lg-0">
                        <ul class="list-unstyled custom-list-1 text-4">
                            @foreach($step['items'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach

        </div>
    </section>

    <section class="nig-section bg-color-dark text-color-light">
        <div class="container text-center" data-appear-animation="fadeInUpShorter">
            <h2 class="font-unbounded mb-3 text-light">Siap membangun produk susu kambing dengan merek Anda sendiri?</h2>
            <a href="{{ route('contact') }}" class="btn btn-modern btn-light rounded-pill px-4 py-3">Ajukan Konsep Produk →</a>
        </div>
    </section>

@endsection
