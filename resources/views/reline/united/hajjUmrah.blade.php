@extends(welcomeTheme().'layouts.app')
@php($pageTitle = 'Hajj & Umrah Visa Assistance and Packages | United Travels')
@php($pageDesc = 'Umrah visa assistance, Umrah packages and Hajj assistance from United Travels, Dhaka — thoughtful travel arrangements and a commitment to your comfort.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Hajj & Umrah',
    'title' => 'Embark on a Sacred Journey',
    'text' => 'Thoughtful travel arrangements, professional assistance and a commitment to your comfort.',
    'art' => 'sun',
    'ctas' => [['Request a Quote', '#inquiry-form', 'ut-btn--primary', 'fa-arrow-down']],
])

<section class="ut-section">
    <div class="container">
        <div class="ut-grid-3 mb-5">
            <div class="ut-card" data-aos="fade-up">
                <span class="ut-card__icon"><i class="fas fa-passport"></i></span>
                <h3>Umrah Visa Assistance</h3>
                <p class="mb-3">Prepare for your sacred journey with thoughtful visa and travel guidance.</p>
                <ul class="ut-checks mt-0">@foreach(['Travel dates', 'Passport requirements', 'Applicable permits'] as $i)<li><i class="fas fa-check"></i>{{$i}}</li>@endforeach</ul>
            </div>
            <div class="ut-card" data-aos="fade-up" data-aos-delay="100">
                <span class="ut-card__icon"><i class="fas fa-kaaba"></i></span>
                <h3>Umrah Packages</h3>
                <p class="mb-3">Choose from proposed essential, premium, family and executive arrangements subject to availability.</p>
                <ul class="ut-checks mt-0">@foreach(['Hotel', 'Flights', 'Transfers', 'Package inclusions'] as $i)<li><i class="fas fa-check"></i>{{$i}}</li>@endforeach</ul>
            </div>
            <div class="ut-card" data-aos="fade-up" data-aos-delay="200">
                <span class="ut-card__icon"><i class="fas fa-mosque"></i></span>
                <h3>Hajj Assistance</h3>
                <p class="mb-3">Pilgrimage assistance subject to applicable licensing and authorized arrangements.</p>
                <ul class="ut-checks mt-0">@foreach(['Eligibility', 'Authorized operator', 'Package details'] as $i)<li><i class="fas fa-check"></i>{{$i}}</li>@endforeach</ul>
            </div>
        </div>
        <div class="ut-pills justify-content-center mb-5" data-aos="fade-up">
            @foreach(['Essential', 'Premium', 'Family', 'Executive'] as $p)<span class="ut-pill"><i class="fas fa-star"></i>{{$p}} arrangements</span>@endforeach
        </div>

        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Request a Quote</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>Plan Your Pilgrimage with Care.</h2>
                <p data-aos="fade-up">Package details, prices and availability are confirmed with our team for your travel dates.</p>
                <div class="ut-note mt-3" data-aos="fade-up"><i class="fas fa-info-circle"></i><span>Hajj services are provided only through applicable licensing and authorized arrangements.</span></div>
            </div>
            <div class="col-lg-8" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'umrah', 'title' => 'Hajj & Umrah Inquiry', 'submit' => 'Request a Quote'])
            </div>
        </div>
    </div>
</section>
@endsection
