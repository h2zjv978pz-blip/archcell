@extends('components.backend.layout')

@section('page-title', 'Photo Gallery')

@section('main-content')
    <div class="card" id="gallery-categories">
        <div class="card-header">
            <div class="card-title">Gallery Categories</div>
        </div>
        <div class="card-body">
            <p class="text-muted">Create categories to group photos in the public gallery (e.g. "Site Visits", "Completed Projects", "Team Events").</p>

            <form action="{{ route('backend.tasks', ['task' => 'store-gallery-category']) }}" method="POST" class="mb-4">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-5">
                        @include('backend.partials.form.input', ['name' => 'name', 'label' => 'Category Name', 'required' => true])
                    </div>
                    <div class="col-md-5">
                        @include('backend.partials.form.input', ['name' => 'name_bn', 'label' => 'Category Name (বাংলা)'])
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-plus"></i> Add</button>
                        </div>
                    </div>
                </div>
            </form>

            @if($data['galleryCategories']->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-sm table-nowrap">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Name (বাংলা)</th>
                            <th>Photos</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($data['galleryCategories'] as $category)
                            <tr>
                                <td>{{ $category->prop('name', '-') }}</td>
                                <td>{{ $category->prop('name_bn', '-') }}</td>
                                <td>{{ $category->children_count }}</td>
                                <td>
                                    <a href="{{ route('backend.tasks', ['task' => 'edit-gallery-category', 'id' => $category->id]) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                    <a href="{{ route('backend.tasks', ['task' => 'delete-gallery-category', 'id' => $category->id]) }}" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Delete</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No categories yet.</p>
            @endif
        </div>
    </div>

    <div class="card" id="gallery-photos">
        <div class="card-header">
            <div class="card-title">Photos by Category</div>
        </div>
        <div class="card-body">
            @php
                $photosByCategory = $data['galleryPhotos']->groupBy(fn ($p) => $p->parent_id ?: 'uncategorized');
                $tabs = $data['galleryCategories']->map(fn ($c) => ['id' => $c->id, 'label' => $c->prop('name')])
                    ->push(['id' => 'uncategorized', 'label' => 'Uncategorized']);
            @endphp

            @if($tabs->isEmpty())
                <p class="text-muted">Create a category above first, then come back here to upload photos.</p>
            @else
                <ul class="nav nav-tabs mb-3" role="tablist">
                    @foreach($tabs as $i => $tab)
                        <li class="nav-item">
                            <a class="nav-link {{ $i === 0 ? 'active' : '' }}" id="tab-btn-{{ $tab['id'] }}" data-toggle="tab" href="#tab-{{ $tab['id'] }}" role="tab">
                                {{ $tab['label'] }}
                                <span class="badge badge-light">{{ $photosByCategory->get($tab['id'], collect())->count() }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content">
                    @foreach($tabs as $i => $tab)
                        <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="tab-{{ $tab['id'] }}" role="tabpanel">
                            <form action="{{ route('backend.tasks', ['task' => 'store-gallery-photos-batch']) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                                @csrf
                                <input type="hidden" name="category" value="{{ $tab['id'] === 'uncategorized' ? '' : $tab['id'] }}">
                                <div class="row align-items-end">
                                    <div class="col-md-5">
                                        @include('backend.partials.form.file', ['name' => 'images[]', 'id' => 'images-' . $tab['id'], 'label' => 'Select Photos (multiple allowed)', 'attributes' => ['multiple' => 'multiple', 'accept' => 'image/jpeg,image/png']])
                                    </div>
                                    <div class="col-md-5">
                                        @include('backend.partials.form.input', ['name' => 'title_prefix', 'id' => 'title-prefix-' . $tab['id'], 'label' => 'Common Title Prefix (optional, e.g. "Site Visit")'])
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-upload"></i> Upload</button>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-muted small mb-0">Without a title prefix, each photo is titled from its filename. You can rename or set a Bangla title afterward via Edit.</p>
                            </form>

                            @php $photosInTab = $photosByCategory->get($tab['id'], collect()); @endphp

                            @if($photosInTab->isNotEmpty())
                                <div class="row">
                                    @foreach($photosInTab as $photo)
                                        <div class="col-lg-3 col-md-4 col-6 mb-4">
                                            <div class="card h-100">
                                                <img src="{{ $photo->getImageUrl('image') }}" alt="{{ $photo->prop('title') }}" style="height: 140px; object-fit: cover;">
                                                <div class="card-body p-2">
                                                    <div class="small fw-bold text-truncate">{{ $photo->prop('title', '-') }}</div>
                                                    <div class="mt-2 d-flex gap-1">
                                                        <a href="{{ route('backend.tasks', ['task' => 'edit-gallery-photo', 'id' => $photo->id]) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i></a>
                                                        <a href="{{ route('backend.tasks', ['task' => 'delete-gallery-photo', 'id' => $photo->id]) }}" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">No photos in this category yet.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
