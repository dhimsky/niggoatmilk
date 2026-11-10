@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt ?? mb_substr(strip_tags($post->content), 0, 150))

@section('content')

    <section class="blog-detials-section pd-t-120 pd-b-120 mt-3">
    <div class="container">
        <div class="row justify-content-center pd-b-60">
            <div class="col-xl-9">
                <div class="blog___title">
                    <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration':2.0}">
                        <h1 class="text-color-dark font-weight-bold pb-2 mb-4">{{ $post->title }}</h1>
                    </div>
                </div>

                <div class="meta-box">
                    <ul class="custom-ul meta-info d-flex flex-wrap">
                        <li><span>{{ optional($post->published_at)->translatedFormat('d F Y') }}</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="appear-animation block-appear-animation" data-appear-animation="blockSlide blockSlideToLeft">
            <div class="block-appear-animation-wrapper">
                <img src="{{ $post->coverImageUrl() }}" loading="lazy" decoding="async" class="w-100 rounded-4" alt="{{ $post->title }}">
            </div>
        </div>

        <div class="row justify-content-center mrt-60">
            <div class="col-xl-9">
                <div class="blog___body">
                    @foreach(explode("\n",$post->content) as $paragraph)
                        @if(trim($paragraph))
                            <p>{{ trim($paragraph) }}</p>
                        @endif
                    @endforeach
                </div>

                <div class="mt-5 pt-4 border-top">
                    <a href="{{ route('blog.index') }}" class="dn-link-btn">
                        ← Kembali ke Insight
                        <span>
                            <i class="fa-solid fa-arrow-right arry1"></i>
                            <i class="fa-solid fa-arrow-right arry2"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@if($related->isNotEmpty())
<section class="dn___blog___section pd-b-120">
    <div class="container">

        <div class="row">
            <div class="col-12">
                <div class="dn___header pd-b-60">
                    <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration':2.0}">
                        <h3 class="text-color-dark font-weight-bold font-size-50">
                            Artikel Terkait
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @foreach($related as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="appear-animation block-appear-animation" data-appear-animation="blockSlide blockSlideToLeft" data-appear-animation-delay="{{ $loop->iteration }}">
                        <div class="block-appear-animation-wrapper">

                            <div class="dn-blog-box">

                                <div class="dn-blog-thumb">
                                    <a href="{{ route('blog.show',$item) }}">
                                        <img src="{{ $item->coverImageUrl() }}" loading="lazy" decoding="async" alt="{{ $item->title }}">
                                    </a>
                                </div>

                                <div class="dn-blog-content">
                                    <h4 class="text-color-dark">
                                        <a href="{{ route('blog.show',$item) }}">
                                            {{ $item->title }}
                                        </a>
                                    </h4>

                                    <span class="dn-blog-date">
                                        {{ optional($item->published_at)->translatedFormat('d M Y') }}
                                    </span>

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

@endsection
