{{-- Verified job opening card. @param \App\Models\JobOpening $job --}}
@php($dest = collect(config('united.destinations'))->firstWhere('name', $job->destination))
<article class="ut-job" data-aos="fade-up">
    <header class="ut-job__head">
        @if($dest)<img class="ut-job__flag" src="{{utFlag($dest['flag'])}}" alt="" loading="lazy" />@endif
        <div>
            <h3>{{$job->title}}</h3>
            <p><i class="fas fa-map-marker-alt"></i> {{$job->destination}}@if($job->city), {{$job->city}}@endif @if($job->category)<span class="ut-job__tag">{{$job->category}}</span>@endif</p>
        </div>
        @if($job->vacancies)<span class="ut-job__count">{{$job->vacancies}} {{\Illuminate\Support\Str::plural('vacancy', $job->vacancies)}}</span>@endif
    </header>
    <dl class="ut-job__facts">
        <div><dt>Employer</dt><dd>{{$job->employer}}</dd></div>
        <div><dt>Salary</dt><dd>{{$job->salary}}</dd></div>
        @if($job->working_hours)<div><dt>Working hours</dt><dd>{{$job->working_hours}}</dd></div>@endif
        @if($job->contract_duration)<div><dt>Contract</dt><dd>{{$job->contract_duration}}</dd></div>@endif
        @if($job->accommodation)<div><dt>Accommodation</dt><dd>{{$job->accommodation}}</dd></div>@endif
        @if($job->experience)<div><dt>Experience</dt><dd>{{$job->experience}}</dd></div>@endif
    </dl>
    @if($job->description)<p class="ut-job__desc">{!! nl2br(e($job->description)) !!}</p>@endif
    <footer class="ut-job__foot">
        <span><i class="far fa-calendar-alt"></i> {{$job->deadline ? 'Apply by '.$job->deadline->format('d M Y') : 'Open until filled'}}</span>
        <a href="{{route('ut.apply', ['service' => 'Work Permit & Employment Visa', 'destination' => $job->destination, 'job' => $job->title])}}#inquiry-form" class="ut-btn ut-btn--primary ut-btn--sm">Apply Now <i class="fas fa-arrow-right"></i></a>
    </footer>
</article>
