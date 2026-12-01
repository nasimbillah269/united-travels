@extends(welcomeTheme().'layouts.app')
@php($c = config('united.contact'))
@php($pageTitle = 'Contact United Travels — Dhaka Corporate Office')
@php($pageDesc = 'Contact United Travels at Kuril Chowrastha, Dhaka. Hotline '.$c['hotline'].', email '.$c['email'].'. Personalized travel, visa and work permit consultation.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Contact Us',
    'title' => 'Contact & Consultation',
    'text' => 'Connect with our Dhaka office for personalized travel and visa assistance.',
    'art' => 'cards',
    'ctas' => array_values(array_filter([['Call '.$c['hotline'], 'tel:'.preg_replace('/\s+/', '', $c['hotline']), 'ut-btn--primary', 'fa-phone-alt'], preg_replace('/\D+/', '', $c['whatsapp'] ?? '') ? ['WhatsApp', 'https://wa.me/'.preg_replace('/\D+/', '', $c['whatsapp']), 'ut-btn--ghost', 'fa-comment-dots'] : null])),
])

<section class="ut-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="ut-eyebrow" data-aos="fade-up">Corporate Office</span>
                <h2 class="ut-title ut-title--sm" data-ut-words>We Would Love to Hear About Your Plans.</h2>
                <ul class="ut-contact-list mt-4" data-aos="fade-up">
                    <li><i class="fas fa-map-marker-alt"></i><div><small>Address</small><span>{{$c['address']}}</span></div></li>
                    <li><i class="fas fa-headset"></i><div><small>Hotline</small><a href="tel:{{preg_replace('/\s+/', '', $c['hotline'])}}">{{$c['hotline']}}</a></div></li>
                    <li><i class="fas fa-mobile-alt"></i><div><small>Mobile</small>@foreach($c['mobiles'] as $m)<a href="tel:{{preg_replace('/\s+/', '', $m)}}">{{$m}}</a>@if(!$loop->last) &nbsp;|&nbsp; @endif @endforeach</div></li>
                    <li><i class="fas fa-envelope"></i><div><small>Email</small><a href="mailto:{{$c['email']}}">{{$c['email']}}</a></div></li>
                    <li><i class="fas fa-globe"></i><div><small>Website</small><a href="https://{{$c['website']}}" target="_blank" rel="noopener">{{$c['website']}}</a></div></li>
                </ul>
                <div class="mt-4" data-aos="fade-up">@include(welcomeTheme().'layouts.social')</div>
            </div>
            <div class="col-lg-7" data-aos="fade-up">
                @include(welcomeTheme().'united.partials.inquiryForm', ['type' => 'contact', 'title' => 'Send Us a Message', 'subtitle' => 'We usually reply within one business day.', 'submit' => 'Send Message'])
            </div>
        </div>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="ut-map ut-skel" data-aos="fade-up">
            <iframe title="United Travels office location" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps?q={{urlencode($c['map'])}}&output=embed"></iframe>
        </div>
    </div>
</section>
@endsection
