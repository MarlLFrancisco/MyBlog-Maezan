<!DOCTYPE html>
<html lang="en">
<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>@yield('title')</title>

     <!-- to inject compiled CSS and Javascript -->
     @vite(['resources/sass/app.scss', 'resources/js/app.js'])

     @yield('styles')
</head>

<body>
     <!-- partial view -->
     @include('template.header')

     <!-- margined for ALL child views -->
    <div class="container my-3">
          @yield('content')
    </div>
</body>
</html>