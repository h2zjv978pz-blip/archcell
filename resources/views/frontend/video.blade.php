<x-frontend.layout>
    @section('title', 'Video')
    @section('meta-description', 'Watch arch_CELL\'s featured project films - a showcase of our architecture, design and engineering work.')

    @section('styles')
        <link rel="stylesheet" href="{{ asset('_frontend/assets/css/zha-video.css') }}?v=5">
    @endsection

    @section('main-content')
        @if($data['projects']->isNotEmpty())
            <!-- Video gallery grid: 2 columns on mobile, 4 on desktop -->
            <div class="zha-video-grid">
                <span class="zha-video-label zha-video-grid-label">{{ \App\Helpers\Utils::lingual(['Video', 'ভিডিও']) }}</span>
                <div class="row gx-2 gy-2 px-2">
                    @foreach($data['projects'] as $project)
                        <div class="col-6 col-md-3">
                            <div class="zha-video-grid-item-wrap">
                                <a href="#" class="zha-video-grid-item video-link" data-bs-toggle="modal" data-bs-target="#project-video-modal"
                                   data-video-id="{{ $project->id }}" data-video-url="{{ $project->getVideoUrl() }}" data-video-type="upload" data-title="{{ $project->langProp('name') }}">
                                    <img src="{{ $project->getFeatureImageUrl() }}" alt="{{ $project->langProp('name') }}" loading="lazy">
                                    <span class="zha-video-grid-play"><i class="fa-solid fa-play"></i></span>
                                    <span class="zha-video-grid-title">{{ $project->langProp('name') }}</span>
                                </a>
                                <button type="button" class="zha-video-grid-share" title="{{ \App\Helpers\Utils::lingual(['Share this video', 'ভিডিওটি শেয়ার করুন']) }}"
                                        onclick="shareVideo(event, '{{ $project->id }}', @js($project->langProp('name')))">
                                    <i class="fa-solid fa-share-nodes"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Video playback modal -->
            <div class="modal fade" id="project-video-modal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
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
        @else
            <div class="zha-video-page">
                <span class="zha-video-label">{{ \App\Helpers\Utils::lingual(['Video', 'ভিডিও']) }}</span>
                <img class="zha-video-bg" src="{{ asset('_common/img/bg-architecture-3.jpg') }}" alt="arch_CELL">
            </div>
        @endif
    @endsection

    @section('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var videoLinks = document.querySelectorAll('.video-link');
                var videoModal = document.getElementById('project-video-modal');
                if (!videoModal) return;
                var videoContent = document.getElementById('videoContent');
                var videoTitle = document.getElementById('videoTitle');

                videoLinks.forEach(function (link) {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        var videoUrl = this.getAttribute('data-video-url');
                        var title = this.getAttribute('data-title');
                        var videoId = this.getAttribute('data-video-id');

                        videoTitle.textContent = title;
                        videoContent.innerHTML = `
                            <video id="videoPlayer" controls autoplay playsinline class="w-100 h-100">
                                <source src="${videoUrl}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        `;

                        if (videoId && window.history && window.history.replaceState) {
                            var url = new URL(window.location.href);
                            url.searchParams.set('videoId', videoId);
                            window.history.replaceState(null, '', url);
                        }
                    });
                });

                videoModal.addEventListener('hidden.bs.modal', function () {
                    videoContent.innerHTML = '';
                    videoTitle.textContent = '';

                    if (window.history && window.history.replaceState) {
                        var url = new URL(window.location.href);
                        url.searchParams.delete('videoId');
                        window.history.replaceState(null, '', url);
                    }
                });

                // Auto-open a specific video if ?videoId=... is present (shared link)
                var urlParams = new URLSearchParams(window.location.search);
                var videoIdParam = urlParams.get('videoId');
                if (videoIdParam) {
                    var targetLink = document.querySelector('.video-link[data-video-id="' + videoIdParam + '"]');
                    if (targetLink) targetLink.click();
                }
            });

            function shareVideo(event, videoId, title) {
                event.preventDefault();
                event.stopPropagation();

                var url = new URL(window.location.href);
                url.search = '';
                url.searchParams.set('videoId', videoId);
                var shareUrl = url.toString();

                if (navigator.share) {
                    navigator.share({ title: title, url: shareUrl }).catch(function () {});
                    return;
                }

                var btn = event.currentTarget;

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(shareUrl).then(function () {
                        showShareCopied(btn);
                    }).catch(function () {
                        window.prompt('Copy this link:', shareUrl);
                    });
                } else {
                    window.prompt('Copy this link:', shareUrl);
                }
            }

            function showShareCopied(btn) {
                var icon = btn.innerHTML;
                btn.innerHTML = '<i class="fa-solid fa-check"></i>';
                btn.classList.add('copied');
                setTimeout(function () {
                    btn.innerHTML = icon;
                    btn.classList.remove('copied');
                }, 1800);
            }
        </script>
    @endsection
</x-frontend.layout>
