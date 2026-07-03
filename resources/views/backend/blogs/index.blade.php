@extends('components.backend.layout')

@section('page-title', 'List of Research & Publications')

@section('main-content')
    <form action="{{ route('backend.blogs.sort') }}" method="POST" id="blog-reorder-form">
        @csrf
        <div class="card" id="clients">
            <div class="card-header">
                <div class="card-title">Research & Publications</div>
                <button type="submit" class="btn btn-outline-secondary pull-right mr-2 reorder-btn"><i class="fa fa-sort"></i> Re-order</button>
                <a href="{{ route('backend.blogs.create') }}" class="btn btn-outline-primary pull-right"><i class="fa fa-plus"></i> Create New</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Post</th>
                            <th>Length</th>
                            <th>Feature Image</th>
                            <th>Added</th>
                            <th style="white-space: nowrap;">Actions</th>
                        </tr>
                        </thead>
                        <tbody class="draggable-container tabular">
                        @foreach($blogs as $blog)
                            <tr class="draggable" draggable="true">
                                <td>
                                    <i class="fa fa-bars text-muted mr-2" style="cursor: move;"></i>
                                    {{ $blog->prop('title') }}
                                    <input type="hidden" name="sort_orders[]" value="{{ $blog->id }}">
                                </td>
                                <td>
                                    {{ $blog->prop('author', '-') }}
                                </td>
                                <td style="max-width: 320px; white-space: normal;">
                                    {{ \Illuminate\Support\Str::limit(\App\Helpers\Utils::getPlainText($blog->prop('body', '-')), 120) }}
                                </td>
                                <td>
                                    {{ \App\Helpers\Utils::getWordCount($blog->prop('body', '')) }} words
                                </td>
                                <td><img src="{{ $blog->getFeatureImageUrl() }}" alt="Feature Image" style="max-height: 60px;"></td>
                                <td>{{ $blog->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('backend.blogs.edit', $blog->id) }}" class="btn btn-sm btn-outline-primary mb-1"><i class="fa fa-edit"></i> Edit</a>
                                    <form action="{{ route('backend.blogs.destroy', $blog->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger mb-1" type="submit" name="_method" value="DELETE"><i class="fa fa-trash"></i> Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
    <script>
        $('#blog-reorder-form').on('submit', function (e) {
            if (dragCounter === 0) {
                alert(`You can drag rows up or down to re-order them.\nThen press this button to save the changes.`);
                return false;
            }
        });
    </script>
@endsection
