@extends('components.backend.layout')

@section('page-title', 'Update Research & Publication')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'title', 'label' => 'Title', 'required' => true, 'useOld' => $blog->prop('title')])
                        @include('backend.partials.form.input', ['name' => 'author', 'label' => 'Author Name', 'useOld' => $blog->prop('author')])
                        @include('backend.partials.form.textarea', ['name' => 'body', 'label' => 'Content Body', 'row' => 15, 'wysiwyg' => true, 'required' => true, 'useOld' => $blog->prop('body')])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'title', 'target' => 'title_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'author', 'target' => 'author_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'body', 'target' => 'body_bn', 'sourceWysiwyg' => true, 'targetWysiwyg' => true],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'title_bn', 'label' => 'Title (বাংলা)', 'useOld' => $blog->prop('title_bn'), 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'author_bn', 'label' => 'Author Name (বাংলা)', 'useOld' => $blog->prop('author_bn'), 'bnField' => true])
                        @include('backend.partials.form.textarea', ['name' => 'body_bn', 'label' => 'Content Body (বাংলা)', 'row' => 15, 'wysiwyg' => true, 'useOld' => $blog->prop('body_bn'), 'bnField' => true])

                        <h6 class="c-h6">Feature Image <small class="info">Size: 2000 x 1250</small></h6>

                        @if(!!$blog->prop('feature_image'))
                            <div style="display: flex; flex-wrap: wrap; margin: 8px 0;">
                                <img src="{{ $blog->getFeatureImageUrl() }}" alt="Feature image" style="max-width: 100%; max-height: 80px;">
                            </div>
                        @endif

                        @include('backend.partials.form.image-file', ['name' => 'feature_image', 'label' => 'Change Feature Image'])

{{--                        @include('backend.partials.form.file', ['name' => 'video', 'label' => 'Change Video File', 'attributes' => ['accept' => 'video/mp4']])--}}

                        <h6 class="c-h6">Gallery Images <small class="info">Size: 2000 x 1250</small></h6>

                        @if(!empty($blog->getJson('props', 'gallery_images')))
                            <div class="draggable-container" style="display: flex; flex-wrap: wrap; margin: 8px 0;">
                                @foreach($blog->getJson('props', 'gallery_images') as $image_link)
                                    <div class="draggable" draggable="true" style="margin: 0 8px 10px 0; text-align: center">
                                        <img src="{{ asset('storage/img/' . $image_link) }}" alt="Gallery image {{ $loop->iteration }}" style="max-width: 100px;" draggable="false">
                                        <input type="hidden" name="curr_gallery_images[]" value="{{ $image_link }}">
                                        <div class="remove-image w-fn mt-1"><i class="fa fa-close"></i> Remove</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @include('backend.partials.form.image-file', ['name' => 'new_gallery_images', 'label' => 'Add new Gallery Images', 'multiple' => true])

                        <h6 class="c-h6">PDF File</h6>
                        @include('backend.partials.form.file', ['name' => 'pdf_file', 'label' => 'Change PDF File', 'attributes' => ['accept' => '.pdf']])

                        @include('backend.partials.form.button', ['label' => 'Submit', 'method' => 'PATCH'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
@endsection
