@extends(welcomeTheme().'layouts.app')
@php($pageTitle = 'Apply Now — Online Inquiry | United Travels')
@php($pageDesc = 'Submit your name, contact details, preferred service and destination to request a consultation with United Travels.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Client Portal',
    'title' => 'Apply Now',
    'text' => 'Submit your name, contact details, preferred service and destination to request consultation.',
    'art' => 'cards',
    'ctas' => [['Track an Existing Request', route('ut.track'), 'ut-btn--ghost', 'fa-search-location']],
])

<section class="ut-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <div class="ut-aside">
                    <span class="ut-eyebrow" data-aos="fade-up">How It Works</span>
                    <h2 class="ut-title ut-title--sm" data-ut-words>Three Simple Steps.</h2>
                    <div class="ut-structure" style="grid-template-columns:1fr">
                        <div class="ut-structure__item" data-aos="fade-up"><i class="fas fa-edit"></i><div><strong>1. Submit your inquiry</strong><span>You receive a reference number instantly.</span></div></div>
                        <div class="ut-structure__item" data-aos="fade-up" data-aos-delay="80"><i class="fas fa-user-tie"></i><div><strong>2. Consultant review</strong><span>We review your goals and contact you.</span></div></div>
                        <div class="ut-structure__item" data-aos="fade-up" data-aos-delay="160"><i class="fas fa-search-location"></i><div><strong>3. Track progress</strong><span>Check the status online anytime.</span></div></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'apply', 'title' => 'Online Inquiry Portal', 'subtitle' => 'Fields marked * are required.', 'service' => request('service'), 'submit' => 'Submit My Inquiry'])
            </div>
        </div>
    </div>
</section>
@endsection
