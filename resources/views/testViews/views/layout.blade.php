<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document - @yield('title')</title>
    {{-- javascript from particular view, also css --}}
    @stack('scripts')
</head>
<body>
    <p>this is the layout content</p>
    @section('sidebar')
    This is the master sidebar.
    @show
    
   @yield('content') 
</body>
</html>