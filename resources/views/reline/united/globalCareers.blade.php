@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($pageTitle = 'Global Careers — Employment Categories & Eligibility | United Travels')
@php($pageDesc = 'Explore construction, hospitality, manufacturing, logistics, retail, agriculture and technical roles abroad. Check your preliminary eligibility and book a career consultation with United Travels.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Global Careers',
    'title' => 'A Career Beyond Borders. A Future Beyond Limitations.',
    'text' => 'Discuss your goals, skills and potential pathways with our team. Select a destination and employment category, review actual eligibility, then submit an inquiry for personalized guidance.',
    'art' => 'city',
    'bg' => 'reline/assets/images/backgrounds/hero-slider-bg-3-2.jpg',
    'ctas' => [['Check My Eligibility', '#eligibility', 'ut-btn--primary', 'fa-arrow-down'], ['Employment Categories', '#categories', 'ut-btn--ghost']],
])

<div class="ut-page-hero__tabs">
    <div class="container">
        <div class="ut-quicknav">
            <a href="#categories" data-aos="fade-up"><span><i class="fas fa-th-large"></i>Explore categories</span><i class="fas fa-arrow-right"></i></a>
            <a href="#eligibility" data-aos="fade-up" data-aos-delay="100"><span><i class="fas fa-user-check"></i>Review eligibility</span><i class="fas fa-arrow-right"></i></a>
            <a href="#consultation" data-aos="fade-up" data-aos-delay="200"><span><i class="fas fa-comments"></i>Next step</span><i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<section class="ut-section" id="categories">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Employment Categories</span>
            <h2 class="ut-title" data-ut-words>Your Skills. Your Strength. <span class="ut-hl">Your Global Opportunity.</span></h2>
            <p class="ut-lead" data-aos="fade-up">Discover potential employment sectors aligned with your professional experience and career aspirations.</p>
        </div>
        <div class="ut-cat-grid">
            @foreach($ut['categories'] as $cat)
            <a href="?category={{urlencode($cat['name'])}}#eligibility" class="ut-cat text-decoration-none" data-aos="fade-up" data-aos-delay="{{($loop->index % 4) * 70}}">
                <span class="ut-cat__icon"><i class="fas {{$cat['icon']}}"></i></span>
                <h3>{{$cat['name']}}</h3>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="ut-section ut-section--navy">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Why Pursue an International Career?</span>
                <h2 class="ut-title" data-ut-words>Your Ambition Today Could <span class="ut-hl">Shape Your Tomorrow.</span></h2>
                <p class="ut-lead" data-aos="fade-up">International employment is more than a change of workplace. It can be an opportunity to broaden your perspective, develop valuable skills and create new possibilities for yourself and your family.</p>
            </div>
            <div class="col-lg-7">
                <div class="ut-benefits">
                    @foreach($ut['career_benefits'] as $b)
                    <div class="ut-benefit" data-aos="fade-left" data-aos-delay="{{$loop->index * 60}}"><i class="fas {{$b['icon']}}"></i>{{$b['text']}}</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ut-section" id="eligibility">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="ut-aside">
                    <span class="ut-eyebrow" data-aos="fade-up">Career Eligibility Checker</span>
                    <h2 class="ut-title ut-title--sm" data-ut-words>Discover Your Global Career Potential</h2>
                    <p data-aos="fade-up">Understand your preliminary suitability based on qualifications, experience and destination. A consultant reviews every request personally.</p>
                    <ul class="ut-checks" data-aos="fade-up">
                        <li><i class="fas fa-check"></i>Explore — select destination and employment category.</li>
                        <li><i class="fas fa-check"></i>Review — check actual eligibility, employer details and service availability.</li>
                        <li><i class="fas fa-check"></i>Next step — submit an inquiry for personalized guidance.</li>
                    </ul>
                    <div class="ut-note mt-4" data-aos="fade-up"><i class="fas fa-info-circle"></i><span>Preliminary assessment does not guarantee eligibility or employment.</span></div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'assessment', 'title' => 'Request My Career Assessment', 'subtitle' => 'Begin your preliminary profile assessment.', 'submit' => 'Request My Career Assessment'])
            </div>
        </div>
    </div>
</section>

<section class="ut-section ut-section--ice" id="consultation">
    <div class="container">
        @include(welcomeTheme().'united.partials.process')
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{route('ut.apply')}}" class="ut-btn ut-btn--primary">Book a Career Consultation <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

@include(welcomeTheme().'united.partials.cta')
@endsection
