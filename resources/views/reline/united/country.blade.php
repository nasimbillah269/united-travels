@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($name = $country['name'])
@php($sectors = ($country['sectors'] ?? []) ?: $ut['default_sectors'])
@php($overview = ($country['overview'] ?? '') ?: $country['intro'].' United Travels offers consultation and application guidance subject to verified service availability and applicable authorization.')
@php($pageTitle = $name.' Work Permit Visa | United Travels')
@php($pageDesc = $name.' work permit and employment visa assistance from United Travels. '.$country['headline'].' Consultation and application guidance subject to verified availability.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => $name.' Work Permit Visa',
    'title' => $slug === 'poland' ? 'Your European Career Journey Starts Here.' : $country['headline'],
    'text' => $country['intro'].' United Travels offers consultation and application guidance subject to verified service availability and applicable authorization.',
    'crumbs' => array_filter(['Work Permit' => route('ut.workPermit'), ($ut['regions'][$country['region']]['name'] ?? '') => isset($ut['regions'][$country['region']]) ? route('ut.region', $country['region']) : null]),
    'flag' => $country['flag'],
    'art' => 'city',
    'ctas' => [['Request Career Assessment', '#assessment', 'ut-btn--primary', 'fa-arrow-down'], ['Talk to a Consultant', 'tel:'.preg_replace('/\s+/', '', $ut['contact']['hotline']), 'ut-btn--ghost', 'fa-phone-alt']],
])

<div class="ut-page-hero__tabs">
    <div class="container">
        <div class="ut-quicknav">
            <a href="#overview" data-aos="fade-up"><span><i class="fas fa-globe-europe"></i>Overview</span><i class="fas fa-arrow-right"></i></a>
            <a href="#requirements" data-aos="fade-up" data-aos-delay="100"><span><i class="fas fa-file-alt"></i>Requirements</span><i class="fas fa-arrow-right"></i></a>
            <a href="#assessment" data-aos="fade-up" data-aos-delay="200"><span><i class="fas fa-headset"></i>Get in touch</span><i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<section class="ut-section" id="overview">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Country Overview</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>{{$name}} — {{($country['tagline'] ?? '') ?: $country['headline']}}</h2>
                <p class="ut-lead" data-aos="fade-up">{{$overview}}</p>
                <p class="mt-3" data-aos="fade-up">United Travels provides professional work permit and employment visa assistance, helping applicants understand relevant requirements and prepare for their application journey.</p>

                <h3 class="mt-5 mb-3" style="font-size:22px" data-aos="fade-up">Potential sectors</h3>
                <div class="ut-pills" data-aos="fade-up">
                    @foreach($sectors as $s)<span class="ut-pill"><i class="fas fa-briefcase"></i>{{$s}}</span>@endforeach
                </div>
                <p class="mt-3" style="font-size:14px;color:var(--ut-muted)" data-aos="fade-up">Only verified employer vacancies are presented; sectors are shown where applicable.</p>

                <h3 class="mt-5 mb-1" style="font-size:22px" data-aos="fade-up">Our assistance</h3>
                <ul class="ut-checks ut-checks--2" data-aos="fade-up">
                    @foreach($ut['country_assistance'] as $a)<li><i class="fas fa-check"></i>{{$a}}</li>@endforeach
                </ul>
            </div>
            <div class="col-lg-5">
                <div class="ut-aside">
                    <div class="ut-card" style="background:var(--ut-navy);border:0;color:rgba(255,255,255,.8)" data-aos="fade-left">
                        <img src="{{utFlag($country['flag'])}}" alt="" style="width:64px;height:46px;border-radius:10px;object-fit:cover;margin-bottom:20px" />
                        <h3 style="color:#fff">Explore current opportunities in {{$name}}</h3>
                        <p class="mb-4">Connect with our consultancy team to explore current opportunities, applicable requirements, estimated expenses and relevant application procedures.</p>
                        <a href="#assessment" class="ut-btn ut-btn--gold ut-btn--block mb-2">Request Career Assessment <i class="fas fa-arrow-right"></i></a>
                        @if(preg_replace('/\D+/', '', $ut['contact']['whatsapp'] ?? ''))
                        <a href="https://wa.me/{{preg_replace('/\D+/', '', $ut['contact']['whatsapp'])}}?text={{rawurlencode('Hello United Travels, I would like information about '.$name.' work permit options.')}}" target="_blank" rel="noopener" class="ut-btn ut-btn--ghost ut-btn--block"><i class="fab fa-whatsapp"></i> Ask on WhatsApp</a>
                        @endif
                        <p class="mt-4 mb-0" style="color:#FFBF45;font-weight:700">Your Future Is Worth Exploring.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ut-section ut-section--ice" id="requirements">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Requirements &amp; Transparency</span>
            <h2 class="ut-title" data-ut-words>What You Will Know <span class="ut-hl">Before You Commit</span></h2>
            <p class="ut-lead" data-aos="fade-up">Each item below is confirmed from verified employer and contract information during consultation.</p>
        </div>
        <div class="ut-grid-3 mb-5">
            @foreach($ut['country_sections'] as $sec)
            <div class="ut-card" data-aos="fade-up" data-aos-delay="{{($loop->index % 3) * 100}}">
                <span class="ut-card__icon">{{str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)}}</span>
                <h3>{{$sec['title']}}</h3>
                <p>{{$sec['text']}}</p>
            </div>
            @endforeach
            <div class="ut-card" style="background:var(--ut-grad);border:0;color:#fff" data-aos="fade-up" data-aos-delay="200">
                <span class="ut-card__icon" style="background:rgba(255,255,255,.18);color:#fff"><i class="fas fa-briefcase"></i></span>
                <h3 style="color:#fff">Available positions</h3>
                <p class="mb-3">Browse verified vacancies with employer, contract, salary and closing date information.</p>
                <a href="{{route('ut.opportunities')}}" class="ut-link" style="color:#fff">View opportunities <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
        <div class="ut-structure">
            @foreach($ut['country_structure'] as $item)
            <div class="ut-structure__item" data-aos="fade-up" data-aos-delay="{{($loop->index % 2) * 80}}"><i class="fas {{$item['icon']}}"></i><div><strong>{{$item['title']}}</strong><span>{{$item['text']}}</span></div></div>
            @endforeach
        </div>
    </div>
