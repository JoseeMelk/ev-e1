<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap/bootstrap.min.css') }}">
    @stack('styles')
</head>
<body>
    @yield('content')

    <script src="{{ asset('js/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/swal/sweetalert2.all.min.js') }}"></script>
    {{-- SheetJS para exportar .xlsx real --}}
    <script src="{{ asset('js/xlsx/xlsx.full.min.js') }}"></script>
    @stack('scripts')
</body>
</html>