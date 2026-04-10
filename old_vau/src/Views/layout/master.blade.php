<!DOCTYPE html>
<html lang="vi" class="{{ (($com ?? '') == 'scan' || ($com ?? '') == 'kiemhang') ? 'main-scan' : '' }}">

<head>
    @include('layout.head')
    @include('layout.css')
</head>

<body class="">
    @yield('contentmaster')
    @include('layout.js')
</body>

</html>
