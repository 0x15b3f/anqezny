<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>أنقذني | @yield('title', 'الرئيسية')</title>
<meta name="description" content="أنقذني — منصة خدمات السيارات: مراكز صيانة وورش، قطع غيار، ومساعدة على الطريق.">
<meta name="theme-color" content="#172b3a">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="icon" type="image/png" href="{{ asset('assets/img/anqezny-logo.png') }}">
<link rel="preload" href="{{ asset('assets/fonts/cairo-SLXVc1nY6HkvangtZmpQdkhzfH5lkSscQyyS4J0.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('assets/fonts/cairo.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/app-extra.css') }}">
@stack('head')
</head>
<body data-page="@yield('page', 'home')">
<header class="topbar">
<a class="brand" href="{{ route('home') }}"><img class="brand-logo" src="{{ asset('assets/img/anqezny-logo.png') }}" alt="شعار أنقذني"><span><b>أنقذني</b><small>منصة خدمات السيارات</small></span></a>
<nav id="nav">
<a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">الرئيسية</a>
<a href="{{ route('centers') }}" class="{{ request()->routeIs('centers*') ? 'active' : '' }}">مراكز الصيانة</a>
<a href="{{ route('parts') }}" class="{{ request()->routeIs('parts*') ? 'active' : '' }}">قطع الغيار</a>
<a href="{{ route('rescue') }}" class="{{ request()->routeIs('rescue') ? 'active' : '' }}">إنقاذ الطريق</a>
<a href="{{ route('assistant') }}" class="{{ request()->routeIs('assistant') ? 'active' : '' }}">المساعد الذكي</a>
<a href="{{ route('complaints') }}" class="{{ request()->routeIs('complaints') ? 'active' : '' }}">الشكاوى</a>
</nav>
<div class="head-actions">
@guest
<a class="btn ghost" href="{{ route('login') }}">دخول</a>
<a class="btn primary" href="{{ route('register') }}">إنشاء حساب</a>
@else
<a class="user-chip" href="{{ route(auth()->user()->homeRoute()) }}" title="لوحة حسابي">{{ auth()->user()->full_name }}</a>
<form method="POST" action="{{ route('logout') }}" class="inline-form">@csrf<button class="btn ghost" type="submit">خروج</button></form>
@endguest
<button id="menu" class="menu" type="button" aria-label="القائمة">☰</button>
</div>
</header>
<main>
@if(session('status'))
<div class="flash-ok" role="status">{{ session('status') }}</div>
@endif
@if($errors->any() && ! isset($inlineErrors))
<div class="flash-error" role="alert">
<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
</div>
@endif
@yield('content')
</main>
<footer><img class="footer-logo" src="{{ asset('assets/img/anqezny-logo.png') }}" alt="شعار أنقذني"><p>منصة إلكترونية متكاملة لخدمات السيارات</p><small>© ٢٠٢٦ أنقذني — جميع الحقوق محفوظة</small></footer>
<div id="toast"></div>
@if(session('status'))<script>window.__anqToast=@json(session('status'));</script>@endif
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
