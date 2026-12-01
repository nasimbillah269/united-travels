@extends(welcomeTheme().'layouts.app')
@php($isRefund = $slug === 'refund-policy')
@php($pageTitle = ($isRefund ? 'Refund Policy' : 'Legal Disclaimer').' | United Travels')
@php($pageDesc = $isRefund ? 'How service charges and refunds work at United Travels.' : 'United Travels provides travel consultancy and visa application assistance. No visa, employment, residency or immigration outcome is guaranteed.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Legal & Policies',
    'title' => $isRefund ? 'Refund Policy' : 'Legal Disclaimer',
    'text' => 'Clear terms before collecting documents or accepting payments.',
    'art' => 'cards',
    'ctas' => [['Contact Us', route('ut.contact'), 'ut-btn--ghost', 'fa-arrow-right']],
])

<section class="ut-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <ul class="ut-legal-nav ut-aside">
                    <li><a href="{{url('privacy-policy')}}">Privacy Policy</a></li>
                    <li><a href="{{url('terms-and-conditions')}}">Terms &amp; Conditions</a></li>
                    <li><a href="{{route('ut.refund')}}" class="{{$isRefund ? 'is-active' : ''}}">Refund Policy</a></li>
                    <li><a href="{{route('ut.disclaimer')}}" class="{{$isRefund ? '' : 'is-active'}}">Legal Disclaimer</a></li>
                </ul>
            </div>
            <div class="col-lg-9 ut-prose" data-aos="fade-up">
                @if($isRefund)
                    <h2>Service charges and refunds</h2>
                    <p>Service charges, payment schedules and refund terms depend on the service, destination and agreed scope of work. They are set out in writing in your service agreement before you make any payment.</p>
                    <h2>Before you pay</h2>
                    <ul>
                        <li>You will receive a transparent cost breakdown for the service you choose.</li>
                        <li>Please read your service agreement, payment terms and refund conditions carefully before proceeding.</li>
                        <li>Always ask for an official receipt for every payment.</li>
                    </ul>
                    <h2>Third-party fees</h2>
                    <p>Fees paid to embassies, authorities, airlines, hotels or other third parties are governed by their own rules and may not be refundable.</p>
                    <h2>Questions</h2>
                    <p>For any question about a payment or refund, contact us at <a href="mailto:{{config('united.contact.email')}}">{{config('united.contact.email')}}</a> or call {{config('united.contact.hotline')}} with your reference number.</p>
                @else
                    <h2>Legal disclaimer</h2>
                    <p>{{config('united.disclaimer')}}</p>
                    <h2>No guaranteed outcomes</h2>
                    <p>A preliminary assessment or consultation does not guarantee eligibility, employment, visa approval, residency or any immigration outcome. Employment decisions are made by employers, and visa and permit decisions are made by the relevant authorities.</p>
                    <h2>Information on this website</h2>
                    <p>Destination information, employment categories and service descriptions are provided for general guidance. Service availability, requirements, timelines and charges may change and are confirmed during consultation.</p>
                    <h2>Fraud awareness</h2>
                    <p>United Travels does not publish fictitious jobs, salaries or recruitment advertisements. If you receive an offer that claims to guarantee a job or visa in our name, please contact us to verify it.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
