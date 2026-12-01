@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($img = fn ($p) => asset('reline/assets/images/'.$p))
@php($flag = fn ($c) => utFlag($c))
@php($home = $ut['home'])
@php($slides = array_values(array_filter([$home['slide_1'] ?? null, $home['slide_2'] ?? null, $home['slide_3'] ?? null])) ?: ['reline/assets/images/backgrounds/hero-slider-bg-3-1.jpg'])

@push('css')
<link rel="preload" as="image" href="{{asset($slides[0])}}" />
@endpush

@section('contents')

{{-- ============ 03 · HERO ============ --}}
<section class="ut-hero">
    <div class="ut-hero__slides" aria-hidden="true">
        @foreach($slides as $slide)
        @if($loop->first)
        <div class="ut-hero__slide is-active" style="background-image:url({{asset($slide)}})"></div>
        @else
        {{-- later slides load after the page is ready --}}
        <div class="ut-hero__slide" data-bg="{{asset($slide)}}" data-bg-defer></div>
        @endif
        @endforeach
    </div>
    <div class="ut-hero__grid" aria-hidden="true"></div>

    <svg class="ut-flight" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <path id="ut-route-a" class="route" d="M 980 640 C 1060 420, 1220 330, 1380 300" />
        <path id="ut-route-b" class="route" d="M 980 640 C 900 420, 880 260, 1010 170" />
        <path id="ut-route-c" class="route" d="M 980 640 C 1120 600, 1250 560, 1330 470" />
        <circle class="pin" cx="980" cy="640" r="6" /><circle class="pin-ring" cx="980" cy="640" r="6" />
        <circle class="pin" cx="1380" cy="300" r="5" /><circle class="pin-ring" cx="1380" cy="300" r="5" style="animation-delay:.6s" />
        <circle class="pin" cx="1010" cy="170" r="5" /><circle class="pin-ring" cx="1010" cy="170" r="5" style="animation-delay:1.2s" />
        <circle class="pin" cx="1330" cy="470" r="5" /><circle class="pin-ring" cx="1330" cy="470" r="5" style="animation-delay:1.8s" />
        <g><path class="plane" d="M-11 -7 L11 0 L-11 7 L-6 0 Z" /><animateMotion dur="9s" repeatCount="indefinite" rotate="auto"><mpath href="#ut-route-a" /></animateMotion></g>
        <g><path class="plane" d="M-9 -6 L9 0 L-9 6 L-5 0 Z" /><animateMotion dur="11s" begin="2s" repeatCount="indefinite" rotate="auto"><mpath href="#ut-route-b" /></animateMotion></g>
    </svg>

    <div class="ut-chip" style="right:7%;top:24%;animation-delay:.5s"><img src="{{$flag('pl')}}" alt="" /><span>Poland<small>European career pathways</small></span></div>
    <div class="ut-chip" style="right:20%;top:58%;animation-delay:1.6s"><img src="{{$flag('pt')}}" alt="" /><span>Portugal<small>Southern Europe</small></span></div>
    <div class="ut-chip" style="right:6.5%;top:44%;animation-delay:2.6s"><i class="fas fa-user-check"></i><span>Career Assessment<small>Preliminary profile review</small></span></div>

    <div class="container">
        <div class="ut-hero__inner">
            <div class="ut-hero__eyebrow ut-fade-up"><b><i class="fas fa-globe-europe"></i></b>{{$home['hero_eyebrow']}}</div>
            <h1 class="ut-hero__title" data-ut-words>{{$home['hero_title']}} @if(!empty($home['hero_highlight']))<span class="ut-hl">{{$home['hero_highlight']}}</span>@endif</h1>
            <p class="ut-hero__text ut-fade-up ut-d1">{{$home['hero_text']}}</p>
            <div class="ut-hero__ctas ut-fade-up ut-d2">
                <a href="{{route('ut.workPermit')}}" class="ut-btn ut-btn--primary">Explore Work Permit Options <i class="fas fa-arrow-right"></i></a>
                <a href="{{route('ut.apply')}}" class="ut-btn ut-btn--ghost"><i class="far fa-calendar-check"></i> Book a Consultation</a>
            </div>
        </div>
    </div>

    @if(count($slides) > 1)
    <div class="ut-hero__dots" role="group" aria-label="Hero slides">
        @foreach($slides as $slide)<button type="button" class="{{$loop->first ? 'is-active' : ''}}" aria-label="Slide {{$loop->iteration}}"></button>@endforeach
    </div>
    @endif
