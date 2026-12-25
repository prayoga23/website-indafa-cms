<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','INDAFA Bondowoso')</title>

    @if(isset($setting) && $setting->logo)
        <link rel="shortcut icon" href="{{ asset('storage/'.$setting->logo) }}" type="image/x-icon">
    @endif

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <link class="nav-style" rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link class="nav-style" rel="stylesheet" href="{{ asset('assets/css/beranda/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pages/style.css') }}">

    <style>
        html, body {
            overflow-x: clip;
        }
        img[loading="lazy"] {
            background-color: rgba(15, 23, 42, 0.05);
            transition: opacity 0.25s ease;
        }
    </style>

    @stack('styles')
</head>
<body>

    @include('frontend.layouts.header')

    @yield('content')

    @include('frontend.layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.custom-navbar');
            if (navbar && window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else if (navbar) {
                navbar.classList.remove('scrolled');
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('img').forEach(function(img) {
                if (!img.hasAttribute('decoding')) {
                    img.setAttribute('decoding', 'async');
                }
                const isEager = img.getAttribute('loading') === 'eager'
                    || img.getAttribute('fetchpriority') === 'high'
                    || img.classList.contains('no-lazy')
                    || img.closest('.navbar-brand, .carousel-header');

                if (!isEager && !img.hasAttribute('loading')) {
                    img.setAttribute('loading', 'lazy');
                }
            });

            const lazyBgEls = document.querySelectorAll('[data-lazy-bg]');
            if (lazyBgEls.length > 0 && 'IntersectionObserver' in window) {
                const bgObserver = new IntersectionObserver(function(entries, obs) {
                    entries.forEach(function(entry) {
                        if (!entry.isIntersecting) return;
                        const el = entry.target;
                        const bgUrl = el.getAttribute('data-lazy-bg');
                        if (bgUrl) {
                            el.style.backgroundImage = el.dataset.bgOverlay
                                ? el.dataset.bgOverlay + ", url('" + bgUrl + "')"
                                : "url('" + bgUrl + "')";
                            el.removeAttribute('data-lazy-bg');
                        }
                        obs.unobserve(el);
                    });
                }, { rootMargin: '200px 0px' });
                lazyBgEls.forEach(function(el) { bgObserver.observe(el); });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
