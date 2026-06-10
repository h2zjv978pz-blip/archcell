<x-frontend.layout>
    @section('title', $blog->prop('title') . ' - Research & Publication')

    @section('main-content')
        <section>
            <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/bg-blog-cmp.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['Research & Publication', 'গবেষণা ও প্রকাশনা']) }}</span>
                    <h2>{{ $blog->prop('title') }}</h2>
                </div>
            </div>
        </section>
        <section class="blog-d pd-top pd-bottom">
            <div class="container">
                @if($blog->prop('feature_image') || $blog->prop('gallery_images'))
                    <div class="row mb-5">
                        <div class="col-12 d-flex align-items-center justify-content-center">
                            <div class="fotorama" data-ratio="16/10" data-minwidth="100%" data-maxheight="75%" data-fit="contain" data-transition="slide" data-transitionduration="500" data-autoplay="4000" data-arrows="always" data-keyboard="true" data-allowfullscreen="true" data-nav="thumbs" data-transition="crossfade">
                                <a href="{{ $blog->getFeatureImageUrl() }}"><img src="{{ $blog->getFeatureImageUrl() }}"></a>

                                @if($blog->prop('gallery_images'))
                                    @foreach($blog->getJson('props', 'gallery_images', []) as $gallery_image)
                                        <a href="{{ $blog->getImageLink($gallery_image) }}"><img src="{{ $blog->getImageLink($gallery_image) }}"></a>
                                    @endforeach
                                @endif

                                @if($blog->getJson('props', 'video'))
                                    <a href="{{ route('play-video', $blog->getJson('props', 'video')) }}" data-video="true"><img src="{{ $blog->getFeatureImageUrl() }}"></a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <div class="row">
                    <div class="col-lg-8">
                        @if($blog->prop('pdf_file'))
                            <div class="my-5">
                                <a href="{{ \App\Helpers\Utils::getGDriveReadUrl(asset('storage/doc/' . $blog->prop('pdf_file'))) }}" class="btn btn-lg btn-maroon">
                                    <i class="fa fa-file-pdf" style="margin-right: 3px;"></i> View PDF
                                </a>
                            </div>
                        @endif

                        {!! $blog->prop('body') !!}
                    </div>
                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <h4 class="op-header">{{ \App\Helpers\Utils::lingual(['Other Posts', 'আরও প্রকাশনা']) }}</h4>

                        @if(!empty($more_blogs))
                            @foreach($more_blogs as $blog)
                                <div class="op">
                                    <div class="op-img">
                                        <a href="{{ route('blogs.show', $blog->id) }}"><img src="{{ $blog->getFeatureImageUrl() }}"></a>
                                    </div>
                                    <div class="op-text">
                                        <h6><a href="{{ route('blogs.show', $blog->id) }}">{{ $blog->prop('title') }}</a></h6>
                                        <p>
                                            <a href="{{ route('blogs.show', $blog->id) }}">{{ $blog->prop('author') }}</a>
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endsection
</x-frontend.layout>
