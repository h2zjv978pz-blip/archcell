@extends('components.backend.layout')

@section('page-title', 'Create Award')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'store-award']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'title', 'label' => 'Award Title', 'required' => true])
                        @include('backend.partials.form.input', ['name' => 'organization', 'label' => 'Awarding Organization'])
                        @include('backend.partials.form.input', ['name' => 'year', 'label' => 'Year'])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'title', 'target' => 'title_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'organization', 'target' => 'organization_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'title_bn', 'label' => 'Award Title (বাংলা)', 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'organization_bn', 'label' => 'Awarding Organization (বাংলা)', 'bnField' => true])

                        @include('backend.partials.form.image-file', ['name' => 'image', 'label' => 'Image', 'required' => true])
                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
