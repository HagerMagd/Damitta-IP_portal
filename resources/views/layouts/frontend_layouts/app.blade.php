<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.5.2/css/fileinput.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/ip-theme.css') }}">
    <script>try { if (sessionStorage.getItem('ipDoor') === '1') document.documentElement.classList.add('ip-door-in'); } catch (e) {}</script>
    @stack('css')
</head>

<body class="ip-theme">
    <div class="ip-door" id="ip-door" aria-hidden="true"><div class="ip-door__half ip-door__half--l"></div><div class="ip-door__half ip-door__half--r"></div></div>
    @include('layouts.frontend_layouts.header')
    {{-- body --}}
    @yield('body')

    <!-- Footer -->
    @include('layouts.frontend_layouts.footer')
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-fileinput/5.5.2/js/fileinput.min.js"></script>
    <script src="{{ asset('assets/js/ip3d/transition.js') }}" defer></script>
    @stack('js')

</body>

</html>
