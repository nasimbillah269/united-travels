@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($region = $activeRegion ? $ut['regions'][$activeRegion] : null)
@php($pageTitle = ($region ? $region['name'].' Work Permit' : 'International Work Permit & Employment Visa Assistance').' | United Travels')
@php($pageDesc = $region ? $region['intro'].' Professional work permit and employment visa assistance from United Travels, Dhaka.' : 'Explore work permit options in Poland, Portugal, Bulgaria, Romania, Croatia, the UAE and more. Professional work permit and employment visa assistance from United Travels.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => $region ? 'Work Permit / Global Careers' : 'International Work Permit',
    'title' => $region ? $region['name'] : 'Your Career Deserves a Global Stage.',
    'text' => $region ? $region['intro'] : 'International Work Permit & Employment Visa Assistance — personalized consultation, structured documentation guidance and destination-specific information for eligible candidates.',
    'crumbs' => $region ? ['Work Permit' => route('ut.workPermit')] : [],
    'art' => 'city',
    'bg' => 'reline/assets/images/backgrounds/hero-slider-bg-3-1.jpg',
    'ctas' => [['Request Career Assessment', route('ut.careers').'#eligibility', 'ut-btn--primary', 'fa-arrow-right'], ['Available Opportunities', route('ut.opportunities'), 'ut-btn--ghost']],
])

<div class="ut-page-hero__tabs">
    <div class="container">
        <div class="ut-quicknav">
            <a href="#destinations" data-aos="fade-up"><span><i class="fas fa-globe-europe"></i>Destinations</span><i class="fas fa-arrow-right"></i></a>
            <a href="#journey" data-aos="fade-up" data-aos-delay="100"><span><i class="fas fa-tasks"></i>Requirements &amp; Process</span><i class="fas fa-arrow-right"></i></a>
            <a href="{{route('ut.apply')}}" data-aos="fade-up" data-aos-delay="200"><span><i class="fas fa-headset"></i>Get in touch</span><i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

@unless($region)
<section class="ut-section pb-0">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Work Permit Assistance</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>Imagine a Career That Extends Beyond <span class="ut-hl">Geographical Limitations.</span></h2>
                <p class="ut-lead" data-aos="fade-up">A future shaped by international experience, professional development and new possibilities.</p>
            </div>
            <div class="col-lg-6">
                <p data-aos="fade-up">United Travels provides professional work permit and employment visa assistance for individuals aspiring to explore international employment opportunities.</p>
                <p data-aos="fade-up">Our approach combines personalized consultation, structured documentation guidance, destination-specific information and professional application assistance to help eligible candidates navigate their international career journey.</p>
                <p data-aos="fade-up">Whether you are an experienced professional, a skilled technician or an aspiring general worker, we help you understand suitable pathways based on your qualifications, experience and available opportunities.</p>
            </div>
        </div>
    </div>
</section>
@endunless

<section class="ut-section" id="destinations">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Global Employment Destinations</span>
            <h2 class="ut-title" data-ut-words>One Ambition. A World of <span class="ut-hl">Career Possibilities.</span></h2>
        </div>
        @include(welcomeTheme().'united.partials.destinations', ['activeRegion' => $activeRegion])
    </div>
</section>

<section class="ut-section ut-section--ice">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="ut-aside">
                    <span class="ut-eyebrow" data-aos="fade-up">What Every Destination Page Covers</span>
                    <h2 class="ut-title ut-title--sm" data-ut-words>Clear, Verified Information <span class="ut-hl">Before You Commit.</span></h2>
                    <p data-aos="fade-up">Salary, working hours, accommodation and service charges are shared only from verified employer and contract details during your consultation — never estimated or advertised in advance.</p>
                    <div class="ut-note mt-4" data-aos="fade-up"><i class="fas fa-shield-alt"></i><span>Employment decisions depend on employers and visa approvals on relevant authorities. No outcome is guaranteed.</span></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="ut-structure">
                    @foreach($ut['country_structure'] as $item)
                    <div class="ut-structure__item" data-aos="fade-up" data-aos-delay="{{($loop->index % 2) * 80}}"><i class="fas {{$item['icon']}}"></i><div><strong>{{$item['title']}}</strong><span>{{$item['text']}}</span></div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ut-section" id="journey">
    <div class="container">
        @include(welcomeTheme().'united.partials.process')
    </div>
</section>

@include(welcomeTheme().'united.partials.cta')
@endsection
