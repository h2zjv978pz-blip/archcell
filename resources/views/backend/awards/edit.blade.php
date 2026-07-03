@extends('components.backend.layout')

@section('page-title', 'Edit Award')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'update-award', 'id' => $award->id]) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'title', 'label' => 'Award Title', 'required' => true, 'useOld' => $award->prop('title')])
                        @include('backend.partials.form.input', ['name' => 'organization', 'label' => 'Awarding Organization', 'useOld' => $award->prop('organization')])
                        @include('backend.partials.form.input', ['name' => 'year', 'label' => 'Year', 'useOld' => $award->prop('year')])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'title', 'target' => 'title_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'organization', 'target' => 'organization_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'title_bn', 'label' => 'Award Title (বাংলা)', 'useOld' => $award->prop('title_bn', ''), 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'organization_bn', 'label' => 'Awarding Organization (বাংলা)', 'useOld' => $award->prop('organization_bn', ''), 'bnField' => true])

                        @include('backend.partials.form.image-file', ['name' => 'image', 'label' => 'Image'])
                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
