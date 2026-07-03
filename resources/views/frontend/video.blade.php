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
                            <a href="{{ route('projects.show', $project->id) }}" class="zha-video-grid-item">
                                <img src="{{ $project->getFeatureImageUrl() }}" alt="{{ $project->langProp('name') }}" loading="lazy">
                                <span class="zha-video-grid-play"><i class="fa-solid fa-play"></i></span>
                                <span class="zha-video-grid-title">{{ $project->langProp('name') }}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="zha-video-page">
                <span class="zha-video-label">{{ \App\Helpers\Utils::lingual(['Video', 'ভিডিও']) }}</span>
                <img class="zha-video-bg" src="{{ asset('_common/img/bg-architecture-3.jpg') }}" alt="arch_CELL">
            </div>
        @endif
    @endsection
</x-frontend.layout>
