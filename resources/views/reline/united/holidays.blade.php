@extends(welcomeTheme().'layouts.app')
@php($pageTitle = 'Premium Holiday Packages — International & Domestic Tours | United Travels')
@php($pageDesc = 'Escape the ordinary with beautifully planned international tours and domestic trips across Bangladesh from United Travels.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Holidays',
    'title' => 'Escape the Ordinary',
    'text' => 'Discover beautifully planned travel experiences across the world — and thoughtfully planned trips across Bangladesh.',
    'art' => 'sun',
    'bg' => 'reline/assets/images/backgrounds/hero-slider-bg-3-2.jpg',
    'ctas' => [['Request a Quote', '#inquiry-form', 'ut-btn--primary', 'fa-arrow-down']],
])

<section class="ut-section">
    <div class="container">
        <div class="ut-grid-2 mb-5">
            <div class="ut-story" style="min-height:380px" data-aos="fade-up">
                <div class="ut-story__bg" data-bg="{{asset('reline/assets/images/training/training-d-1-1.jpg')}}"></div>
                <div class="ut-story__body" style="padding:40px">
                    <h2 class="ut-title ut-title--sm">International Tours</h2>
                    <p style="color:rgba(255,255,255,.85)">Discover memorable destinations and personalized holiday experiences.</p>
                    <div class="ut-pills">@foreach(['Destination', 'Dates', 'Travelers', 'Budget'] as $i)<span class="ut-pill">{{$i}}</span>@endforeach</div>
                </div>
            </div>
            <div class="ut-story" style="min-height:380px" data-aos="fade-up" data-aos-delay="120">
                <div class="ut-story__bg" data-bg="{{asset('reline/assets/images/training/training-d-1-2.jpg')}}"></div>
                <div class="ut-story__body" style="padding:40px">
                    <h2 class="ut-title ut-title--sm">Domestic Tours</h2>
                    <p style="color:rgba(255,255,255,.85)">Explore Bangladesh through thoughtfully planned trips.</p>
                    <div class="ut-pills">@foreach(['Destination', 'Dates', 'Group size', 'Accommodation'] as $i)<span class="ut-pill">{{$i}}</span>@endforeach</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Request a Quote</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>Your Holiday, Planned Around You.</h2>
                <p data-aos="fade-up">Tell us where you want to go, when, and with whom. We will confirm details and availability with you.</p>
            </div>
            <div class="col-lg-8" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'holiday', 'title' => 'Holiday Package Inquiry', 'submit' => 'Request a Quote'])
            </div>
        </div>
    </div>
</section>
@endsection