</section>

{{-- Work permit first: destination + occupation selection --}}
<div class="ut-finder">
    <div class="container">
        <form class="ut-finder__card" id="ut-finder" action="{{route('ut.careers')}}" method="get" data-aos="fade-up" data-aos-offset="0">
            <div class="ut-finder__field">
                <label for="finder-dest"><i class="fas fa-map-marker-alt"></i> Destination</label>
                <select id="finder-dest" name="destination">
                    <option value="">Any destination</option>
                    @foreach($ut['regions'] as $rKey => $region)
                    <optgroup label="{{$region['name']}}">
                        @foreach($ut['destinations'] as $slug => $c)
                            @if($c['region'] === $rKey)<option value="{{route('ut.country', $slug)}}">{{$c['name']}}</option>@endif
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
            </div>
            <div class="ut-finder__field">
                <label for="finder-cat"><i class="fas fa-briefcase"></i> Occupation</label>
                <select id="finder-cat" name="category">
                    <option value="">Any category</option>
                    @foreach($ut['categories'] as $c)<option>{{$c['name']}}</option>@endforeach
                </select>
            </div>
            <div class="ut-finder__field ut-finder__field--text">
                <label><i class="fas fa-shield-alt"></i> Verified guidance</label>
                <p>Subject to verified availability and applicable authorization.</p>
            </div>
            <button type="submit" class="ut-btn ut-btn--primary">Find My Pathway <i class="fas fa-search"></i></button>
        </form>
    </div>
</div>

<div class="ut-marquee mt-5" aria-label="Work permit destinations">
    <div class="ut-marquee__track">
        @foreach([1, 2] as $copy)
            @foreach($ut['destinations'] as $slug => $c)
            <a class="ut-marquee__item" href="{{route('ut.country', $slug)}}" @if($copy === 2) aria-hidden="true" tabindex="-1" @endif><img src="{{$flag($c['flag'])}}" alt="" loading="lazy" />{{$c['name']}}</a>
            @endforeach
        @endforeach
    </div>
</div>

{{-- ============ WELCOME ============ --}}
<section class="ut-section">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <div class="ut-media" data-aos="fade-right">
                    <div class="ut-media__ring" aria-hidden="true"></div>
                    <div class="ut-media__main ut-skel"><img src="{{$img('resources/why-choose-1-1.jpg')}}" alt="United Travels consultant reviewing travel documents" loading="lazy" /></div>
                    <div class="ut-media__sub ut-skel" data-ut-parallax="0.06"><img src="{{$img('about/about-1-2.jpg')}}" alt="Travellers ready for departure" loading="lazy" /></div>
                    <div class="ut-media__badge"><img src="{{asset($ut['brand']['logo'])}}" alt="" /><div><strong>Explore • Discover<br>• Together</strong><small>UNITED TRAVELS</small></div></div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="ut-eyebrow" data-aos="fade-up">Welcome to United Travels</span>
                <h2 class="ut-title" data-ut-words>The World Is Bigger Than Your Boundaries. <span class="ut-hl">Your Potential Is Greater</span> Than You Imagine.</h2>
                <p class="ut-lead mb-3" data-aos="fade-up">At United Travels, we believe that ambition deserves opportunity, talent deserves recognition and every dream deserves a destination.</p>
                <p data-aos="fade-up" data-aos-delay="100">We are dedicated to connecting aspiring professionals, skilled individuals, ambitious workers, travelers and families with international possibilities through professional work permit assistance, employment visa consultancy and comprehensive global travel solutions.</p>
                <p data-aos="fade-up" data-aos-delay="150">Whether your ambition is to establish an international career, enhance your professional experience, explore the world’s most extraordinary destinations or embark on a sacred spiritual journey, United Travels is here to assist you at every meaningful step.</p>
                <div class="ut-quote" data-aos="fade-up" data-aos-delay="200">
                    We don’t simply help you prepare for a journey. We help you prepare for your next chapter.
                    <small>Beyond Borders. Towards Greater Possibilities.</small>
                </div>
                <div class="d-flex flex-wrap mt-4" style="gap:12px" data-aos="fade-up" data-aos-delay="250">
                    <a href="{{route('ut.about')}}" class="ut-btn ut-btn--blue">Discover Our Story <i class="fas fa-arrow-right"></i></a>
                    <a href="{{route('ut.contact')}}" class="ut-btn ut-btn--outline">Talk to Our Team</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ 04 · INTERNATIONAL WORK PERMIT ============ --}}
