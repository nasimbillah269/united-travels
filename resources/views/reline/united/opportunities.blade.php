@extends(welcomeTheme().'layouts.app')
@php($ut = config('united'))
@php($pageTitle = 'Verified International Employment Opportunities | United Travels')
@php($pageDesc = 'Browse verified international vacancies with employer, contract, salary and closing date information from United Travels.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Work Permit Opportunity Portal',
    'title' => 'Explore Verified International Employment Opportunities',
    'text' => 'Browse verified vacancies with employer, contract, salary and closing date information.',
    'crumbs' => ['Work Permit' => route('ut.workPermit')],
    'art' => 'cards',
    'ctas' => [['Request Consultation', route('ut.apply'), 'ut-btn--primary', 'fa-arrow-right']],
])

<section class="ut-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 mb-5 mb-lg-0">
                @php($jobDestinations = \App\Models\JobOpening::open()->distinct()->orderBy('destination')->pluck('destination'))
                @if($jobDestinations->count() > 1)
                <div class="ut-tabs mb-4" data-aos="fade-up">
                    <a href="{{route('ut.opportunities')}}" class="{{request('destination') ? '' : 'is-active'}}">All</a>
                    @foreach($jobDestinations as $d)
                    <a href="{{route('ut.opportunities', ['destination' => $d])}}" class="{{request('destination') === $d ? 'is-active' : ''}}">{{$d}}</a>
                    @endforeach
                </div>
                @endif

                @if($jobs->isNotEmpty())
                <div class="ut-jobs">
                    @foreach($jobs as $job)
                        @include(welcomeTheme().'united.partials.jobCard', ['job' => $job])
                    @endforeach
                </div>
                @else
                <div class="ut-empty" data-aos="fade-up">
                    <i class="fas fa-briefcase"></i>
                    <h3>No vacancies are published right now</h3>
                    <p>We only publish vacancies after the employer, contract and salary have been verified. Register your profile and our team will contact you when a suitable verified opportunity is available.</p>
                    <div class="d-flex flex-wrap justify-content-center" style="gap:12px">
                        <a href="{{route('ut.careers')}}#eligibility" class="ut-btn ut-btn--primary">Register My Profile <i class="fas fa-arrow-right"></i></a>
                        <a href="{{route('ut.workPermit')}}" class="ut-btn ut-btn--outline">Explore Destinations</a>
                    </div>
                </div>
                @endif
            </div>
            <div class="col-lg-5">
                <span class="ut-eyebrow" data-aos="fade-up">Every Listing Includes</span>
                <h2 class="ut-title ut-title--sm" data-aos="fade-up">Complete, Verified Details</h2>
                <table class="ut-table mt-3" data-aos="fade-up">
                    @foreach($ut['job_fields'] as $f)
                    <tr><th>{{$f[0]}}</th><td>{{$f[1]}}</td></tr>
                    @endforeach
                </table>
                <div class="ut-note mt-4" data-aos="fade-up"><i class="fas fa-shield-alt"></i><span>United Travels does not publish fictitious jobs, salaries or recruitment advertisements. Be cautious of any offer that guarantees employment or a visa.</span></div>
            </div>
        </div>
    </div>
</section>

@include(welcomeTheme().'united.partials.cta')
@endsection
