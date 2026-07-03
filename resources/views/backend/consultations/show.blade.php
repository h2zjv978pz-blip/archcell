@extends('components.backend.layout')

@section('page-title', 'View Consultation Request')

@section('main-content')
    <div class="card" id="consultations">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <tr>
                        <td>Date</td>
                        <td>{{ $consultation->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <td>Full Name</td>
                        <td>{{ $consultation->prop('name') }}</td>
                    </tr>
                    <tr>
                        <td>Organisation / Institution</td>
                        <td>{{ $consultation->prop('organisation', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>{{ $consultation->prop('email') }}</td>
                    </tr>
                    <tr>
                        <td>Phone / WhatsApp</td>
                        <td>{{ $consultation->prop('phone', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Type of Inquiry</td>
                        <td>{{ $consultation->prop('inquiry_type') }}</td>
                    </tr>
                    <tr>
                        <td>Description</td>
                        <td>{{ $consultation->prop('description') }}</td>
                    </tr>
                    <tr>
                        <td>Preferred Date</td>
                        <td>{{ $consultation->prop('preferred_date', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Preferred Time</td>
                        <td>{{ $consultation->prop('preferred_time', '-') }}</td>
                    </tr>
                    <tr>
                        <td>Language</td>
                        <td>{{ $consultation->prop('language', '-') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
@endsection
