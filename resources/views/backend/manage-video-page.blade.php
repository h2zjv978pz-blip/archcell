@extends('components.backend.layout')

@section('page-title', 'Video Page')

@section('main-content')
    <div class="card" id="add-new-video">
        <div class="card-header">
            <div class="card-title">Add New Video</div>
        </div>
        <div class="card-body">
            <p class="text-muted">Quickly add a new video to the portfolio. It will then appear in the "Featured Project Videos" list below where you can check it to feature it on the public <code>/video</code> page.</p>

            <form action="{{ route('backend.tasks', ['task' => 'store-video-project']) }}" method="POST" enctype="multipart/form-data">
                @csrf

                @php
                    $videoCategoryId = collect($data['projectCategories'] ?? [])
                        ->search(fn ($name) => strtolower($name) === 'video');
                @endphp

                <div class="row">
                    <div class="col-md-6">
                        @include('backend.partials.form.input', ['name' => 'name', 'label' => 'Video Title', 'required' => true])
                    </div>
                    <div class="col-md-6">
                        @include('backend.partials.form.select', ['name' => 'category', 'label' => 'Project Category', 'options' => $data['projectCategories'] ?? [], 'useKeys' => true, 'required' => true, 'useOld' => $videoCategoryId !== false ? $videoCategoryId : null])
                    </div>
                </div>

                <h6 class="c-h6">Feature Image <small class="info">Size: 1000 x 1400</small></h6>
                @include('backend.partials.form.image-file', ['name' => 'feature_image', 'label' => 'Feature Image', 'required' => true])

                <h6 class="c-h6">Video File <small class="info">Format: MP4 — or paste a YouTube URL below instead</small></h6>
                @include('backend.partials.form.file', ['name' => 'video', 'label' => 'Video File', 'attributes' => ['accept' => 'video/mp4']])

                @include('backend.partials.form.input', [
                    'name' => 'youtube_url',
                    'label' => 'YouTube Video URL (optional, used instead of an uploaded file)',
                    'attributes' => ['placeholder' => 'https://www.youtube.com/watch?v=VIDEO_ID']
                ])

                @include('backend.partials.form.button', ['label' => 'Add Video'])
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Featured Video</div>
        </div>
        <div class="card-body">
            <p class="text-muted">Choose which project videos are shown on the public <code>/video</code> page, and drag to reorder. Checked projects play as a slider in the order listed below. If none are checked, the highest-priority project with an uploaded video is used automatically.</p>

            <form action="{{ route('backend.tasks', ['task' => 'save-video-page']) }}" method="POST">
                @csrf

                @php
                    $videoProjects = $data['videoProjects'];
                    $selectedProjectIds = $data['videoPageSettings']?->prop('project_ids', []) ?? [];

                    $orderedVideoProjects = collect($selectedProjectIds)
                        ->filter(fn ($id) => $videoProjects->has($id))
                        ->mapWithKeys(fn ($id) => [$id => $videoProjects[$id]])
                        ->union($videoProjects);
                @endphp

                <div class="form-group">
                    <label class="form-control-label">Featured Project Videos</label>

                    @if($orderedVideoProjects->isNotEmpty())
                        <ul class="list-group draggable-container" id="video-projects-list">
                            @foreach($orderedVideoProjects as $id => $name)
                                <li class="list-group-item draggable d-flex align-items-center justify-content-between" draggable="true">
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-bars text-muted mr-2" style="cursor: move;"></i>
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" name="project_ids[]" value="{{ $id }}" id="video_project_{{ $id }}" {{ in_array($id, $selectedProjectIds) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="video_project_{{ $id }}">{{ $name }}</label>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary replace-video-btn" data-id="{{ $id }}">
                                        <i class="fa fa-upload"></i> Replace Video
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-muted">No projects with an uploaded (non-YouTube) video are available yet.</p>
                    @endif
                </div>

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>

            @foreach($orderedVideoProjects ?? [] as $id => $name)
                <form action="{{ route('backend.tasks', ['task' => 'replace-project-video', 'id' => $id]) }}" method="POST" enctype="multipart/form-data" class="replace-video-form" data-id="{{ $id }}" style="display:none;">
                    @csrf
                    <input type="file" name="video" accept="video/mp4" class="replace-video-input">
                </form>
            @endforeach
        </div>
    </div>

    <script>
        document.querySelectorAll('.replace-video-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var id = btn.getAttribute('data-id');
                var form = document.querySelector('.replace-video-form[data-id="' + id + '"]');
                var input = form.querySelector('.replace-video-input');

                input.onchange = function () {
                    if (input.files.length) {
                        form.submit();
                    }
                };
                input.click();
            });
        });
    </script>
@endsection
