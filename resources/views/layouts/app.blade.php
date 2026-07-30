<!DOCTYPE html>
<html lang="id">
@include('partials.head')
<body class="loading-overlay-showing" data-plugin-page-transition data-loading-overlay data-plugin-cursor-effect data-plugin-options="{'hideDelay': 0, 'effect': 'pulse'}">

    <div class="loading-overlay">
        <div class="bounce-loader">
            <div class="wrapper-pulse">
                <div class="cssload-pulse-loader"></div>
            </div>
        </div>
    </div>

    <div class="body">

        @include('partials.header')

        <div role="main" class="main">

            @if (session('success'))
                <div class="container pd-t-30">
                    <div class="alert alert-success">{{ session('success') }}</div>
                </div>
            @endif

            @yield('content')

            @include('partials.footer')
        </div>

    </div>

    @include('partials.scripts')
</body>
</html>
