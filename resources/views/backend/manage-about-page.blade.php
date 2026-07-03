@extends('components.backend.layout')

@section('page-title', 'About Page')

@section('main-content')
    @php
        $ap = $data['aboutPage'] ?? null;

        $heroImageUrl = $ap?->prop('hero_image') ? $ap->getImageUrl('hero_image') : asset('_common/img/bg-about-us.jpg');
    @endphp

    <form action="{{ route('backend.tasks', ['task' => 'save-about-page']) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card" id="about-hero">
            <div class="card-header">
                <div class="card-title">Page Header</div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        @include('backend.partials.form.input', ['name' => 'hero_label', 'label' => 'Badge Label', 'placeholder' => 'WHO WE ARE', 'useOld' => $ap?->prop('hero_label')])
                    </div>
                    <div class="col-md-6">
                        @include('backend.partials.form.input', ['name' => 'hero_heading', 'label' => 'Heading', 'placeholder' => 'About arch_CELL', 'useOld' => $ap?->prop('hero_heading')])
                    </div>
                </div>

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'hero_label', 'target' => 'hero_label_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                    ['source' => 'hero_heading', 'target' => 'hero_heading_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                ]])

                <div class="row">
                    <div class="col-md-6">
                        @include('backend.partials.form.input', ['name' => 'hero_label_bn', 'label' => 'Badge Label (বাংলা)', 'useOld' => $ap?->prop('hero_label_bn'), 'bnField' => true])
                    </div>
                    <div class="col-md-6">
                        @include('backend.partials.form.input', ['name' => 'hero_heading_bn', 'label' => 'Heading (বাংলা)', 'useOld' => $ap?->prop('hero_heading_bn'), 'bnField' => true])
                    </div>
                </div>

                <label class="form-control-label small text-uppercase text-muted">Current Background Image</label>
                <div class="mb-2">
                    <img src="{{ $heroImageUrl }}" alt="Header background" style="max-height: 100px; max-width: 100%; border-radius: 6px;">
                </div>
                @include('backend.partials.form.image-file', ['name' => 'hero_image', 'label' => 'Replace Background Image'])
            </div>
        </div>

        <div class="card" id="about-intro">
            <div class="card-header">
                <div class="card-title">Intro Section</div>
            </div>
            <div class="card-body">
                @include('backend.partials.form.input', ['name' => 'intro_heading', 'label' => 'Subheading', 'placeholder' => 'Make is a different kind of architecture practice.', 'useOld' => $ap?->prop('intro_heading')])
                @include('backend.partials.form.textarea', ['name' => 'intro_text', 'label' => 'Paragraph', 'row' => 4, 'useOld' => $ap?->prop('intro_text')])

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'intro_heading', 'target' => 'intro_heading_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                    ['source' => 'intro_text', 'target' => 'intro_text_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                ]])

                @include('backend.partials.form.input', ['name' => 'intro_heading_bn', 'label' => 'Subheading (বাংলা)', 'useOld' => $ap?->prop('intro_heading_bn'), 'bnField' => true])
                @include('backend.partials.form.textarea', ['name' => 'intro_text_bn', 'label' => 'Paragraph (বাংলা)', 'row' => 4, 'useOld' => $ap?->prop('intro_text_bn'), 'bnField' => true])

                <hr>
                <label class="form-control-label">Checklist Points</label>
                @for($i = 1; $i <= 4; $i++)
                    <div class="row align-items-end">
                        <div class="col-md-6">
                            @include('backend.partials.form.input', ['name' => "point_{$i}", 'label' => "Point {$i}", 'useOld' => $ap?->prop("point_{$i}")])
                        </div>
                        <div class="col-md-6">
                            @include('backend.partials.form.input', ['name' => "point_{$i}_bn", 'label' => "Point {$i} (বাংলা)", 'useOld' => $ap?->prop("point_{$i}_bn"), 'bnField' => true])
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div class="card" id="about-carousel">
            <div class="card-header">
                <div class="card-title">Side Image Carousel</div>
            </div>
            <div class="card-body">
                <p class="text-muted">Three slides shown in the rotating image carousel next to the intro section.</p>

                @for($i = 1; $i <= 3; $i++)
                    @php
                        $slideImageUrl = $ap?->prop("slide_{$i}_image") ? $ap->getImageUrl("slide_{$i}_image") : asset("_common/img/slide-sm-{$i}.jpg");
                    @endphp

                    <div class="border rounded p-3 mb-3">
                        <h6 class="c-h6">Slide {{ $i }}</h6>

                        <div class="mb-2">
                            <img src="{{ $slideImageUrl }}" alt="Slide {{ $i }}" style="max-height: 100px; max-width: 100%; border-radius: 6px;">
                        </div>
                        @include('backend.partials.form.image-file', ['name' => "slide_{$i}_image", 'label' => 'Replace Slide Image'])

                        <div class="row">
                            <div class="col-md-6">
                                @include('backend.partials.form.input', ['name' => "slide_{$i}_title", 'label' => 'Title', 'useOld' => $ap?->prop("slide_{$i}_title")])
                            </div>
                            <div class="col-md-6">
                                @include('backend.partials.form.input', ['name' => "slide_{$i}_caption", 'label' => 'Caption', 'useOld' => $ap?->prop("slide_{$i}_caption")])
                            </div>
                        </div>

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => "slide_{$i}_title", 'target' => "slide_{$i}_title_bn", 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => "slide_{$i}_caption", 'target' => "slide_{$i}_caption_bn", 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                        ]])

                        <div class="row">
                            <div class="col-md-6">
                                @include('backend.partials.form.input', ['name' => "slide_{$i}_title_bn", 'label' => 'Title (বাংলা)', 'useOld' => $ap?->prop("slide_{$i}_title_bn"), 'bnField' => true])
                            </div>
                            <div class="col-md-6">
                                @include('backend.partials.form.input', ['name' => "slide_{$i}_caption_bn", 'label' => 'Caption (বাংলা)', 'useOld' => $ap?->prop("slide_{$i}_caption_bn"), 'bnField' => true])
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>

        <div class="card" id="about-us-section">
            <div class="card-header">
                <div class="card-title">"About Us" Section</div>
            </div>
            <div class="card-body">
                @include('backend.partials.form.input', ['name' => 'about_heading', 'label' => 'Heading', 'placeholder' => 'About Us', 'useOld' => $ap?->prop('about_heading')])
                @include('backend.partials.form.textarea', ['name' => 'about_text', 'label' => 'Paragraph', 'row' => 8, 'wysiwyg' => true, 'useOld' => $ap?->prop('about_text')])

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'about_heading', 'target' => 'about_heading_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                    ['source' => 'about_text', 'target' => 'about_text_bn', 'sourceWysiwyg' => true, 'targetWysiwyg' => true],
                ]])

                @include('backend.partials.form.input', ['name' => 'about_heading_bn', 'label' => 'Heading (বাংলা)', 'useOld' => $ap?->prop('about_heading_bn'), 'bnField' => true])
                @include('backend.partials.form.textarea', ['name' => 'about_text_bn', 'label' => 'Paragraph (বাংলা)', 'row' => 8, 'wysiwyg' => true, 'useOld' => $ap?->prop('about_text_bn'), 'bnField' => true])
            </div>
        </div>

        <div class="card" id="about-vision-section">
            <div class="card-header">
                <div class="card-title">"Our Vision" Section</div>
            </div>
            <div class="card-body">
                @include('backend.partials.form.input', ['name' => 'vision_heading', 'label' => 'Heading', 'placeholder' => 'Our Vision', 'useOld' => $ap?->prop('vision_heading')])
                @include('backend.partials.form.textarea', ['name' => 'vision_text', 'label' => 'Paragraph', 'row' => 8, 'wysiwyg' => true, 'useOld' => $ap?->prop('vision_text')])

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'vision_heading', 'target' => 'vision_heading_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                    ['source' => 'vision_text', 'target' => 'vision_text_bn', 'sourceWysiwyg' => true, 'targetWysiwyg' => true],
                ]])

                @include('backend.partials.form.input', ['name' => 'vision_heading_bn', 'label' => 'Heading (বাংলা)', 'useOld' => $ap?->prop('vision_heading_bn'), 'bnField' => true])
                @include('backend.partials.form.textarea', ['name' => 'vision_text_bn', 'label' => 'Paragraph (বাংলা)', 'row' => 8, 'wysiwyg' => true, 'useOld' => $ap?->prop('vision_text_bn'), 'bnField' => true])
            </div>
        </div>

        @include('backend.partials.form.button', ['label' => 'Save About Page'])
    </form>
@endsection