<section class="pb-5">
    <div class="container">
        <div class="ut-band" data-aos="fade-up">
            <svg class="ut-band__globe" viewBox="0 0 200 200" aria-hidden="true">
                <g fill="none" stroke="rgba(255,255,255,.35)" stroke-width=".6">
                    <circle cx="100" cy="100" r="90" />
                    <ellipse cx="100" cy="100" rx="40" ry="90" /><ellipse cx="100" cy="100" rx="70" ry="90" />
                    <ellipse cx="100" cy="100" rx="90" ry="35" /><ellipse cx="100" cy="100" rx="90" ry="65" />
                    <line x1="10" y1="100" x2="190" y2="100" /><line x1="100" y1="10" x2="100" y2="190" />
                </g>
                <animateTransform attributeName="transform" type="rotate" from="0 100 100" to="360 100 100" dur="80s" repeatCount="indefinite" />
            </svg>
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="ut-eyebrow">International Work Permit &amp; Employment Visa Assistance</span>
                    <h2 class="ut-title ut-on-dark" data-ut-words>Your Career Deserves a <span class="ut-hl">Global Stage.</span></h2>
                    <p class="ut-lead" style="color:rgba(255,255,255,.8)">Imagine a career that extends beyond geographical limitations. A future shaped by international experience, professional development and new possibilities.</p>
                    <p class="mt-3 mb-0">Whether you are an experienced professional, a skilled technician or an aspiring general worker, we help you understand suitable pathways based on your qualifications, experience and available opportunities.</p>
                </div>
                <div class="col-lg-5 mt-4 mt-lg-0 text-lg-end">
                    <p class="mb-2" style="color:#FFBF45;font-weight:700">Build Your Experience. Expand Your Horizons. Transform Your Ambitions.</p>
                    <p class="mb-4">The future belongs to those who are prepared to explore it.</p>
                    <a href="{{route('ut.careers')}}#eligibility" class="ut-btn ut-btn--gold">Take the First Step Today <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <div class="ut-pillars">
                <div class="ut-pillar" data-aos="fade-up" data-aos-delay="100"><i class="fas fa-user-tie"></i><strong>Personalized Consultation</strong><span>Understand suitable pathways for your profile and goals.</span></div>
                <div class="ut-pillar" data-aos="fade-up" data-aos-delay="200"><i class="fas fa-folder-open"></i><strong>Structured Documentation Guidance</strong><span>Organized support with employment and visa documents.</span></div>
                <div class="ut-pillar" data-aos="fade-up" data-aos-delay="300"><i class="fas fa-map-marked-alt"></i><strong>Destination-Specific Information</strong><span>Clear, verified information before you commit.</span></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ 05 · DESTINATIONS ============ --}}
<section class="ut-section ut-section--ice" id="destinations">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Global Employment Destinations</span>
            <h2 class="ut-title" data-ut-words>One Ambition. A World of <span class="ut-hl">Career Possibilities.</span></h2>
        </div>
        @include(welcomeTheme().'united.partials.destinations')
    </div>
</section>

{{-- ============ 06 · CATEGORIES ============ --}}
<section class="ut-section">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-7">
                <span class="ut-eyebrow" data-aos="fade-up">Employment Categories</span>
                <h2 class="ut-title mb-0" data-ut-words>Your Skills. Your Strength. <span class="ut-hl">Your Global Opportunity.</span></h2>
            </div>
            <div class="col-lg-5 mt-3 mt-lg-0">
                <p class="ut-lead" data-aos="fade-up">Discover potential employment sectors aligned with your professional experience and career aspirations.</p>
            </div>
        </div>
        <div class="ut-cat-grid">
            @foreach($ut['categories'] as $cat)
            <div class="ut-cat" data-aos="fade-up" data-aos-delay="{{($loop->index % 4) * 70}}">
                <span class="ut-cat__icon"><i class="fas {{$cat['icon']}}"></i></span>
                <h3>{{$cat['name']}}</h3>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ 07 · WHY AN INTERNATIONAL CAREER ============ --}}
