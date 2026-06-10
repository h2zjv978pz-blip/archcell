<x-frontend.layout>
    @section('title', 'Research & Publications')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/bg-blog-cmp.jpg') }}')">
                <div class="breadcrumb-text-wrap">
{{--                    <span>Research & Publications</span>--}}
                    <h2>Research & Publications</h2>
                </div>
            </div>
        </section>

        <section id="team" class="blog-index pd-top pd-bottom">
            <div class="container">
                <div class="row">
                    @foreach($blogs as $blog)
                        <div class="col-xl-3 col-lg-4 mb-4">
                            <a href="{{ route('blogs.show', $blog->id) }}" class="blog">
                                <div class="blog-box">
                                    <div class="zoom"><img src="{{ $blog->getFeatureImageUrl() }}"></div>
                                    <div class="blog-info">
                                        <div class="row">
                                            <div class="col-4 text-center">{{ $blog->created_at->format('d M y') }}</div>
                                            <div class="col-4 text-center"><i class="fa-regular fa-file-lines"></i></div>
                                            <div class="col-4 text-center"><i class="fa-regular fa-clock"></i><span class="min">{{ \App\Helpers\Utils::getReadingTime($blog->prop('body')) }}</span> mins</div>
                                        </div>
                                    </div>
                                    <div class="blog-text">
                                        <h3 href="{{ route('blogs.show', $blog->id) }}" class="blog-head">{{ $blog->prop('title') }}</h3>
                                        <div class="blog-sub-head">{{ $blog->prop('author') }}</div>
                                        <p>
                                            {{ \Illuminate\Support\Str::limit(\App\Helpers\Utils::getPlainText($blog->prop('body')), 200) }}
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endsection
</x-frontend.layout>