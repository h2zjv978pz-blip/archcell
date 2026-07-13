<x-frontend.layout>
    @section('title', 'Home')
    @section('meta-description', 'arch_CELL is a renowned architecture and engineering consultancy in Bangladesh offering architectural design, structural design, urban planning, landscaping and interior design - 15+ years, 100+ projects.')

    @section('styles')
        @if(!empty($data['homeSlides']) && $data['homeSlides']->isNotEmpty())
            <link rel="preload" as="image" fetchpriority="high" href="{{ $data['homeSlides']->first()->getImageUrl('image') }}">
        @endif
        <link rel="stylesheet" href="{{ asset('_frontend/assets/css/zha-home.css') }}?v=21">
        <link rel="stylesheet" href="{{ asset('_frontend/assets/css/zha-testimonials.css') }}?v=2">

        @php
            $heroSliderSettings = $data['heroSliderSettings'] ?? null;

            $heroSizeMap = [
                'heading'   => [
                    'sm' => 'clamp(.9rem, 2vw, 1.6rem)',
                    'md' => 'clamp(1rem, 2.5vw, 2.1rem)',
                    'lg' => 'clamp(1.4rem, 3.5vw, 3rem)',
                    'xl' => 'clamp(2rem, 5vw, 4.2rem)',
                ],
                'paragraph' => [
                    'sm' => 'clamp(.8rem, 1.1vw, .95rem)',
                    'md' => 'clamp(.95rem, 1.4vw, 1.15rem)',
                    'lg' => 'clamp(1.1rem, 1.7vw, 1.4rem)',
                ],
            ];

            $heroShadowMap = [
                'none' => 'none',
                'sm'   => '0 1px 4px rgba(0, 0, 0, .35)',
                'md'   => '0 2px 10px rgba(0, 0, 0, .5)',
                'lg'   => '0 4px 20px rgba(0, 0, 0, .7)',
            ];

            $heroHAlignMap = [
                'left'   => ['text-align' => 'left',   'items' => 'flex-start', 'ml' => '0',    'mr' => 'auto'],
                'center' => ['text-align' => 'center', 'items' => 'center',     'ml' => 'auto', 'mr' => 'auto'],
                'right'  => ['text-align' => 'right',  'items' => 'flex-end',   'ml' => 'auto', 'mr' => '0'],
            ];
            $heroVAlignMap = [
                'top'    => ['top' => '140px', 'bottom' => 'auto', 'transform' => 'none'],
                'middle' => ['top' => '50%',   'bottom' => 'auto', 'transform' => 'translateY(-50%)'],
                'bottom' => ['top' => 'auto',  'bottom' => '70px', 'transform' => 'none'],
            ];

            $heroPositionVars = function ($position) use ($heroHAlignMap, $heroVAlignMap) {
                [$v, $h] = array_pad(explode('-', $position ?: '', 2), 2, null);
                $align = $heroHAlignMap[$h] ?? $heroHAlignMap['left'];
                $vpos = $heroVAlignMap[$v] ?? $heroVAlignMap['bottom'];

                return [
                    '--hero-text-align'        => $align['text-align'],
                    '--hero-items-align'       => $align['items'],
                    '--hero-text-margin-left'  => $align['ml'],
                    '--hero-text-margin-right' => $align['mr'],
                    '--hero-caption-top'       => $vpos['top'],
                    '--hero-caption-bottom'    => $vpos['bottom'],
                    '--hero-caption-transform' => $vpos['transform'],
                ];
            };

            $heroPosition = $heroSliderSettings?->prop('content_position');
            if (!$heroPosition) {
                $legacyAlign = $heroSliderSettings?->prop('content_align');
                $heroPosition = $legacyAlign ? "bottom-{$legacyAlign}" : 'bottom-left';
            }
            $heroPositionVarsToCss = function ($vars) {
                return collect($vars)->map(fn ($v, $k) => "{$k}: {$v};")->implode(' ');
            };
        @endphp
        <style>
            .zha-home {
                @if($heroSliderSettings)
                    --hero-overlay-rgb: {{ \App\Helpers\Utils::hexToRgb($heroSliderSettings->prop('overlay_color', '#000000')) }};
                    --hero-overlay-opacity-top: {{ $heroSliderSettings->prop('overlay_opacity_top', 8) / 100 }};
                    --hero-overlay-opacity-bottom: {{ $heroSliderSettings->prop('overlay_opacity_bottom', 35) / 100 }};
                    --hero-overlay-blend: {{ $heroSliderSettings->prop('blend_mode', 'normal') }};
                    --hero-height-desktop: {{ $heroSliderSettings->prop('hero_height_desktop', 100) }}vh;
                    --hero-height-mobile: {{ $heroSliderSettings->prop('hero_height_mobile', 100) }}vh;
                @endif
                --hero-heading-font: '{{ $heroSliderSettings?->prop('heading_font', 'Poppins') }}', sans-serif;
                --hero-heading-size: {{ $heroSizeMap['heading'][$heroSliderSettings?->prop('heading_size', 'md')] ?? $heroSizeMap['heading']['md'] }};
                --hero-heading-color: {{ $heroSliderSettings?->prop('heading_color', '#ffffff') }};
                --hero-text-font: '{{ $heroSliderSettings?->prop('paragraph_font', 'Poppins') }}', sans-serif;
                --hero-text-size: {{ $heroSizeMap['paragraph'][$heroSliderSettings?->prop('paragraph_size', 'md')] ?? $heroSizeMap['paragraph']['md'] }};
                --hero-text-color: {{ $heroSliderSettings?->prop('paragraph_color', '#ffffff') }};
                --hero-heading-shadow: {{ $heroShadowMap[$heroSliderSettings?->prop('heading_shadow', 'none')] ?? $heroShadowMap['none'] }};
                --hero-text-shadow: {{ $heroShadowMap[$heroSliderSettings?->prop('paragraph_shadow', 'none')] ?? $heroShadowMap['none'] }};
                {!! $heroPositionVarsToCss($heroPositionVars($heroPosition)) !!}
            }
        </style>
    @endsection

    @section('main-content')
    <div class="zha-home">
        <h1 class="visually-hidden">arch_CELL — Architecture, Structural &amp; Seismic Engineering Consultancy in Bangladesh</h1>

        <!-- Home Slide Start-->
        <section id="home">
            <div class="home-slide container-fluid">
                <div id="SlideImg" class="carousel slide carousel-fade" data-bs-ride="carousel"
                     data-bs-pause="false">
                    <div class="carousel-inner">
                        @foreach($data['homeSlides'] as $homeSlide)
                            <div class="carousel-item {{ $loop->index === 0 ? 'active' : '' }} slide-contain" data-bs-interval="6500">
                                <div class="slide-fg" style="background-image: url('{{ $homeSlide->getImageUrl('image') }}'); background-position: {{ $homeSlide->prop('image_position', 'center') }};"></div>
                                <div class="carousel-caption d-md-block" @if($homeSlide->prop('content_position')) style="{{ $heroPositionVarsToCss($heroPositionVars($homeSlide->prop('content_position'))) }}" @endif>
                                    <div class="slide-contain-text">
                                        <h2 class="animate__animated animate__fadeInDown">{{ $homeSlide->langProp('heading') ?: ($heroSliderSettings?->langProp('heading', "Architecture for Bangladesh's realities.") ?: "Architecture for Bangladesh's realities.") }}</h2>
                                        <p class="animate__animated animate__fadeInLeft">{{ $homeSlide->langProp('paragraph') ?: ($heroSliderSettings?->langProp('paragraph', 'Earthquakes, floods, heat, and the weight of cultural memory — we design buildings that answer to all of them. From sacred spaces to civic landmarks, arch_CELL builds for the way this country actually lives.') ?: 'Earthquakes, floods, heat, and the weight of cultural memory — we design buildings that answer to all of them. From sacred spaces to civic landmarks, arch_CELL builds for the way this country actually lives.') }}</p>
                                        <div class="animate__animated animate__fadeInUpBig my-btn-div">
                                            <a href="{{ $heroSliderSettings?->prop('button1_link') ?: route('home', ['#projects']) }}" class="my-btn btn-02 view-work-btn"><span>{{ $heroSliderSettings?->langProp('button1_label', 'View Our Work') ?: 'View Our Work' }}</span></a>
                                            <a href="{{ $heroSliderSettings?->prop('button2_link') ?: route('contact') }}" class="my-btn btn-01">{{ $heroSliderSettings?->langProp('button2_label', 'Start a Project') ?: 'Start a Project' }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#SlideImg"
                            data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#SlideImg"
                            data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <a href="#projects" class="scroll-cue" aria-label="Scroll to projects">
                    <span></span>
                </a>
            </div>
        </section>
        <!-- Home Slide End-->

        <!-- Projects Section -->
        <section id="projects" class="pd-top pd-bottom">
            <div class="container">
                <div class="title zha-reveal">
                    <span>{{ \App\Helpers\Utils::lingual(['PROJECTS', 'প্রজেক্ট']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Latest works', 'সাম্প্রতিক কাজ']) }}</h2>
                </div>

                <div class="button-group filters-button-group port-btn align-center mb-4 portfolio-nav">
                    <button class="me-4 mb-3 filter-btn active" data-filter="all">{{ \App\Helpers\Utils::lingual(['All', 'সকল']) }}</button>

                    @foreach($data['projectCategories'] as $category)
                        <button class="me-4 mb-3 filter-btn" data-filter=".{{ $category->getSlug('name') }}">{{ $category->langProp('name') }}</button>
                    @endforeach

                    {{--                    <a href="{{ route('video-gallery') }}" class="mb-3 filter-btn">Video</a>--}}
                </div>
                <div id="isotope">
                    <div class="row">
                        @foreach($data['projects'] as $project)
                            @if(strtolower($project->parent->prop('name', '')) == 'video')
                                @php
                                    $isYouTube = App\Helpers\Utils::isYouTubeVideo($project->prop('video'));
                                    if ($isYouTube) {
                                        $thumbnailUrl = "https://img.youtube.com/vi/{$project->prop('video')}/hqdefault.jpg";
                                    } else {
                                        $thumbnailUrl = $project->getImageUrl('feature_image');
                                    }
                                @endphp

                                <div class="overflow-hidden col-xl-3 col-lg-4 col-md-6 col-6 isotope-item video zha-reveal" style="--zha-delay: {{ ($loop->index % 4) * 0.12 }}s">
                                    <a href="#" class="work video-link" data-bs-toggle="modal" data-bs-target="#project-video-modal"
                                       data-video-id="{{ $project->id }}"
                                       data-video-url="{{ $isYouTube ? $project->prop('video') : $project->getVideoUrl() }}"
                                       data-video-type="{{ $isYouTube ? 'youtube' : 'upload' }}"
                                       data-title="{{ $project->langProp('name') }}">
                                        <div class="work-box">
                                            <div class="work-text">
                                                <span>{{ $project->langProp('name') }}</span>
                                            </div>
                                            <div class="zoom">
                                                <img src="{{ $project->getImageUrl('feature_image') }}" alt="{{ $project->langProp('name') }}" loading="lazy">
                                            </div>
                                            <div class="work-view video-view">
                                                <i class="fa-solid fa-circle-play"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @else
                                <div class="overflow-hidden col-xl-3 col-lg-4 col-md-6 col-6 isotope-item {{ $project->parent->getSlug('name') }} zha-reveal" style="--zha-delay: {{ ($loop->index % 4) * 0.12 }}s">
                                    <a href="{{ route('projects.show', $project->id) }}" class="work">
                                        <div class="work-box">
                                            <div class="work-text"><span>{{ $project->langProp('name') }}</span></div>
                                            <div class="zoom"><img src="{{ $project->getImageUrl('feature_image') }}" alt="{{ $project->langProp('name') }}" loading="lazy"></div>
                                            <div class="work-view"><i class="fa-solid fa-expand"></i></div>
                                        </div>
                                    </a>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                <div class="text-center mt-5 zha-reveal">
                    <a href="{{ route('projects.index') }}" class="view-all-btn">{{ \App\Helpers\Utils::lingual(['View All Projects', 'সকল প্রজেক্ট দেখুন']) }}</a>
                </div>
            </div>
        </section>
        <!-- Projects Section End -->

        <!-- About Section -->
        <section id="about" class="pd-top pd-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 zha-reveal">
                        <div class="about-home-box">
                            <div class="about-home-text">
                                <div class="title">
                                    <span>{{ \App\Helpers\Utils::lingual(['WHO WE ARE', 'আমরা কারা']) }}</span>
                                    <h2>{{ \App\Helpers\Utils::lingual(['About arch_CELL', 'আর্চসেল সম্পর্কে']) }}</h2>
                                </div>
                                <p>
                                    {{ \App\Helpers\Utils::lingual([
                                        'Arch_cell is a renowned conglomerate consultancy firm offering a whole spectrum of Engineering and architectural design, planning and implementation solutions with a rainbow of services. The group has earned an immaculate reputation for tailoring innovative solutions for diverse sectors, blending technology, form and functionality creating ergonomic, aesthetic buildings and infrastructure. Arch_cell has a wealth of experience of over 8 years, in a wide range of sectors in the global arena and a high degree of professional expertise to handle projects from concept to creation.',
                                        'আর্চসেল একটি স্বনামধন্য কনসালটেন্সি প্রতিষ্ঠান যা ইঞ্জিনিয়ারিং এবং আর্কিটেকচারাল ডিজাইন, পরিকল্পনা ও বাস্তবায়নের বিভিন্ন সেবা প্রদান করে। প্রতিষ্ঠানটি বিভিন্ন সেক্টরে উদ্ভাবনী সমাধান তৈরিতে সুনাম অর্জন করেছে, যা প্রযুক্তি, রূপ এবং কার্যকারিতাকে একত্রিত করে আরামদায়ক ও নান্দনিক ভবন ও অবকাঠামো গড়ে তোলে। আর্চসেলের বিশ্বব্যাপী বিভিন্ন সেক্টরে ৮ বছরের বেশি অভিজ্ঞতা রয়েছে এবং কনসেপ্ট থেকে সৃষ্টি পর্যন্ত প্রজেক্ট পরিচালনায় উচ্চ পর্যায়ের পেশাদার দক্ষতা রয়েছে।',
                                    ]) }}
                                </p>
                                <div class="my-btn-div">
                                    <a href="{{ route('about-us') }}" class="my-btn btn-02">{{ \App\Helpers\Utils::lingual(['MORE', 'বিস্তারিত']) }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 about-side zha-reveal-zoom" style="--zha-delay: 0.15s">
                        <div class="about-side-image">
                            <img src="{{ asset('_common/img/slide-sm-1.jpg') }}" alt="arch_CELL" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Section End -->

        <section id="services" class="pd-top pd-bottom">
            <div class="container">
                <div class="title zha-reveal">
                    <span>{{ \App\Helpers\Utils::lingual(['SERVICES', 'সেবা']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['What We Provide', 'আমরা যা প্রদান করি']) }}</h2>
                </div>
                <div class="row service-list">
                    @foreach([
                        ['Architectural Design', 'স্থাপত্য ডিজাইন'],
                        ['Structural Design', 'স্ট্রাকচারাল ডিজাইন'],
                        ['Industrial Planning', 'ইন্ডাস্ট্রিয়াল প্ল্যানিং'],
                        ['Urban Planning & Design', 'আরবান প্ল্যানিং ও ডিজাইন'],
                        ['Landscaping', 'ল্যান্ডস্কেপিং'],
                        ['Building Assessment & Testing', 'বিল্ডিং অ্যাসেসমেন্ট ও টেস্টিং'],
                        ['Interior Design', 'ইন্টেরিয়র ডিজাইন'],
                        ['Project Management', 'প্রজেক্ট ম্যানেজমেন্ট'],
                        ['Design Built Projects', 'ডিজাইন বিল্ট প্রজেক্ট'],
                        ['Retrofitting', 'রেট্রোফিটিং'],
                    ] as $index => $service)
                        <div class="col-md-6 col-6 service-item zha-reveal" style="--zha-delay: {{ ($index % 2) * 0.1 }}s">
                            <span class="service-num">{{ sprintf('%02d', $index + 1) }}</span>
                            <h5>{{ \App\Helpers\Utils::lingual($service) }}</h5>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="fact">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 fact-year zha-reveal">
                        <div class="year">
                            {{ $data['achievementCounters']?->prop('experienceYears', null) ?? 12 }}+
                        </div>
                        <div class="year-text">
                            {{ \App\Helpers\Utils::lingual(['years transforming places and creating plans that improve life', 'বছর ধরে স্থান রূপান্তর এবং জীবনমান উন্নত করার পরিকল্পনা তৈরি করছি']) }}
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <!-- counter part -->
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6 zha-reveal" style="--zha-delay: 0s">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-smile"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('clients', null) ?? 150 }}</span></div>
                                    <div class="counter-title">{{ \App\Helpers\Utils::lingual(['Clients', 'ক্লায়েন্ট']) }}</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 zha-reveal" style="--zha-delay: 0.1s">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-like2"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('projects', null) ?? 274 }}</span></div>
                                    <div class="counter-title">{{ \App\Helpers\Utils::lingual(['Projects', 'প্রজেক্ট']) }}</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 zha-reveal" style="--zha-delay: 0.2s">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-alarm"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('hoursOfSupport', null) ?? 1364 }}</span></div>
                                    <div class="counter-title">{{ \App\Helpers\Utils::lingual(['Hours Of Support', 'সাপোর্ট ঘণ্টা']) }}</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6 zha-reveal" style="--zha-delay: 0.3s">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-users"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('hardWorkers', null) ?? 18 }}</span></div>
                                    <div class="counter-title">{{ \App\Helpers\Utils::lingual(['Hard Workers', 'কর্মী']) }}</div>
                                </div>
                            </div>
                        </div>
                        <!-- counter part -->
                    </div>
                </div>
            </div>
        </section>

        <section id="clients" class="pd-top pd-bottom">
            <div class="container">
                <div class="title zha-reveal">
                    <span>{{ \App\Helpers\Utils::lingual(['CLIENTS', 'ক্লায়েন্ট']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Our Valuable Clients', 'আমাদের সম্মানিত ক্লায়েন্ট']) }}</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="zha-clients-grid">
                            @foreach($data['clients'] as $client)
                                <div class="client-box zha-reveal" style="--zha-delay: {{ ($loop->index % 4) * 0.08 }}s">
                                    <img src="{{ $client->getImageUrl('logo') }}" title="{{ $client->prop('name') }}" alt="{{ $client->prop('name') }}" loading="lazy">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if($data['testimonials']->isNotEmpty())
            <section class="tst-section" id="testimonials" aria-label="Client testimonials">
                <div class="tst-inner">
                    <div class="tst-titleblock">
                        <p class="tst-eyebrow">{{ \App\Helpers\Utils::lingual(['Client Register', 'ক্লায়েন্ট রেজিস্টার']) }}</p>
                        <h2 class="tst-heading">{{ \App\Helpers\Utils::lingual(['In our clients\' words', 'আমাদের ক্লায়েন্টদের ভাষায়']) }}</h2>
                    </div>

                    <div class="tst-viewport">
                        <div class="tst-track" id="tstTrack">
                            @foreach($data['testimonials'] as $testimonial)
                                <div class="tst-card">
                                    @if($testimonial->prop('sector'))
                                        <p class="tst-sector">{{ \App\Helpers\Utils::lingual([$testimonial->prop('sector'), $testimonial->prop('sector_bn') ?: $testimonial->prop('sector')]) }}</p>
                                    @endif
                                    <div class="tst-mark" aria-hidden="true">&ldquo;</div>
                                    <div>
                                        <div class="tst-quote">
                                            {{ \App\Helpers\Utils::lingual([$testimonial->prop('testimonial'), $testimonial->prop('testimonial_bn') ?: $testimonial->prop('testimonial')]) }}
                                        </div>
                                        <div class="tst-attrib">
                                            <p class="tst-name">{{ \App\Helpers\Utils::lingual([$testimonial->prop('person'), $testimonial->prop('person_bn') ?: $testimonial->prop('person')]) }}</p>
                                            <p class="tst-role">{{ \App\Helpers\Utils::lingual([$testimonial->prop('designation'), $testimonial->prop('designation_bn') ?: $testimonial->prop('designation')]) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @if($data['testimonials']->count() > 1)
                        <div class="tst-controls">
                            <span class="tst-index" id="tstIndex" aria-live="polite"></span>
                            <div class="tst-dots" id="tstDots" role="tablist" aria-label="Select testimonial"></div>
                            <div class="tst-arrows">
                                <button type="button" id="tstPrev" aria-label="Previous testimonial">&larr;</button>
                                <button type="button" id="tstNext" aria-label="Next testimonial">&rarr;</button>
                            </div>
                        </div>
                    @endif

                    <p class="tst-cta">
                        {{ \App\Helpers\Utils::lingual(['Worked with us on a project?', 'আমাদের সাথে কোনো প্রজেক্টে কাজ করেছেন?']) }}
                        <a href="{{ route('testimonial-form') }}">{{ \App\Helpers\Utils::lingual(['Share your experience', 'আপনার অভিজ্ঞতা জানান']) }}</a>
                    </p>
                </div>
            </section>
        @endif

        @if(count($data['awards']))
            <section id="awards" class="pd-top pd-bottom">
                <div class="container">
                    <div class="title zha-reveal">
                        <span>{{ \App\Helpers\Utils::lingual(['RECOGNITION', 'স্বীকৃতি']) }}</span>
                        <h2>{{ \App\Helpers\Utils::lingual(['Awards & Recognition', 'পুরস্কার ও স্বীকৃতি']) }}</h2>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-xl-10">
                            <div class="zha-awards-grid">
                                @foreach($data['awards'] as $award)
                                    <div class="award-box zha-reveal" style="--zha-delay: {{ ($loop->index % 3) * 0.1 }}s">
                                        @if($award->prop('image'))
                                            <div class="award-image"><img src="{{ $award->getImageUrl('image') }}" alt="{{ $award->prop('title') }}" loading="lazy"></div>
                                        @endif
                                        <div class="award-info">
                                            @if($award->prop('year'))
                                                <span class="award-year">{{ $award->prop('year') }}</span>
                                            @endif
                                            <h5>{{ $award->prop('title') }}</h5>
                                            @if($award->prop('organization'))
                                                <p>{{ $award->prop('organization') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if(count($data['latestBlogs']))
            <section id="news" class="pd-top pd-bottom">
                <div class="container">
                    <div class="title zha-reveal">
                        <span>{{ \App\Helpers\Utils::lingual(['INSIGHTS', 'ইনসাইট']) }}</span>
                        <h2>{{ \App\Helpers\Utils::lingual(['News & Insights', 'সংবাদ ও ইনসাইট']) }}</h2>
                    </div>
                    <div class="row">
                        @foreach($data['latestBlogs'] as $blog)
                            <div class="col-lg-4 zha-reveal" style="--zha-delay: {{ ($loop->index % 3) * 0.1 }}s">
                                <a href="{{ route('blogs.show', $blog->id) }}" class="news-card">
                                    <div class="news-image"><img src="{{ $blog->getFeatureImageUrl() }}" alt="{{ $blog->prop('title') }}" loading="lazy"></div>
                                    <div class="news-info">
                                        <span class="news-date">{{ $blog->created_at->format('d M, Y') }}</span>
                                        <h5>{{ $blog->prop('title') }}</h5>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-4 zha-reveal">
                        <a href="{{ route('blogs.index') }}" class="my-btn btn-02">{{ \App\Helpers\Utils::lingual(['View All Articles', 'সকল প্রবন্ধ দেখুন']) }}</a>
                    </div>
                </div>
            </section>
        @endif

        <div class="modal fade" id="project-video-modal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog  modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        <div class="row align-items-center justify-content-center py-3">
                            <div class="col-lg-12">
                                <div class="ratio ratio-16x9" id="videoContent">
                                    <!-- Video content will be injected here -->
                                </div>
                                <div class="p-3 bg-dark">
                                    <h5 id="videoTitle" class="text-white"></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
        <script src="{{ asset('_frontend/assets/js/zha-home.js') }}?v=3"></script>
        <script src="{{ asset('_frontend/assets/js/zha-testimonials.js') }}?v=1"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var videoLinks = document.querySelectorAll('.video-link');
                var videoModal = document.getElementById('project-video-modal');
                var videoContent = document.getElementById('videoContent');
                var videoTitle = document.getElementById('videoTitle');

                // Attach click listeners for video links to load the video into the modal
                videoLinks.forEach(function(link) {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        var videoUrl = this.getAttribute('data-video-url');
                        var videoType = this.getAttribute('data-video-type');
                        var title = this.getAttribute('data-title');

                        videoTitle.textContent = title;

                        if (videoType === 'youtube') {
                            // Embed YouTube iframe with autoplay
                            videoContent.innerHTML = `
                            <iframe src="https://www.youtube.com/embed/${videoUrl}?autoplay=1&rel=0" title="${title}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen class="w-100 h-100"></iframe>
                        `;
                        } else {
                            // Embed HTML5 video player with autoplay
                            videoContent.innerHTML = `
                            <video id="videoPlayer" controls autoplay class="w-100 h-100">
                                <source src="${videoUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        `;
                        }
                    });
                });

                // Auto open video if videoId exists in the URL
                var urlParams = new URLSearchParams(window.location.search);
                var videoIdParam = urlParams.get('videoId');
                if (videoIdParam) {
                    var targetLink = document.querySelector('.video-link[data-video-id="' + videoIdParam + '"]');
                    if (targetLink) {
                        // Trigger a click on the video link to open the modal
                        targetLink.click();
                    }
                }

                // Clear the video content when the modal is closed
                videoModal.addEventListener('hidden.bs.modal', function() {
                    videoContent.innerHTML = '';
                    videoTitle.textContent = '';
                });
            });


            /*
            const projectVideoModal = $('#project-video-modal');
            const pvmPlayer = $('.pvm-player', projectVideoModal);
            const pvmSrc = $('.pvm-src', projectVideoModal);


            $('.play-project-video').on('click', function () {
                const videoSrc = $(this).data('video-src');
                pvmSrc.attr('src', videoSrc);
                pvmPlayer[0].load();
                pvmPlayer[0].play();
            });

            projectVideoModal.on('hidden.bs.modal', function (e) {
                pvmSrc.attr('src', '');
                pvmPlayer[0].pause();
            });

             */
        </script>
    @endsection
</x-frontend.layout>
