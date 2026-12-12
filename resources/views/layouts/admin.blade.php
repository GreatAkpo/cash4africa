<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Cash4Africa Admin')</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
@stack('styles')
</head>
<body class="app-body">
<div class="app-shell">
@include('partials.sidebar', ['page' => $page ?? '', 'isAdmin' => true])
<main class="main-content">
@yield('content')
</main>
</div>
@stack('modals')
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
