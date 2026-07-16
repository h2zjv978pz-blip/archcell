<x-frontend.layout>
    @section('title', $project->langProp('name', 'Project Details'))
    @section('meta-description', \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($project->langProp('description', '')))), 160, '...') ?: ($project->langProp('name') . ' - a project by arch_CELL.'))
    @section('og-image', $project->getFeatureImageUrl() ?: asset('_common/img/logo.png'))
    @section('og-type', 'article')

    @section('main-content')
{{--        <section id="project-hero">--}}
{{--            <div class="project-hero-img">--}}
{{--            </div>--}}
{{--        </section>--}}

{{--        <section id="breadcrumb">--}}
{{--            <div class="breadcrumb-img" style="background-image: url('{{ asset('_common/img/bg-architecture-2.jpg') }}')">--}}
{{--                <div class="breadcrumb-text-wrap">--}}
{{--                    <span>PROJECT</span>--}}
{{--                    <h2>{{ $project->prop('name') }}</h2>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </section>--}}
        <div class="container">
{{--            <div class="img-info-box">--}}
{{--                <div class="row w-100">--}}
{{--                    <div class="col-md-3 ">--}}
{{--                        <div class="img-info">--}}
{{--                            <div><i class="pe-7s-portfolio"></i></div>--}}
{{--                            <div><h6>PROJECT TYPE</h6></div>--}}
{{--                            <div>{{ $project->parent->prop('name') }}</div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="col-md-3">--}}
{{--                        <div class="img-info">--}}
{{--                            <div><i class="pe-7s-clock"></i></div>--}}
{{--                            <div><h6>DATE</h6></div>--}}
{{--                            <div>{{ $project->prop('time', '-') }}</div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="col-md-3">--}}
{{--                        <div class="img-info">--}}
{{--                            <div><i class="pe-7s-user"></i></div>--}}
{{--                            <div><h6>CLIENT</h6></div>--}}
{{--                            <div>{{ $project->prop('client', '-') }}</div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="col-md-3">--}}
{{--                        <div class="img-info">--}}
{{--                            <div><i class="pe-7s-map-2"></i></div>--}}
{{--                            <div><h6>LOCATION</h6></div>--}}
{{--                            <div>{{ $project->prop('location', '-') }}</div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
        </div>
        <section class="pd-top pd-bottom">
            <div class="container">
                <div class="title">
                    <span>{{ $project->parent->langProp('name') }}</span>
                    <h2>{{ $project->langProp('name') }}</h2>
                </div>
            </div>

            <div class="container">
                @if($project->prop('gallery_images'))
                    <div class="fotorama" data-ratio="16/10" data-minwidth="100%" data-maxheight="75%" data-fit="cover" data-transition="slide" data-transitionduration="500" data-autoplay="4000" data-arrows="always" data-keyboard="true" data-allowfullscreen="native" data-nav="thumbs" data-transition="crossfade"  >
                        @foreach($project->prop('gallery_images') as $gallery_image)
                            <img src="{{ asset('storage/img/' . $gallery_image) }}" alt="{{ $project->langProp('name') }} — gallery image {{ $loop->iteration }}" loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        @endforeach
                    </div>
                @endif

                @if($project->prop('arch_images'))
                    <div class="row pop-up-gallery mt-5">
                        <h3 class="col-12">{{ \App\Helpers\Utils::lingual(['Architecture Images', 'আর্কিটেকচার ছবি']) }}</h3>

                        <div class="row">
                            @foreach($project->prop('arch_images') as $image)
                                <div class="col-lg-3 col-md-4 col-12 mt-4">
                                    <a href="{{ asset('storage/img/' . $image) }}">
                                        <img src="{{ asset('storage/img/' . $image) }}" loading="lazy" alt="{{ $project->langProp('name') }} — architecture image {{ $loop->iteration }}">
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($project->prop('description'))
                    @php
                        $rawDescription = $project->langProp('description');
                        $descriptionGalleryUrls = collect($project->prop('gallery_images', []))
                            ->map(fn ($img) => asset('storage/img/' . $img))
                            ->all();
                        $descriptionHtml = \App\Helpers\Utils::interleaveImagesIntoHtml(
                            $rawDescription,
                            $descriptionGalleryUrls,
                            $project->langProp('name')
                        );
                    @endphp
                    <h3 class="mt-5">{{ \App\Helpers\Utils::lingual(['Project Summary', 'প্রজেক্ট সারসংক্ষেপ']) }}</h3>
                    <div class="mt-3 project-description pop-up-gallery">{!! $descriptionHtml !!}</div>
                @endif
            </div>
        </section>
    @endsection
</x-frontend.layout>
