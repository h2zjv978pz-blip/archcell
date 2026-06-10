<x-frontend.layout>
    @section('title', 'Home')

    @section('main-content')
        <!-- Home Slide Start-->
        <section id="home">
            <div class="home-slide container-fluid">
                <div id="SlideImg" class="carousel slide carousel-fade" data-bs-ride="carousel"
                     data-bs-pause="false">
                    <div class="carousel-inner">
                        @foreach($data['homeSlides'] as $homeSlide)
                            <div class="carousel-item {{ $loop->index === 0 ? 'active' : '' }} slide-contain" data-bs-interval="3500" style="background-image: url('{{ $homeSlide->getImageUrl('image') }}')">
                                <div class="carousel-caption d-md-block">
                                    <div class="slide-contain-text">
                                        <h2 class="animate__animated animate__fadeInDown">arch_C<span>E</span>LL</h2>
                                        <p class="animate__animated animate__fadeInLeft">{{ $homeSlide->prop('title', 'Vision for Future') }}</p>
                                        <div class="animate__animated animate__fadeInUpBig my-btn-div">
                                            <a href="{{ $homeSlide->prop('link', route('home', ['#projects'])) }}" class="my-btn btn-02">View Projects</a>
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
            </div>
        </section>
        <!-- Home Slide End-->

        <!-- Projects Section -->
        <section id="projects" class="pd-top pd-bottom">
            <div class="container">
                <div class="title">
                    <span>PROJECTS</span>
                    <h2>Latest works</h2>
                </div>

                <div class="button-group filters-button-group port-btn align-center mb-4 portfolio-nav">
                    <button class="me-4 mb-3 filter-btn active" data-filter="all">All</button>

                    @foreach($data['projectCategories'] as $category)
                        <button class="me-4 mb-3 filter-btn" data-filter=".{{ $category->getSlug('name') }}">{{ $category->prop('name') }}</button>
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

                                <div class="overflow-hidden col-xl-3 col-lg-4 col-md-6 col-12 isotope-item video">
                                    <div class="work">
                                        <div class="work-box">
                                            <div class="work-text">
                                                <a class="video-link" data-bs-toggle="modal" data-bs-target="#project-video-modal"
                                                   data-video-url="{{ $isYouTube ? $project->prop('video') : $project->getVideoUrl() }}"
                                                   data-video-type="{{ $isYouTube ? 'youtube' : 'upload' }}"
                                                   data-title="{{ $project->prop('name') }}">
                                                    {{ $project->prop('name') }}
                                                </a>
                                            </div>
                                            <div class="zoom">
                                                <img src="{{ $project->getImageUrl('feature_image') }}" alt="">
                                            </div>
                                            <div class="work-view video-view">
                                                <a class="video-link" data-bs-toggle="modal" data-bs-target="#project-video-modal"
                                                   data-video-url="{{ $isYouTube ? $project->prop('video') : $project->getVideoUrl() }}"
                                                   data-video-type="{{ $isYouTube ? 'youtube' : 'upload' }}"
                                                   data-title="{{ $project->prop('name') }}">
                                                    <i class="fa-solid fa-circle-play"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="overflow-hidden col-xl-3 col-lg-4 col-md-6 col-12 isotope-item {{ $project->parent->getSlug('name') }}">
                                    <div class="work">
                                        <div class="work-box">
                                            <div class="work-text"><a href="{{ route('projects.show', $project->id) }}">{{ $project->prop('name') }}</a></div>
                                            <div class="zoom"><img src="{{ $project->getImageUrl('feature_image') }}" alt=""></div>
                                            <div class="work-view"><a href="{{ route('projects.show', $project->id) }}"><i class="fa-solid fa-expand"></i></a></div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <!-- Projects Section End -->

        <!-- About Section -->
        <section id="about" class="pd-top pd-bottom">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="about-home-box">
                            <div class="about-home-text">
                                <div class="title">
                                    <span>WHO WE ARE</span>
                                    <h2>About arch_CELL</h2>
                                </div>
                                <p>
                                    Arch_cell is a renowned conglomerate consultancy firm offering a whole spectrum of Engineering and architectural design, planning and implementation solutions with a rainbow of services. The group has earned an immaculate reputation for tailoring innovative solutions for diverse sectors, blending technology, form and functionality creating ergonomic, aesthetic buildings and infrastructure. Arch_cell has a wealth of experience of over 8 years, in a wide range of sectors in the global arena and a high degree of professional expertise to handle projects from concept to creation.
                                </p>
                                <div class="my-btn-div">
                                    <a href="{{ route('about-us') }}" class="my-btn btn-02">MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 about-side">
                        <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active" data-bs-interval="3000">
                                    <img src="{{ asset('_common/img/slide-sm-1.jpg') }}" class="d-block w-100" alt="...">
                                    <div class="carousel-caption animate__animated animate__fadeInUpBig d-none d-md-block">
                                        <h5>Commercial design for project</h5>
                                        <p>Experienced & Well knowledgeable Interior designers. These cases are perfectly.</p>
                                    </div>
                                </div>
                                <div class="carousel-item" data-bs-interval="3000">
                                    <img src="{{ asset('_common/img/slide-sm-2.jpg') }}" class="d-block w-100" alt="...">
                                    <div class="carousel-caption animate__animated animate__fadeInUpBig d-none d-md-block">
                                        <h5>Interior Design</h5>
                                        <p>Some representative placeholder content for the second slide.</p>
                                    </div>
                                </div>
                                <div class="carousel-item" data-bs-interval="3000">
                                    <img src="{{ asset('_common/img/slide-sm-3.jpg') }}" class="d-block w-100" alt="...">
                                    <div class="carousel-caption animate__animated animate__fadeInUpBig d-none d-md-block">
                                        <h5>Low cost interior designing</h5>
                                        <p>Some representative placeholder content for the third slide.</p>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About Section End -->

        <section id="services" class="pd-top pd-bottom bg-color">
            <div class="container">
                <div class="title">
                    <span>SERVICES</span>
                    <h2>What We Provide</h2>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/design.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Architectural Design</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/structure.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Structural Design</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/planning.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Industrial Planning</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/urban.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Urban Planning & Design</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/Land.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Landscaping</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/assessment.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Building Assessment & Testing</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/Interior.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Interior Design</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/management.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Project Management</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/Project.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Design Built Projects</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-6 mt-4">
                        <div class="service-wrapper">
                            <div class="service-inner">
                                <div class="service-icon"><img src="{{ asset('_frontend/assets/images/services/optimization.png') }}" alt=""></div>
                                <div class="service-info">
                                    <h5>Retrofitting</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="fact">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 fact-year">
                        <div class="year">
                            {{ $data['achievementCounters']?->prop('experienceYears', null) ?? 12 }}+
                        </div>
                        <div class="year-text">
                            years transforming places and <br> creating plans that improve life
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <!-- counter part -->
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-smile"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('clients', null) ?? 150 }}</span></div>
                                    <div class="counter-title">Clients</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-like2"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('projects', null) ?? 274 }}</span></div>
                                    <div class="counter-title">Projects</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-alarm"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('hoursOfSupport', null) ?? 1364 }}</span></div>
                                    <div class="counter-title">Hours Of Support</div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="counter-box py-3">
                                    <i class="pe-7s-users"></i>
                                    <div class="pt-4"><span class="counter">{{ $data['achievementCounters']?->prop('hardWorkers', null) ?? 18 }}</span></div>
                                    <div class="counter-title">Hard Workers</div>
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
                <div class="title">
                    <span>CLIENTS</span>
                    <h2>Our Valuable Clients</h2>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xl-10">
                        <div class="owl-carousel clients-carousel owl-theme client-owl">
                            @foreach($data['clients'] as $client)
                                <div class="client-box">
                                    <img src="{{ $client->getImageUrl('logo') }}" title="{{ $client->prop('name') }}" alt="{{ $client->prop('name') }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="testimonials">
            <div class="container">
                <div class="title">
                    <span>TESTIMONIAL</span>
                    <h2>Client Reviews</h2>
                </div>
                <div class="row mt-5  justify-content-center align-center">
                    <div class="col-xl-9 col-lg-9 col-md-10 col-sm-12 mb-5">
                        <div class="owl-carousel testimonial-carousel owl-theme">
                            @foreach($data['testimonials'] as $testimonial)
                                <div class="mg-x">
                                    <div class="comment">
                                        <div class="comment-icon"><img src="{{ asset('_frontend/assets/images/quote.png') }}" alt="quote_img"></div>
                                        <p class="py-3">
                                            <q>{{ $testimonial->prop('testimonial', "It was a pleasure of working with them. They were attentive, professional, and always took the time to listen to my needs and concerns") }}</q>
                                        </p>
                                        <div class="d-inline-block">
                                            <div class="comment-elements">
                                                @if($testimonial->prop('photo'))
                                                    <div class="comment-img"><img src="{{ $testimonial->getImageUrl('photo') }}" alt="{{ $testimonial->prop('person') }}"></div>
                                                @endif
                                                <div class="comment-info">
                                                    <h6>{{ $testimonial->prop('person') }}</h6>
                                                    <span class="main-color-text">{{ $testimonial->prop('designation') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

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
    @endsection

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var videoLinks = document.querySelectorAll('.video-link');
                var videoModal = document.getElementById('project-video-modal');
                var videoContent = document.getElementById('videoContent');
                var videoTitle = document.getElementById('videoTitle');

                // Attach click listeners for video links to load the video into the modal
                videoLinks.forEach(function(link) {
                    link.addEventListener('click', function() {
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
