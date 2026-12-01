{{--
    Inner page hero.
    @param string $title, ?string $kicker, ?string $text, array $crumbs [label => url],
           string $art 'city'|'sun'|'cards', ?string $flag, ?string $bg, ?array $ctas [[label, url, class, icon]]
--}}
@php($art = $art ?? 'city')
<section class="ut-page-hero">
    @if(!empty($bg))<div class="ut-page-hero__bg" data-bg="{{asset($bg)}}"></div>@endif
    <div class="container">
        <div>
            <ul class="ut-crumbs" data-aos="fade-up">
                <li><a href="{{route('index')}}">Home</a></li>
                @foreach($crumbs ?? [] as $label => $url)
                <li><a href="{{$url}}">{{$label}}</a></li>
                @endforeach
                <li aria-current="page">{{$title}}</li>
            </ul>
            @if(!empty($flag))<img class="ut-page-hero__flag" src="{{utFlag($flag)}}" alt="" data-aos="zoom-in" />@endif
            @if(!empty($kicker))<span class="ut-page-hero__kicker" data-aos="fade-up">{{$kicker}}</span>@endif
            <h1 data-ut-words>{{$title}}</h1>
            @if(!empty($text))<p data-aos="fade-up" data-aos-delay="200">{{$text}}</p>@endif
            <div class="d-flex flex-wrap" style="gap:12px" data-aos="fade-up" data-aos-delay="300">
                @foreach($ctas ?? [['Request Consultation', route('ut.apply'), 'ut-btn--primary', 'fa-arrow-right']] as $cta)
                <a href="{{$cta[1]}}" class="ut-btn {{$cta[2] ?? 'ut-btn--primary'}}">{{$cta[0]}} @if(!empty($cta[3]))<i class="fas {{$cta[3]}}"></i>@endif</a>
                @endforeach
            </div>
        </div>

        <div class="ut-page-hero__art" aria-hidden="true">
            @if($art === 'city')
            <svg viewBox="0 0 440 300">
                <circle cx="350" cy="70" r="34" fill="#FFBF45" class="ut-art-sun" />
                <g class="ut-art-cloud" fill="rgba(255,255,255,.18)"><ellipse cx="90" cy="60" rx="46" ry="12" /><ellipse cx="120" cy="50" rx="30" ry="12" /></g>
                @foreach([[20,170,46],[74,120,52],[134,150,46],[188,70,56],[252,110,50],[310,140,46],[364,170,56]] as $i => $b)
                <g class="ut-art-rise" style="animation-delay: {{$i * 0.12}}s">
                    <rect x="{{$b[0]}}" y="{{$b[1]}}" width="{{$b[2]}}" height="{{300 - $b[1]}}" rx="4" fill="{{$i % 2 ? '#0A3768' : '#06294D'}}" />
                    @for($wy = $b[1] + 16; $wy < 290; $wy += 26)
                        @for($wx = $b[0] + 10; $wx < $b[0] + $b[2] - 8; $wx += 14)
                        <rect x="{{$wx}}" y="{{$wy}}" width="6" height="8" rx="1" fill="{{($wx + $wy) % 3 ? '#E9F2FF' : '#6FE3C8'}}" class="{{($wx * $wy) % 7 == 0 ? 'ut-art-window' : ''}}" style="animation-delay: {{($wx % 5) * .4}}s" />
                        @endfor
                    @endfor
                </g>
                @endforeach
                <path id="ut-hero-route" d="M -20 150 C 120 40, 280 40, 460 110" fill="none" stroke="rgba(255,255,255,.35)" stroke-width="1.5" stroke-dasharray="5 8" />
                <g><path d="M-9 -6 L9 0 L-9 6 L-5 0 Z" fill="#FFFFFF" /><animateMotion dur="8s" repeatCount="indefinite" rotate="auto"><mpath href="#ut-hero-route" /></animateMotion></g>
            </svg>
            @elseif($art === 'sun')
            <svg viewBox="0 0 440 300">
                <circle cx="300" cy="110" r="62" fill="#FFBF45" class="ut-art-sun" />
                <g class="ut-art-cloud" fill="rgba(255,255,255,.2)"><ellipse cx="120" cy="70" rx="50" ry="13" /><ellipse cx="150" cy="58" rx="32" ry="13" /></g>
                <polygon points="40,300 200,90 330,300" fill="#008B70" class="ut-art-slide" />
                <polygon points="150,300 330,60 440,300" fill="#06294D" class="ut-art-slide" style="animation-delay:.2s" />
                <polygon points="300,118 330,60 360,118 345,108 330,124 315,108" fill="#E9F2FF" class="ut-art-slide" style="animation-delay:.35s" />
                <path id="ut-hero-route" d="M -20 150 C 120 40, 280 40, 460 110" fill="none" stroke="rgba(255,255,255,.35)" stroke-width="1.5" stroke-dasharray="5 8" />
                <g><path d="M-9 -6 L9 0 L-9 6 L-5 0 Z" fill="#FFFFFF" /><animateMotion dur="8s" repeatCount="indefinite" rotate="auto"><mpath href="#ut-hero-route" /></animateMotion></g>
            </svg>
            @else
            <svg viewBox="0 0 440 300">
                @foreach([[40,0],[170,.15],[300,.3]] as $c)
                <g class="ut-art-slide" style="animation-delay: {{$c[1]}}s">
                    <rect x="{{$c[0]}}" y="70" width="110" height="160" rx="16" fill="#E9F2FF" />
                    <rect x="{{$c[0] + 22}}" y="100" width="66" height="8" rx="4" fill="#008B70" />
                    <rect x="{{$c[0] + 22}}" y="124" width="56" height="6" rx="3" fill="#B9CCE4" />
                    <rect x="{{$c[0] + 22}}" y="140" width="46" height="6" rx="3" fill="#B9CCE4" />
                    <circle cx="{{$c[0] + 55}}" cy="190" r="16" fill="#0752B0" />
                </g>
                @endforeach
                <circle cx="400" cy="50" r="18" fill="#FFBF45" class="ut-art-sun" />
            </svg>
            @endif
        </div>
    </div>
</section>
