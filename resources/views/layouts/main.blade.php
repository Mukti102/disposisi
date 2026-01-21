<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Disposisi</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" type="image/png" href="{{ asset('assets/Logo.png') }}">

    @include('includes.styles')
    @toastifyCss
</head>
@stack('styles')

<body>
    <div class="wrapper">
        @include('partials.sidebar')

        <div class="main-panel">
            @include('partials.navbar')
            <div class="container">
                <div class="page-inner">
                    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
                        <div>
                            <h3 class="fw-bold mb-3">@yield('title', 'dashboard')</h3>
                            <h6 class="op-7 mb-2">@yield('description', 'Description')</h6>
                        </div>
                    </div>
                    @yield('content')
                </div>
            </div>
            {{-- @include('partials.footer') --}}
        </div>

        {{-- @include('partials.custom') --}}
    </div>
    @toastifyJs
    @include('includes.scripts')
    @stack('scripts')
</body>

</html>
