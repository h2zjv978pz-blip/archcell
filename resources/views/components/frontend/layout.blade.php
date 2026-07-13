<!DOCTYPE html>
<html lang="{{ \App\Helpers\Utils::getContentLang() == 'bn' ? 'bn' : 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Inter:wght@400;500;600&family=Noto+Serif+Bengali:wght@400;500;600&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('_frontend/assets/vendor/fontawesome/css/all.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('_frontend/assets/vendor/pe-icon-7-stroke/css/pe-icon-7-stroke.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Inter:wght@400;500;600&family=Noto+Serif+Bengali:wght@400;500;600&display=swap">
        <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/fontawesome/css/all.css') }}">
        <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/pe-icon-7-stroke/css/pe-icon-7-stroke.css') }}">
    </noscript>
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/bootstrap/css/bootstrap.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/owl.carousel.min.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/owl.theme.default.min.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/magnific-popup.css') }}">--}}
{{--    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/perfect-scrollbar.css') }}">--}}
    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/morph.css') }}?v=1.001">
    <link rel="stylesheet" href="{{ asset('_frontend/assets/vendor/fotorama-4.6.4/fotorama.css') }}">
    <link rel="stylesheet" href="{{ asset('_frontend/assets/css/CustomStyle.css') }}?v=1.039">

    @if($gData['siteSettings']?->prop('favicon'))
        <link rel="icon" href="{{ $gData['siteSettings']->getImageUrl('favicon') }}">
    @else
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('_common/img/favicon/apple-touch-icon.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('_common/img/favicon/favicon-16x16.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('_common/img/favicon/favicon-32x32.png') }}">
    @endif

    @section('styles')@show

    <meta name="theme-color" content="#ffffff">
    <title>@yield('title', 'Home') - arch_CELL | Architecture & Engineering Consultancy in Bangladesh</title>

    <!-- SEO Meta -->
    <meta name="description" content="@yield('meta-description', 'arch_CELL is a renowned architecture and engineering consultancy firm in Bangladesh offering architectural design, structural design, urban planning, landscaping and interior design services.')">
    <meta name="keywords" content="@yield('meta-keywords', 'arch_CELL, architecture firm Bangladesh, architectural design, structural design, engineering consultancy, interior design, urban planning, landscape design Dhaka')">
    <meta name="robots" content="@yield('meta-robots', 'index, follow')">
    <meta name="author" content="arch_CELL">
    @php
        $canonicalUrl = request('lang') === 'bn' ? url()->current() . '?lang=bn' : url()->current();
    @endphp
    <link rel="canonical" href="@yield('canonical-url', $canonicalUrl)">
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="bn" href="{{ url()->current() }}?lang=bn">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">

    <!-- Open Graph -->
    <meta property="og:type" content="@yield('og-type', 'website')">
    <meta property="og:site_name" content="arch_CELL">
    <meta property="og:title" content="@yield('title', 'Home') - arch_CELL">
    <meta property="og:description" content="@yield('meta-description', 'arch_CELL is a renowned architecture and engineering consultancy firm in Bangladesh offering architectural design, structural design, urban planning, landscaping and interior design services.')">
    <meta property="og:url" content="@yield('canonical-url', $canonicalUrl)">
    <meta property="og:image" content="@yield('og-image', asset('_common/img/logo.png'))">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Home') - arch_CELL">
    <meta name="twitter:description" content="@yield('meta-description', 'arch_CELL is a renowned architecture and engineering consultancy firm in Bangladesh offering architectural design, structural design, urban planning, landscaping and interior design services.')">
    <meta name="twitter:image" content="@yield('og-image', asset('_common/img/logo.png'))">

    <!-- Structured Data: Organization -->
    @php
        $schemaLogoUrl = $gData['siteSettings']?->prop('logo')
            ? $gData['siteSettings']->getImageUrl('logo')
            : asset('_common/img/logo.png');

        $schemaSameAs = collect([
            $gData['contactInfo']?->prop('facebookUrl'),
            $gData['contactInfo']?->prop('twitterUrl'),
            $gData['contactInfo']?->prop('linkedinUrl'),
            $gData['contactInfo']?->prop('instagramUrl'),
        ])->filter()->values();
    @endphp
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": ["Architect", "ProfessionalService"],
        "@@id": "{{ url('/') }}#organization",
        "name": "arch_CELL",
        "logo": "{{ $schemaLogoUrl }}",
        "image": "{{ $schemaLogoUrl }}",
        "url": "{{ url('/') }}",
        "description": "arch_CELL is a renowned architecture and engineering consultancy firm in Bangladesh offering a whole spectrum of engineering and architectural design, planning and implementation solutions.",
        @if($gData['contactInfo']?->prop('hqAddress'))
        "address": {
            "@@type": "PostalAddress",
            "streetAddress": "{{ $gData['contactInfo']?->prop('hqAddress') }}",
            "addressCountry": "BD"
        },
        @endif
        @if($gData['contactInfo']?->prop('phoneNumber'))
        "telephone": "{{ $gData['contactInfo']?->prop('phoneNumber') }}",
        @endif
        @if($gData['contactInfo']?->prop('email'))
        "email": "{{ $gData['contactInfo']?->prop('email') }}",
        @endif
        "areaServed": "BD",
        "sameAs": {!! $schemaSameAs->toJson() !!}
    }
    </script>

    @section('structured-data')@show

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

        /* BANGLA FONT */
        html[lang="bn"] body,
        html[lang="bn"] .menu-ul li a,
        html[lang="bn"] h1, html[lang="bn"] h2, html[lang="bn"] h3,
        html[lang="bn"] h4, html[lang="bn"] h5, html[lang="bn"] h6 {
            font-family: 'Noto Sans Bengali', 'Poppins', sans-serif;
        }

        :root {
            --blog-bn-font-size: {{ (int) $gData['siteSettings']?->prop('blog_bn_font_size', 16) }}px;
        }

        @font-face {
            font-family: 'SolaimanLipi';
            src: url('{{ asset('_frontend/assets/fonts/solaiman-lipi/SolaimanLipi.ttf') }}') format('truetype');
            font-weight: normal;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: 'SolaimanLipi';
            src: url('{{ asset('_frontend/assets/fonts/solaiman-lipi/SolaimanLipi-Bold.ttf') }}') format('truetype');
            font-weight: bold;
            font-style: normal;
            font-display: swap;
        }

        html[lang="bn"] .project-description,
        html[lang="bn"] .project-description * {
            font-family: 'SolaimanLipi', 'Noto Sans Bengali', 'Poppins', sans-serif;
        }

        /* MOBILE UX FIXES */
        @media (max-width: 991px) {
            /* :hover never fires on touch, so always show the project title/expand link */
            .work-box .work-text,
            .work-box .work-view {
                opacity: 1;
                transform: translateY(0);
            }

            /* The embedded map relies on align-items:stretch for its height,
               which has no effect once the contact columns stack on mobile */
            #contact-message iframe {
                min-height: 350px;
            }

            /* Keep the long partner nav item from dominating the mobile menu */
            .menu-ul .partner-link {
                font-size: 11px;
                letter-spacing: 2px;
            }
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

        /* PROJECTS FLOAT (mobile only) */
        .projects-fab {
            display: none;
        }
        @media (max-width: 980px) {
            .projects-fab {
                position: fixed;
                bottom: 96px;
                right: 20px;
                width: 52px;
                height: 52px;
                background: var(--color-01);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 6px 24px rgba(0,0,0,0.25), 0 2px 8px rgba(0,0,0,0.15);
                transition: transform 0.2s ease, box-shadow 0.2s ease;
                z-index: 9999;
                color: #fff;
                text-decoration: none;
            }
            .projects-fab:active { transform: scale(0.96); }
            .projects-fab i { font-size: 22px; color: #fff; }

            .projects-fab.pos-bottom-left { bottom: 96px; left: 20px; right: auto; top: auto; }
            .projects-fab.pos-bottom-right { bottom: 96px; right: 20px; left: auto; top: auto; }
            .projects-fab.pos-top-left { top: 20px; left: 20px; right: auto; bottom: auto; }
            .projects-fab.pos-top-right { top: 20px; right: 20px; left: auto; bottom: auto; }
        }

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
<header id="header" style="--logo-size: {{ $gData['siteSettings']?->prop('logo_size', 96) }}px; --logo-size-mobile: {{ $gData['siteSettings']?->prop('logo_size_mobile', 56) }}px;">
    <div class="header-topper">
        <div class="header-bar">
            <a href="{{ route('home') }}" class="header-logo {{ $gData['siteSettings']?->prop('show_logo_mobile', true) ? '' : 'hide-logo-mobile' }}">
                <div id="logo">
                    <img src="{{ $gData['siteSettings']?->prop('logo') ? $gData['siteSettings']->getImageUrl('logo') : asset('_common/img/logo.png') }}" alt="Arch_cell">
                </div>
            </a>

            <nav class="menu transparent header-nav">
                <ul class="menu-ul">
                    @foreach(\App\Helpers\Utils::getOrderedNavItems($gData['siteSettings']?->prop('nav_order')) as $key => $navItem)
                        @continue($key === 'seismic' && !$gData['siteSettings']?->prop('seismic_enabled', true))
                        <li class="{{ $key === 'contact' ? 'has-submenu' : '' }}">
                            <a href="{{ $navItem['href'] }}" class="{{ $key === 'home' ? 'active' : '' }}">
                                @if($key === 'seismic')
                                    {{ \App\Helpers\Utils::lingual([
                                        $gData['siteSettings']?->prop('seismic_label') ?: $navItem['label'][0],
                                        $gData['siteSettings']?->prop('seismic_label_bn') ?: $navItem['label'][1],
                                    ]) }}
                                @else
                                    {{ \App\Helpers\Utils::lingual($navItem['label']) }}
                                @endif
                            </a>
                            @if($key === 'contact')
                                <ul class="sub-menu contact-mega-menu">
                                    <li class="sub-menu-head">
                                        <strong>{{ \App\Helpers\Utils::lingual(['Get In Touch', 'যোগাযোগ করুন']) }}</strong>
                                        <span>{{ \App\Helpers\Utils::lingual(["Choose how you'd like to connect", 'যেভাবে যোগাযোগ করতে চান বেছে নিন']) }}</span>
                                    </li>
                                    <li>
                                        <a href="{{ route('consultation') }}">
                                            <span class="sub-menu-icon icon-green"><i class="fa-solid fa-clipboard-list"></i></span>
                                            <span class="sub-menu-text">
                                                <strong>{{ \App\Helpers\Utils::lingual(['Request Consultation', 'পরামর্শ চান']) }}</strong>
                                                <small>{{ \App\Helpers\Utils::lingual(['Tell us your project needs', 'আপনার প্রজেক্টের চাহিদা জানান']) }}</small>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('meeting') }}">
                                            <span class="sub-menu-icon icon-blue"><i class="fa-solid fa-calendar-check"></i></span>
                                            <span class="sub-menu-text">
                                                <strong>{{ \App\Helpers\Utils::lingual(['Book Online Meeting', 'অনলাইন মিটিং বুক করুন']) }}</strong>
                                                <small>{{ \App\Helpers\Utils::lingual(['Schedule a call with our team', 'আমাদের টিমের সাথে কল শিডিউল করুন']) }}</small>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('contact') }}">
                                            <span class="sub-menu-icon icon-purple"><i class="fa-solid fa-handshake"></i></span>
                                            <span class="sub-menu-text">
                                                <strong>{{ \App\Helpers\Utils::lingual(['Partner With Us', 'আমাদের সাথে পার্টনার হন']) }}</strong>
                                                <small>{{ \App\Helpers\Utils::lingual(['Explore collaboration opportunities', 'সহযোগিতার সুযোগ দেখুন']) }}</small>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('contact') }}">
                                            <span class="sub-menu-icon icon-gray"><i class="fa-solid fa-comment-dots"></i></span>
                                            <span class="sub-menu-text">
                                                <strong>{{ \App\Helpers\Utils::lingual(['General Contact', 'সাধারণ যোগাযোগ']) }}</strong>
                                                <small>{{ \App\Helpers\Utils::lingual(['Send us a message', 'আমাদের মেসেজ পাঠান']) }}</small>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://mettabd.org/" target="_blank" rel="noopener">
                                            <span class="sub-menu-icon icon-teal"><i class="fa-solid fa-globe"></i></span>
                                            <span class="sub-menu-text">
                                                <strong>Metta BD</strong>
                                                <small>{{ \App\Helpers\Utils::lingual(['Visit our partner website', 'আমাদের পার্টনার ওয়েবসাইট দেখুন']) }}</small>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://greenbd23.com/" target="_blank" rel="noopener">
                                            <span class="sub-menu-icon icon-teal"><i class="fa-solid fa-leaf"></i></span>
                                            <span class="sub-menu-text">
                                                <strong>Greenbd23</strong>
                                                <small>{{ \App\Helpers\Utils::lingual(['Visit our partner website', 'আমাদের পার্টনার ওয়েবসাইট দেখুন']) }}</small>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            @endif
                        </li>
                    @endforeach
                    <li class="menu-close" role="button" tabindex="0" aria-label="Close menu">
                        <i class="pe-7s-close" aria-hidden="true"></i>
                    </li>
                </ul>

                <!-- Hidden-Menu-Bar -->
                <div class="hidden-menu-bar" role="button" tabindex="0" aria-label="Open menu">
    <span>
        <i class="fa-solid fa-bars" aria-hidden="true"></i>
    </span>
                </div>
                <!-- Hidden-Menu-Bar -->
            </nav>

            <div class="header-actions">
                <div class="header-search px-2">
                    <input type="checkbox" id="search-toggle" class="search-toggle-input">
                    <label for="search-toggle" class="search-toggle-icon" aria-label="Search">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                    </label>
                    <form action="{{ route('search') }}" method="GET" class="big-search-wrapper">
                        <div class="search-body">
                            <input type="text" name="search" placeholder="{{ \App\Helpers\Utils::lingual(['Search', 'খুঁজুন']) }}" value="{{ Request::query('search') }}">
                        </div>
                        <button id="search-submit-btn" class="search-submit-btn" type="submit">
                        <span>
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        </button>
                    </form>
                </div>
                <div class="lang-switcher">
                    <a href="{{ \App\Helpers\Utils::langSwitchUrl('en') }}" class="{{ \App\Helpers\Utils::getContentLang() == 'en' ? 'active' : '' }}">EN</a>
                    <span>|</span>
                    <a href="{{ \App\Helpers\Utils::langSwitchUrl('bn') }}" class="{{ \App\Helpers\Utils::getContentLang() == 'bn' ? 'active' : '' }}">বাং</a>
                </div>
                <a href="{{ route('contact') }}" class="header-cta">{{ \App\Helpers\Utils::lingual(['Get In Touch', 'যোগাযোগ করুন']) }}</a>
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
                        <h6 class="pt-2">{{ \App\Helpers\Utils::lingual(['Interested in working with us?', 'আমাদের সাথে কাজ করতে চান?']) }}</h6>
                        <h2 class="py-4">{{ \App\Helpers\Utils::lingual(['Contact us to imagine more with your next project.', 'আপনার পরবর্তী প্রজেক্ট নিয়ে ভাবতে আমাদের সাথে যোগাযোগ করুন।']) }}</h2>
                        <a href="{{ route('contact') }}">{{ \App\Helpers\Utils::lingual(['Contact Us', 'যোগাযোগ করুন']) }}</a>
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
                        <img src="{{ $gData['siteSettings']?->prop('logo') ? $gData['siteSettings']->getImageUrl('logo') : asset('_common/img/logo.png') }}" alt="arch_CELL logo">
                    </div>
                    <p>{{ \App\Helpers\Utils::lingual([
                        $gData['siteSettings']?->prop('footer_description') ?: 'Arch_cell is a renowned conglomerate consultancy firm offering a whole spectrum of Engineering and architectural design, planning and implementation solutions with a rainbow of services. The group has earned an immaculate reputation for tailoring innovative solutions for diverse sectors, blending technology, form and functionality creating ergonomic, aesthetic buildings and infrastructure.',
                        $gData['siteSettings']?->prop('footer_description_bn') ?: 'আর্চসেল একটি স্বনামধন্য কনসালটেন্সি প্রতিষ্ঠান যা ইঞ্জিনিয়ারিং এবং আর্কিটেকচারাল ডিজাইন, পরিকল্পনা ও বাস্তবায়নের বিভিন্ন সেবা প্রদান করে। প্রতিষ্ঠানটি বিভিন্ন সেক্টরে উদ্ভাবনী সমাধান তৈরিতে সুনাম অর্জন করেছে, যা প্রযুক্তি, রূপ এবং কার্যকারিতাকে একত্রিত করে আরামদায়ক ও নান্দনিক ভবন ও অবকাঠামো গড়ে তোলে।',
                    ]) }}
                    </p>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-sm-12 p-4">
                <h4>{{ \App\Helpers\Utils::lingual(['Useful Links', 'গুরুত্বপূর্ণ লিংক']) }}</h4>
                <ul class="footer-icon footer-gap">
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('home') }}">{{ \App\Helpers\Utils::lingual(['Home Page', 'হোম পেজ']) }}</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('about-us') }}">{{ \App\Helpers\Utils::lingual(['About Us', 'আমাদের সম্পর্কে']) }}</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('home') }}#services">{{ \App\Helpers\Utils::lingual(['Services', 'সেবা']) }}</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('team-members.index') }}">{{ \App\Helpers\Utils::lingual(['Team', 'টিম']) }}</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('testimonial-form') }}">{{ \App\Helpers\Utils::lingual(['Share Your Feedback', 'আপনার মতামত জানান']) }}</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('terms') }}">{{ \App\Helpers\Utils::lingual(['Terms of service', 'শর্তাবলী']) }}</a></li>
                    <li><i class="fa-solid fa-chevron-right"></i><a href="{{ route('privacy-policy') }}">{{ \App\Helpers\Utils::lingual(['Privacy policy', 'প্রাইভেসি পলিসি']) }}</a></li>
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
                <h4>{{ \App\Helpers\Utils::lingual(['Get In Touch', 'যোগাযোগ করুন']) }}</h4>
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
                        @if($gData['contactInfo']?->prop('facebookUrl'))
                            <li>
                                <a href="{{ $gData['contactInfo']->prop('facebookUrl') }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                            </li>
                        @endif
                        @if($gData['contactInfo']?->prop('twitterUrl'))
                            <li>
                                <a href="{{ $gData['contactInfo']->prop('twitterUrl') }}" target="_blank" rel="noopener" aria-label="Twitter / X"><i class="fa-brands fa-twitter"></i></a>
                            </li>
                        @endif
                        @if($gData['contactInfo']?->prop('whatsappNumber'))
                            <li>
                                <a href="https://wa.me/{{ $gData['contactInfo']->prop('whatsappNumber') }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                            </li>
                        @endif
                        @if($gData['contactInfo']?->prop('messengerUrl'))
                            <li>
                                <a href="{{ $gData['contactInfo']->prop('messengerUrl') }}" target="_blank" rel="noopener" aria-label="Messenger"><i class="fa-brands fa-facebook-messenger"></i></a>
                            </li>
                        @endif
                        @if($gData['contactInfo']?->prop('linkedinUrl'))
                            <li>
                                <a href="{{ $gData['contactInfo']->prop('linkedinUrl') }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                            </li>
                        @endif
                        @if($gData['contactInfo']?->prop('instagramUrl'))
                            <li>
                                <a href="{{ $gData['contactInfo']->prop('instagramUrl') }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-sm-6 p-4 ">{{ \App\Helpers\Utils::lingual([
                $gData['siteSettings']?->prop('copyright_name') ?: '© Copyright arch_CELL. All Rights Reserved',
                $gData['siteSettings']?->prop('copyright_name_bn') ?: '© কপিরাইট আর্চসেল। সর্বস্বত্ব সংরক্ষিত',
            ]) }} </div>
            <div class="col-12 col-sm-6 p-4 text-lg-end text-xs-start">Developed by <a href="#" class="c-01">Bee-Themes</a></div>
        </div>
    </div>