</section>

@if($jobs->isNotEmpty())
<section class="ut-section" id="positions">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4" style="gap:20px">
            <div>
                <span class="ut-eyebrow" data-aos="fade-up">Available Positions</span>
                <h2 class="ut-title ut-title--sm mb-0" data-aos="fade-up">Verified Opportunities in {{$name}}</h2>
            </div>
            <a href="{{route('ut.opportunities')}}" class="ut-btn ut-btn--outline">All opportunities <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="ut-jobs">
            @foreach($jobs as $job)
                @include(welcomeTheme().'united.partials.jobCard', ['job' => $job])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="ut-section" id="assessment">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Apply Now</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>Take the First Step Towards Your Career in {{$name}}.</h2>
                <p data-aos="fade-up">Share your profile and a consultant will review it against actual employer and immigration requirements, then contact you with a destination-specific document checklist.</p>
                <div class="ut-note mt-4" data-aos="fade-up"><i class="fas fa-info-circle"></i><span>Timelines and approval are not guaranteed. Verified salary, hours, accommodation, fees and refund terms are disclosed before any commitment.</span></div>
            </div>
            <div class="col-lg-7" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'assessment', 'title' => 'Candidate Inquiry — '.$name, 'subtitle' => 'Preliminary assessment does not guarantee eligibility or employment.', 'destination' => old('destination', $name), 'submit' => 'Request My Career Assessment'])
            </div>
        </div>
    </div>
</section>

<section class="ut-section ut-section--ice">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4" style="gap:20px">
            <div>
                <span class="ut-eyebrow">More Destinations</span>
                <h2 class="ut-title ut-title--sm mb-0">Explore Other Career Destinations</h2>
            </div>
            <a href="{{route('ut.workPermit')}}" class="ut-btn ut-btn--outline">All destinations <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="ut-dest-grid">
            @foreach(collect($ut['destinations'])->except($slug)->filter(fn ($c) => $c['region'] === $country['region'])->merge(collect($ut['destinations'])->except($slug))->take(4) as $oSlug => $o)
            <a href="{{route('ut.country', $oSlug)}}" class="ut-dest" data-aos="fade-up" data-aos-delay="{{$loop->index * 80}}">
                <span class="ut-dest__region">{{$ut['regions'][$o['region']]['name'] ?? ''}}</span>
                <img class="ut-dest__flag" src="{{utFlag($o['flag'])}}" alt="Flag of {{$o['name']}}" loading="lazy" />
                <h3>{{$o['name']}}</h3>
                <p>{{$o['headline']}}</p>
                <span class="ut-dest__cta"><span>Explore<span class="ut-hide-sm"> Work Permit Options</span></span> <i class="fas fa-arrow-right"></i></span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
