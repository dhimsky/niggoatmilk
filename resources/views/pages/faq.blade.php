@extends('layouts.app')

@section('title', 'Pertanyaan Umum (FAQ)')
@section('meta_description', 'Informasi awal untuk calon mitra NIG Dairy Manufacturing dan NIG Milkworks.')

@section('content')

    <section class="page-header page-header-modern page-header-background bg-color-dark p-relative z-index-1 lazyload" style="background-image: url({{ asset('assets/images/backgrounds/page-title-bg-1.png') }}); background-size: cover; background-position: center;">
        <span class="custom-circle custom-circle-1 bg-color-light custom-circle-blur appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="400"></span>
        <span class="custom-circle custom-circle-2 bg-color-primary appear-animation" data-appear-animation="zoomIn" data-appear-animation-delay="500"></span>
        <span class="custom-circle custom-circle-3 bg-color-primary appear-animation" data-appear-animation="zoomIn" data-appear-animation-delay="600"></span>
        <div class="container">
            <div class="row mt-5">
                <div class="col">
                    <ul class="breadcrumb breadcrumb-light custom-title-with-icon-primary d-block">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">FAQs</li>
                    </ul>
                    <h1 class="custom-text-10 font-weight-bold">FAQs</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="faqs-section pd-t-100 pd-b-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <div class="accordion-area accordion" id="faqAccordion">
                        @forelse($faqs as $faq)
                            <div class="accordion-card style2 {{ $loop->first ? 'active' : '' }}">
                                <div class="accordion-header" id="heading{{ $loop->index }}">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->index }}" aria-expanded="{{ $loop->first ? 'true' : 'false' }}" aria-controls="collapse{{ $loop->index }}">
                                        {{ $faq->question }}
                                    </button>
                                </div>
                                <div id="collapse{{ $loop->index }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="heading{{ $loop->index }}" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        <p class="faq-text mb-0">{{ $faq->answer }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center">
                                <p class="opacity-75 mb-0">Belum ada pertanyaan yang ditambahkan.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pd-t-0 pd-b-0 creative-studio-marquee">
        <div class="container-fluid pd-0 overflow-hidden">
            <div class="clearfix marquee-wrap">
                <div class="marquee" data-duration="9000" data-gap="10" data-duplicated="true" data-startVisible="true">
                    <h3 class="text-9 text-color-light m-0 py-2">
                        <i class="fas fa-asterisk"></i>
                        NIG Dairy Manufacturing • Teknologi Produksi • Private Label • Formula Development • Quality Control • Higienis • Konsisten • Terpercaya
                    </h3>
                </div>
            </div>
        </div>
    </section>

    <section class="nig-section bg-color-dark text-color-light">
        <div class="container text-center" data-appear-animation="fadeInUpShorter">
            <h2 class="font-unbounded mb-3 text-light">Masih ada pertanyaan lain?</h2>
            <a href="{{ route('contact') }}" class="btn btn-modern btn-light rounded-pill px-4 py-3">Hubungi Tim Kami →</a>
        </div>
    </section>

@endsection
