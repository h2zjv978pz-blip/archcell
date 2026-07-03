<x-frontend.layout>
    @section('title', 'Team')
    @section('meta-description', 'Meet the experienced architects, engineers and designers behind arch_CELL - dedicated professionals delivering exceptional architecture and engineering solutions.')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img" style="background-image: url('{{ asset('_frontend/assets/images/breadcrumb02.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['TEAM', 'টিম']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Meet our team of experts', 'আমাদের দক্ষ টিমের সাথে পরিচিত হন']) }}</h2>
                </div>
            </div>
        </section>
        <section id="team" class="pd-top pd-bottom">
            <div class="container">
                @foreach($teams as $team => $team_members)
                    <h4 class="mt-5">{{ $team }} <span>{{ \App\Helpers\Utils::lingual(['Team', 'টিম']) }}</span></h4>
                    <div class="row">
                        @foreach($team_members as $team_member)
                            <div class="col-lg-3 col-md-6 col-6 team-box">
                                <div class="team-img">
                                    <img src="{{ $team_member->getImageUrl('photo') }}" alt="{{ $team_member->prop('name') }}" loading="lazy">
                                    <div class="team-social-icon-box">
                                        <div class="social-icons">
                                            <ul>
                                                <li>
                                                    <a href="{{ $team_member->prop('social_links', [])['Facebook'] ?? '#' }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                                </li>
                                                <li>
                                                    <a href="{{ $team_member->prop('social_links', [])['Behance'] ?? '#' }}" target="_blank"><i class="fa-brands fa-behance"></i></a>
                                                </li>
                                                <li>
                                                    <a href="{{ $team_member->prop('social_links', [])['Pinterest'] ?? '#' }}" target="_blank"><i class="fa-brands fa-pinterest"></i></a>
                                                </li>
                                                <li>
                                                    <a href="{{ $team_member->prop('social_links', [])['Whatsapp'] ?? '#' }}" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="team-info">
                                        <h6>{{ $team_member->prop('designation') }}</h6>
                                        <div>{{ $team_member->prop('qualification_l1', '') }}</div>
                                        <div>{{ $team_member->prop('qualification_l2', '') }}</div>
                                    </div>
                                </div>
                                <div class="team-text-box">
                                    <h6>{{ $team_member->prop('name') }}</h6>
                                    <span>{{ $team_member->prop('designation') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </section>
    @endsection
</x-frontend.layout>
