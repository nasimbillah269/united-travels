@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($pageTitle = 'Success Stories & Achievements | United Travels')
@php($pageDesc = 'Real people, real journeys, meaningful achievements. Genuine United Travels client experiences, published with consent.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Success Stories',
    'title' => 'Every Successful Journey Begins with a Dream.',
    'text' => 'Real People. Real Journeys. Meaningful Achievements.',
    'art' => 'cards',
    'bg' => 'reline/assets/images/backgrounds/hero-slider-bg-3-2.jpg',
    'ctas' => [['View Gallery', url('galleries-88'), 'ut-btn--primary', 'fa-images'], ['Start Your Journey', route('ut.apply'), 'ut-btn--ghost']],
])

<section class="ut-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Our Clients’ Milestones</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>A Story of Determination, <span class="ut-hl">Ambition and Perseverance.</span></h2>
                <p data-aos="fade-up">Behind every international career journey is a story of determination, ambition and perseverance.</p>
                <p data-aos="fade-up">At United Travels, our clients’ milestones inspire us to continuously strengthen our commitment to professional service.</p>
                <p data-aos="fade-up">From employment visa approvals and international departures to memorable vacations and sacred pilgrimages, every genuine client experience reflects the importance of preparation and personalized assistance.</p>
                <p class="mb-0" data-aos="fade-up"><strong style="color:var(--ut-navy)">Discover the stories, experiences and milestones that make our journey meaningful.</strong></p>
            </div>
            <div class="col-lg-6">
                <div class="ut-media" data-aos="fade-left">
                    <div class="ut-media__main ut-skel" style="aspect-ratio:4/3.6"><img src="{{asset('reline/assets/images/backgrounds/hero-slider-bg-3-2.jpg')}}" alt="Family at the airport before departure" loading="lazy" style="object-position:40% center" /></div>
                    <div class="ut-media__sub ut-skel"><img src="{{asset('reline/assets/images/about/about-1-2.jpg')}}" alt="Happy travellers" loading="lazy" /></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="ut-section ut-section--ice">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Gallery Categories</span>
            <h2 class="ut-title ut-title--sm" data-ut-words>Moments Worth Remembering</h2>
        </div>
        <div class="ut-grid-4">
            @foreach([
                ['fa-stamp', 'Verified Work Visa Success'], ['fa-plane-departure', 'Client Departure Gallery'], ['fa-plane-arrival', 'Airport Moments'], ['fa-video', 'Video Testimonials'],
                ['fa-star', 'Customer Reviews'], ['fa-building', 'Corporate Activities'], ['fa-hands-helping', 'Social Responsibility'], ['fa-images', 'All Photos'],
            ] as $g)
            <a href="{{url('galleries-88')}}" class="ut-cat text-decoration-none" data-aos="fade-up" data-aos-delay="{{($loop->index % 4) * 70}}">
                <span class="ut-cat__icon"><i class="fas {{$g[0]}}"></i></span>
                <h3>{{$g[1]}}</h3>
            </a>
            @endforeach
        </div>
        <div class="ut-note mt-5 mx-auto" style="max-width:760px" data-aos="fade-up"><i class="fas fa-user-shield"></i><span>We publish only genuine content with client consent, and remove sensitive details such as passport numbers and visa reference numbers.</span></div>
    </div>
</section>

@include(welcomeTheme().'united.partials.cta')
@endsection
