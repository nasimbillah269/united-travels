{{-- Travel & visa service card with photo. @param array $svc (config united.services item), int $delay --}}
<a href="{{url($svc['url'])}}" class="ut-svc ut-svc--media" data-aos="fade-up" data-aos-delay="{{$delay ?? 0}}">
    <span class="ut-svc__media ut-skel">
        <img src="{{asset($svc['image'])}}" alt="{{$svc['title']}}" loading="lazy" width="900" height="640" />
    </span>
    <span class="ut-svc__body">
        <span class="ut-svc__icon"><i class="fas {{$svc['icon']}}"></i></span>
        <h3>{{$svc['title']}}</h3>
        <p>{{$svc['text']}}</p>
        <span class="ut-link">Learn more <i class="fas fa-arrow-right"></i></span>
    </span>
</a>
