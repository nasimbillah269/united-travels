@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($pageTitle = 'About United Travels | International Career & Global Mobility')
@php($pageDesc = 'United Travels is a professional international travel and visa consultancy focused on work permit assistance, employment visa consultancy, global mobility and comprehensive travel solutions in Dhaka, Bangladesh.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'About Us',
    'title' => 'Corporate Profile',
    'text' => 'Professional global mobility and travel assistance. We Are United by Your Dreams. Inspired by Your Journey.',
    'art' => 'cards',
    'bg' => 'reline/assets/images/backgrounds/hero-slider-bg-3-3.jpg',
    'ctas' => [['Meet Our Team', '#management', 'ut-btn--primary', 'fa-arrow-down'], ['Request Consultation', route('ut.apply'), 'ut-btn--ghost']],
])

<div class="ut-page-hero__tabs">
    <div class="container">
        <div class="ut-quicknav">
            <a href="#profile" data-aos="fade-up"><span><i class="fas fa-building"></i>Overview</span><i class="fas fa-arrow-right"></i></a>
            <a href="#mission" data-aos="fade-up" data-aos-delay="100"><span><i class="fas fa-bullseye"></i>Mission &amp; Vision</span><i class="fas fa-arrow-right"></i></a>
            <a href="{{route('ut.contact')}}" data-aos="fade-up" data-aos-delay="200"><span><i class="fas fa-headset"></i>Get in touch</span><i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</div>

<section class="ut-section" id="profile">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <div class="ut-media" data-aos="fade-right">
                    <div class="ut-media__ring" aria-hidden="true"></div>
                    <div class="ut-media__main ut-skel"><img src="{{asset('reline/assets/images/about/about-3-1.jpg')}}" alt="United Travels client consultation" loading="lazy" /></div>
                    <div class="ut-media__sub ut-skel" data-ut-parallax="0.06"><img src="{{asset('reline/assets/images/resources/why-choose-2-1.jpg')}}" alt="Traveller preparing for departure" loading="lazy" /></div>
                    <div class="ut-media__badge"><img src="{{asset($ut['brand']['logo'])}}" alt="" /><div><strong>Corporate Office</strong><small>DHAKA, BANGLADESH</small></div></div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ut-eyebrow" data-aos="fade-up">About United Travels</span>
                <h2 class="ut-title" data-ut-words>More Than Travel. More Than Destinations. <span class="ut-hl">We Connect Ambition with Possibility.</span></h2>
                <p class="ut-lead mb-3" data-aos="fade-up">United Travels is a professional international travel and visa consultancy service provider with a dedicated focus on work permit assistance, employment visa consultancy, global mobility and comprehensive travel solutions.</p>
                <p data-aos="fade-up">Our philosophy is built on a simple belief: geographical boundaries should never limit human ambition.</p>
                <p data-aos="fade-up">We understand that international employment represents more than a career decision. It represents aspirations, responsibilities, personal growth and the desire to create a better future.</p>
                <p data-aos="fade-up">Through personalized consultation, professional documentation assistance and transparent communication, we strive to simplify the complexities of international travel and employment visa applications.</p>
                <p data-aos="fade-up">Our comprehensive service portfolio also includes tourist visas, business visas, student visa assistance, air ticketing, Umrah travel and customized holiday experiences.</p>
                <div class="ut-quote" data-aos="fade-up">At United Travels, every client represents a unique story, every journey represents a meaningful ambition and every destination represents a new possibility.<small>We Are United by Your Dreams. Inspired by Your Journey.</small></div>
            </div>
        </div>
    </div>
</section>

<section class="ut-section ut-section--ice" id="mission">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Mission, Vision &amp; Corporate Philosophy</span>
            <h2 class="ut-title" data-ut-words>Every Ambition Deserves <span class="ut-hl">Attention.</span></h2>
        </div>
        <div class="ut-mv-grid">
            @foreach($ut['mission'] as $m)
            <div class="ut-mv" id="{{$m['key']}}" data-aos="fade-up" data-aos-delay="{{($loop->index % 2) * 120}}">
                <span class="ut-mv__num" aria-hidden="true">0{{$loop->iteration}}</span>
                <span class="ut-mv__icon"><i class="fas {{$m['icon']}}"></i></span>
                <h3>{{$m['title']}}</h3>
                <p>{{$m['text']}}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="ut-section ut-section--navy" id="values">
    <div class="container text-center">
        <span class="ut-eyebrow" data-aos="fade-up">Our Core Values</span>
        <h2 class="ut-title mx-auto" style="max-width:820px" data-ut-words>Integrity, Transparency, Professionalism <span class="ut-hl">and Customer Commitment.</span></h2>
        <div class="ut-pills justify-content-center mt-4">
            @foreach($ut['core_values'] as $v)
            <span class="ut-pill" data-aos="zoom-in" data-aos-delay="{{$loop->index * 70}}"><i class="fas fa-gem"></i>{{$v}}</span>
            @endforeach
        </div>
    </div>
</section>

<section class="ut-section" id="management">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Management</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>Committed to Accountability, Service Quality and Client Care.</h2>
                <p data-aos="fade-up">Our management is committed to accountability, service quality and client care.</p>
                <a href="{{url('leadership')}}" class="ut-btn ut-btn--blue mt-2" data-aos="fade-up">Meet Our Team <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="col-lg-7">
                <div class="ut-grid-2">
                    <div class="ut-card" data-aos="fade-up"><span class="ut-card__icon"><i class="fas fa-route"></i></span><h3>Our approach</h3><p>Understand each client’s needs and communicate the agreed scope of service.</p></div>
                    <div class="ut-card" data-aos="fade-up" data-aos-delay="120"><span class="ut-card__icon"><i class="fas fa-handshake"></i></span><h3>Our commitment</h3><p>Provide clear information and responsible assistance.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ut-section ut-section--ice" id="why">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Why Choose United Travels?</span>
            <h2 class="ut-title" data-ut-words>Professional Guidance. Personal Commitment. <span class="ut-hl">Global Perspective.</span></h2>
        </div>
        <div class="ut-values" data-aos="fade-up">
            @foreach($ut['why_choose'] as $w)
            <div class="ut-value"><i class="fas {{$w['icon']}}"></i><h3>{{$w['title']}}</h3><p>{{$w['text']}}</p></div>
            @endforeach
        </div>
    </div>
</section>

@include(welcomeTheme().'united.partials.cta')
@endsection
