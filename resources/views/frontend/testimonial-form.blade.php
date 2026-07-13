<x-frontend.layout>
    @section('title', 'Share Your Feedback')
    @section('meta-description', 'Share your experience working with arch_CELL — your feedback may be featured on our website after review.')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/2147802026.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['CLIENT FEEDBACK', 'ক্লায়েন্ট মতামত']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Share Your Experience', 'আপনার অভিজ্ঞতা জানান']) }}</h2>
                </div>
            </div>
        </section>

        <section id="testimonial-form" class="pd-top pd-bottom">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p class="mb-4">
                            {{ \App\Helpers\Utils::lingual([
                                'Worked with arch_CELL on a project? We\'d love to hear about your experience. Submissions are reviewed by our team before being published on the website.',
                                'arch_CELL এর সাথে কোনো প্রজেক্টে কাজ করেছেন? আপনার অভিজ্ঞতা জানতে আমরা আগ্রহী। ওয়েবসাইটে প্রকাশের আগে আমাদের টিম প্রতিটি মতামত পর্যালোচনা করে।',
                            ]) }}
                            <span class="main-color-text">*</span>
                            {{ \App\Helpers\Utils::lingual(['Fields marked with * are required.', 'চিহ্নিত ঘরগুলো পূরণ করা আবশ্যক।']) }}
                        </p>

                        <form class="contact_form" id="testimonial_form" name="TestimonialForm" method="post" action="{{ route('tasks', ['task' => 'submit-testimonial']) }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-user"></i>
                                        <input type="text" class="form-control" id="person" name="person" value="{{ old('person') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Your full name *', 'আপনার পূর্ণ নাম *']) }}" required>
                                        @if(isset($errors) && $errors->has('person'))
                                            <span class="help-block text-danger">{{ $errors->first('person') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-id-badge"></i>
                                        <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Your designation / project (e.g. Homeowner, Dhaka) *', 'আপনার পদবি / প্রজেক্ট (যেমনঃ বাড়ির মালিক, ঢাকা) *']) }}" required>
                                        @if(isset($errors) && $errors->has('designation'))
                                            <span class="help-block text-danger">{{ $errors->first('designation') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-envelope"></i>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Email (optional, not published)', 'ইমেইল (ঐচ্ছিক, প্রকাশিত হবে না)']) }}">
                                        @if(isset($errors) && $errors->has('email'))
                                            <span class="help-block text-danger">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-layer-group"></i>
                                        <select class="form-control" id="sector" name="sector">
                                            <option value="">{{ \App\Helpers\Utils::lingual(['Project type (optional)', 'প্রজেক্টের ধরন (ঐচ্ছিক)']) }}</option>
                                            @foreach([
                                                'Government & Institutional',
                                                'Government Health',
                                                'Religious & Heritage',
                                                'Residential',
                                                'Commercial & Interior',
                                                'Landscape & Environment',
                                                'Other',
                                            ] as $sectorOption)
                                                <option value="{{ $sectorOption }}" {{ old('sector') == $sectorOption ? 'selected' : '' }}>{{ $sectorOption }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-quote-right"></i>
                                        <textarea class="form-control" id="testimonial" name="testimonial" rows="5" placeholder="{{ \App\Helpers\Utils::lingual(['Tell us about your experience working with arch_CELL... *', 'arch_CELL এর সাথে আপনার অভিজ্ঞতা সম্পর্কে বলুন... *']) }}" required minlength="15">{{ old('testimonial') }}</textarea>
                                        @if(isset($errors) && $errors->has('testimonial'))
                                            <span class="help-block text-danger">{{ $errors->first('testimonial') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="button" type="submit">{{ \App\Helpers\Utils::lingual(['Submit Feedback', 'মতামত পাঠান']) }}</button>
                            </div>
                            <p class="text-center text-muted mt-3" style="font-size: .85rem;">
                                {{ \App\Helpers\Utils::lingual([
                                    'By submitting, you agree that arch_CELL may publish your feedback (name and designation as provided) on our website after review.',
                                    'ফর্মটি পাঠানোর মাধ্যমে আপনি সম্মত হচ্ছেন যে পর্যালোচনার পর arch_CELL আপনার মতামত (প্রদত্ত নাম ও পদবিসহ) ওয়েবসাইটে প্রকাশ করতে পারবে।',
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
                alert('Thank you! Your feedback has been submitted and will appear on the site after our team reviews it.');
            }
        </script>
    @endsection
</x-frontend.layout>
