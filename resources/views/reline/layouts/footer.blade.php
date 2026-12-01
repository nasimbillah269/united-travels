@php($ut = config('united'))
<footer class="ut-footer">
    <div class="ut-footer__mark" aria-hidden="true">UNITED</div>
    <div class="container">
        <div class="ut-footer__top">
            <div class="ut-footer__brand" data-aos="fade-up">
                <img src="{{asset($ut['brand']['logo'])}}" alt="{{$ut['brand']['name']}}" loading="lazy" />
                <strong>UNITED TRAVELS</strong>
                <p>{{$ut['brand']['subtitle']}}.<br>{{$ut['brand']['slogan']}}</p>
                @include(welcomeTheme().'layouts.social')
            </div>

            <div data-aos="fade-up" data-aos-delay="100">
                <h4>Services</h4>
                <ul class="ut-footer__links">
                    <li><a href="{{route('ut.workPermit')}}">International Work Permit</a></li>
                    <li><a href="{{route('ut.careers')}}">Employment Visa Assistance</a></li>
                    <li><a href="{{route('ut.visa', 'tourist-visa')}}">Tourist &amp; Visit Visa</a></li>
                    <li><a href="{{route('ut.visa', 'business-visa')}}">Business Visa</a></li>
                    <li><a href="{{route('ut.ticketing')}}">Air Ticketing</a></li>
                    <li><a href="{{route('ut.umrah')}}">Umrah Services</a></li>
                </ul>
            </div>

            <div data-aos="fade-up" data-aos-delay="200">
                <h4>Company</h4>
                <ul class="ut-footer__links">
                    <li><a href="{{route('ut.about')}}">About</a></li>
                    <li><a href="{{route('ut.workPermit')}}">Global Career Destinations</a></li>
                    <li><a href="{{route('ut.stories')}}">Success Stories</a></li>
                    <li><a href="{{route('ut.apply')}}">Apply Online</a></li>
                    <li><a href="{{route('ut.track')}}">Track Application</a></li>
                    <li><a href="{{route('ut.contact')}}">Contact Us</a></li>
                </ul>
            </div>

            <div data-aos="fade-up" data-aos-delay="300">
                <h4>Corporate Office</h4>
                <ul class="ut-contact-list">
                    <li><i class="fas fa-map-marker-alt"></i><span>{{$ut['contact']['address']}}</span></li>
                    <li><i class="fas fa-headset"></i><div><small>Hotline</small><a href="tel:{{preg_replace('/\s+/', '', $ut['contact']['hotline'])}}">{{$ut['contact']['hotline']}}</a></div></li>
                    <li><i class="fas fa-mobile-alt"></i><div><small>Mobile</small>@foreach($ut['contact']['mobiles'] as $m)<a href="tel:{{preg_replace('/\s+/', '', $m)}}">{{$m}}</a>@if(!$loop->last)<br>@endif @endforeach</div></li>
                    <li><i class="fas fa-envelope"></i><div><small>Email</small><a href="mailto:{{$ut['contact']['email']}}">{{$ut['contact']['email']}}</a></div></li>
                </ul>
            </div>
        </div>

        <div class="ut-footer__disclaimer">
            <strong style="color:rgba(255,255,255,.75)">Legal disclaimer:</strong> {{$ut['disclaimer']}}
        </div>

        <div class="ut-footer__bottom">
            <span>&copy; {{date('Y')}} United Travels. All Rights Reserved.</span>
            <ul>
                <li><a href="{{url('privacy-policy')}}">Privacy Policy</a></li>
                <li><a href="{{url('terms-and-conditions')}}">Terms &amp; Conditions</a></li>
                <li><a href="{{route('ut.refund')}}">Refund Policy</a></li>
                <li><a href="{{route('ut.disclaimer')}}">Legal Disclaimer</a></li>
            </ul>
        </div>
    </div>
</footer>
