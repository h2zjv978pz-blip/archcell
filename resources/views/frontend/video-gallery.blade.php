<x-frontend.layout>
    @section('title', 'Video Gallery')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img">
                <div class="breadcrumb-text-wrap">
                    <span>VIDEOS</span>
                    <h2>Videos of Projects</h2>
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
                                Your browser does not support the video tag.
                            </video>
                            <h5 class="pt-3"><span>Project: </span>Banghabandhu Shiekh Mujib Academy of Public Administration</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/SHANTINIKETAN AMBEDKAR BUDDHIST WELFARE ASSOCIATION.mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                Your browser does not support the video tag.
                            </video>
                            <h5 class="pt-3"><span>Project: </span>SHANTINIKETAN AMBEDKAR BUDDHIST WELFARE ASSOCIATION</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/DC PARK MUNSHIGONJ.mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                Your browser does not support the video tag.
                            </video>
                            <h5 class="pt-3"><span>Project: </span>DC PARK MUNSHIGONJ</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/DESIGN OF MEDICAL CONVENTION CENTRE (2).mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                Your browser does not support the video tag.
                            </video>
                            <h5 class="pt-3"><span>Project: </span>DESIGN OF MEDICAL CONVENTION CENTRE</h5>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="video">
                            <video controls="" width="100%" height="100%">
                                <source src="{{ asset('_frontend/assets/videos/35872244671_16044.mp4') }}" type="video/mp4">
                                <source src="movie.ogg" type="video/ogg">
                                Your browser does not support the video tag.
                            </video>
                            <h5 class="pt-3"><span>Project: </span>Project</h5>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endsection
</x-frontend.layout>
