<!doctype html>
<html @php(language_attributes())>
<head>
<meta charset="@php(bloginfo('charset'))">
<meta name="viewport" content="width=device-width, initial-scale=1">
@php(wp_head())
@vite(['resources/css/app.scss', 'resources/js/app.js'])
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>


<body @php(body_class())>
@include('partials.header')


<main class="site-main">
@yield('content')
</main>


@include('partials.footer')
@php(wp_footer())
</body>
</html>