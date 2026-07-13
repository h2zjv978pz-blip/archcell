@extends('components.backend.layout')

@section('page-title', 'Edit Gallery Photo')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'update-gallery-photo', 'id' => $photo->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'title', 'label' => 'Photo Title', 'required' => true, 'useOld' => $photo->prop('title')])
                        @include('backend.partials.form.select', ['name' => 'category', 'label' => 'Category', 'options' => $categoryOptions ?? [], 'useKeys' => true, 'title' => 'Choose category...', 'useOld' => $photo->parent_id])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'title', 'target' => 'title_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'title_bn', 'label' => 'Photo Title (বাংলা)', 'useOld' => $photo->prop('title_bn', ''), 'bnField' => true])

                        <div class="mb-3">
                            <img src="{{ $photo->getImageUrl('image') }}" alt="{{ $photo->prop('title') }}" style="max-height: 160px;">
                        </div>
                        @include('backend.partials.form.image-file', ['name' => 'image', 'label' => 'Replace Photo'])
                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
