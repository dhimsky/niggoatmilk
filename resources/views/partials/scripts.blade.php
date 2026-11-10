    <!-- JS (urutan dipertahankan sama seperti template asli) -->
    <script src="{{ asset('assets/js/plugins.min.js') }}"></script>
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/master.js') }}"></script>
    <script src="{{ asset('assets/js/master.init.js') }}"></script>
    <script src="{{ asset('assets/js/digital-agency.js') }}"></script>
    <script src="{{ asset('assets/js/animations.js') }}"></script>
    <script src="{{ asset('assets/js/nig-site.js') }}"></script>
    <script src="{{ asset('assets/js/marketing-agency.js') }}"></script>
    {{-- Vite: Three.js (lazy) untuk hero Milk Wave. Aman jika belum di-build. --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/js/app.js'])
    @endif
    @stack('scripts')
