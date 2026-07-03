<x-frontend.layout>
    @section('title', 'About Us')
    @section('meta-description', 'Learn about arch_CELL - a leading architecture and engineering consultancy in Bangladesh with 15+ years of experience delivering innovative, sustainable design solutions.')

    @php
        $ap = $data['aboutPage'] ?? null;

        $heroLabel    = \App\Helpers\Utils::lingual([$ap?->prop('hero_label') ?: 'WHO WE ARE', $ap?->prop('hero_label_bn') ?: 'আমরা কারা']);
        $heroHeading  = \App\Helpers\Utils::lingual([$ap?->prop('hero_heading') ?: 'About arch_CELL', $ap?->prop('hero_heading_bn') ?: 'আর্চসেল সম্পর্কে']);
        $heroImageUrl = $ap?->prop('hero_image') ? $ap->getImageUrl('hero_image') : asset('_common/img/bg-about-us.jpg');

        $introHeading = \App\Helpers\Utils::lingual([
            $ap?->prop('intro_heading') ?: 'Make is a different kind of architecture practice.',
            $ap?->prop('intro_heading_bn') ?: 'এটি একটি ভিন্নধর্মী আর্কিটেকচার প্র্যাকটিস।',
        ]);
        $introText = \App\Helpers\Utils::lingual([
            $ap?->prop('intro_text') ?: "arch_CELL is a different kind of architecture practice. Founded in 2000, we’re an employee-owned firm pursuing a democratic design process that values everyone’s input.",
            $ap?->prop('intro_text_bn') ?: 'আর্চসেল একটি ভিন্নধর্মী আর্কিটেকচার প্র্যাকটিস। ২০০০ সালে প্রতিষ্ঠিত, আমরা একটি কর্মী-মালিকানাধীন প্রতিষ্ঠান যা একটি গণতান্ত্রিক ডিজাইন প্রক্রিয়া অনুসরণ করে, যেখানে প্রত্যেকের মতামতের মূল্য দেওয়া হয়।',
        ]);

        $defaultPoints = [
            1 => ['en' => 'We are confident about our projects.', 'bn' => 'আমরা আমাদের প্রজেক্ট নিয়ে আত্মবিশ্বাসী।'],
            2 => ['en' => 'We always try our best.', 'bn' => 'আমরা সর্বদা সর্বোচ্চ চেষ্টা করি।'],
            3 => ['en' => 'Out dedicated team is very helpful.', 'bn' => 'আমাদের নিবেদিত দল অত্যন্ত সহায়ক।'],
            4 => ['en' => 'We provide high quality design services.', 'bn' => 'আমরা উচ্চমানের ডিজাইন সেবা প্রদান করি।'],
        ];

        $points = [];
        foreach ($defaultPoints as $i => $default) {
            $points[] = \App\Helpers\Utils::lingual([
                $ap?->prop("point_{$i}") ?: $default['en'],
                $ap?->prop("point_{$i}_bn") ?: $default['bn'],
            ]);
        }

        $defaultSlides = [
            1 => ['image' => 'slide-sm-1.jpg', 'title' => 'Commercial design for project', 'title_bn' => 'প্রজেক্টের জন্য কমার্শিয়াল ডিজাইন', 'caption' => 'Experienced & Well knowledgeable Interior designers. These cases are perfectly.', 'caption_bn' => 'অভিজ্ঞ ও দক্ষ ইন্টেরিয়র ডিজাইনার দল।'],
            2 => ['image' => 'slide-sm-2.jpg', 'title' => 'Interior Design', 'title_bn' => 'ইন্টেরিয়র ডিজাইন', 'caption' => 'Some representative placeholder content for the second slide.', 'caption_bn' => 'দ্বিতীয় স্লাইডের জন্য নমুনা বিবরণ।'],
            3 => ['image' => 'slide-sm-3.jpg', 'title' => 'Low cost interior designing', 'title_bn' => 'স্বল্প খরচে ইন্টেরিয়র ডিজাইন', 'caption' => 'Some representative placeholder content for the third slide.', 'caption_bn' => 'তৃতীয় স্লাইডের জন্য নমুনা বিবরণ।'],
        ];

        $slides = [];
        foreach ($defaultSlides as $i => $default) {
            $slides[] = [
                'image'   => $ap?->prop("slide_{$i}_image") ? $ap->getImageUrl("slide_{$i}_image") : asset('_common/img/' . $default['image']),
                'title'   => \App\Helpers\Utils::lingual([$ap?->prop("slide_{$i}_title") ?: $default['title'], $ap?->prop("slide_{$i}_title_bn") ?: $default['title_bn']]),
                'caption' => \App\Helpers\Utils::lingual([$ap?->prop("slide_{$i}_caption") ?: $default['caption'], $ap?->prop("slide_{$i}_caption_bn") ?: $default['caption_bn']]),
            ];
        }

        $aboutHeading = \App\Helpers\Utils::lingual([$ap?->prop('about_heading') ?: 'About Us', $ap?->prop('about_heading_bn') ?: 'আমাদের সম্পর্কে']);
        $aboutDefaultEn = '<strong>Arch_cell</strong> is a renowned conglomerate consultancy firm offering a whole spectrum of Engineering and architectural design, planning and implementation solutions with a rainbow of services. The group has earned an immaculate reputation for tailoring innovative solutions for diverse sectors, blending technology, form and functionality creating ergonomic, aesthetic buildings and infrastructure. Arch_cell has a wealth of experience of over 8 years, in a wide range of sectors in the global arena and a high degree of professional expertise to handle projects from concept to creation. Arch_cell has a dedicated team which aims at achieving excellence in every project they work on. The team is capable of creating customized design, implementation and other planning and Construction solutions underscoring them with economy and environment friendliness, ensuring Adherence to varying degrees of exacting standards. Arch_cell is positioned as a \'One stop Solution\' for the entire business or construction project cycle from formulation of strategy, evaluation, planning & design to implementation and commissioning. Civil Engineering & architecture, Infrastructure, Industrial Planning, Project Management Consultancy. We believe in \'making a world of difference\' everyday Our area of expertise includes architecture, structural engineering, highways and bridges, foundation and geology, earthquake engineering, master planning, plant layout, procurement, safety audits and taking care of all design engineering aspects right up to testing and commissioning.';
        $aboutDefaultBn = 'আর্চসেল একটি স্বনামধন্য কনসালটেন্সি প্রতিষ্ঠান, যা প্রকৌশল ও স্থাপত্য নকশা, পরিকল্পনা এবং বাস্তবায়ন সংক্রান্ত বিস্তৃত সেবা প্রদান করে। প্রযুক্তি, রূপ ও কার্যকারিতার সমন্বয়ে আরামদায়ক ও নান্দনিক ভবন এবং অবকাঠামো তৈরির মাধ্যমে বিভিন্ন খাতের জন্য উদ্ভাবনী সমাধান প্রদানে প্রতিষ্ঠানটি একটি নিখুঁত সুনাম অর্জন করেছে। আর্চসেলের বিশ্বব্যাপী বিভিন্ন খাতে ৮ বছরের বেশি অভিজ্ঞতা এবং ধারণা থেকে বাস্তবায়ন পর্যন্ত প্রজেক্ট পরিচালনার উচ্চমানের পেশাগত দক্ষতা রয়েছে। আর্চসেলের একটি নিবেদিত দল প্রতিটি প্রজেক্টে শ্রেষ্ঠত্ব অর্জনের লক্ষ্যে কাজ করে। এই দল কাস্টমাইজড ডিজাইন, বাস্তবায়ন এবং পরিকল্পনা ও নির্মাণ সমাধান তৈরি করতে সক্ষম, যা অর্থনৈতিক ও পরিবেশবান্ধব মানদণ্ড মেনে চলে। আর্চসেল কৌশল প্রণয়ন, মূল্যায়ন, পরিকল্পনা ও ডিজাইন থেকে বাস্তবায়ন ও কমিশনিং পর্যন্ত সম্পূর্ণ ব্যবসা বা নির্মাণ প্রজেক্ট চক্রের জন্য একটি \'ওয়ান স্টপ সলিউশন\' হিসেবে প্রতিষ্ঠিত। সিভিল ইঞ্জিনিয়ারিং ও স্থাপত্য, অবকাঠামো, ইন্ডাস্ট্রিয়াল প্ল্যানিং, প্রজেক্ট ম্যানেজমেন্ট কনসালটেন্সি - আমরা প্রতিদিন \'পরিবর্তন আনার\' প্রত্যয়ে বিশ্বাসী। আমাদের দক্ষতার ক্ষেত্রের মধ্যে রয়েছে স্থাপত্য, স্ট্রাকচারাল ইঞ্জিনিয়ারিং, হাইওয়ে ও সেতু, ফাউন্ডেশন ও ভূতত্ত্ব, ভূমিকম্প প্রকৌশল, মাস্টার প্ল্যানিং, প্ল্যান্ট লেআউট, সংগ্রহ, নিরাপত্তা নিরীক্ষা এবং টেস্টিং ও কমিশনিং পর্যন্ত সমস্ত ডিজাইন ইঞ্জিনিয়ারিং কার্যক্রমের তত্ত্বাবধান।';
        $aboutText = \App\Helpers\Utils::lingual([$ap?->prop('about_text') ?: $aboutDefaultEn, $ap?->prop('about_text_bn') ?: $aboutDefaultBn]);

        $visionHeading = \App\Helpers\Utils::lingual([$ap?->prop('vision_heading') ?: 'Our Vision', $ap?->prop('vision_heading_bn') ?: 'আমাদের ভিশন']);
        $visionDefaultEn = "Be a client-focused, technology driven business organization; providing diversified value added Consultancy services of the highest quality and adhering to ethical practices.To excel globally in the fields of Architecture and Civil Engineering by providing world-class and unparalleled services of Designs and Project Management of Built Environment(Buildings, Industries & Infrastructural Projects).To maintain the organization driven by values of innovation, integrity, customer centricity and eco-care. To create an aware society and to make masses realize the importance of recycling waste materials including water. Arch_cell promotes an ecologically balanced globe.Quality management is based upon a multilayered assurance policy passing through the project leaders for different disciplines under supervision of the project manager, with coordination with financial manager. Every project has its well-known Project Responsibilities Chart (PRC) model defining responsibilities and references of each individual.";
        $visionDefaultBn = 'একটি ক্লায়েন্ট-কেন্দ্রিক, প্রযুক্তি-চালিত ব্যবসায়িক প্রতিষ্ঠান হওয়া; সর্বোচ্চ মান বজায় রেখে এবং নৈতিক চর্চা অনুসরণ করে বৈচিত্র্যপূর্ণ মূল্য সংযোজিত কনসালটেন্সি সেবা প্রদান করা। স্থাপত্য ও সিভিল ইঞ্জিনিয়ারিং ক্ষেত্রে বিশ্বব্যাপী শ্রেষ্ঠত্ব অর্জন করা, বিল্ট এনভায়রনমেন্টের (ভবন, ইন্ডাস্ট্রি ও অবকাঠামো প্রজেক্ট) ডিজাইন ও প্রজেক্ট ম্যানেজমেন্টে বিশ্বমানের ও অতুলনীয় সেবা প্রদান করা। উদ্ভাবন, সততা, গ্রাহক-কেন্দ্রিকতা এবং পরিবেশ-সচেতনতার মূল্যবোধে পরিচালিত প্রতিষ্ঠান বজায় রাখা। একটি সচেতন সমাজ গঠন করা এবং পানি সহ বর্জ্য পদার্থ পুনর্ব্যবহারের গুরুত্ব সম্পর্কে জনসাধারণকে অবগত করা। আর্চসেল একটি পরিবেশগতভাবে ভারসাম্যপূর্ণ বিশ্ব গড়ে তুলতে উৎসাহিত করে। গুণগত মান ব্যবস্থাপনা একটি বহুস্তরীয় নিশ্চয়তা নীতির ওপর ভিত্তি করে পরিচালিত হয়, যা বিভিন্ন বিভাগের প্রজেক্ট লিডারদের মাধ্যমে প্রজেক্ট ম্যানেজারের তত্ত্বাবধানে এবং ফাইন্যান্স ম্যানেজারের সমন্বয়ে কার্যকর হয়। প্রতিটি প্রজেক্টে একটি সুপরিচিত প্রজেক্ট রেসপন্সিবিলিটি চার্ট (PRC) মডেল থাকে যা প্রতিটি ব্যক্তির দায়িত্ব ও তথ্যসূত্র নির্ধারণ করে।';
        $visionText = \App\Helpers\Utils::lingual([$ap?->prop('vision_text') ?: $visionDefaultEn, $ap?->prop('vision_text_bn') ?: $visionDefaultBn]);
    @endphp

    @section('main-content')
        <section id="breadcrumb">
            <div class="breadcrumb-img" style="background-image: url('{{ $heroImageUrl }}')">
                <div class="breadcrumb-text-wrap">
                    <span>{{ $heroLabel }}</span>
                    <h2>{{ $heroHeading }}</h2>
                </div>
            </div>
        </section>

        <section class="pd-top pd-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <h4>{{ $introHeading }}</h4>
                        <p>{{ $introText }}</p>
                        <ul class="about-icon">
                            @foreach($points as $point)
                                <li><i class="fas fa-check"></i> {{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-lg-6 about-side mt-2">
                        <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($slides as $i => $slide)
                                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}" data-bs-interval="3000">
                                        <img src="{{ $slide['image'] }}" class="d-block w-100" alt="..." @if($i > 0) loading="lazy" @endif>
                                        <div class="carousel-caption animate__animated animate__fadeInUpBig d-none d-md-block">
                                            <h5>{{ $slide['title'] }}</h5>
                                            <p>{{ $slide['caption'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">{{ \App\Helpers\Utils::lingual(['Previous', 'পূর্ববর্তী']) }}</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">{{ \App\Helpers\Utils::lingual(['Next', 'পরবর্তী']) }}</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-5">
                    <h4>{{ $aboutHeading }}</h4>
                    <p>{!! $aboutText !!}</p>
                </div>
                <div class="mt-5">
                    <h4>{{ $visionHeading }}</h4>
                    <p>{!! $visionText !!}</p>
                </div>

            </div>
        </section>
    @endsection
</x-frontend.layout>
