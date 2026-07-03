@extends('components.backend.layout')

@section('page-title', 'Consultation Requests')

@section('main-content')
    <div class="card" id="consultations">
        <div class="card-header">
            <div class="card-title">Consultation Requests</div>
        </div>
        <div class="card-body">
            <div class="table-responsive mb-3">
                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Inquiry Type</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($consultations as $consultation)
                        <tr>
                            <td>{{ $consultation->created_at->format('M d, Y') }}</td>
                            <td>{{ $consultation->prop('name') }}</td>
                            <td>{{ $consultation->prop('email') }}</td>
                            <td>{{ $consultation->prop('phone', '-') }}</td>
                            <td>{{ $consultation->prop('inquiry_type') }}</td>
                            <td>
                                <a href="{{ route('backend.consultations.show', $consultation->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-eye"></i> Show</a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            {!! $consultations->appends($_GET)->links() !!}
        </div>
    </div>
@endsection
