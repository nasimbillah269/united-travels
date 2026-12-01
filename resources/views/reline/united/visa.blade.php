@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($pageTitle = $visa['name'].' Assistance | United Travels')
@php($pageDesc = $visa['intro'].' Professional '.strtolower($visa['name']).' application assistance from United Travels, Dhaka.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Visa Services',
    'title' => $visa['name'],
    'text' => $visa['intro'],
    'crumbs' => ['Visa Services' => route('ut.visas')],
    'art' => 'sun',
    'bg' => $visa['image'],
    'ctas' => [['Request Visa Assistance', '#inquiry-form', 'ut-btn--primary', 'fa-arrow-down']],
])

<div class="ut-page-hero__tabs">
    <div class="container">
        <div class="ut-quicknav">
            <a href="#overview" data-aos="fade-up"><span><i class="fas {{$visa['icon']}}"></i>Overview</span><i class="fas fa-arrow-right"></i></a>
            <a href="#requirements" data-aos="fade-up" data-aos-delay="100"><span><i class="fas fa-file-alt"></i>Requirements</span><i class="fas fa-arrow-right"></i></a>
            <a href="#inquiry-form" data-aos="fade-up" data-aos-delay="200"><span><i class="fas fa-headset"></i>Get in touch</span><i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<section class="ut-section" id="overview">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="ut-aside">
                    <span class="ut-eyebrow" data-aos="fade-up" id="requirements">What We Review</span>
                    <h2 class="ut-title ut-title--sm" data-ut-words>{{$visa['name']}} Requirements</h2>
                    <p data-aos="fade-up">Requirements differ by destination. We review the applicable destination-specific requirements with you during consultation.</p>
                    <div class="ut-structure" style="grid-template-columns:1fr">
                        @foreach($visa['items'] as $item)
                        <div class="ut-structure__item" data-aos="fade-up" data-aos-delay="{{$loop->index * 80}}"><i class="fas fa-check"></i><div><strong>{{$item}}</strong><span>Reviewed for your destination during consultation</span></div></div>
                        @endforeach
                    </div>
                    <div class="mt-4" data-aos="fade-up">
                        <span class="ut-eyebrow mb-2">Other visa types</span>
                        <div class="ut-pills">
                            @foreach($ut['visas'] as $oSlug => $o)
                                @if($oSlug !== $slug)<a class="ut-pill text-decoration-none" href="{{route('ut.visa', $oSlug)}}"><i class="fas {{$o['icon']}}"></i>{{$o['name']}}</a>@endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'visa', 'title' => 'Request '.$visa['name'].' Assistance', 'subtitle' => 'Share your travel plan and we will contact you with the applicable checklist.', 'service' => $visa['name'], 'lockService' => true, 'submit' => 'Request Visa Assistance'])
            </div>
        </div>
    </div>
</section>

@include(welcomeTheme().'united.partials.cta')
@endsection
