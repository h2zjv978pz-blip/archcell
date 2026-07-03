<x-frontend.layout>
    @section('title', 'Seismic Intelligence Dashboard')
    @section('meta-description', 'Live seismic intelligence dashboard from arch_CELL - real-time earthquake monitoring and structural risk insight for Bangladesh.')

    @php
        $ss = $data['siteSettings'] ?? null;

        $seismicUrl    = $ss?->prop('seismic_url') ?: 'https://earthquakebd23.netlify.app/';
        $seismicHeight = (int) ($ss?->prop('seismic_iframe_height') ?: 800);
        $seismicLabel  = \App\Helpers\Utils::lingual([
            $ss?->prop('seismic_label') ?: 'Seismic Intelligence Dashboard',
            $ss?->prop('seismic_label_bn') ?: 'সিসমিক ইন্টেলিজেন্স ড্যাশবোর্ড',
        ]);
    @endphp

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img sm" style="background-image: url('{{ asset('_common/img/bg-blog-cmp.jpg') }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ \App\Helpers\Utils::lingual(['LIVE UPDATES', 'লাইভ আপডেট']) }}</span>
                    <h2>{{ $seismicLabel }}</h2>
                </div>
            </div>
        </section>

        <section class="pd-top pd-bottom">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <p class="text-muted mb-0">
                        {{ \App\Helpers\Utils::lingual([
                            'Live, real-time seismic monitoring data shown below updates automatically from the source.',
                            'নীচে প্রদর্শিত লাইভ সিসমিক মনিটরিং তথ্য উৎস থেকে স্বয়ংক্রিয়ভাবে আপডেট হয়।',
                        ]) }}
                    </p>
                    <a href="{{ $seismicUrl }}" target="_blank" rel="noopener" class="my-btn btn-02">
                        {{ \App\Helpers\Utils::lingual(['Open Full Dashboard', 'সম্পূর্ণ ড্যাশবোর্ড খুলুন']) }}
                        <i class="fa-solid fa-up-right-from-square ms-2"></i>
                    </a>
                </div>

                <div class="seismic-iframe-wrap rounded overflow-hidden border">
                    <iframe
                        src="{{ $seismicUrl }}"
                        title="{{ $seismicLabel }}"
                        style="width: 100%; height: {{ $seismicHeight }}px; border: 0; display: block;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </section>
    @endsection
</x-frontend.layout>
