@extends(welcomeTheme().'layouts.app')
@php($pageTitle = 'Frequently Asked Questions — Work Permit & Visa | United Travels')
@php($pageDesc = 'Answers about work permit visas, eligibility, processing time, costs, permanent residency and tracking your application with United Travels.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Help Center',
    'title' => 'Frequently Asked Questions',
    'text' => 'Clear answers about work permits, employment visas and how we work.',
    'crumbs' => ['About Us' => route('ut.about')],
    'art' => 'cards',
    'ctas' => [['Ask Our Team', route('ut.contact'), 'ut-btn--primary', 'fa-arrow-right']],
])

<section class="ut-section">
    <div class="container" style="max-width:920px">
        @include(welcomeTheme().'united.partials.faq')
        <div class="ut-note mt-5" data-aos="fade-up"><i class="fas fa-balance-scale"></i><span>{{config('united.disclaimer')}}</span></div>
    </div>
</section>

@include(welcomeTheme().'united.partials.cta')
@endsection
