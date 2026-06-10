<x-frontend.layout>
    @section('title', 'About Us')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img" style="background-image: url('{{ asset('_common/img/bg-about-us.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>WHO WE ARE</span>
                    <h2>About arch_CELL</h2>
                </div>
            </div>
        </section>

        <section class="pd-top pd-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>Make is a different kind of architecture practice.</h4>
                        <p>arch_CELL is a different kind of architecture practice. Founded in 2000, we’re an employee-owned firm pursuing a democratic design process that values everyone’s input.</p>
                        <ul class="about-icon">
                            <li><i class="fas fa-check"></i> We are confident about our projects.</li>
                            <li><i class="fas fa-check"></i> We always try our best.</li>
                            <li><i class="fas fa-check"></i> Out dedicated team is very helpful.</li>
                            <li><i class="fas fa-check"></i> We provide high quality design services.</li>
                        </ul>
                    </div>
                    <div class="col-lg-6 about-side mt-2">
                        <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active" data-bs-interval="3000">
                                    <img src="{{ asset('_common/img/slide-sm-1.jpg') }}" class="d-block w-100" alt="...">
                                    <div class="carousel-caption animate__animated animate__fadeInUpBig d-none d-md-block">
                                        <h5>Commercial design for project</h5>
                                        <p>Experienced & Well knowledgeable Interior designers. These cases are perfectly.</p>
                                    </div>
                                </div>
                                <div class="carousel-item" data-bs-interval="3000">
                                    <img src="{{ asset('_common/img/slide-sm-2.jpg') }}" class="d-block w-100" alt="...">
                                    <div class="carousel-caption animate__animated animate__fadeInUpBig d-none d-md-block">
                                        <h5>Interior Dersign</h5>
                                        <p>Some representative placeholder content for the second slide.</p>
                                    </div>
                                </div>
                                <div class="carousel-item" data-bs-interval="3000">
                                    <img src="{{ asset('_common/img/slide-sm-3.jpg') }}" class="d-block w-100" alt="...">
                                    <div class="carousel-caption animate__animated animate__fadeInUpBig d-none d-md-block">
                                        <h5>Low cost interior designing</h5>
                                        <p>Some representative placeholder content for the third slide.</p>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-5">
                    <h4>About Us</h4>
                    <p>
                        <strong>Arch_cell</strong> is a renowned conglomerate consultancy firm offering a whole spectrum of Engineering and architectural design, planning and implementation solutions with a rainbow of services. The group has earned an immaculate reputation for tailoring innovative solutions for diverse sectors, blending technology, form and functionality creating ergonomic, aesthetic buildings and infrastructure. Arch_cell has a wealth of experience of over 8 years, in a wide range of sectors in the global arena and a high degree of professional expertise to handle projects from concept to creation. Arch_cell has a dedicated team which aims at achieving excellence in every project they work on. The team is capable of creating customized design, implementation and other planning and Construction solutions underscoring them with economy and environment friendliness, ensuring Adherence to varying degrees of exacting standards. Arch_cell is positioned as a 'One stop Solution' for the entire business or construction project cycle from formulation of strategy, evaluation, planning & design to implementation and commissioning. Civil Engineering & architecture, Infrastructure, Industrial Planning, Project Management Consultancy. We believe in 'making a world of difference' everyday Our area of expertise includes architecture, structural engineering, highways and bridges, foundation and geology, earthquake engineering, master planning, plant layout, procurement, safety audits and taking care of all design engineering aspects right up to testing and commissioning.
                    </p>
                </div>
                <div class="mt-5">
                    <h4>Our Vision</h4>
                    <p>
                        Be a client-focused, technology driven business organization; providing diversified value added Consultancy services of the highest quality and adhering to ethical practices.To excel globally in the fields of Architecture and Civil Engineering by providing world-class and unparalleled services of Designs and Project Management of Built Environment(Buildings, Industries & Infrastructural Projects).To maintain the organization driven by values of innovation, integrity, customer centricity and eco-care. To create an aware society and to make masses realize the importance of recycling waste materials including water. Arch_cell promotes an ecologically balanced globe.Quality management is based upon a multilayered assurance policy passing through the project leaders for different disciplines under supervision of the project manager, with coordination with financial manager. Every project has its well-known Project Responsibilities Chart (PRC) model defining responsibilities and references of each individual.
                    </p>
                </div>

            </div>
        </section>
    @endsection
</x-frontend.layout>