<section class="ut-section ut-section--navy" style="overflow:hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Why Pursue an International Career?</span>
                <h2 class="ut-title" data-ut-words>A Career Beyond Borders. <span class="ut-hl">A Future Beyond Limitations.</span></h2>
                <p class="ut-lead" data-aos="fade-up">International employment is more than a change of workplace. It can be an opportunity to broaden your perspective, develop valuable skills and create new possibilities for yourself and your family.</p>
                <p class="mt-4" style="color:#FFBF45;font-weight:700" data-aos="fade-up">Your Ambition Today Could Shape Your Tomorrow.</p>
                <a href="{{route('ut.careers')}}" class="ut-btn ut-btn--primary mt-2" data-aos="fade-up">Explore Global Careers <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="col-lg-7">
                <div class="ut-benefits">
                    @foreach($ut['career_benefits'] as $b)
                    <div class="ut-benefit" data-aos="fade-left" data-aos-delay="{{$loop->index * 60}}"><i class="fas {{$b['icon']}}"></i>{{$b['text']}}</div>
                    @endforeach
                </div>
                <p class="mt-4 mb-0" style="font-size:14px" data-aos="fade-up">Every successful journey begins with preparation, informed decisions and the courage to pursue something greater.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============ 09 · PROCESS ============ --}}
<section class="ut-section">
    <div class="container">
        @include(welcomeTheme().'united.partials.process')
    </div>
</section>

{{-- ============ 10 · ELIGIBILITY CHECKER ============ --}}
<section class="pb-5" id="eligibility">
    <div class="container">
        <div class="ut-checker">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <span class="ut-eyebrow" data-aos="fade-up">Career Eligibility Checker</span>
                    <h2 class="ut-title" data-ut-words>Discover Your Global Career Potential</h2>
                    <p class="ut-lead" data-aos="fade-up">Begin your preliminary profile assessment. Our consultants review your qualifications, experience and preferred destination, then contact you with suitable next steps.</p>
                    <ul class="ut-checks ut-on-dark" data-aos="fade-up">
                        <li><i class="fas fa-check"></i>Takes about two minutes</li>
                        <li><i class="fas fa-check"></i>Personal review by a consultant</li>
                        <li><i class="fas fa-check"></i>Reference number to track your request</li>
                    </ul>
                    <p class="mt-4 mb-0" style="font-size:13.5px;color:rgba(255,255,255,.75)"><i class="fas fa-info-circle"></i> Preliminary assessment does not guarantee eligibility or employment.</p>
                </div>
                <div class="col-lg-7" data-aos="fade-up">
                    @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'assessment', 'title' => 'Request My Career Assessment', 'subtitle' => 'All fields marked * are required.', 'submit' => 'Request My Career Assessment'])
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ 11 · TRAVEL & VISA SERVICES ============ --}}
<section class="ut-section ut-section--ice">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Comprehensive Travel &amp; Visa Services</span>
            <h2 class="ut-title" data-ut-words>One Exceptional Partner. <span class="ut-hl">Every Global Journey.</span></h2>
        </div>
        <div class="ut-svc-grid">
            @foreach($ut['services'] as $svc)
                @include(welcomeTheme().'united.partials.serviceCard', ['svc' => $svc, 'delay' => ($loop->index % 4) * 80])
            @endforeach
        </div>
    </div>
</section>

{{-- ============ 12 · ABOUT ============ --}}
<section class="ut-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 order-lg-2 mb-5 mb-lg-0">
                <div class="ut-media" data-aos="fade-left">
                    <div class="ut-media__main ut-skel" style="aspect-ratio:4/3.6"><img src="{{$img('backgrounds/hero-slider-bg-3-3.jpg')}}" alt="Clients receiving visa consultation" loading="lazy" style="object-position:30% center" /></div>
                    <div class="ut-media__sub ut-skel" data-ut-parallax="0.06"><img src="{{$img('resources/contact-1-1.jpg')}}" alt="United Travels support team" loading="lazy" /></div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <span class="ut-eyebrow" data-aos="fade-up">About United Travels</span>
                <h2 class="ut-title" data-ut-words>More Than Travel. More Than Destinations. <span class="ut-hl">We Connect Ambition with Possibility.</span></h2>
                <p class="ut-lead" data-aos="fade-up">United Travels is a professional international travel and visa consultancy service provider with a dedicated focus on work permit assistance, employment visa consultancy, global mobility and comprehensive travel solutions.</p>
                <p class="mt-3" data-aos="fade-up">Our philosophy is built on a simple belief: geographical boundaries should never limit human ambition.</p>
                <div class="ut-pills mt-4" data-aos="fade-up">
                    @foreach($ut['core_values'] as $v)<span class="ut-pill"><i class="fas fa-check-circle"></i>{{$v}}</span>@endforeach
                </div>
                <a href="{{route('ut.about')}}" class="ut-btn ut-btn--blue mt-4" data-aos="fade-up">More About Us <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

