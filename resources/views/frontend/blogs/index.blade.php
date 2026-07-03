<x-frontend.layout>
    @section('title', 'Research & Publications')
    @section('meta-description', 'Explore research articles and publications from arch_CELL covering architecture, sustainable design, urban planning and engineering insights.')

    @php
        $ss = $data['siteSettings'] ?? null;

        $searchEnabled = $ss?->prop('blog_search_enabled', true);
        $desktopCols   = (int) ($ss?->prop('blog_grid_desktop_cols') ?: 4);
        $mobileCols    = (int) ($ss?->prop('blog_grid_mobile_cols') ?: 2);

        $desktopColWidth = max(1, intdiv(12, $desktopCols));
        $mobileColWidth  = max(1, intdiv(12, $mobileCols));
    @endphp

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/bg-blog-cmp.jpg') }}')">
                <div class="breadcrumb-text-wrap">
{{--                    <span>Research & Publications</span>--}}
                    <h2>{{ \App\Helpers\Utils::lingual(['Research & Publications', 'গবেষণা ও প্রকাশনা']) }}</h2>
                </div>
            </div>
        </section>

        <section id="team" class="blog-index pd-top pd-bottom">
            <div class="container">
                @if($searchEnabled)
                    <form action="{{ route('blogs.index') }}" method="GET" class="blog-search-form mb-4">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="{{ \App\Helpers\Utils::lingual(['Search articles by title, author or keyword...', 'শিরোনাম, লেখক বা কীওয়ার্ড দ্বারা খুঁজুন...']) }}" value="{{ Request::query('search') }}">
                            <button type="submit" class="my-btn btn-02"><i class="fa-solid fa-magnifying-glass"></i> {{ \App\Helpers\Utils::lingual(['Search', 'খুঁজুন']) }}</button>
                            @if(Request::query('search'))
                                <a href="{{ route('blogs.index') }}" class="my-btn btn-02 blog-search-clear">{{ \App\Helpers\Utils::lingual(['Clear', 'মুছুন']) }}</a>
                            @endif
                        </div>
                    </form>

                    @if(Request::query('search') && $blogs->isEmpty())
                        <p class="text-muted">{{ \App\Helpers\Utils::lingual(['No articles found for', 'এর জন্য কোনো প্রবন্ধ পাওয়া যায়নি']) }} "{{ Request::query('search') }}".</p>
                    @endif
                @endif

                <div class="row">
                    @foreach($blogs as $blog)
                        <div class="col-{{ $mobileColWidth }} col-md-{{ $desktopColWidth }} mb-4">
                            <a href="{{ route('blogs.show', $blog->id) }}" class="blog">
                                <div class="blog-box">
                                    <div class="zoom"><img src="{{ $blog->getFeatureImageUrl() }}" alt="{{ $blog->prop('title') }}" loading="lazy"></div>
                                    <div class="blog-info">
                                        <div class="row">
                                            <div class="col-4 text-center">{{ $blog->created_at->format('d M y') }}</div>
                                            <div class="col-4 text-center"><i class="fa-regular fa-file-lines"></i></div>
                                            <div class="col-4 text-center"><i class="fa-regular fa-clock"></i><span class="min">{{ \App\Helpers\Utils::getReadingTime($blog->prop('body')) }}</span> {{ \App\Helpers\Utils::lingual(['mins', 'মিনিট']) }}</div>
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
