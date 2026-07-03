@extends('components.backend.layout')

@section('page-title', 'Edit Team Member')

@section('main-content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('backend.team-members.update', $team_member->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-12">
                        @include('backend.partials.form.input', ['name' => 'name', 'label' => 'Full Name', 'required' => true, 'useOld' => $team_member->prop('name')])
                        @include('backend.partials.form.select', ['name' => 'team', 'label' => 'Team', 'options' => $teams, 'required' => true, 'useOld' => $team_member->prop('team')])
                        @include('backend.partials.form.input', ['name' => 'designation', 'label' => 'Designation', 'required' => true, 'useOld' => $team_member->prop('designation')])
                        @include('backend.partials.form.input', ['name' => 'qualification_l1', 'label' => 'Qualification Info (Line 1)', 'useOld' => $team_member->prop('qualification_l1', '')])
                        @include('backend.partials.form.input', ['name' => 'qualification_l2', 'label' => 'Qualification Info (Line 2)', 'useOld' => $team_member->prop('qualification_l2', '')])

                        @include('backend.partials.form.bangla-section', ['pairs' => [
                            ['source' => 'name', 'target' => 'name_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'designation', 'target' => 'designation_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'qualification_l1', 'target' => 'qualification_l1_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                            ['source' => 'qualification_l2', 'target' => 'qualification_l2_bn', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                        ]])
                        @include('backend.partials.form.input', ['name' => 'name_bn', 'label' => 'Full Name (বাংলা)', 'useOld' => $team_member->prop('name_bn', ''), 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'designation_bn', 'label' => 'Designation (বাংলা)', 'useOld' => $team_member->prop('designation_bn', ''), 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'qualification_l1_bn', 'label' => 'Qualification Info (Line 1) (বাংলা)', 'useOld' => $team_member->prop('qualification_l1_bn', ''), 'bnField' => true])
                        @include('backend.partials.form.input', ['name' => 'qualification_l2_bn', 'label' => 'Qualification Info (Line 2) (বাংলা)', 'useOld' => $team_member->prop('qualification_l2_bn', ''), 'bnField' => true])

                        @include('backend.partials.form.image-file', ['name' => 'photo', 'label' => 'Change Profile Photo'])

                        <h6 class="c-h6">Social Links</h6>

                        <div class="row">
                            @foreach(['Facebook', 'Behance', 'Pinterest', 'Whatsapp'] as $sm)
                                <div class="col-6">
                                    @include('backend.partials.form.input', ['name' => 'social_links[' . $sm . ']', 'placeholder' => $sm, 'useOld' => $team_member->prop('social_links')[$sm] ?? ''])
                                </div>
                            @endforeach
                        </div>
                        @include('backend.partials.form.button', ['label' => 'Submit', 'method' => 'PATCH'])
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
