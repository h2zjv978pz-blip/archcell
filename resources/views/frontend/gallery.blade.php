<x-frontend.layout>
    @section('title', 'Photo Gallery')
    @section('meta-description', 'Browse photos from arch_CELL\'s projects, site visits, and events - architecture and engineering work across Bangladesh.')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img" style="background-image: url('{{ asset('_frontend/assets/images/breadcrumb02.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['GALLERY', 'গ্যালারি']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Photo Gallery', 'ফটো গ্যালারি']) }}</h2>
                </div>
            </div>
        </section>

        <section id="gallery" class="pd-top pd-bottom">
            <div class="container">
                @if($data['galleryPhotos']->isNotEmpty())
                    @if($data['galleryCategories']->isNotEmpty())
                        <div class="button-group filters-button-group port-btn align-center mb-4 portfolio-nav">
                            <button class="me-4 mb-3 filter-btn active" data-filter="all">{{ \App\Helpers\Utils::lingual(['All', 'সকল']) }}</button>

                            @foreach($data['galleryCategories'] as $category)
                                <button class="me-4 mb-3 filter-btn" data-filter=".{{ $category->getSlug('name') }}">{{ $category->langProp('name') }}</button>
                            @endforeach
                        </div>
                    @endif

                    <div id="isotope">
                        <div class="row">
                            @foreach($data['galleryPhotos'] as $photo)
                                <div class="overflow-hidden col-xl-3 col-lg-4 col-md-6 col-6 isotope-item {{ $photo->parent?->getSlug('name') }} zha-reveal" style="--zha-delay: {{ ($loop->index % 4) * 0.08 }}s">
                                    <div class="gallery-photo-box">
                                        <a href="{{ $photo->getImageUrl('image') }}" class="PopUpImg" title="{{ $photo->langProp('title') }}">
                                            <img src="{{ $photo->getImageUrl('image') }}" alt="{{ $photo->langProp('title') }}" loading="lazy">
                                            <span class="gallery-photo-overlay">
                                                <i class="fa-solid fa-expand"></i>
                                            </span>
                                        </a>
                                        <div class="gallery-photo-caption">{{ $photo->langProp('title') }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="text-center text-muted">{{ \App\Helpers\Utils::lingual(['No photos have been added yet.', 'এখনো কোনো ছবি যোগ করা হয়নি।']) }}</p>
                @endif
            </div>
        </section>
    @endsection

    @section('styles')
        <style>
            .gallery-photo-box {
                position: relative;
                margin-bottom: 24px;
                overflow: hidden;
                border-radius: 2px;
            }
            .gallery-photo-box img {
                width: 100%;
                aspect-ratio: 1 / 1;
                object-fit: cover;
                display: block;
                transition: transform .4s ease;
            }
            .gallery-photo-box:hover img {
                transform: scale(1.06);
            }
            .gallery-photo-overlay {
                position: absolute;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(0, 0, 0, 0);
                color: #fff;
                opacity: 0;
                transition: all .3s ease;
                font-size: 1.4rem;
            }
            .gallery-photo-box:hover .gallery-photo-overlay {
                background: rgba(0, 0, 0, .35);
                opacity: 1;
            }
            .gallery-photo-caption {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0;
                padding: 10px 12px;
                font-size: .8rem;
                color: #fff;
                background: linear-gradient(to top, rgba(0, 0, 0, .65), transparent);
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                pointer-events: none;
            }
        </style>
    @endsection
</x-frontend.layout>
