<x-frontend.layout>
    @section('title', 'Projects')
    @section('meta-description', 'Explore the full portfolio of architecture, interior, structural and urban planning projects designed and delivered by arch_CELL.')

    @section('styles')
        <link rel="stylesheet" href="{{ asset('_frontend/assets/css/zha-home.css') }}?v=6">
    @endsection

    @section('main-content')
        <div class="zha-home">
            <section id="breadcrumb">
                <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/bg-blog-cmp.jpg') }}')">
                    <div class="breadcrumb-text-wrap">
                        <h2>{{ \App\Helpers\Utils::lingual(['Projects', 'প্রজেক্ট']) }}</h2>
                    </div>
                </div>
            </section>

            <section id="projects" class="pd-top pd-bottom">
                <div class="container">
                    <div class="title zha-reveal">
                        <span>{{ \App\Helpers\Utils::lingual(['PORTFOLIO', 'পোর্টফোলিও']) }}</span>
                        <h2>{{ \App\Helpers\Utils::lingual(['All projects', 'সকল প্রজেক্ট']) }}</h2>
                    </div>

                    <div class="button-group filters-button-group port-btn align-center mb-4 portfolio-nav">
                        <button class="me-4 mb-3 filter-btn active" data-filter="all">{{ \App\Helpers\Utils::lingual(['All', 'সকল']) }}</button>

                        @foreach($data['projectCategories'] as $category)
                            <button class="me-4 mb-3 filter-btn" data-filter=".{{ $category->getSlug('name') }}">{{ $category->langProp('name') }}</button>
                        @endforeach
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
                                        <div class="work">
                                            <div class="work-box">
                                                <div class="work-text">
                                                    <a class="video-link" data-bs-toggle="modal" data-bs-target="#project-video-modal"
                                                       data-video-url="{{ $isYouTube ? $project->prop('video') : $project->getVideoUrl() }}"
                                                       data-video-type="{{ $isYouTube ? 'youtube' : 'upload' }}"
                                                       data-title="{{ $project->langProp('name') }}">
                                                        {{ $project->langProp('name') }}
                                                    </a>
                                                </div>
                                                <div class="zoom">
                                                    <img src="{{ $project->getImageUrl('feature_image') }}" alt="" loading="lazy">
                                                </div>
                                                <div class="work-view video-view">
                                                    <a class="video-link" data-bs-toggle="modal" data-bs-target="#project-video-modal"
                                                       data-video-url="{{ $isYouTube ? $project->prop('video') : $project->getVideoUrl() }}"
                                                       data-video-type="{{ $isYouTube ? 'youtube' : 'upload' }}"
                                                       data-title="{{ $project->langProp('name') }}">
                                                        <i class="fa-solid fa-circle-play"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="overflow-hidden col-xl-3 col-lg-4 col-md-6 col-6 isotope-item {{ $project->parent->getSlug('name') }} zha-reveal" style="--zha-delay: {{ ($loop->index % 4) * 0.12 }}s">
                                        <div class="work">
                                            <div class="work-box">
                                                <div class="work-text"><a href="{{ route('projects.show', $project->id) }}">{{ $project->langProp('name') }}</a></div>
                                                <div class="zoom"><img src="{{ $project->getImageUrl('feature_image') }}" alt="" loading="lazy"></div>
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
        </div>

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
        <script src="{{ asset('_frontend/assets/js/zha-home.js') }}?v=3"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var videoLinks = document.querySelectorAll('.video-link');
                var videoModal = document.getElementById('project-video-modal');
                var videoContent = document.getElementById('videoContent');
                var videoTitle = document.getElementById('videoTitle');

                videoLinks.forEach(function(link) {
                    link.addEventListener('click', function() {
                        var videoUrl = this.getAttribute('data-video-url');
                        var videoType = this.getAttribute('data-video-type');
                        var title = this.getAttribute('data-title');

                        videoTitle.textContent = title;

                        if (videoType === 'youtube') {
                            videoContent.innerHTML = `
                            <iframe src="https://www.youtube.com/embed/${videoUrl}?autoplay=1&rel=0" title="${title}"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen class="w-100 h-100"></iframe>
                        `;
                        } else {
                            videoContent.innerHTML = `
                            <video id="videoPlayer" controls autoplay class="w-100 h-100">
                                <source src="${videoUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        `;
                        }
                    });
                });

                videoModal.addEventListener('hidden.bs.modal', function() {
                    videoContent.innerHTML = '';
                    videoTitle.textContent = '';
                });
            });
        </script>
    @endsection
</x-frontend.layout>
