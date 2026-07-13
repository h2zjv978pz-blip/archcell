@extends('components.backend.layout')

@section('page-title', 'List of Team Members')

@section('main-content')
    <form action="{{ route('backend.team-members.sort') }}" method="POST" id="team-member-reorder-form">
        @csrf
        <div class="card" id="clients">
            <div class="card-header">
                <div class="card-title">Team Members</div>
                <button type="submit" class="btn btn-outline-secondary pull-right mr-2 reorder-btn"><i class="fa fa-sort"></i> Re-order</button>
                <a href="{{ route('backend.team-members.create') }}" class="btn btn-outline-primary pull-right"><i class="fa fa-plus"></i> Create Member</a>
            </div>
            <div class="card-body">
                <p class="text-muted">Drag rows by the <i class="fa fa-arrows-alt"></i> handle to reorder, then press <b>Re-order</b> to save. This controls display order within each team on the public Team page.</p>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th></th>
                            <th>Name</th>
                            <th>Team</th>
                            <th>Designation</th>
                            <th>Details</th>
                            <th>Photo</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody class="draggable-container tabular">
                        @foreach($team_members as $team_member)
                            <tr class="draggable" draggable="true">
                                <td style="cursor: move;"><i class="fa fa-arrows-alt text-muted"></i></td>
                                <td>
                                    {{ $team_member->prop('name') }}
                                    <input type="hidden" name="sort_orders[]" value="{{ $team_member->id }}">
                                </td>
                                <td>{{ $team_member->prop('team') }}</td>
                                <td>{{ $team_member->prop('designation') }}</td>
                                <td style="max-width: 300px;">
                                    @if($team_member->prop('qualification_l1'))
                                        <div>{{ $team_member->prop('qualification_l1') }}</div>
                                    @endif
                                    @if($team_member->prop('qualification_l2'))
                                        <div>{{ $team_member->prop('qualification_l2') }}</div>
                                    @endif
                                </td>
                                <td>
                                    <img src="{{ $team_member->getImageUrl('photo') }}" alt="{{ $team_member->prop('name') . ' Photo' }}" style="max-height: 80px;">
                                </td>
                                <td>
                                    <a href="{{ route('backend.team-members.edit', $team_member->id) }}" class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i> Edit</a>
                                    <form action="{{ route('backend.team-members.destroy', $team_member->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger" name="_method" value="DELETE"><i class="fa fa-trash"></i> Delete</button>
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
        $('#team-member-reorder-form').on('submit', function (e) {
            if (dragCounter === 0) {
                alert(`You can drag team member rows up or down to re-order them.\nThen press this button to save the changes.`);
                return false;
            }
        });
    </script>
@endsection
