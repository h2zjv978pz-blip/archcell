<x-frontend.layout>
    @section('title', 'Video Gallery')
    @section('meta-description', 'Watch project walkthroughs and video presentations of arch_CELL architecture and engineering projects.')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['VIDEOS', 'ভিডিও']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Videos of Projects', 'প্রজেক্টের ভিডিও']) }}</h2>
                </div>
            </div>
        </section>
        <section>
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/Banghabandhu shiekh mujib academy of Public administration.mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                {{ \App\Helpers\Utils::lingual(['Your browser does not support the video tag.', 'আপনার ব্রাউজার ভিডিও ট্যাগ সাপোর্ট করে না।']) }}
                            </video>
                            <h5 class="pt-3"><span>{{ \App\Helpers\Utils::lingual(['Project: ', 'প্রজেক্ট: ']) }}</span>Banghabandhu Shiekh Mujib Academy of Public Administration</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/SHANTINIKETAN AMBEDKAR BUDDHIST WELFARE ASSOCIATION.mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                {{ \App\Helpers\Utils::lingual(['Your browser does not support the video tag.', 'আপনার ব্রাউজার ভিডিও ট্যাগ সাপোর্ট করে না।']) }}
                            </video>
                            <h5 class="pt-3"><span>{{ \App\Helpers\Utils::lingual(['Project: ', 'প্রজেক্ট: ']) }}</span>SHANTINIKETAN AMBEDKAR BUDDHIST WELFARE ASSOCIATION</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/DC PARK MUNSHIGONJ.mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                {{ \App\Helpers\Utils::lingual(['Your browser does not support the video tag.', 'আপনার ব্রাউজার ভিডিও ট্যাগ সাপোর্ট করে না।']) }}
                            </video>
                            <h5 class="pt-3"><span>{{ \App\Helpers\Utils::lingual(['Project: ', 'প্রজেক্ট: ']) }}</span>DC PARK MUNSHIGONJ</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/DESIGN OF MEDICAL CONVENTION CENTRE (2).mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                {{ \App\Helpers\Utils::lingual(['Your browser does not support the video tag.', 'আপনার ব্রাউজার ভিডিও ট্যাগ সাপোর্ট করে না।']) }}
                            </video>
                            <h5 class="pt-3"><span>{{ \App\Helpers\Utils::lingual(['Project: ', 'প্রজেক্ট: ']) }}</span>DESIGN OF MEDICAL CONVENTION CENTRE</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/35872244671_16044.mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                {{ \App\Helpers\Utils::lingual(['Your browser does not support the video tag.', 'আপনার ব্রাউজার ভিডিও ট্যাগ সাপোর্ট করে না।']) }}
                            </video>
                            <h5 class="pt-3"><span>{{ \App\Helpers\Utils::lingual(['Project: ', 'প্রজেক্ট: ']) }}</span>Project</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endsection
</x-frontend.layout>
