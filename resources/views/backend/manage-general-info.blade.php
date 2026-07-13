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

                @foreach(['facebookUrl' => 'Facebook Page URL', 'twitterUrl' => 'Twitter / X Profile URL', 'linkedinUrl' => 'LinkedIn Page URL', 'instagramUrl' => 'Instagram Profile URL', 'messengerUrl' => 'Messenger Link (e.g. m.me/yourpage)'] as $key => $label)
                    @include('backend.partials.form.input', ['name' => "contact_info[{$key}]", 'label' => $label, 'useOld' => $data['contactInfo']?->prop($key)])
                @endforeach

                @include('backend.partials.form.bangla-section', ['pairs' => [
                    ['source' => 'contact_info[hqAddress]', 'target' => 'contact_info[hqAddress_bn]', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                    ['source' => 'contact_info[office2Address]', 'target' => 'contact_info[office2Address_bn]', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                    ['source' => 'contact_info[office3Address]', 'target' => 'contact_info[office3Address_bn]', 'sourceWysiwyg' => false, 'targetWysiwyg' => false],
                ]])

                @foreach(['hqAddress_bn' => 'Head Office Address (বাংলা)', 'office2Address_bn' => 'Chittagong Office Address (বাংলা)', 'office3Address_bn' => 'Bandarban Office Address (বাংলা)'] as $key => $label)
                    @include('backend.partials.form.textarea', ['name' => "contact_info[{$key}]", 'label' => $label, 'row' => 3, 'useOld' => $data['contactInfo']?->prop($key), 'bnField' => true])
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
