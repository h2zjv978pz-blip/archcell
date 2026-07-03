<x-frontend.layout>
    @section('title', 'Book Online Meeting')
    @section('meta-description', 'Schedule a call with our experts at arch_CELL at your convenience.')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img" style="background-image: url('{{ asset('_common/img/bg-contact-us.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['GET IN TOUCH', 'যোগাযোগ করুন']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['BOOK ONLINE MEETING', 'অনলাইন মিটিং বুক করুন']) }}</h2>
                </div>
            </div>
        </section>

        <section id="meeting" class="pd-top pd-bottom">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <p class="mb-4">
                            {{ \App\Helpers\Utils::lingual([
                                'Schedule a call with our experts at your convenience — fill in the form below and we will confirm your booking.',
                                'আপনার সুবিধামত সময়ে আমাদের বিশেষজ্ঞদের সাথে কল শিডিউল করুন — নিচের ফর্মটি পূরণ করুন এবং আমরা আপনার বুকিং নিশ্চিত করব।',
                            ]) }}
                            <span class="main-color-text">*</span>
                            {{ \App\Helpers\Utils::lingual(['Fields marked with * are required.', 'চিহ্নিত ঘরগুলো পূরণ করা আবশ্যক।']) }}
                        </p>

                        <form class="contact_form" id="meeting_form" name="MeetingForm" method="post" action="{{ route('tasks', ['task' => 'store-meeting-request']) }}">
                            @csrf

                            <h6 class="text-uppercase fw-bold border-bottom pb-2 mb-3">{{ \App\Helpers\Utils::lingual(['Meeting Format', 'মিটিং এর ধরন']) }}</h6>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-video"></i>
                                        <select class="form-control" id="meeting_type" name="meeting_type" required>
                                            <option value="video" {{ old('meeting_type', 'video') == 'video' ? 'selected' : '' }}>{{ \App\Helpers\Utils::lingual(['Video Call (Google Meet / Zoom) *', 'ভিডিও কল (গুগল মিট / জুম) *']) }}</option>
                                            <option value="phone" {{ old('meeting_type') == 'phone' ? 'selected' : '' }}>{{ \App\Helpers\Utils::lingual(['Phone Call (Direct call)', 'ফোন কল']) }}</option>
                                            <option value="team" {{ old('meeting_type') == 'team' ? 'selected' : '' }}>{{ \App\Helpers\Utils::lingual(['Team Meeting (Multiple stakeholders)', 'টিম মিটিং']) }}</option>
                                        </select>
                                        @if(isset($errors) && $errors->has('meeting_type'))
                                            <span class="help-block text-danger">{{ $errors->first('meeting_type') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <h6 class="text-uppercase fw-bold border-bottom pb-2 mb-3 mt-3">{{ \App\Helpers\Utils::lingual(['Date & Time', 'তারিখ ও সময়']) }}</h6>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-calendar"></i>
                                        <input type="date" class="form-control" id="preferred_date" name="preferred_date" value="{{ old('preferred_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" placeholder="{{ \App\Helpers\Utils::lingual(['Preferred date *', 'পছন্দের তারিখ *']) }}" required>
                                        @if(isset($errors) && $errors->has('preferred_date'))
                                            <span class="help-block text-danger">{{ $errors->first('preferred_date') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-clock"></i>
                                        <select class="form-control" id="preferred_time" name="preferred_time" required>
                                            <option value="">{{ \App\Helpers\Utils::lingual(['Select time... *', 'সময় নির্বাচন করুন... *']) }}</option>
                                            @foreach(['09:00','09:30','10:00','10:30','11:00','11:30','14:00','14:30','15:00','15:30','16:00','16:30'] as $time)
                                                <option value="{{ $time }}" {{ old('preferred_time') == $time ? 'selected' : '' }}>{{ $time }} BST</option>
                                            @endforeach
                                        </select>
                                        @if(isset($errors) && $errors->has('preferred_time'))
                                            <span class="help-block text-danger">{{ $errors->first('preferred_time') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-hourglass-half"></i>
                                        <select class="form-control" id="duration" name="duration">
                                            <option value="30" {{ old('duration', '30') == '30' ? 'selected' : '' }}>{{ \App\Helpers\Utils::lingual(['30 minutes', '৩০ মিনিট']) }}</option>
                                            <option value="45" {{ old('duration') == '45' ? 'selected' : '' }}>{{ \App\Helpers\Utils::lingual(['45 minutes', '৪৫ মিনিট']) }}</option>
                                            <option value="60" {{ old('duration') == '60' ? 'selected' : '' }}>{{ \App\Helpers\Utils::lingual(['1 hour', '১ ঘণ্টা']) }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <h6 class="text-uppercase fw-bold border-bottom pb-2 mb-3 mt-3">{{ \App\Helpers\Utils::lingual(['Your Details', 'আপনার তথ্য']) }}</h6>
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
                                        <i class="fa-solid fa-envelope"></i>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Email address *', 'ইমেইল ঠিকানা *']) }}" required>
                                        @if(isset($errors) && $errors->has('email'))
                                            <span class="help-block text-danger">{{ $errors->first('email') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-building"></i>
                                        <input type="text" class="form-control" id="organisation" name="organisation" value="{{ old('organisation') }}" placeholder="{{ \App\Helpers\Utils::lingual(['Organisation (optional)', 'প্রতিষ্ঠান (ঐচ্ছিক)']) }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-list-check"></i>
                                        <select class="form-control" id="topic" name="topic" required>
                                            <option value="">{{ \App\Helpers\Utils::lingual(['Select a meeting topic... *', 'মিটিং এর বিষয় নির্বাচন করুন... *']) }}</option>
                                            @foreach([
                                                'Project Scoping & Feasibility',
                                                'Architectural Design',
                                                'Structural Engineering',
                                                'Urban & Master Planning',
                                                'Interior Design',
                                                'Project Management Consultancy',
                                                'Sustainable Design Solutions',
                                                'Partnership / Collaboration',
                                                'Technical Consultation',
                                                'Other',
                                            ] as $topic)
                                                <option value="{{ $topic }}" {{ old('topic') == $topic ? 'selected' : '' }}>{{ $topic }}</option>
                                            @endforeach
                                        </select>
                                        @if(isset($errors) && $errors->has('topic'))
                                            <span class="help-block text-danger">{{ $errors->first('topic') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="input-field mb-3">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <textarea class="form-control" id="details" name="details" rows="3" placeholder="{{ \App\Helpers\Utils::lingual(['Anything specific you would like to discuss or prepare for the meeting...', 'মিটিং এ আলোচনা করতে চান এমন কিছু থাকলে লিখুন...']) }}">{{ old('details') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-3">
                                <button class="button" type="submit">{{ \App\Helpers\Utils::lingual(['Confirm Meeting Booking', 'মিটিং বুকিং নিশ্চিত করুন']) }}</button>
                            </div>
                            <p class="text-center text-muted mt-3" style="font-size: .85rem;">
                                {{ \App\Helpers\Utils::lingual([
                                    'A calendar invite and meeting link will be sent to your email before the scheduled time.',
                                    'নির্ধারিত সময়ের আগে আপনার ইমেইলে একটি ক্যালেন্ডার আমন্ত্রণ এবং মিটিং লিংক পাঠানো হবে।',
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
                alert('Your meeting booking has been submitted.\nWe will confirm the details by email shortly.')
            }
        </script>
    @endsection
</x-frontend.layout>
