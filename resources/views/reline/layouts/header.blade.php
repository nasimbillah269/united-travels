@php($ut = config('united'))
@php($isActive = fn (...$patterns) => request()->is(...$patterns) ? 'is-active' : '')
@php($navServices = [
    ['route' => route('ut.visas'),       'icon' => 'fa-passport',        'title' => 'Visa Services',     'sub' => 'Tourist, Visit, Business, Student, Transit'],
    ['route' => route('ut.ticketing'),   'icon' => 'fa-plane-departure', 'title' => 'Air Ticketing',     'sub' => 'Domestic & International Flights'],
    ['route' => route('ut.umrah'),       'icon' => 'fa-kaaba',           'title' => 'Hajj & Umrah',      'sub' => 'Visa Assistance & Packages'],
    ['route' => route('ut.holidays'),    'icon' => 'fa-umbrella-beach',  'title' => 'Holidays',          'sub' => 'International & Domestic Tours'],
])
@php($navCareers = [
    ['route' => route('ut.careers').'#categories',  'icon' => 'fa-th-large',       'title' => 'Employment Categories'],
    ['route' => route('ut.careers').'#eligibility', 'icon' => 'fa-user-check',     'title' => 'Eligibility'],
    ['route' => route('ut.careers').'#consultation','icon' => 'fa-comments',       'title' => 'Career Consultation'],
    ['route' => route('ut.opportunities'),          'icon' => 'fa-briefcase',      'title' => 'Available Opportunities'],
])
@php($navAbout = [
    ['route' => route('ut.about'),              'icon' => 'fa-building',   'title' => 'Corporate Profile'],
    ['route' => route('ut.about').'#mission',   'icon' => 'fa-bullseye',   'title' => 'Mission & Vision'],
    ['route' => route('ut.about').'#values',    'icon' => 'fa-gem',        'title' => 'Core Values'],
    ['route' => route('ut.about').'#why',       'icon' => 'fa-award',      'title' => 'Why Choose Us'],
    ['route' => route('ut.faq'),                'icon' => 'fa-question',   'title' => 'FAQ'],
])
@php($navStories = [
    ['route' => route('ut.stories'),                 'icon' => 'fa-trophy',  'title' => 'Success Stories'],
    ['route' => url('galleries-88'),                 'icon' => 'fa-images',  'title' => 'Gallery'],
    ['route' => url('news-media'),                   'icon' => 'fa-newspaper','title' => 'News & Company Activities'],
])

<div class="ut-topbar">
    <div class="container-fluid">
        <ul class="ut-topbar__list">
            <li><i class="fas fa-phone-alt"></i><a href="tel:{{preg_replace('/\s+/', '', $ut['contact']['hotline'])}}">Hotline {{$ut['contact']['hotline']}}</a></li>
            <li class="ut-hide-md"><i class="fas fa-envelope"></i><a href="mailto:{{$ut['contact']['email']}}">{{$ut['contact']['email']}}</a></li>
            <li class="ut-hide-md"><i class="fas fa-map-marker-alt"></i>Kuril Chowrastha, Dhaka</li>
        </ul>
        <div class="ut-topbar__right">
            <span class="ut-topbar__tag">{{$ut['brand']['tagline']}}</span>
            @include(welcomeTheme().'layouts.social')
        </div>
    </div>
</div>

<header class="ut-header">
    <div class="container-fluid">
        <a href="{{route('index')}}" class="ut-logo" aria-label="{{$ut['brand']['name']}} home">
            <img src="{{asset($ut['brand']['logo'])}}" alt="{{$ut['brand']['name']}} logo" width="84" height="84" />
        </a>

        {{-- Word mark, shown on phones/tablets where the menu collapses into the burger --}}
        <a href="{{route('index')}}" class="ut-wordmark" aria-hidden="true" tabindex="-1">
            <span class="ut-wordmark__name">{{strtoupper($ut['brand']['name'])}}</span>
            <span class="ut-wordmark__tag">{{strtoupper(str_replace(' • ', '•', $ut['brand']['tagline']))}}</span>
        </a>

        <nav class="ut-nav" aria-label="Main navigation">
            <ul class="ut-nav__list">
                <li class="ut-nav__item {{$isActive('/')}}"><a class="ut-nav__link" href="{{route('index')}}">Home</a></li>

                <li class="ut-nav__item {{$isActive('about-us', 'faq')}}">
                    <a class="ut-nav__link" href="{{route('ut.about')}}">About Us <i class="fas fa-chevron-down"></i></a>
                    <ul class="ut-dropdown">
                        @foreach($navAbout as $link)
                        <li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i>{{$link['title']}}</a></li>
                        @endforeach
                    </ul>
                </li>

                <li class="ut-nav__item {{$isActive('work-permit*', 'opportunities')}}">
                    <a class="ut-nav__link" href="{{route('ut.workPermit')}}">Work Permit <i class="fas fa-chevron-down"></i></a>
                    <div class="ut-dropdown ut-dropdown--mega">
                        <div class="ut-dropdown__head">
                            <span class="ut-dropdown__label"><i class="fas fa-globe-europe"></i> Destinations</span>
                            <span class="ut-dropdown__regions">
                                @foreach($ut['regions'] as $key => $region)
                                <a href="{{route('ut.region', $key)}}">{{$region['name']}}</a>
                                @endforeach
                            </span>
                        </div>
                        @foreach($ut['destinations'] as $slug => $country)
                        <a href="{{route('ut.country', $slug)}}"><img class="ut-dropdown__flag" src="{{utFlag($country['flag'])}}" alt="" loading="lazy" />{{$country['name']}}</a>
                        @endforeach
                        <a href="{{route('ut.opportunities')}}" style="grid-column:1/-1"><i class="fas fa-briefcase"></i><span>Available Opportunities<small>Verified vacancies with employer and contract details</small></span></a>
                    </div>
                </li>

                <li class="ut-nav__item {{$isActive('global-careers')}}">
                    <a class="ut-nav__link" href="{{route('ut.careers')}}">Global Careers <i class="fas fa-chevron-down"></i></a>
                    <ul class="ut-dropdown">
                        @foreach($navCareers as $link)
                        <li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i>{{$link['title']}}</a></li>
                        @endforeach
                    </ul>
                </li>

                <li class="ut-nav__item {{$isActive('visa-services*', 'air-ticketing', 'hajj-umrah', 'holidays')}}">
                    <a class="ut-nav__link" href="{{route('ut.visas')}}">Travel Services <i class="fas fa-chevron-down"></i></a>
                    <ul class="ut-dropdown">
                        @foreach($navServices as $link)
                        <li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i><span>{{$link['title']}}<small>{{$link['sub']}}</small></span></a></li>
                        @endforeach
                    </ul>
                </li>

                <li class="ut-nav__item {{$isActive('success-stories', 'galleries*', 'news-media')}}">
                    <a class="ut-nav__link" href="{{route('ut.stories')}}">Media <i class="fas fa-chevron-down"></i></a>
                    <ul class="ut-dropdown">
                        @foreach($navStories as $link)
                        <li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i>{{$link['title']}}</a></li>
                        @endforeach
                    </ul>
                </li>

                <li class="ut-nav__item {{$isActive('contact-us')}}"><a class="ut-nav__link" href="{{route('ut.contact')}}">Contact</a></li>
            </ul>
        </nav>

        <div class="ut-header__actions">
            <a href="{{route('ut.track')}}" class="ut-header__track"><i class="fas fa-search-location"></i><span>Track Application</span></a>
            <a href="{{route('ut.apply')}}" class="ut-btn ut-btn--primary ut-btn--sm">Apply Now <i class="fas fa-arrow-right"></i></a>
            <button type="button" class="ut-burger" aria-label="Open menu" aria-expanded="false" aria-controls="ut-drawer"><span></span><span></span><span></span></button>
        </div>
    </div>
