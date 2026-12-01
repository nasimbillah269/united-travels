@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($pageTitle = 'Visa Services — Tourist, Visit, Business, Student & Transit | United Travels')
@php($pageDesc = 'Global visa consultancy from United Travels: tourist, visit, business, student and transit visa assistance with structured documentation guidance and destination-specific travel information.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Visa Services',
    'title' => 'One Exceptional Partner. Every Global Journey.',
    'text' => 'Personalized guidance, structured documentation assistance and destination-specific travel information for every kind of journey.',
    'art' => 'sun',
    'ctas' => [['Request Visa Assistance', '#inquiry-form', 'ut-btn--primary', 'fa-arrow-down']],
])

<section class="ut-section">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Global Visa Consultancy</span>
            <h2 class="ut-title" data-ut-words>Choose the Visa That <span class="ut-hl">Fits Your Journey</span></h2>
        </div>
        <div class="ut-grid-3">
            @foreach($ut['visas'] as $slug => $visa)
                @include(welcomeTheme().'united.partials.serviceCard', ['svc' => ['url' => route('ut.visa', $slug), 'image' => $visa['image'], 'icon' => $visa['icon'], 'title' => $visa['name'], 'text' => $visa['intro']], 'delay' => ($loop->index % 3) * 100])
            @endforeach
            @include(welcomeTheme().'united.partials.serviceCard', ['svc' => ['url' => route('ut.workPermit'), 'image' => 'reline/assets/images/backgrounds/hero-slider-bg-3-1.jpg', 'icon' => 'fa-briefcase', 'title' => 'Work Permit & Employment Visa', 'text' => 'Professional work permit and employment visa assistance for eligible candidates.'], 'delay' => 200])
        </div>
    </div>
</section>

<section class="ut-section ut-section--ice">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Travel Solutions</span>
            <h2 class="ut-title ut-title--sm" data-ut-words>Everything Around Your Visa, Handled with Care</h2>
        </div>
        <div class="ut-svc-grid">
            @foreach($ut['services'] as $svc)
                @include(welcomeTheme().'united.partials.serviceCard', ['svc' => $svc, 'delay' => ($loop->index % 4) * 80])
            @endforeach
        </div>
    </div>
</section>

<section class="ut-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Request Visa Assistance</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>Tell Us Where You Are Going.</h2>
                <p data-aos="fade-up">We review applicable destination-specific requirements during consultation and guide you through documentation step by step.</p>
                <div class="ut-note mt-4" data-aos="fade-up"><i class="fas fa-info-circle"></i><span>Visa decisions are made by the relevant embassy or authority. No approval is guaranteed.</span></div>
            </div>
            <div class="col-lg-7" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'visa', 'title' => 'Visa Assistance Request', 'service' => 'Tourist / Visit Visa', 'submit' => 'Request Visa Assistance'])
            </div>
        </div>
    </div>
</section>
@endsection
