@extends('components.backend.layout')

@section('page-title', 'Create Research & Publication')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.blogs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'title', 'label' => 'Title', 'required' => true])
                        @include('backend.partials.form.input', ['name' => 'author', 'label' => 'Author Name'])
                        @include('backend.partials.form.textarea', ['name' => 'body', 'label' => 'Content Body', 'row' => 15, 'wysiwyg' => true, 'required' => true])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'title', 'target' => 'title_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'author', 'target' => 'author_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'body', 'target' => 'body_bn', 'sourceWysiwyg' => true, 'targetWysiwyg' => true],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'title_bn', 'label' => 'Title (বাংলা)', 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'author_bn', 'label' => 'Author Name (বাংলা)', 'bnField' => true])
                        @include('backend.partials.form.textarea', ['name' => 'body_bn', 'label' => 'Content Body (বাংলা)', 'row' => 15, 'wysiwyg' => true, 'bnField' => true])

                        <h6 class="c-h6">Feature Image <small class="info">Size: 2000 x 1250</small></h6>
                        @include('backend.partials.form.image-file', ['name' => 'feature_image', 'label' => 'Feature Image', 'required' => true])

                        <div id="image-input">
                            <h6 class="c-h6">Gallery Images <small class="info">Size: 2000 x 1250</small></h6>
                            @include('backend.partials.form.image-file', ['name' => 'gallery_images', 'label' => 'Gallery Images', 'multiple' => true, 'draggable' => true])
                        </div>

{{--                        <div id="video-input">--}}
{{--                            <h6 class="c-h6">Gallery Video <small class="info">Format: MP4</small></h6>--}}

{{--                            @include('backend.partials.form.file', ['name' => 'video', 'label' => 'Video File', 'attributes' => ['accept' => 'video/mp4']])--}}
{{--                        </div>--}}

                        <h6 class="c-h6">PDF File</h6>
                        @include('backend.partials.form.file', ['name' => 'pdf_file', 'label' => 'PDF File', 'attributes' => ['accept' => '.pdf']])

                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
@endsection
