<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/fontawesome/css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/pe-icon-7-stroke/css/pe-icon-7-stroke.css') }}">
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/bootstrap/css/bootstrap.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/owl.carousel.min.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/owl.theme.default.min.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/magnific-popup.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/perfect-scrollbar.css') }}">--}}
    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/morph.css') }}?v=1.001">
    <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/fotorama-4.6.4/fotorama.css') }}">
    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/CustomStyle.css') }}?v=1.009">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('_common/img/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('_common/img/favicon/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('_common/img/favicon/favicon-32x32.png') }}">

    @section('styles')@show

    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'Home') - arch_CELL</title>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-SZ913TQS36"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-SZ913TQS36');
    </script>

    <style>
        /* FIX */
        @media (min-width: 768px) {
            .breadcrumb-text-wrap { top: 8%; }
            .pd-top { padding-top: 180px; }
        }

        /* WHATSAPP FLOAT */
        .wa-fab {
            position: fixed;
            bottom: 28px;
            left: 28px;
            width: 58px;
            height: 58px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 6px 24px rgba(37,211,102,0.45), 0 2px 8px rgba(0,0,0,0.15);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            z-index: 9999;
            border: none;
            outline: none;
        }
        .wa-fab:hover {
            transform: scale(1.08);
            box-shadow: 0 10px 32px rgba(37,211,102,0.55), 0 4px 12px rgba(0,0,0,0.2);
        }
        .wa-fab:active { transform: scale(0.96); }
        .wa-fab::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(37, 211, 102, 0.4);
            animation: wa-pulse 2.2s ease-out infinite;
            z-index: -1;
        }
        @keyframes wa-pulse {
            0%   { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(1.7); opacity: 0; }
        }
        .wa-fab svg { width: 32px; height: 32px; fill: #fff; }

        .wa-popup {
            position: fixed;
            bottom: 100px;
            left: 28px;
            width: 300px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(0,0,0,0.18), 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
            z-index: 9998;
            transform: scale(0.85) translateY(20px);
            transform-origin: bottom right;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.34,1.56,0.64,1);
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .wa-popup.wa-open {
            opacity: 1;
            pointer-events: all;
            transform: scale(1) translateY(0);
        }

        .wa-popup-header {
            /*background: #25D366;*/
            background-color: var(--color-01);
            padding: 18px 18px 22px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            position: relative;
        }
        .wa-popup-header-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .wa-popup-header-icon svg { width: 22px; height: 22px; fill: #fff; }
        .wa-popup-header-text h3 {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0 0 4px;
        }
        .wa-popup-header-text p {
            color: rgba(255,255,255,0.88);
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
        }
        .wa-close {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 26px;
            height: 26px;
            background: rgba(0,0,0,0.2);
            border: none;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 14px;
            line-height: 1;
            transition: background 0.15s;
        }
        .wa-close:hover { background: rgba(0,0,0,0.35); }

        .wa-popup-body {
            padding: 14px 16px 6px;
            background: #f7f7f7;
        }
        .wa-popup-body > p {
            font-size: 11.5px;
            color: #888;
            text-align: center;
            margin: 0 0 10px;
        }
        .wa-chat-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #fff;
            border-radius: 12px;
            padding: 12px 14px;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #e8e8e8;
            transition: box-shadow 0.18s, border-color 0.18s;
            margin-bottom: 12px;
        }
        .wa-chat-btn:hover { box-shadow: 0 4px 14px rgba(37,211,102,0.15); border-color: #25D366; }
        .wa-chat-icon {
            width: 42px;
            height: 42px;
            background: #f0fdf4;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .wa-chat-icon svg { width: 22px; height: 22px; fill: #25D366; }
        .wa-chat-info strong { display: block; font-size: 13px; font-weight: 600; color: #222; }
        .wa-chat-info span { font-size: 11px; color: #999; }
        .wa-chat-arrow { margin-left: auto; color: #25D366; font-size: 18px; }
    </style>
</head>
<body>
<header id="header">
    <div class="header-topper">
        <div>
            <div class="row">
                <div class="col-lg-12 col-10 d-flex justify-content-around pe-0">
                    <a href="{{ route('home') }}">
                        <div id="logo">
                            <img src="{{ asset('_common/img/logo.png') }}" alt="Arch_cell">
                        </div>
                    </a>
                    <div class="header-search px-2">
                        <form action="{{ route('search') }}" method="GET">
                            <div class="big-search-wrapper">
                                <div class="search-body">
                                    <input type="text" name="search" placeholder="Search" value="{{ Request::query('search') }}">
                                </div>
                                <button id="search-submit-btn" class="search-submit-btn" type="submit">
                                <span>
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-lg-12 col-2">
                    <nav class="menu transparent">
                        <ul class="menu-ul">
                            <li>
                                <a href="{{ route('home') }}" class="active">
                                    HOME
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('home') }}#projects">
                                    PROJECTS
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('about-us') }}" >
                                    ABOUT
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('home') }}#services">
                                    SERVICES
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('blogs.index') }}">
                                    PUBLICATIONS
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('team-members.index') }}">
                                    TEAM
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('contact') }}">
                                    CONTACT
                                </a>
                            </li>
                            <li class="menu-close">
                                <i class="pe-7s-close"></i>
                            </li>
                        </ul>

                        <!-- Hidden-Menu-Bar -->
                        <div class="hidden-menu-bar">
    <span>
        <i class="fa-solid fa-bars"></i>
    </span>
                        </div>
                        <!-- Hidden-Menu-Bar -->
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>