</header>

<div class="ut-drawer" id="ut-drawer" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="ut-drawer__overlay"></div>
    <div class="ut-drawer__panel">
        <div class="ut-drawer__top">
            <a href="{{route('index')}}" class="ut-logo"><img src="{{asset($ut['brand']['logo'])}}" alt="{{$ut['brand']['name']}}" /></a>
            <a href="{{route('index')}}" class="ut-wordmark ut-wordmark--drawer" aria-hidden="true" tabindex="-1">
                <span class="ut-wordmark__name">{{strtoupper($ut['brand']['name'])}}</span>
                <span class="ut-wordmark__tag">{{strtoupper(str_replace(' • ', '•', $ut['brand']['tagline']))}}</span>
            </a>
            <button type="button" class="ut-drawer__close" aria-label="Close menu"><i class="fas fa-times"></i></button>
        </div>
        <ul class="ut-drawer__nav">
            <li><a href="{{route('index')}}">Home</a></li>
            <li>
                <button type="button" aria-expanded="false">About Us <i class="fas fa-chevron-down"></i></button>
                <ul class="ut-drawer__sub">@foreach($navAbout as $link)<li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i>{{$link['title']}}</a></li>@endforeach</ul>
            </li>
            <li>
                <button type="button" aria-expanded="false">Work Permit <i class="fas fa-chevron-down"></i></button>
                <ul class="ut-drawer__sub">
                    <li><a href="{{route('ut.workPermit')}}"><i class="fas fa-globe"></i>All Destinations</a></li>
                    @foreach($ut['destinations'] as $slug => $country)
                    <li><a href="{{route('ut.country', $slug)}}"><img class="ut-dropdown__flag" src="{{utFlag($country['flag'])}}" alt="" loading="lazy" />{{$country['name']}}</a></li>
                    @endforeach
                    <li><a href="{{route('ut.opportunities')}}"><i class="fas fa-briefcase"></i>Available Opportunities</a></li>
                </ul>
            </li>
            <li>
                <button type="button" aria-expanded="false">Global Careers <i class="fas fa-chevron-down"></i></button>
                <ul class="ut-drawer__sub">@foreach($navCareers as $link)<li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i>{{$link['title']}}</a></li>@endforeach</ul>
            </li>
            <li>
                <button type="button" aria-expanded="false">Travel Services <i class="fas fa-chevron-down"></i></button>
                <ul class="ut-drawer__sub">@foreach($navServices as $link)<li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i>{{$link['title']}}</a></li>@endforeach</ul>
            </li>
            <li>
                <button type="button" aria-expanded="false">Media <i class="fas fa-chevron-down"></i></button>
                <ul class="ut-drawer__sub">@foreach($navStories as $link)<li><a href="{{$link['route']}}"><i class="fas {{$link['icon']}}"></i>{{$link['title']}}</a></li>@endforeach</ul>
            </li>
            <li><a href="{{route('ut.contact')}}">Contact Us</a></li>
            <li><a href="{{route('ut.track')}}">Track Application</a></li>
        </ul>
        <a href="{{route('ut.apply')}}" class="ut-btn ut-btn--primary ut-btn--block">Apply Now <i class="fas fa-arrow-right"></i></a>
        <div class="ut-drawer__contact">
            <p class="mb-1">Hotline</p>
            <a href="tel:{{preg_replace('/\s+/', '', $ut['contact']['hotline'])}}">{{$ut['contact']['hotline']}}</a><br>
            <a href="mailto:{{$ut['contact']['email']}}">{{$ut['contact']['email']}}</a>
        </div>
    </div>
</div>
