<x-frontend.layout>
    @section('title', 'Contact')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img" style="background-image: url('{{ asset('_common/img/bg-contact-us.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>GET IN TOUCH</span>
                    <h2>CONTACT US</h2>
                </div>
            </div>
        </section>

            <section id="contact" class="pd-top pd-bottom">
                <div class="container contact-info-up">
                    <div class="row align-items-stretch">
                        <div class="col-lg-4 mt-3">
                            <div class="contact-info-box">
                                <i class="pe-7s-map-2"></i>
                                <h6>Visit Our Office</h6>
                                <div class="text-center">{{ $data['contactInfo']?->prop('hqAddress', null) ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-lg-4 mt-3">
                            <div class="contact-info-box">
                                <i class="pe-7s-headphones"></i>
                                <h6>Phone Number</h6>
                                <div class="text-center">
                                    @if($data['contactInfo']?->prop('phoneNumber'))
                                        <a href="tel:{{ $data['contactInfo']?->prop('phoneNumber') }}">
                                            {{ $data['contactInfo']?->prop('phoneNumber') }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mt-3">
                            <div class="contact-info-box">
                                <i class="pe-7s-mail"></i>
                                <h6>Mail Us</h6>
                                <div class="text-center">
                                    <a href="mailto:{{ $data['contactInfo']?->prop('email', null) ?? 'info@archcell.com' }}">
                                        {{ $data['contactInfo']?->prop('email', null) ?? 'info@archcell.com' }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-stretch">
                        <div class="col-lg-4 mt-4">
                            <div class="office-info-box">
                                <div class="d-flex justify-content-between w-100"><img src="{{ asset('_frontend/assets/images/office.png') }}" alt="">
                                    <span class="d-flex align-items-center justify-content-center">01</span>
                                </div>
                                <h6>Head Office</h6>
                                <div class="text-center">{{ $data['contactInfo']?->prop('hqAddress', null) ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-lg-4 mt-4">
                            <div class="office-info-box">
                                <div class="d-flex justify-content-between w-100"><img src="{{ asset('_frontend/assets/images/office.png') }}" alt="">
                                    <span class="d-flex align-items-center justify-content-center">02</span>
                                </div>
                                <h6>Chittagong Office</h6>
                                <div class="text-center">{{ $data['contactInfo']?->prop('office2Address', null) ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-lg-4 mt-4">
                            <div class="office-info-box">
                                <div class="d-flex justify-content-between w-100"><img src="{{ asset('_frontend/assets/images/office.png') }}" alt="">
                                    <span class="d-flex align-items-center justify-content-center">03</span>
                                </div>
                                <h6>Bandarban Office</h6>
                                <div class="text-center">{{ $data['contactInfo']?->prop('office3Address', null) ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="row align-items-stretch mt-5" id="contact-message">
                        <div class="title">
                            <span>DROP US A LINE</span>
                            <h2>SEND YOUR MESSAGE</h2>
                        </div>
                        <div class="col-lg-6 mt-3">
                            <div class="success-popup animate__animated animate__fadeIn d-none">
                                <i class="fa-regular fa-circle-check"></i>
                                <div>Message submitted successfully. Thank You.</div>
                                <button type="button" class="btn success-popup-close">OK</button>
                            </div>
                            <form class="contact_form" id="contact_form" name="ContactForm" method="post" action="{{ route('tasks', ['task' => 'store-contact-message']) }}" >
                                @csrf
                                <div class="input-field mb-3">
                                    <i class="fa-solid fa-user"></i>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Name" required>
                                    @if(isset($errors) && $errors->has('name'))
                                        <span class="help-block text-danger">{{ $errors->first('name') }}</span>
                                    @endif
                                </div>
                                <div class="input-field mb-3">
                                    <i class="fa-solid fa-envelope"></i>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
                                    @if(isset($errors) && $errors->has('email'))
                                        <span class="help-block text-danger">{{ $errors->first('email') }}</span>
                                    @endif
                                </div>
                                <div class="input-field mb-4">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <textarea class="form-control" id="email-message" name="message" placeholder="Your Message" rows="7" required></textarea>
                                    @if(isset($errors) && $errors->has('message'))
                                        <span class="help-block text-danger">{{ $errors->first('message') }}</span>
                                    @endif
                                </div>
                                <div class="text-center mb-4">
                                    <button class="button" type="submit">Send Message</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-lg-6 mt-3">
                            <iframe src="{{ $data['contactInfo']?->prop('hqMapLink', null) ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3652.859577121401!2d90.38499278171507!3d23.716708135150633!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b8df3f544fd7%3A0xcd0637ae3fc5acdd!2sMadina%20Tower%2C%20Water%20Works%20Rd%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1681760176664!5m2!1sen!2sbd' }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>
            </section>
    @endsection

    @section('scripts')
        <script>
            if (window.location.href.indexOf("success") >= 0) {
                alert('Your message has been submitted.\nThank you for writing to us.')
            }
        </script>
    @endsection
</x-frontend.layout>
