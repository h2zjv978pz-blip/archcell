@extends('components.backend.layout')

@section('page-title', 'Create Project')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'name', 'label' => 'Project Name', 'required' => true])
                        @include('backend.partials.form.select', ['name' => 'category', 'label' => 'Project Category', 'options' => $categories, 'useKeys' => true, 'required' => true])
                        @include('backend.partials.form.input', ['name' => 'client', 'label' => 'Client Name'])
                        @include('backend.partials.form.input', ['name' => 'location', 'label' => 'Location'])
                        @include('backend.partials.form.input', ['name' => 'time', 'label' => 'Project Time'])
                        @include('backend.partials.form.textarea', ['name' => 'description', 'label' => 'Project Description', 'row' => 10, 'wysiwyg' => true, 'help' => 'Click the picture icon in the toolbar (or drag & drop / paste an image) to place photos anywhere in the text.'])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'name', 'target' => 'name_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'location', 'target' => 'location_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'description', 'target' => 'description_bn', 'sourceWysiwyg' => true, 'targetWysiwyg' => true],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'name_bn', 'label' => 'Project Name (বাংলা)', 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'location_bn', 'label' => 'Location (বাংলা)', 'bnField' => true])
                        @include('backend.partials.form.textarea', ['name' => 'description_bn', 'label' => 'Project Description (বাংলা)', 'row' => 10, 'wysiwyg' => true, 'bnField' => true])

                        <h6 class="c-h6">Feature Image <small class="info">Size: 1000 x 1400</small></h6>
                        @include('backend.partials.form.image-file', ['name' => 'feature_image', 'label' => 'Feature Image', 'required' => true])

                        <div id="video-input" class="d-none">
                            <h6 class="c-h6">
                                Video File <small class="info">Format: MP4</small>
                            </h6>
                            @include('backend.partials.form.file', ['name' => 'video', 'label' => 'Video File', 'attributes' => ['accept' => 'video/mp4']])
{{--                            @include('backend.partials.form.input', ['name' => 'video', 'label' => 'Video URL'])--}}

                            <div id="video-input-youtube">
                                <h6 class="c-h6">
                                    YouTube URL <small class="info">Example: https://www.youtube.com/watch?v=VIDEO_ID</small>
                                </h6>
                                @include('backend.partials.form.input', [
                                    'name' => 'youtube_url',
                                    'label' => 'YouTube Video URL',
                                    'attributes' => ['placeholder' => 'Enter YouTube Video URL']
                                ])
                            </div>
                        </div>
                        <div id="image-input">
                            <h6 class="c-h6">Gallery Images <small class="info">Size: 2000 x 1250</small></h6>
                            @include('backend.partials.form.image-file', ['name' => 'gallery_images', 'label' => 'Gallery Images', 'multiple' => true, 'draggable' => true])
                        </div>
                        <div id="image-input">
                            <h6 class="c-h6">Architecture Images <small class="info">Size: 2000 x 1250</small></h6>
                            @include('backend.partials.form.image-file', ['name' => 'arch_images', 'label' => 'Architecture Images', 'multiple' => true, 'draggable' => true])
                        </div>

                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $('#category').on('change', function () {
            const selectionText = $('option:selected', this).text();

            if (selectionText.toLowerCase() === 'video') {
                $('#image-input').addClass('d-none');
                $('#video-input').removeClass('d-none');
            }
            else {
                $('#video-input').addClass('d-none');
                $('#image-input').removeClass('d-none');
            }
        });
    </script>
@endsection