</footer>

<!-- GO TO TOP -->
<div class="top-div ">
    <a href="#" class="top gotop d-none animate__animated animate__fadeInDown" aria-label="Back to top"><i class="fa-solid fa-angles-up" aria-hidden="true"></i></a>
</div>
<!-- GO TO TOP -->

@if($gData['siteSettings']?->prop('projects_fab_enabled', true))
    <!-- FLOATING PROJECTS (mobile) -->
    <a href="{{ $gData['siteSettings']?->prop('projects_fab_link') ?: route('projects.index') }}" class="projects-fab pos-{{ $gData['siteSettings']?->prop('projects_fab_position', 'bottom-right') }}" aria-label="{{ \App\Helpers\Utils::lingual([$gData['siteSettings']?->prop('projects_fab_label') ?: 'View Projects', $gData['siteSettings']?->prop('projects_fab_label_bn') ?: 'প্রজেক্টসমূহ দেখুন']) }}">
        <i class="fa-solid {{ $gData['siteSettings']?->prop('projects_fab_icon', 'fa-diagram-project') }}" aria-hidden="true"></i>
    </a>
    <!-- FLOATING PROJECTS END -->
@endif

@if($gData['siteSettings']?->prop('splash_enabled', true))
    @php
        $splashTitle = \App\Helpers\Utils::lingual([
            $gData['siteSettings']?->prop('splash_title') ?: 'arch_CELL',
            $gData['siteSettings']?->prop('splash_title_bn') ?: 'arch_CELL',
        ]);
        $splashSubtitle = \App\Helpers\Utils::lingual([
            $gData['siteSettings']?->prop('splash_subtitle') ?: '',
            $gData['siteSettings']?->prop('splash_subtitle_bn') ?: '',
        ]);
    @endphp
    @php
        $splashLogoUrl = $gData['siteSettings']?->prop('splash_logo')
            ? $gData['siteSettings']->getImageUrl('splash_logo')
            : ($gData['siteSettings']?->prop('logo') ? $gData['siteSettings']->getImageUrl('logo') : asset('_common/img/logo.png'));
    @endphp
    <!-- SPLASH SCREEN -->
    <div class="splash-screen" id="splashScreen" style="
        --splash-bg: {{ $gData['siteSettings']?->prop('splash_bg_color', '#0d1f17') }};
        --splash-title-color: {{ $gData['siteSettings']?->prop('splash_title_color', '#ffffff') }};
        --splash-subtitle-color: {{ $gData['siteSettings']?->prop('splash_subtitle_color', '#34d399') }};
        --splash-fade-in: {{ (int) $gData['siteSettings']?->prop('splash_fade_in_ms', 700) }}ms;
        --splash-fade-out: {{ (int) $gData['siteSettings']?->prop('splash_fade_out_ms', 600) }}ms;
        --splash-logo-size: {{ (int) $gData['siteSettings']?->prop('splash_logo_size', 100) }}px;
        --splash-title-size: {{ (int) $gData['siteSettings']?->prop('splash_title_font_size', 32) }}px;
        --splash-subtitle-size: {{ (int) $gData['siteSettings']?->prop('splash_subtitle_font_size', 14) }}px;
    ">
        <img src="{{ $splashLogoUrl }}" class="splash-logo" alt="{{ $splashTitle }}">
        <div class="splash-title">{{ $splashTitle }}</div>
        @if(!empty($splashSubtitle))
            <div class="splash-subtitle">{{ $splashSubtitle }}</div>
        @endif
    </div>
    <script>
        (function () {
            var holdMs = {{ (int) $gData['siteSettings']?->prop('splash_hold_ms', 1200) }};
            var fadeOutMs = {{ (int) $gData['siteSettings']?->prop('splash_fade_out_ms', 600) }};
            var splash = document.getElementById('splashScreen');

            setTimeout(function () {
                if (!splash) return;
                splash.classList.add('splash-hide');
                setTimeout(function () {
                    splash.remove();
                }, fadeOutMs);
            }, holdMs);
        })();
    </script>
    <!-- SPLASH SCREEN END -->
@endif
<!-- PRE LOADER -->

@if($gData['contactInfo']?->prop('whatsappNumber', false))
    <!-- FLOATING WHATSAPP -->
    <button class="wa-fab" id="waBtn" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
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
                <h3>{{ \App\Helpers\Utils::lingual(['Customer Support', 'কাস্টমার সাপোর্ট']) }}</h3>
                <p>{{ \App\Helpers\Utils::lingual(["Have a question? Chat with us on WhatsApp and we'll get back to you shortly.", 'কোনো প্রশ্ন আছে? হোয়াটসঅ্যাপে আমাদের সাথে চ্যাট করুন, আমরা শীঘ্রই সাড়া দেব।']) }}</p>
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
                    <span>{{ \App\Helpers\Utils::lingual(['Start a WhatsApp Chat', 'হোয়াটসঅ্যাপে চ্যাট শুরু করুন']) }}</span>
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
