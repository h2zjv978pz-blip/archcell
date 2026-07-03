@extends('components.backend.layout')

@section('page-title', 'View Meeting Request')

@section('main-content')
    <div class="card" id="meetings">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <tr>
                        <td>Date</td>
                        <td>{{ $meeting->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <td>Full Name</td>
                        <td>{{ $meeting->prop('name') }}</td>
                    </tr>
                    <tr>
                        <td>Organisation</td>
                        <td>{{ $meeting->prop('organisation', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>{{ $meeting->prop('email') }}</td>
                    </tr>
                    <tr>
                        <td>Meeting Type</td>
                        <td>{{ $meeting->prop('meeting_type') }}</td>
                    </tr>
                    <tr>
                        <td>Meeting Topic</td>
                        <td>{{ $meeting->prop('topic') }}</td>
                    </tr>
                    <tr>
                        <td>Additional Notes</td>
                        <td>{{ $meeting->prop('details', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Preferred Date</td>
                        <td>{{ $meeting->prop('preferred_date', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Preferred Time</td>
                        <td>{{ $meeting->prop('preferred_time', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Duration</td>
                        <td>{{ $meeting->prop('duration', '-') }} minutes</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
@endsection
