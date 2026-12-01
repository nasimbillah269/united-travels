@extends(welcomeTheme().'layouts.app')
@php($pageTitle = 'Domestic & International Air Ticketing | United Travels')
@php($pageDesc = 'Domestic and international flight reservations from United Travels, Dhaka. Convenient flight options, flexible travel arrangements and personalized ticketing assistance.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Air Ticketing',
    'title' => 'Domestic & International Flights',
    'text' => 'Explore convenient flight options, flexible travel arrangements and personalized ticketing assistance.',
    'art' => 'sun',
    'ctas' => [['Request a Quote', '#inquiry-form', 'ut-btn--primary', 'fa-arrow-down']],
])

<section class="ut-section">
    <div class="container">
        <div class="ut-grid-2 mb-5">
            <div class="ut-card" data-aos="fade-up">
                <span class="ut-card__icon"><i class="fas fa-map-marked-alt"></i></span>
                <h3>Domestic Flights</h3>
                <p class="mb-3">Travel across Bangladesh with flight reservation assistance.</p>
                <ul class="ut-checks mt-0">
                    @foreach(['Origin', 'Destination', 'Departure date', 'Passengers'] as $i)<li><i class="fas fa-check"></i>{{$i}} — confirm details and availability with our team.</li>@endforeach
                </ul>
            </div>
            <div class="ut-card" data-aos="fade-up" data-aos-delay="120">
                <span class="ut-card__icon"><i class="fas fa-globe-asia"></i></span>
                <h3>International Flights</h3>
                <p class="mb-3">Explore international flight options tailored to your schedule and budget.</p>
                <ul class="ut-checks mt-0">
                    @foreach(['Origin', 'Destination', 'Return date', 'Travel class'] as $i)<li><i class="fas fa-check"></i>{{$i}} — confirm details and availability with our team.</li>@endforeach
                </ul>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Request a Quote</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>Tell Us Your Route. We Will Find the Options.</h2>
                <p data-aos="fade-up">Fares and seat availability change quickly, so our team confirms current options and prices directly with you.</p>
                <a href="tel:{{preg_replace('/\s+/', '', config('united.contact.hotline'))}}" class="ut-btn ut-btn--outline mt-2" data-aos="fade-up"><i class="fas fa-phone-alt"></i> {{config('united.contact.hotline')}}</a>
            </div>
            <div class="col-lg-8" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'ticket', 'title' => 'Flight Quote Request', 'submit' => 'Request a Quote'])
            </div>
        </div>
    </div>
</section>
@endsection