@section('main-content')@show

<!-- Prefooter -->
<div class="container">
    <div class="prefooter-div">
        <div class="prefooter">
            <div class="row">
                <div class="col-xl-12 col-md-12 col-sm-12 p-5">
                    <div class="ctn-box">
                        <h6 class="pt-2">Interested in working with us?</h6>
                        <h2 class="py-4">Contact us to imagine more with your next project.</h2>
                        <a href="{{ route('contact') }}">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- Prefooter -->


<footer>
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-md-6 col-sm-12 p-4">
                <div>
                    <div id="logo">
                        <img src="{{ asset('_common/img/logo.png') }}">
                    </div>
                    <p>Arch_cell is a renowned conglomerate consultancy firm offering a whole spectrum of Engineering and architectural design, planning and implementation solutions with a rainbow of services. The group has earned an immaculate reputation for tailoring innovative solutions for diverse sectors, blending technology, form and functionality creating ergonomic, aesthetic buildings and infrastructure.
                    </p>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-12 p-4">
                <h4>Useful Links</h4>
                <ul class="footer-icon footer-gap">
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('home') }}">Home Page</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('about-us') }}">About Us</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('home') }}#services">Services</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('team-members.index') }}">Team</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="#">Terms of service</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="#">Privacy policy</a></li>
                </ul>
            </div>
            {{--<div class="col-xl-4 col-md-6 col-sm-12 p-4">
                <h4>Timing</h4>
                <ul class="footer-gap">
                    <li>Fri-Sat : 8.00 am - 10.00 am</li>
                    <li>Fri-Sat : 10.30 am - 12.30 pm</li>
                    <li>Fri-Sat : 3.00 pm - 5.00 pm</li>
                </ul>
            </div>--}}
            <div class="col-xl-3 col-md-6 col-sm-12 p-4">
                <h4>Get In Touch</h4>
                <ul class="footer-icon footer-gap">
                    <li><i class="fa-solid fa-location-dot"></i>{{ $gData['contactInfo']?->prop('hqAddress', null) ?? '-' }}</li>
                    <li>
                        <i class="fa-solid fa-headset"></i>
                        @if($gData['contactInfo']?->prop('phoneNumber'))
                            <a href="tel:{{ $gData['contactInfo']?->prop('phoneNumber') }}">
                                {{ $gData['contactInfo']?->prop('phoneNumber') }}
                            </a>
                        @else
                            -
                        @endif
                    </li>
                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        @if($gData['contactInfo']?->prop('email'))
                            <a href="mailto:{{ $gData['contactInfo']?->prop('email') }}">
                                {{ $gData['contactInfo']?->prop('email') }}
                            </a>
                        @else
                            -
                        @endif
                    </li>
                </ul>
                <div class="social-icons">
                    <ul>
                        <li>
                            <a href="#" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                        </li>
                        <li>
                            <a href="#" target="_blank"><i class="fa-brands fa-twitter"></i></a>
                        </li>
                        <li>
                            <a href="#" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                        </li>
                        <li>
                            <a href="#" target="_blank"><i class="fa-brands fa-facebook-messenger"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-sm-6 p-4 ">© Copyright arch_CELL. All Rights Reserved </div>
            <div class="col-12 col-sm-6 p-4 text-lg-end text-xs-start">Developed by <a href="#" class="c-01">Bee-Themes</a></div>
        </div>
    </div>
