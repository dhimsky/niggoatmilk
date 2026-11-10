@extends('layouts.app')

@section('title', 'Insight')
@section('meta_description', 'Insight & edukasi dari NIG Dairy Manufacturing seputar susu kambing, teknologi produksi, dan private label.')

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
                        <li class="active">Insight</li>
                    </ul>
                    <h1 class="custom-text-10 font-weight-bold">Insight</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="pd-t-100 pd-b-100 blog-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">

                    <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <h3 class="text-color-dark font-weight-bold custom-hero-font-2 pb-2 mb-4">
                            {{ $page->heading ?? 'Membangun kepercayaan melalui pengetahuan.' }}
                        </h3>
                    </div>

                    <p class="text-3 text-grey mb-0">
                        {{ $page->body ?? 'Ruang konten ini dapat diisi berita perusahaan, edukasi susu kambing, teknologi pabrik, kisah mitra, dan perkembangan layanan.' }}
                    </p>
                </div>
            </div>

            @if($categories->isNotEmpty())
                <div class="d-flex flex-wrap gap-2 mt-5">
                    <a href="{{ route('blog.index') }}" class="btn btn-modern {{ request('category') ? 'btn-outline-dark' : 'btn-dark' }} rounded-pill">Semua</a>

                    @foreach($categories as $category)
                        <a href="{{ route('blog.index', ['category' => $category]) }}"
                        class="btn btn-modern {{ request('category') === $category ? 'btn-dark' : 'btn-outline-dark' }} rounded-pill">
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="row g-4 pd-t-60">
                @forelse($posts as $post)
                    <div class="col-md-6 col-lg-4">
                        <div class="appear-animation block-appear-animation"
                            data-appear-animation="blockSlide blockSlideToLeft"
                            data-appear-animation-delay="{{ ($loop->index % 3) + 1 }}">

                            <div class="block-appear-animation-wrapper">
                                <div class="dn-blog-box">
                                    <div class="dn-blog-thumb">
                                        <a href="{{ route('blog.show', $post) }}">
                                            <img src="{{ $post->coverImageUrl() }}" loading="lazy" decoding="async" alt="{{ $post->title }}">
                                        </a>
                                    </div>

                                    <div class="dn-blog-content">
                                        <h4 class="text-color-dark">
                                            <a href="{{ route('blog.show', $post) }}">
                                                {{ $post->title }}
                                            </a>
                                        </h4>

                                        <span class="dn-blog-date">
                                            {{ $post->category }} • {{ optional($post->published_at)->translatedFormat('d M Y') }}
                                        </span>

                                        <p class="mt-3 text-grey">
                                            {{ Str::limit($post->excerpt, 100) }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-grey mb-0">Belum ada artikel yang dipublikasikan.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>

@endsection
