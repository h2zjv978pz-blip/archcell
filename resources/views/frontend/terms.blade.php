<x-frontend.layout>
    @section('title', 'Terms of Service')
    @section('meta-description', 'Terms of Service for arch_CELL — the terms governing use of our website and engagement of our architecture and engineering consultancy services in Bangladesh.')
    @section('meta-robots', 'index, follow')

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/2147802026.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['LEGAL', 'আইনি তথ্য']) }}</span>
                    <h2>{{ \App\Helpers\Utils::lingual(['Terms of Service', 'শর্তাবলী']) }}</h2>
                </div>
            </div>
        </section>

        <section class="pd-top pd-bottom">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <p><em>Last updated: {{ now()->format('F j, Y') }}</em></p>

                        <p>These Terms of Service ("Terms") govern your use of the arch_CELL website located at archcellbd.com (the "Site") and your engagement of architecture, structural engineering, and related consultancy services from arch_CELL ("we", "us", "our"). By using the Site or engaging our services, you agree to these Terms.</p>

                        <h4 class="mt-5">1. Use of the Site</h4>
                        <p>The Site and its content — including project descriptions, images, articles, and publications — are provided for general informational purposes. You may not reproduce, distribute, or otherwise use any content from the Site for commercial purposes without our prior written consent.</p>

                        <h4 class="mt-5">2. Project Content & Portfolio</h4>
                        <p>Projects, images, and case studies shown on the Site represent work carried out by or in association with arch_CELL. Renderings, photographs, and descriptions are provided for illustrative purposes and may not reflect the exact current state of a completed project.</p>

                        <h4 class="mt-5">3. No Professional Advice Through the Site</h4>
                        <p>Information published on the Site (including articles under Research &amp; Publications) is general in nature and does not constitute architectural, structural, or engineering advice for any specific project. Any design, quotation, or recommendation becomes binding only once formally agreed in writing between arch_CELL and a client.</p>

                        <h4 class="mt-5">4. Enquiries, Consultations & Meeting Requests</h4>
                        <p>When you submit a contact, consultation, or meeting request through the Site, you agree to provide accurate information. Submitting a request does not create a contractual obligation on either party until a formal engagement is agreed separately.</p>

                        <h4 class="mt-5">5. Intellectual Property</h4>
                        <p>All designs, drawings, logos, text, and images on the Site are the property of arch_CELL or its clients/licensors and are protected by applicable copyright and intellectual property laws in Bangladesh. Nothing in these Terms transfers any such rights to you.</p>

                        <h4 class="mt-5">6. Limitation of Liability</h4>
                        <p>The Site is provided on an "as is" basis. To the fullest extent permitted by law, arch_CELL is not liable for any indirect, incidental, or consequential damages arising from your use of the Site. This does not limit liability arising from a separately agreed, formal service contract.</p>

                        <h4 class="mt-5">7. Third-Party Links & Services</h4>
                        <p>The Site may link to or embed third-party services (such as maps, video platforms, or messaging apps like WhatsApp). We are not responsible for the content or practices of those third-party services.</p>

                        <h4 class="mt-5">8. Governing Law</h4>
                        <p>These Terms are governed by the laws of the People's Republic of Bangladesh. Any disputes arising from use of the Site shall be subject to the exclusive jurisdiction of the courts of Bangladesh.</p>

                        <h4 class="mt-5">9. Changes to These Terms</h4>
                        <p>We may update these Terms from time to time. Continued use of the Site after changes are posted constitutes acceptance of the revised Terms.</p>

                        <h4 class="mt-5">10. Contact Us</h4>
                        <p>
                            If you have questions about these Terms, please contact us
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
