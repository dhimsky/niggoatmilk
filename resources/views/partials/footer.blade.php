<footer class="pd-t-100 pd-b-100 bg-color-dark footer-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="footer-widgets-wrapper pd-b-60">
                    <div class="gsap-text-wrapper overflow-hidden" data-gsap-text-anim-1 data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <div class="footer-widgets contact text-color-light" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                            <h4 class="widget-title footer-logo-img text-color-light">
                                <img src="{{ asset('assets/images/logo-footer.png') }}"
                                    alt="{{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }}"
                                    class="footer-logo-image" height="48" loading="lazy" decoding="async"
                                    onerror="this.closest('.footer-logo-img').classList.add('logo-missing')">
                                <span class="footer-logo-text font-unbounded">{{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }}</span>
                            </h4>
                            <p class="address">{{ $siteSettings['brand_manufacturing'] ?? 'NIG Dairy Manufacturing' }} · {{ $siteSettings['brand_milkworks'] ?? 'NIG Milkworks' }}</p>
                            <div class="contacts">
                                <ul class="custom-ul">
                                    <li><a class="email" href="mailto:{{ $siteSettings['email'] ?? 'partnership@nigdairy.co.id' }}">{{ $siteSettings['email'] ?? 'partnership@nigdairy.co.id' }}</a></li>
                                    <li><a class="mobile" href="https://wa.me/{{ preg_replace('/\D/', '', $siteSettings['whatsapp'] ?? '') }}">WhatsApp: {{ $siteSettings['whatsapp'] ?? '+62 812-0000-0000' }}</a></li>
                                    <li><span class="d-block text-color-light opacity-75">{{ $siteSettings['address'] ?? 'Jl. Kayen Raya, Tegalsari, Desa/Kelurahan Wedomartani, Kec. Ngemplak, Kab. Sleman, Provinsi Daerah Istimewa Yogyakarta, Kode Pos: 55584' }}</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="gsap-text-wrapper overflow-hidden" data-gsap-text-anim-1 data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <div class="footer-widgets" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                            <h4 class="widget-title text-color-light font-unbounded">Perusahaan</h4>
                            <div class="widget-links">
                                <ul class="custom-ul">
                                    <li><a href="{{ route('home') }}">Beranda</a></li>
                                    <li><a href="{{ route('company') }}">Tentang Kami</a></li>
                                    <li><a href="{{ route('technology') }}">Teknologi</a></li>
                                    <li><a href="{{ route('blog.index') }}">Insight</a></li>
                                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="gsap-text-wrapper overflow-hidden" data-gsap-text-anim-1 data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <div class="footer-widgets" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                            <h4 class="widget-title text-color-light font-unbounded">Produk & Layanan</h4>
                            <div class="widget-links">
                                <ul class="custom-ul">
                                    <li><a href="{{ route('products') }}">Kapabilitas Produk</a></li>
                                    <li><a href="{{ route('milkworks') }}">Maklon</a></li>
                                    <li><a href="{{ route('milkworks') }}">Private Label</a></li>
                                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="gsap-text-wrapper" data-gsap-text-anim-1 data-plugin-options="{'duration': 2.0, 'toggleActions': 'play none none none'}">
                        <div class="footer-widgets" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                            <h4 class="widget-title text-color-light font-unbounded">Partnership</h4>
                            <p class="text-color-light opacity-75">{{ $siteSettings['footer_note'] ?? 'Corporate manufacturing brand untuk pengolahan susu kambing, pengembangan produk, dan kemitraan industri dairy.' }}</p>
                            <div class="social-links">
                                <ul class="custom-ul">
                                    <li><a href="{{ $siteSettings['instagram_url'] ?? '#' }}"><i class="bi bi-instagram"></i></a></li>
                                    <li><a href="{{ $siteSettings['facebook_url'] ?? '#' }}"><i class="bi bi-facebook"></i></a></li>
                                    <li><a href="{{ $siteSettings['linkedin_url'] ?? '#' }}"><i class="bi bi-linkedin"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom has-border">
        <div class="container overflow-hidden">
            <div class="row">
                <div class="col-12">
                    <div class="footer-bottom-content pd-b-60">
                        <div class="gsap-text-wrapper overflow-hidden" data-gsap-text-anim-1 data-plugin-options="{'duration': 1.0, 'toggleActions': 'play none none none'}">
                            <div class="copyright-text text-color-light" data-appear-animation="fadeInUpShorter" data-appear-animation-delay="200">
                                &copy; {{ $siteSettings['copyright_year'] ?? date('Y') }} {{ $siteSettings['company_name'] ?? 'PT Nusatama Indolacto Gemilang' }} — {{ $siteSettings['brand_manufacturing'] ?? 'NIG Dairy Manufacturing' }} · {{ $siteSettings['brand_milkworks'] ?? 'NIG Milkworks' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
