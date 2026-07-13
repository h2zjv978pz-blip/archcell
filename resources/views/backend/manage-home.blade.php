@extends('components.backend.layout')

@section('page-title', 'Home Page Contents')

@section('main-content')
    <div class="card" id="home-slides">
        <div class="card-header">
            <div class="card-title">Slideshow</div>
            <a href="{{ route('backend.tasks', ['task' => 'create-home-slide']) }}" class="btn btn-outline-primary pull-right"><i class="fa fa-plus"></i> Create Slide</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-nowrap">
                    <thead>
                    <tr>
                        <th>Slide No.</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>Link</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data['homeSlides'] as $homeSlide)
                        <tr>
                            <td>#{{ $loop->index + 1 }}</td>
                            <td>{{ $homeSlide->prop('title', '-') }}</td>
                            <td><img src="{{ asset("storage/img/{$homeSlide->prop('image')}") }}" alt="Slide Image" style="max-width: 30%; max-height: 100px;"></td>
                            <td>{{ $homeSlide->prop('link', '-') }}</td>
                            <td>
                                <a href="{{ route('backend.tasks', ['task' => 'edit-home-slide', 'id' => $homeSlide->id]) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                <a href="{{ route('backend.tasks', ['task' => 'delete-home-slide', 'id' => $homeSlide->id]) }}" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card" id="hero-slider-settings">
        <div class="card-header">
            <div class="card-title">Hero Slider Settings</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-hero-slider-settings']) }}" method="POST">
                @csrf

                <p class="text-muted mb-2">Edit the headline, paragraph, and buttons shown over the homepage hero slider, plus their font, size and color.</p>

                <div class="row">
                    <div class="col-12 col-md-6">
                        @include('backend.partials.form.input', ['name' => 'heading', 'label' => 'Heading (English)', 'useOld' => $data['heroSliderSettings']?->prop('heading', "Architecture for Bangladesh's realities.")])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('backend.partials.form.input', ['name' => 'heading_bn', 'label' => 'Heading (বাংলা)', 'bnField' => true, 'useOld' => $data['heroSliderSettings']?->prop('heading_bn', 'বাংলাদেশের প্রকৃত বাস্তবতার জন্য স্থাপত্য।')])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('backend.partials.form.textarea', ['name' => 'paragraph', 'label' => 'Paragraph (English)', 'row' => 4, 'useOld' => $data['heroSliderSettings']?->prop('paragraph', "Earthquakes, floods, heat, and the weight of cultural memory — we design buildings that answer to all of them. From sacred spaces to civic landmarks, arch_CELL builds for the way this country actually lives.")])
                    </div>
                    <div class="col-12 col-md-6">
                        @include('backend.partials.form.textarea', ['name' => 'paragraph_bn', 'label' => 'Paragraph (বাংলা)', 'bnField' => true, 'row' => 4, 'useOld' => $data['heroSliderSettings']?->prop('paragraph_bn', 'ভূমিকম্প, বন্যা, তাপ এবং সাংস্কৃতিক ঐতিহ্যের ভার — আমরা এমন স্থাপনা ডিজাইন করি যা এই সবকিছুর জবাব দেয়। পবিত্র স্থাপনা থেকে নাগরিক ল্যান্ডমার্ক পর্যন্ত, আর্চসেল এই দেশের বাস্তব জীবনযাত্রার জন্য নির্মাণ করে।')])
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'heading_font', 'label' => 'Heading Font', 'useKeys' => true, 'options' => [
                            'Poppins'           => 'Poppins',
                            'Inter'             => 'Inter',
                            'Montserrat'        => 'Montserrat',
                            'Playfair Display'  => 'Playfair Display',
                            'Roboto'            => 'Roboto',
                            'Lora'              => 'Lora',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('heading_font', 'Poppins')])
                    </div>
                    <div class="col-6 col-md-2">
                        @include('backend.partials.form.select', ['name' => 'heading_size', 'label' => 'Heading Size', 'useKeys' => true, 'options' => [
                            'sm' => 'Small',
                            'md' => 'Medium',
                            'lg' => 'Large',
                            'xl' => 'Extra Large',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('heading_size', 'md')])
                    </div>
                    <div class="col-6 col-md-2">
                        @include('backend.partials.form.input', ['name' => 'heading_color', 'label' => 'Heading Color', 'type' => 'color', 'useOld' => $data['heroSliderSettings']?->prop('heading_color', '#ffffff')])
                    </div>
                    <div class="col-12 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'paragraph_font', 'label' => 'Paragraph Font', 'useKeys' => true, 'options' => [
                            'Poppins'           => 'Poppins',
                            'Inter'             => 'Inter',
                            'Montserrat'        => 'Montserrat',
                            'Playfair Display'  => 'Playfair Display',
                            'Roboto'            => 'Roboto',
                            'Lora'              => 'Lora',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('paragraph_font', 'Poppins')])
                    </div>
                    <div class="col-6 col-md-2">
                        @include('backend.partials.form.select', ['name' => 'paragraph_size', 'label' => 'Paragraph Size', 'useKeys' => true, 'options' => [
                            'sm' => 'Small',
                            'md' => 'Medium',
                            'lg' => 'Large',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('paragraph_size', 'md')])
                    </div>
                    <div class="col-6 col-md-2">
                        @include('backend.partials.form.input', ['name' => 'paragraph_color', 'label' => 'Paragraph Color', 'type' => 'color', 'useOld' => $data['heroSliderSettings']?->prop('paragraph_color', '#ffffff')])
                    </div>
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'heading_shadow', 'label' => 'Heading Drop Shadow', 'useKeys' => true, 'options' => [
                            'none'   => 'None',
                            'sm'     => 'Light',
                            'md'     => 'Medium',
                            'lg'     => 'Strong',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('heading_shadow', 'none')])
                    </div>
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'paragraph_shadow', 'label' => 'Paragraph Drop Shadow', 'useKeys' => true, 'options' => [
                            'none'   => 'None',
                            'sm'     => 'Light',
                            'md'     => 'Medium',
                            'lg'     => 'Strong',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('paragraph_shadow', 'none')])
                    </div>
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'content_position', 'label' => 'Heading & Text Position', 'useKeys' => true, 'options' => [
                            'top-left'      => 'Top Left',
                            'top-center'    => 'Top Center',
                            'top-right'     => 'Top Right',
                            'middle-left'   => 'Middle Left',
                            'middle-center' => 'Middle Center',
                            'middle-right'  => 'Middle Right',
                            'bottom-left'   => 'Bottom Left',
                            'bottom-center' => 'Bottom Center',
                            'bottom-right'  => 'Bottom Right',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('content_position') ?: ($data['heroSliderSettings']?->prop('content_align') ? 'bottom-' . $data['heroSliderSettings']->prop('content_align') : 'bottom-left')])
                    </div>
                </div>

                <hr class="my-3">

                <p class="text-muted mb-2">Hero buttons.</p>

                <div class="row">
                    <div class="col-12 col-md-4">
                        @include('backend.partials.form.input', ['name' => 'button1_label', 'label' => 'Button 1 Label (English)', 'useOld' => $data['heroSliderSettings']?->prop('button1_label', 'View Our Work')])
                    </div>
                    <div class="col-12 col-md-4">
                        @include('backend.partials.form.input', ['name' => 'button1_label_bn', 'label' => 'Button 1 Label (বাংলা)', 'bnField' => true, 'useOld' => $data['heroSliderSettings']?->prop('button1_label_bn', 'আমাদের কাজ দেখুন')])
                    </div>
                    <div class="col-12 col-md-4">
                        @include('backend.partials.form.input', ['name' => 'button1_link', 'label' => 'Button 1 Link', 'useOld' => $data['heroSliderSettings']?->prop('button1_link', '#projects')])
                    </div>
                    <div class="col-12 col-md-4">
                        @include('backend.partials.form.input', ['name' => 'button2_label', 'label' => 'Button 2 Label (English)', 'useOld' => $data['heroSliderSettings']?->prop('button2_label', 'Start a Project')])
                    </div>
                    <div class="col-12 col-md-4">
                        @include('backend.partials.form.input', ['name' => 'button2_label_bn', 'label' => 'Button 2 Label (বাংলা)', 'bnField' => true, 'useOld' => $data['heroSliderSettings']?->prop('button2_label_bn', 'প্রজেক্ট শুরু করুন')])
                    </div>
                    <div class="col-12 col-md-4">
                        @include('backend.partials.form.input', ['name' => 'button2_link', 'label' => 'Button 2 Link', 'useOld' => $data['heroSliderSettings']?->prop('button2_link', '/contact')])
                    </div>
                </div>

                <hr class="my-3">

                <p class="text-muted mb-2">Adjust the tint overlay and display height of the homepage hero slider images.</p>

                <div class="row">
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.input', ['name' => 'overlay_color', 'label' => 'Overlay Color', 'type' => 'color', 'useOld' => $data['heroSliderSettings']?->prop('overlay_color', '#000000')])
                    </div>
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.input', ['name' => 'overlay_opacity_top', 'label' => 'Top Opacity (%)', 'type' => 'number', 'useOld' => $data['heroSliderSettings']?->prop('overlay_opacity_top', 8), 'attributes' => ['min' => 0, 'max' => 100]])
                    </div>
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.input', ['name' => 'overlay_opacity_bottom', 'label' => 'Bottom Opacity (%)', 'type' => 'number', 'useOld' => $data['heroSliderSettings']?->prop('overlay_opacity_bottom', 35), 'attributes' => ['min' => 0, 'max' => 100]])
                    </div>
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'blend_mode', 'label' => 'Blend Mode', 'useKeys' => true, 'options' => ['normal' => 'Normal', 'multiply' => 'Multiply', 'overlay' => 'Overlay', 'soft-light' => 'Soft Light', 'hard-light' => 'Hard Light', 'color' => 'Color', 'color-burn' => 'Color Burn'], 'useOld' => $data['heroSliderSettings']?->prop('blend_mode', 'normal')])
                    </div>
                </div>

                <hr class="my-3">

                <p class="text-muted mb-2">Set how tall the hero slider appears on desktop and mobile screens. The full image is always shown without cropping; a blurred version of the image fills any extra space.</p>

                <div class="row">
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'hero_height_desktop', 'label' => 'Hero Height - Desktop', 'useKeys' => true, 'options' => [
                            '100'  => 'Full Screen (100vh)',
                            '90'   => '90% of Screen',
                            '80'   => '80% of Screen',
                            '70'   => '70% of Screen',
                            '60'   => '60% of Screen',
                            '50'   => 'Compact (50% of Screen)',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('hero_height_desktop', 100)])
                    </div>
                    <div class="col-6 col-md-3">
                        @include('backend.partials.form.select', ['name' => 'hero_height_mobile', 'label' => 'Hero Height - Mobile', 'useKeys' => true, 'options' => [
                            '100'  => 'Full Screen (100vh)',
                            '90'   => '90% of Screen',
                            '80'   => '80% of Screen',
                            '70'   => '70% of Screen',
                            '60'   => '60% of Screen',
                            '50'   => 'Compact (50% of Screen)',
                        ], 'useOld' => $data['heroSliderSettings']?->prop('hero_height_mobile', 100)])
                    </div>
                </div>

                @include('backend.partials.form.button', ['label' => 'Save Hero Settings', 'icon' => 'fa-save'])
            </form>
        </div>
    </div>

    <div class="card" id="clients">
        <div class="card-header">
            <div class="card-title">Clients</div>
            <a href="{{ route('backend.tasks', ['task' => 'create-client']) }}" class="btn btn-outline-primary pull-right"><i class="fa fa-plus"></i> Create Client</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-nowrap">
                    <thead>
                    <tr>
                        <th>SL No.</th>
                        <th>Client Name</th>
                        <th>Logo</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data['clients'] as $client)
                        <tr>
                            <td>#{{ $loop->index + 1 }}</td>
                            <td>{{ $client->prop('name', '-') }}</td>
                            <td><img src="{{ asset("storage/img/{$client->prop('logo')}") }}" alt="Client Logo" style="max-height: 60px;"></td>
                            <td>
                                <a href="{{ route('backend.tasks', ['task' => 'edit-client', 'id' => $client->id]) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                <a href="{{ route('backend.tasks', ['task' => 'delete-client', 'id' => $client->id]) }}" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card" id="testimonials">
        <div class="card-header">
            <div class="card-title">
                Testimonials
                @php $pendingCount = $data['testimonials']->filter(fn ($t) => $t->prop('status') !== 'approved')->count(); @endphp
                @if($pendingCount)
                    <span class="badge badge-warning">{{ $pendingCount }} pending review</span>
                @endif
            </div>
            <a href="{{ route('backend.tasks', ['task' => 'create-testimonial']) }}" class="btn btn-outline-primary pull-right"><i class="fa fa-plus"></i> Create Testimonial</a>
        </div>
        <div class="card-body">
            <p class="text-muted">Client-submitted feedback from <code>/contact/testimonial</code> comes in as <strong>pending</strong> and won't appear on the site until approved.</p>
            <div class="table-responsive">
                <table class="table table-sm table-nowrap">
                    <thead>
                    <tr>
                        <th>SL No.</th>
                        <th>Status</th>
                        <th>Sector</th>
                        <th>Person Name</th>
                        <th>Designation</th>
                        <th>Photo</th>
                        <th>Testimonial</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data['testimonials'] as $testimonial)
                        <tr>
                            <td>#{{ $loop->index + 1 }}</td>
                            <td>
                                @if($testimonial->prop('status') === 'approved')
                                    <span class="badge badge-success">Approved</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                            <td>{{ $testimonial->prop('sector', '-') }}</td>
                            <td>{{ $testimonial->prop('person', '-') }}</td>
                            <td>{{ $testimonial->prop('designation', '-') }}</td>
                            <td><img src="{{ $testimonial->getImageUrl('photo') }}" alt="Person Photo" style="max-width: 30%; max-height: 80px;"></td>
                            <td>{{ $testimonial->prop('testimonial') }}</td>
                            <td>
                                @if($testimonial->prop('status') !== 'approved')
                                    <a href="{{ route('backend.tasks', ['task' => 'approve-testimonial', 'id' => $testimonial->id]) }}" class="btn btn-sm btn-outline-success"><i class="fa fa-check"></i> Approve</a>
                                @endif
                                <a href="{{ route('backend.tasks', ['task' => 'edit-testimonial', 'id' => $testimonial->id]) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                <a href="{{ route('backend.tasks', ['task' => 'delete-testimonial', 'id' => $testimonial->id]) }}" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card" id="awards">
        <div class="card-header">
            <div class="card-title">Awards / Recognition</div>
            <a href="{{ route('backend.tasks', ['task' => 'create-award']) }}" class="btn btn-outline-primary pull-right"><i class="fa fa-plus"></i> Create Award</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm table-nowrap">
                    <thead>
                    <tr>
                        <th>SL No.</th>
                        <th>Title</th>
                        <th>Organization</th>
                        <th>Year</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($data['awards'] as $award)
                        <tr>
                            <td>#{{ $loop->index + 1 }}</td>
                            <td>{{ $award->prop('title', '-') }}</td>
                            <td>{{ $award->prop('organization', '-') }}</td>
                            <td>{{ $award->prop('year', '-') }}</td>
                            <td><img src="{{ $award->getImageUrl('image') }}" alt="Award Image" style="max-width: 30%; max-height: 80px;"></td>
                            <td>
                                <a href="{{ route('backend.tasks', ['task' => 'edit-award', 'id' => $award->id]) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                <a href="{{ route('backend.tasks', ['task' => 'delete-award', 'id' => $award->id]) }}" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Delete</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card" id="achievement-counters">
        <div class="card-header">
            <div class="card-title">Achievement Counters</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-achievement-counters']) }}" method="POST">
                @csrf

                <div class="row">
                    @foreach(['experienceYears', 'clients', 'projects', 'hoursOfSupport', 'hardWorkers'] as $key)
                        <div class="col-6 col-md-4">
                            @include('backend.partials.form.input', ['name' => "counters[{$key}]", 'label' => ucwords(preg_replace('/([a-z])([A-Z])/', "$1 $2", $key)), 'useOld' => $data['achievementCounters']?->prop($key)])
                        </div>
                    @endforeach
                </div>

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>
@endsection
