@extends('components.backend.layout')

@section('page-title', 'Meeting Requests')

@section('main-content')
    <div class="card" id="meetings">
        <div class="card-header">
            <div class="card-title">Meeting Requests</div>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-3">
                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Meeting Type</th>
                        <th>Preferred Date</th>
                        <th>Preferred Time</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($meetings as $meeting)
                        <tr>
                            <td>{{ $meeting->created_at->format('M d, Y') }}</td>
                            <td>{{ $meeting->prop('name') }}</td>
                            <td>{{ $meeting->prop('email') }}</td>
                            <td>{{ $meeting->prop('meeting_type') }}</td>
                            <td>{{ $meeting->prop('preferred_date', '-') }}</td>
                            <td>{{ $meeting->prop('preferred_time', '-') }}</td>
                            <td>
                                <a href="{{ route('backend.meetings.show', $meeting->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i> Show</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {!! $meetings->appends($_GET)->links() !!}
        </div>
    </div>
@endsection
