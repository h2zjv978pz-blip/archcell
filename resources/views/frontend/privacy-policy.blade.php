<x-frontend.layout>
    @section('title', 'Privacy Policy')
    @section('meta-description', 'Privacy Policy for arch_CELL — how we collect, use, and protect information submitted through our website and consultancy enquiries.')
    @section('meta-robots', 'index, follow')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/2147802026.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['LEGAL', 'আইনি তথ্য']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Privacy Policy', 'প্রাইভেসি পলিসি']) }}</h2>
                </div>
            </div>
        </section>

        <section class="pd-top pd-bottom">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p><em>Last updated: {{ now()->format('F j, Y') }}</em></p>

                        <p>This Privacy Policy explains how arch_CELL ("we", "us", "our") collects, uses, and protects information when you visit archcellbd.com (the "Site") or submit an enquiry, consultation, or meeting request to us.</p>

                        <h4 class="mt-5">1. Information We Collect</h4>
                        <p>We collect information you voluntarily provide through our Contact, Consultation, and Meeting request forms, which may include your name, email address, phone number, and details of your project or enquiry. We do not require you to create an account or provide payment information through the Site.</p>

                        <h4 class="mt-5">2. How We Use Your Information</h4>
                        <p>We use the information you submit to respond to your enquiry, schedule consultations or meetings, and communicate with you about your project. We do not sell or rent your personal information to third parties.</p>

                        <h4 class="mt-5">3. Cookies & Analytics</h4>
                        <p>The Site uses Google Analytics to understand how visitors use the Site, which sets cookies in your browser to collect anonymized usage data. You can control or disable cookies through your browser settings. Disabling cookies may affect some functionality of the Site.</p>

                        <h4 class="mt-5">4. Third-Party Services</h4>
                        <p>The Site may link to or embed third-party services, including WhatsApp (for direct messaging), YouTube (for video content), and map services. These third parties have their own privacy policies governing any information you provide to them directly.</p>

                        <h4 class="mt-5">5. Data Retention</h4>
                        <p>We retain enquiry and contact information for as long as necessary to respond to your request and maintain business records, or as required by applicable law.</p>

                        <h4 class="mt-5">6. Data Security</h4>
                        <p>We take reasonable measures to protect the information you provide to us. However, no method of electronic transmission or storage is completely secure, and we cannot guarantee absolute security.</p>

                        <h4 class="mt-5">7. Your Rights</h4>
                        <p>You may request access to, correction of, or deletion of the personal information you have submitted to us by contacting us using the details below.</p>

                        <h4 class="mt-5">8. Changes to This Policy</h4>
                        <p>We may update this Privacy Policy from time to time. Any changes will be posted on this page with an updated "Last updated" date.</p>

                        <h4 class="mt-5">9. Contact Us</h4>
                        <p>
                            If you have questions about this Privacy Policy or how your information is handled, please contact us
                            @if($gData['contactInfo']?->prop('email'))
                                at <a href="mailto:{{ $gData['contactInfo']->prop('email') }}">{{ $gData['contactInfo']->prop('email') }}</a>
                            @endif
                            or via our <a href="{{ route('contact') }}">Contact page</a>.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    @endsection
</x-frontend.layout>