{{-- ============ 14 · WHY CHOOSE US ============ --}}
<section class="ut-section ut-section--ice">
    <div class="container">
        <div class="ut-head ut-head--center">
            <span class="ut-eyebrow" data-aos="fade-up">Why Choose United Travels?</span>
            <h2 class="ut-title" data-ut-words>Professional Guidance. Personal Commitment. <span class="ut-hl">Global Perspective.</span></h2>
        </div>
        <div class="ut-values" data-aos="fade-up">
            @foreach($ut['why_choose'] as $w)
            <div class="ut-value">
                <i class="fas {{$w['icon']}}"></i>
                <h3>{{$w['title']}}</h3>
                <p>{{$w['text']}}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ 15 · SUCCESS STORIES ============ --}}
<section class="ut-section">
    <div class="container">
        <div class="ut-story" data-aos="zoom-in-up">
            <div class="ut-story__bg" data-bg="{{$img('backgrounds/hero-slider-bg-3-2.jpg')}}"></div>
            <div class="ut-story__body">
                <span class="ut-eyebrow" style="color:#6FE3C8">Success Stories &amp; Achievements</span>
                <h2 class="ut-title" data-ut-words>Every Successful Journey Begins with a Dream.</h2>
                <p style="color:rgba(255,255,255,.82);font-size:17px">Behind every international career journey is a story of determination, ambition and perseverance. From employment visa approvals and international departures to memorable vacations and sacred pilgrimages — real people, real journeys, meaningful achievements.</p>
                <div class="d-flex flex-wrap mt-4" style="gap:12px">
                    <a href="{{route('ut.stories')}}" class="ut-btn ut-btn--primary">Discover Their Stories <i class="fas fa-arrow-right"></i></a>
                    <a href="{{url('galleries-88')}}" class="ut-btn ut-btn--ghost"><i class="far fa-images"></i> View Gallery</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ 18 · FAQ ============ --}}
<section class="ut-section ut-section--ice">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-5 mb-lg-0">
                <div class="ut-aside">
                    <span class="ut-eyebrow" data-aos="fade-up">Frequently Asked Questions</span>
                    <h2 class="ut-title ut-title--sm" data-ut-words>Clear Answers Before You Begin.</h2>
                    <p data-aos="fade-up">Still have a question? Our consultants are happy to help.</p>
                    <div class="d-flex flex-wrap" style="gap:12px" data-aos="fade-up">
                        <a href="{{route('ut.faq')}}" class="ut-btn ut-btn--blue">All FAQs <i class="fas fa-arrow-right"></i></a>
                        <a href="{{route('ut.contact')}}" class="ut-btn ut-btn--outline">Ask Us</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                @include(welcomeTheme().'united.partials.faq', ['limit' => 5])
            </div>
        </div>
    </div>
</section>

{{-- ============ 19 · FINAL CONVERSION BANNER ============ --}}
@include(welcomeTheme().'united.partials.cta')

@endsection

@push('js')
<script type="application/ld+json">
{!! json_encode([
    '@'.'context' => 'https://schema.org',
    '@type' => 'TravelAgency',
    'name' => 'United Travels',
    'slogan' => $ut['brand']['tagline'],
    'description' => $ut['seo']['description'],
    'url' => url('/'),
    'logo' => asset($ut['brand']['logo']),
    'image' => asset($ut['brand']['logo']),
    'email' => $ut['contact']['email'],
    'telephone' => $ut['contact']['hotline'],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'KA-56/3, Morol Mansion (2nd Floor), Kuril Chowrastha, Progati Sarani Road, Vatara',
        'addressLocality' => 'Dhaka',
        'postalCode' => '1229',
        'addressCountry' => 'BD',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush
