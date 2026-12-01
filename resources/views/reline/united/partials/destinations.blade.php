{{-- Destination cards with region filter. @param ?string $activeRegion --}}
@php($ut = config('united'))
@php($activeRegion = $activeRegion ?? null)
<div class="d-flex flex-wrap justify-content-center mb-5" data-aos="fade-up">
    <div class="ut-tabs" data-ut-filter="#ut-dest-grid" role="group" aria-label="Filter destinations by region">
        <button type="button" data-region="all" class="{{$activeRegion ? '' : 'is-active'}}" aria-pressed="{{$activeRegion ? 'false' : 'true'}}">All Destinations</button>
        @foreach($ut['regions'] as $key => $region)
        <button type="button" data-region="{{$key}}" class="{{$activeRegion === $key ? 'is-active' : ''}}" aria-pressed="{{$activeRegion === $key ? 'true' : 'false'}}">{{$region['name']}}</button>
        @endforeach
    </div>
</div>
<div class="ut-dest-grid" id="ut-dest-grid">
    @foreach($ut['destinations'] as $slug => $country)
    <a href="{{route('ut.country', $slug)}}" class="ut-dest {{$activeRegion && $activeRegion !== $country['region'] ? 'is-hidden' : ''}}" data-region="{{$country['region']}}" data-aos="fade-up" data-aos-delay="{{($loop->index % 4) * 80}}">
        <span class="ut-dest__region">{{$ut['regions'][$country['region']]['name'] ?? ''}}</span>
        <img class="ut-dest__flag" src="{{utFlag($country['flag'])}}" alt="Flag of {{$country['name']}}" loading="lazy" />
        <h3>{{$country['name']}}</h3>
        <p>{{$country['headline']}}</p>
        <span class="ut-dest__cta"><span>Explore<span class="ut-hide-sm"> Work Permit Options</span></span> <i class="fas fa-arrow-right"></i></span>
    </a>
    @endforeach
</div>
<p class="text-center mt-4 mb-0" style="font-size:14px;color:var(--ut-muted)" data-aos="fade-up"><i class="fas fa-info-circle" style="color:var(--ut-green)"></i> Service availability and employer demand vary by destination and are confirmed during consultation.</p>
