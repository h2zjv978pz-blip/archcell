@extends('components.backend.layout')

@section('page-title', 'Edit Home Slide')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'update-home-slide', 'id' => $home_slide->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.image-file', ['name' => 'slide_image', 'label' => 'Slide Image', 'useOld' => $home_slide->prop('image')])
                        @include('backend.partials.form.input', ['name' => 'title', 'label' => 'Slide Title', 'useOld' => $home_slide->prop('title')])
                        @include('backend.partials.form.input', ['name' => 'link', 'label' => 'Slide Action Link', 'useOld' => $home_slide->prop('link')])

                        <hr class="my-3">
                        <p class="text-muted mb-2">Heading and text shown over this slide. Leave blank to use the default hero heading/text.</p>

                        <div class="row">
                            <div class="col-12 col-md-6">
                                @include('backend.partials.form.input', ['name' => 'heading', 'label' => 'Slide Heading (English)', 'useOld' => $home_slide->prop('heading')])
                            </div>
                            <div class="col-12 col-md-6">
                                @include('backend.partials.form.input', ['name' => 'heading_bn', 'label' => 'Slide Heading (বাংলা)', 'bnField' => true, 'useOld' => $home_slide->prop('heading_bn')])
                            </div>
                            <div class="col-12 col-md-6">
                                @include('backend.partials.form.textarea', ['name' => 'paragraph', 'label' => 'Slide Text (English)', 'row' => 4, 'useOld' => $home_slide->prop('paragraph')])
                            </div>
                            <div class="col-12 col-md-6">
                                @include('backend.partials.form.textarea', ['name' => 'paragraph_bn', 'label' => 'Slide Text (বাংলা)', 'bnField' => true, 'row' => 4, 'useOld' => $home_slide->prop('paragraph_bn')])
                            </div>
                            <div class="col-12 col-md-4">
                                @include('backend.partials.form.select', ['name' => 'content_position', 'label' => 'Heading & Text Position', 'useKeys' => true, 'options' => [
                                    ''              => 'Use Default',
                                    'top-left'      => 'Top Left',
                                    'top-center'    => 'Top Center',
                                    'top-right'     => 'Top Right',
                                    'middle-left'   => 'Middle Left',
                                    'middle-center' => 'Middle Center',
                                    'middle-right'  => 'Middle Right',
                                    'bottom-left'   => 'Bottom Left',
                                    'bottom-center' => 'Bottom Center',
                                    'bottom-right'  => 'Bottom Right',
                                ], 'useOld' => $home_slide->prop('content_position', '')])
                            </div>
                        </div>

                        <hr class="my-3">
                        @include('backend.partials.form.select', ['name' => 'image_position', 'label' => 'Image Focal Point', 'useKeys' => true, 'options' => [
                            'center'        => 'Center',
                            'center 25%'    => 'Upper Center',
                            'top'           => 'Top',
                            'bottom'        => 'Bottom',
                            'left'          => 'Left',
                            'right'         => 'Right',
                            'top left'      => 'Top Left',
                            'top right'     => 'Top Right',
                            'bottom left'   => 'Bottom Left',
                            'bottom right'  => 'Bottom Right',
                        ], 'useOld' => $home_slide->prop('image_position', 'center')])
                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
