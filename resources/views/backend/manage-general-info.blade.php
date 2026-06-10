@extends('components.backend.layout')

@section('page-title', 'General Info')

@section('main-content')
    <div class="card" id="achievement-counters">
        <div class="card-header">
            <div class="card-title">Contact Details</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.tasks', ['task' => 'save-contact-info']) }}" method="POST">
                @csrf

                @foreach(['phoneNumber' => 'Phone Number', 'whatsappNumber' => 'Whatsapp Number', 'email' => 'Email', 'hqAddress' => 'Head Office Address', 'hqMapLink' => 'Head Office Map Embed Link', 'office2Address' => 'Chittagong Office Address', 'office3Address' => 'Bandarban Office Address'] as $key => $label)
                    @include('backend.partials.form.' . (str_contains($key, 'Address') ? 'textarea' : 'input'), ['name' => "contact_info[{$key}]", 'label' => $label, 'row' => 3, 'useOld' => $data['contactInfo']?->prop($key)])
                @endforeach

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>

    <div class="card" id="achievement-counters">
        <div class="card-header">
            <div class="card-title">Company Description</div>
        </div>
        <div class="card-body">
            <form action="#" method="POST">
                @csrf

                @foreach(['aboutUs' => 'About Company', 'vision' => 'Company Vision'] as $key => $label)
                    @include('backend.partials.form.textarea', ['name' => "companyDescription[{$key}]", 'label' => $label, 'row' => 6, 'useOld' => ''])
                @endforeach

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>
@endsection
