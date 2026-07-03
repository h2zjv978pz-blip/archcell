<x-frontend.layout>
    @section('title', 'Request Consultation')
    @section('meta-description', 'Request a consultation with arch_CELL for your architecture, engineering, planning or interior design project.')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img" style="background-image: url('{{ asset('_common/img/bg-contact-us.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['GET IN TOUCH', 'যোগাযোগ করুন']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['REQUEST CONSULTATION', 'পরামর্শ চান']) }}</h2>
                </div>
            </div>
        </section>

        <section id="consultation" class="pd-top pd-bottom">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <p class="mb-4">
                            {{ \App\Helpers\Utils::lingual([
                                'Fill in the form below to tell us about your project — our team will get back to you within 1-2 business days.',
                                'আপনার প্রজেক্ট সম্পর্কে জানাতে নিচের ফর্মটি পূরণ করুন — আমাদের টিম ১-২ কার্যদিবসের মধ্যে আপনার সাথে যোগাযোগ করবে।',
                            ]) }}
                            <span class="main-color-text">*</span>
                            {{ \App\Helpers\Utils::lingual(['Fields marked with * are required.', 'চিহ্নিত ঘরগুলো পূরণ করা আবশ্যক।']) }}
                        </p>

                        <form class="contact_form" id="consultation_form" name="ConsultationForm" method="post" action="{{ route('tasks', ['task' => 'store-consultation-request']) }}">
                            @csrf

                            <h6 class="text-uppercase fw-bold border-bottom pb-2 mb-3">{{ \App\Helpers\Utils::lingual(['Contact Information', 'যোগাযোগের তথ্য']) }}</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-user"></i>
                                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Your full name *', 'আপনার পূর্ণ নাম *']) }}" required>
                                        @if(isset($errors) && $errors->has('name'))
                                            <span class="help-block text-danger">{{ $errors->first('name') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-building"></i>
                                        <input type="text" class="form-control" id="organisation" name="organisation" value="{{ old('organisation') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Organisation / Institution', 'প্রতিষ্ঠান']) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-envelope"></i>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Email address *', 'ইমেইল ঠিকানা *']) }}" required>
                                        @if(isset($errors) && $errors->has('email'))
                                            <span class="help-block text-danger">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-phone"></i>
                                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Phone / WhatsApp', 'ফোন / হোয়াটসঅ্যাপ']) }}">
                                    </div>
                                </div>
                            </div>

                            <h6 class="text-uppercase fw-bold border-bottom pb-2 mb-3 mt-3">{{ \App\Helpers\Utils::lingual(['Consultation Details', 'পরামর্শের বিবরণ']) }}</h6>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-list-check"></i>
                                        <select class="form-control" id="inquiry_type" name="inquiry_type" required>
                                            <option value="">{{ \App\Helpers\Utils::lingual(['Select inquiry type... *', 'অনুসন্ধানের ধরন নির্বাচন করুন... *']) }}</option>
                                            @foreach([
                                                'Architectural Design',
                                                'Structural Engineering',
                                                'Urban & Master Planning',
                                                'Interior Design',
                                                'Landscape & Public Realm',
                                                'Project Management Consultancy',
                                                'Building Assessment & Retrofitting',
                                                'Sustainable Design Solutions',
                                                'One-Stop Design Solution',
                                                'Other',
                                            ] as $inquiryType)
                                                <option value="{{ $inquiryType }}" {{ old('inquiry_type') == $inquiryType ? 'selected' : '' }}>{{ $inquiryType }}</option>
                                            @endforeach
                                        </select>
                                        @if(isset($errors) && $errors->has('inquiry_type'))
                                            <span class="help-block text-danger">{{ $errors->first('inquiry_type') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <textarea class="form-control" id="description" name="description" rows="5" placeholder="{{ \App\Helpers\Utils::lingual(['Describe your project, challenge, or the type of support you need. Include any relevant details such as location, timeline, or specific requirements. *', 'আপনার প্রজেক্ট বা চাহিদা বর্ণনা করুন। স্থান, সময়সীমা বা নির্দিষ্ট প্রয়োজনীয়তা উল্লেখ করুন। *']) }}" required>{{ old('description') }}</textarea>
                                        @if(isset($errors) && $errors->has('description'))
                                            <span class="help-block text-danger">{{ $errors->first('description') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <h6 class="text-uppercase fw-bold border-bottom pb-2 mb-3 mt-3">{{ \App\Helpers\Utils::lingual(['Scheduling Preferences', 'সময়সূচী পছন্দ']) }}</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-calendar"></i>
                                        <input type="date" class="form-control" id="preferred_date" name="preferred_date" value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-clock"></i>
                                        <select class="form-control" id="preferred_time" name="preferred_time">
                                            <option value="morning">{{ \App\Helpers\Utils::lingual(['Morning (9am-12pm)', 'সকাল (৯টা-১২টা)']) }}</option>
                                            <option value="afternoon">{{ \App\Helpers\Utils::lingual(['Afternoon (12pm-5pm)', 'দুপুর (১২টা-৫টা)']) }}</option>
                                            <option value="evening">{{ \App\Helpers\Utils::lingual(['Evening (5pm-7pm)', 'সন্ধ্যা (৫টা-৭টা)']) }}</option>
                                            <option value="flexible">{{ \App\Helpers\Utils::lingual(['Flexible', 'যেকোনো সময়']) }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-language"></i>
                                        <select class="form-control" id="language" name="language">
                                            <option value="English">English</option>
                                            <option value="Bangla">বাংলা</option>
                                            <option value="Both">{{ \App\Helpers\Utils::lingual(['Both', 'দুটোই']) }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="button" type="submit">{{ \App\Helpers\Utils::lingual(['Submit Consultation Request', 'পরামর্শের আবেদন পাঠান']) }}</button>
                            </div>
                            <p class="text-center text-muted mt-3" style="font-size: .85rem;">
                                {{ \App\Helpers\Utils::lingual([
                                    'By submitting, you agree to be contacted by arch_CELL regarding your inquiry.',
                                    'ফর্মটি পাঠানোর মাধ্যমে আপনি এই অনুসন্ধান সংক্রান্ত বিষয়ে arch_CELL কর্তৃক যোগাযোগে সম্মত হচ্ছেন।',
                                ]) }}
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    @endsection

    @section('scripts')
        <script>
            if (window.location.href.indexOf("success") >= 0) {
                alert('Your consultation request has been submitted.\nOur team will get back to you soon.')
            }
        </script>
    @endsection
</x-frontend.layout>
