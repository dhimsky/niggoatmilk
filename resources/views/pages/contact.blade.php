@extends('layouts.app')

@section('title', 'Kontak')
@section('meta_description', 'Hubungi tim NIG Dairy Manufacturing untuk konsultasi produksi maupun private label melalui NIG Milkworks.')

@section('content')

    <section class="page-header page-header-modern page-header-background bg-color-dark p-relative z-index-1 lazyload" style="background-image: url(assets/images/backgrounds/page-title-bg-1.png); background-size: cover; background-position: center;">
        <span class="custom-circle custom-circle-1 bg-color-light custom-circle-blur appear-animation" data-appear-animation="fadeInLeftShorter" data-appear-animation-delay="400"></span>
        <span class="custom-circle custom-circle-2 bg-color-primary appear-animation" data-appear-animation="zoomIn" data-appear-animation-delay="500"></span>
        <span class="custom-circle custom-circle-3 bg-color-primary appear-animation" data-appear-animation="zoomIn" data-appear-animation-delay="600"></span>
        <div class="container">
            <div class="row mt-5">
                <div class="col">
                    <ul class="breadcrumb breadcrumb-light custom-title-with-icon-primary d-block">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="active">Kontak</li>
                    </ul>
                    <h1 class="custom-text-10 font-weight-bold">Kontak Kami</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-details-section pd-t-120 pd-b-120">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-10">
                    <div class="contact__title">
                        <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration':2.0,'toggleActions':'play none none none'}">
                            <h3 class="text-color-dark font-weight-bold pb-2 mb-4">Mari Diskusikan Produk Dairy yang Ingin Anda Bangun.</h3>
                        </div>
                        <p class="text-4">Hubungi tim kami untuk konsultasi mengenai pengembangan produk, private label, maupun kebutuhan manufaktur susu kambing.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid pd-t-60">
            <div class="row">
                <div class="appear-animation block-appear-animation" data-appear-animation="blockSlide blockSlideToLeft" data-appear-animation-delay="1">
                    <div class="block-appear-animation-wrapper">
                        <div class="parallax m-0" data-plugin-parallax data-plugin-options="{'speed':1.5,'parallaxHeight':'100%','parallaxScale':true,'parallaxScaleInvert':true}" data-image-src="assets/images/contact-banner.jpg" style="min-height:350px; "></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact__form-section pd-b-100">
        <div class="container">
            <div class="row g-5 justify-content-between">

                <div class="col-lg-5">
                    <div class="dn-contact__content">
                        <h3 class="title">Partnership & Business Inquiry</h3>
                        <p>Kami siap membantu pengembangan produk dairy mulai dari formulasi, produksi hingga private label sesuai kebutuhan bisnis Anda.</p>

                        <div class="address">
                            <h6>Alamat</h6>
                            <span>{{ $siteSettings['address'] }}</span>
                        </div>

                        <div class="contact-info mt-4">
                            <h5>
                                <a href="mailto:{{ $siteSettings['email'] }}">{{ $siteSettings['email'] }}</a>
                            </h5>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp']) }}">
                                {{ $siteSettings['whatsapp'] }}
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="dn-contact__form" method="POST" action="{{ route('contact.store') }}">
                        @csrf

                        <div class="row g-3 g-xl-4">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Alamat Email" value="{{ old('email') }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="phone" class="form-control" placeholder="Nomor WhatsApp" value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="product_interest" class="form-control" placeholder="Produk yang Diminati" value="{{ old('product_interest') }}">
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-group">
                                    <textarea name="message" rows="7" class="form-control" placeholder="Jelaskan kebutuhan atau konsultasi yang ingin Anda diskusikan..." required>{{ old('message') }}</textarea>
                                </div>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="dn-link-btn btn-pill">
                                    Kirim Permintaan
                                    <span>
                                        <i class="fa-solid fa-arrow-right arry1"></i>
                                        <i class="fa-solid fa-arrow-right arry2"></i>
                                    </span>
                                </button>
                            </div>

                        </div>
                    </form>

                </div>

            </div>
        </div>
    </section>

@endsection
