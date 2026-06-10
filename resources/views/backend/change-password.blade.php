@extends('components.backend.layout')

@section('page-title', 'General Info')

@section('main-content')
    <div class="card" id="achievement-counters">
        <div class="card-header">
            <div class="card-title">Change Password</div>
        </div>
        <div class="card-body">
            <form action="{{ route('backend.update-password') }}" method="POST">
                @csrf

                @include('backend.partials.form.input', ['name' => 'current_password', 'type' => 'password', 'label' => 'Current Password'])
                @include('backend.partials.form.input', ['name' => 'new_password', 'type' => 'password', 'label' => 'New Password'])

                <div class="mt-2">
                    <progress id="password-strength-meter" max="4"></progress>
                    <p id="password-strength-text"></p>
                </div>

                @include('backend.partials.form.input', ['name' => 'new_password_confirmation', 'type' => 'password', 'label' => 'Confirm New Password'])

                @include('backend.partials.form.button', ['label' => 'Submit'])
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const strength = {
                0: "Worst",
                1: "Bad",
                2: "Weak",
                3: "Good",
                4: "Strong"
            }

            const password = document.getElementById('new_password');
            const meter = document.getElementById('password-strength-meter');
            const text = document.getElementById('password-strength-text');

            password.addEventListener('input', function () {
                const val = password.value;
                let result = 0;

                console.log(val);

                // Check for length
                if (val.length >= 8) result++;

                // Check for letters
                if (/[A-Za-z]/.test(val)) result++;

                // Check for numbers
                if (/\d/.test(val)) result++;

                // Check for special characters
                if (/[@$!%*#?&]/.test(val)) result++;

                // Update the meter and text
                meter.value = result;
                if (val !== "") {
                    text.innerHTML = "Strength: " + strength[result];
                } else {
                    text.innerHTML = "";
                }
            });
        });
    </script>
@endsection
