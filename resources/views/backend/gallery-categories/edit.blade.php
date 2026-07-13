@extends('components.backend.layout')

@section('page-title', 'Edit Gallery Category')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'update-gallery-category', 'id' => $category->id]) }}" method="POST">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'name', 'label' => 'Category Name', 'required' => true, 'useOld' => $category->prop('name')])
                        @include('backend.partials.form.input', ['name' => 'name_bn', 'label' => 'Category Name (বাংলা)', 'useOld' => $category->prop('name_bn', '')])
                        @include('backend.partials.form.button', ['label' => 'Submit'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