</footer>

<!-- GO TO TOP -->
<div class="top-div ">
    <a href="#" class="top gotop d-none animate__animated animate__fadeInDown"><i class="fa-solid fa-angles-up"></i></a>
</div>
<!-- GO TO TOP -->

<!-- PRE LOADER -->
<div class="preloader">
    <div class="loader">
        <div class="loader-div loader-effect"></div>
    </div>
</div>
<!-- PRE LOADER -->

@if($gData['contactInfo']?->prop('whatsappNumber', false))
    <!-- FLOATING WHATSAPP -->
    <button class="wa-fab" id="waBtn" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 .8C7.6.8.8 7.6.8 16c0 2.7.7 5.3 2 7.6L.8 31.2l7.8-2c2.2 1.2 4.7 1.8 7.4 1.8 8.4 0 15.2-6.8 15.2-15.2C31.2 7.6 24.4.8 16 .8zm0 27.8c-2.4 0-4.7-.6-6.7-1.8l-.5-.3-4.6 1.2 1.2-4.5-.3-.5C3.9 20.7 3.2 18.4 3.2 16 3.2 9.5 8.5 4.2 16 4.2c7.5 0 12.8 5.3 12.8 11.8 0 7.5-5.3 12.6-12.8 12.6zm7-9.4c-.4-.2-2.3-1.1-2.6-1.2-.3-.1-.6-.2-.8.2-.2.4-.9 1.2-1.1 1.4-.2.2-.4.2-.8 0-.4-.2-1.6-.6-3-1.9-1.1-1-1.8-2.2-2.1-2.6-.2-.4 0-.6.2-.8l.6-.7c.2-.2.2-.4.3-.6.1-.2 0-.4 0-.6-.1-.2-.8-2-1.1-2.7-.3-.7-.6-.6-.8-.6h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.5c.2.2 2.4 3.7 5.8 5.1.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 2-.8 2.3-1.6.3-.8.3-1.4.2-1.6-.1-.2-.3-.3-.6-.4z"/>
        </svg>
    </button>

    <div class="wa-popup" id="waPopup">
        <div class="wa-popup-header">
            <div class="wa-popup-header-icon">
                <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                    <path d="M16 .8C7.6.8.8 7.6.8 16c0 2.7.7 5.3 2 7.6L.8 31.2l7.8-2c2.2 1.2 4.7 1.8 7.4 1.8 8.4 0 15.2-6.8 15.2-15.2C31.2 7.6 24.4.8 16 .8zm7 19.4c-.4-.2-2.3-1.1-2.6-1.2-.3-.1-.6-.2-.8.2-.2.4-.9 1.2-1.1 1.4-.2.2-.4.2-.8 0-.4-.2-1.6-.6-3-1.9-1.1-1-1.8-2.2-2.1-2.6-.2-.4 0-.6.2-.8l.6-.7c.2-.2.2-.4.3-.6.1-.2 0-.4 0-.6-.1-.2-.8-2-1.1-2.7-.3-.7-.6-.6-.8-.6h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.5c.2.2 2.4 3.7 5.8 5.1.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 2-.8 2.3-1.6.3-.8.3-1.4.2-1.6-.1-.2-.3-.3-.6-.4z"/>
                </svg>
            </div>
            <div class="wa-popup-header-text">
                <h3>Customer Support</h3>
                <p>Have a question? Chat with us on WhatsApp and we'll get back to you shortly.</p>
            </div>
            <button class="wa-close" id="waClose">✕</button>
        </div>
        <div class="wa-popup-body">
            <a class="wa-chat-btn" href="https://wa.me/{{ $gData['contactInfo']?->prop('whatsappNumber', false) }}" target="_blank" rel="noopener">
                <div class="wa-chat-icon">
                    <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">
                        <path d="M16 .8C7.6.8.8 7.6.8 16c0 2.7.7 5.3 2 7.6L.8 31.2l7.8-2c2.2 1.2 4.7 1.8 7.4 1.8 8.4 0 15.2-6.8 15.2-15.2C31.2 7.6 24.4.8 16 .8zm0 27.8c-2.4 0-4.7-.6-6.7-1.8l-.5-.3-4.6 1.2 1.2-4.5-.3-.5C3.9 20.7 3.2 18.4 3.2 16 3.2 9.5 8.5 4.2 16 4.2c7.5 0 12.8 5.3 12.8 11.8 0 7.5-5.3 12.6-12.8 12.6zm7-9.4c-.4-.2-2.3-1.1-2.6-1.2-.3-.1-.6-.2-.8.2-.2.4-.9 1.2-1.1 1.4-.2.2-.4.2-.8 0-.4-.2-1.6-.6-3-1.9-1.1-1-1.8-2.2-2.1-2.6-.2-.4 0-.6.2-.8l.6-.7c.2-.2.2-.4.3-.6.1-.2 0-.4 0-.6-.1-.2-.8-2-1.1-2.7-.3-.7-.6-.6-.8-.6h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.5c.2.2 2.4 3.7 5.8 5.1.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 2-.8 2.3-1.6.3-.8.3-1.4.2-1.6-.1-.2-.3-.3-.6-.4z"></path>
                    </svg>
{{--                    <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg">--}}
{{--                        <path d="M16 .8C7.6.8.8 7.6.8 16c0 2.7.7 5.3 2 7.6L.8 31.2l7.8-2c2.2 1.2 4.7 1.8 7.4 1.8 8.4 0 15.2-6.8 15.2-15.2C31.2 7.6 24.4.8 16 .8zm7 19.4c-.4-.2-2.3-1.1-2.6-1.2-.3-.1-.6-.2-.8.2-.2.4-.9 1.2-1.1 1.4-.2.2-.4.2-.8 0-.4-.2-1.6-.6-3-1.9-1.1-1-1.8-2.2-2.1-2.6-.2-.4 0-.6.2-.8l.6-.7c.2-.2.2-.4.3-.6.1-.2 0-.4 0-.6-.1-.2-.8-2-1.1-2.7-.3-.7-.6-.6-.8-.6h-.7c-.2 0-.6.1-.9.4-.3.3-1.2 1.2-1.2 2.9s1.2 3.3 1.4 3.5c.2.2 2.4 3.7 5.8 5.1.8.3 1.4.5 1.9.7.8.2 1.5.2 2.1.1.6-.1 2-.8 2.3-1.6.3-.8.3-1.4.2-1.6-.1-.2-.3-.3-.6-.4z"/>--}}
{{--                    </svg>--}}
                </div>
                <div class="wa-chat-info">
                    <span>Start a WhatsApp Chat</span>
                </div>
                <span class="wa-chat-arrow">›</span>
            </a>
        </div>
    </div>
    <!-- FLOATING WHATSAPP END -->
@endif
</body>

{{--<script src="{{ asset('_frontend/assets/js/jquery-2.x-git.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/js/owl.carousel.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/js/waypoints.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/js/jquery.counterup.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/js/jquery.magnific-popup.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/js/isotope.pkgd.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/vendor/fotorama-4.6.4/fotorama.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/vendor/mixitup-3/mixitup.min.js') }}"></script>--}}
{{--<script src="{{ asset('_frontend/assets/js/myscript.js') }}?v=1.001"></script>--}}

<script src="{{ asset('_frontend/assets/js/morph.js') }}?v=1.002"></script>
<script>
    (function () {
        var wafBtn = document.getElementById('waBtn');
        var wafPopup = document.getElementById('waPopup');
        var wafClose = document.getElementById('waClose');

        if (wafBtn) {
            wafBtn.addEventListener('click', function () {
                wafPopup.classList.toggle('wa-open');
            });
            wafClose.addEventListener('click', function (e) {
                e.stopPropagation();
                wafPopup.classList.remove('wa-open');
            });
            // document.addEventListener('click', function (e) {
            //     if (!wafPopup.contains(e.target) && e.target !== wafBtn) {
            //         wafPopup.classList.remove('wa-open');
            //     }
            // });
        }

        $('.pop-up-gallery').magnificPopup({
            delegate: 'a',
            type: 'image',
            gallery: {
                enabled: true
            },
        });
    })();
</script>
@section('scripts')@show
</html>
