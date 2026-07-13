@extends('components.backend.layout')

@section('page-title', 'Create Testimonial')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'store-testimonial']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'sector', 'label' => 'Sector / Eyebrow Label (e.g. "Government & Institutional")'])
                        @include('backend.partials.form.textarea', ['name' => 'testimonial', 'label' => 'Testimonial Text', 'row' => 3, 'required' => true])
                        @include('backend.partials.form.input', ['name' => 'person', 'label' => 'Person Name', 'required' => true])
                        @include('backend.partials.form.input', ['name' => 'designation', 'label' => 'Designation/Title', 'required' => true])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'sector', 'target' => 'sector_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'testimonial', 'target' => 'testimonial_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'person', 'target' => 'person_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'designation', 'target' => 'designation_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'sector_bn', 'label' => 'Sector / Eyebrow Label (বাংলা)', 'bnField' => true])
                        @include('backend.partials.form.textarea', ['name' => 'testimonial_bn', 'label' => 'Testimonial Text (বাংলা)', 'row' => 3, 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'person_bn', 'label' => 'Person Name (বাংলা)', 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'designation_bn', 'label' => 'Designation/Title (বাংলা)', 'bnField' => true])

                        @include('backend.partials.form.image-file', ['name' => 'photo', 'label' => 'Person Photo'])
                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
