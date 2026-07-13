@extends('components.frontend.layout')
@section('title', 'Search Results')
@section('meta-robots', 'noindex, follow')

@section('styles')
    <style>
        /* grid stays as you have it */

        /* card */
        .result-card{
            border: 1px solid #eaeef3; border-radius:14px; background:#fff; height:100%;
            overflow: hidden;
            transition:box-shadow .15s ease, transform .15s ease;
            margin: 1rem auto;
        }
        .result-card a{display:flex; flex-direction:column; height:100%; color:inherit; text-decoration:none}
        @media (hover:hover){ .result-card:hover{box-shadow:0 6px 18px rgba(2,8,23,.08); transform:translateY(-2px)} }

        /* thumbnail */
        .result-thumb{
            width: 100%; aspect-ratio: 16 / 10; overflow: hidden; background: #eaeef3;
        }
        .result-thumb img{ width: 100%; height: 100%; object-fit: cover; display: block; transition: transform .3s ease; }
        .result-card:hover .result-thumb img{ transform: scale(1.05); }
        .result-body{ padding: 1rem; display: flex; flex-direction: column; flex: 1; }

        /* title row */
        .title-row{display:flex; align-items:baseline; gap:.6rem; margin-bottom:.25rem}
        .title-row .name{
            flex:1; min-width:0; margin:0;
            font-size:1.06rem; line-height:1.35; color:#0f172a;
            overflow:hidden; text-overflow:ellipsis;
        }
        .title-row .entity{
            white-space:nowrap; font-size:.72rem; font-weight:600; letter-spacing:.02em; color:#64748b;
            opacity:.85;
        }

        /* body + footer */
        .excerpt{margin:0; color:#475569; display:-webkit-box; -webkit-line-clamp:4; -webkit-box-orient:vertical; overflow:hidden}
        .result-meta{margin-top:auto; padding-top:.6rem; font-size:.88rem; color:#64748b}
    </style>
@endsection

@section('main-content')
    <section id="breadcrumb">
        <div class="breadcrumb-img" style="background-image: url('{{ asset('_common/img/2147802026.jpg') }}')">
            <div class="breadcrumb-text-wrap">
                <span>{{ \App\Helpers\Utils::lingual(['Search', 'খুঁজুন']) }}</span>
                <h2>{{ \App\Helpers\Utils::lingual(['Search Results', 'অনুসন্ধানের ফলাফল']) }}</h2>
            </div>
        </div>
    </section>

    {{-- Results --}}
    <section class="pd-top pd-bottom">
        <div class="container">
            @if(isset($results) && $results->isEmpty())
                <div class="empty">
                    <h3>{{ \App\Helpers\Utils::lingual(['No results found', 'কোন ফলাফল পাওয়া যায়নি']) }}</h3>
                    <p>{{ \App\Helpers\Utils::lingual(['Try different keywords.', 'অন্য কীওয়ার্ড দিয়ে চেষ্টা করুন।']) }}</p>
                </div>
            @elseif(isset($results) )
                <div class="result-grid" role="list">
                    @foreach($results as $result)
                        <article class="result-card">
                            <a href="{{ $result['url'] ?? '#' }}">
                                @if(!empty($result['image']))
                                    <div class="result-thumb">
                                        <img src="{{ $result['image'] }}" alt="{{ $result['name'] ?? '' }}" loading="lazy">
                                    </div>
                                @endif

                                <div class="result-body">
                                    <div class="title-row">
                                        <span class="entity">{{ Str::title($result['entity'] ?? 'Other') }}</span>
                                        <h6 class="name">{{ $result['name'] ?? 'Untitled' }}</h6>
                                    </div>

                                    <p class="excerpt">{{ strip_tags($result['short_desc'] ?? '') }}</p>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection


