<!DOCTYPE html>
<html lang="en">
<head>
    @include('layout.elements.head')
</head>
<body>

    @yield('content')

    @include('layout.elements.footer')
    @include('layout.elements.footer_scripts')

    @yield('scripts')
</body>
</html>
