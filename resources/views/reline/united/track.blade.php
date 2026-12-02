@extends(welcomeTheme().'layouts.app')
@php($statuses = config('united.inquiry_statuses'))
@php($pageTitle = 'Track Your Application | United Travels')
@php($pageDesc = 'Enter your United Travels reference number and mobile number to view the current status of your request.')
@section('title')<title>{{$pageTitle}}</title>@endsection
@section('SEO')@include(welcomeTheme().'united.partials.seo', ['title' => $pageTitle, 'description' => $pageDesc])<meta name="robots" content="noindex" />@endsection

@section('contents')
@include(welcomeTheme().'united.partials.pageHero', [
    'kicker' => 'Client Portal',
    'title' => 'Track Application',
    'text' => 'Enter your reference number and verify your identity with your mobile number to view actual progress.',
    'art' => 'cards',
    'ctas' => [['New Inquiry', route('ut.apply'), 'ut-btn--ghost', 'fa-plus']],
])

<section class="ut-section">
    <div class="container" style="max-width:900px">
        <div class="ut-form-card" data-aos="fade-up">
            <div class="ut-form-card__head">
                <h3>Check Your Status</h3>
                <p>Your reference number (for example UT-26-000123) was shown after you submitted your request.</p>
            </div>
            <form action="{{route('ut.track')}}" method="get" class="row align-items-end">
                <div class="col-md-5 ut-field">
                    <label for="t-ref">Reference Number</label>
                    <input id="t-ref" name="reference" value="{{request('reference')}}" class="ut-input {{$errors->has('reference') ? 'is-invalid' : ''}}" placeholder="UT-26-000123" required maxlength="20" style="text-transform:uppercase" />
                    @error('reference')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                <div class="col-md-4 ut-field">
                    <label for="t-phone">Mobile Number</label>
                    <input id="t-phone" type="tel" name="phone" value="{{request('phone')}}" class="ut-input {{$errors->has('phone') ? 'is-invalid' : ''}}" placeholder="Number used on the form" required maxlength="30" />
                    @error('phone')<p class="ut-error">{{$message}}</p>@enderror
                </div>
                <div class="col-md-3 ut-field">
                    <button type="submit" class="ut-btn ut-btn--primary ut-btn--block" style="min-height:54px">Track <i class="fas fa-search"></i></button>
                </div>
            </form>

            @if($searched && !$inquiry)
            <div class="ut-alert ut-alert--error mt-2 mb-0" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <div><strong>No matching request found.</strong>Please check the reference number and use the same mobile number you entered on the form. Need help? Call {{config('united.contact.hotline')}}.</div>
            </div>
            @endif

            @if($inquiry)
            @php($keys = array_keys($statuses))
            @php($position = array_search($inquiry->status, $keys))
            <div class="mt-3 pt-4" style="border-top:1px solid var(--ut-line)">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap:12px">
                    <div>
                        <small style="font-weight:800;letter-spacing:.14em;color:var(--ut-muted)">REFERENCE</small>
                        <div style="font-size:22px;font-weight:800;color:var(--ut-navy)">{{$inquiry->reference}}</div>
                    </div>
                    <span class="ut-status">{{$inquiry->statusLabel()}}</span>
                </div>
                @if($inquiry->status !== 'closed')
                <div class="ut-steps-track" aria-hidden="true">
                    @foreach(array_slice($keys, 0, 5) as $i => $k)<span class="{{$i <= $position ? 'is-done' : ''}}"></span>@endforeach
                </div>
                @endif
                <table class="ut-table mt-4">
                    <tr><th>Request type</th><td>{{$inquiry->typeLabel()}}</td></tr>
                    <tr><th>Name</th><td>{{$inquiry->name}}</td></tr>
                    @if($inquiry->service)<tr><th>Service</th><td>{{$inquiry->service}}</td></tr>@endif
                    @if($inquiry->destination)<tr><th>Destination</th><td>{{$inquiry->destination}}</td></tr>@endif
                    <tr><th>Submitted</th><td>{{$inquiry->created_at->format('d M Y')}}</td></tr>
                    <tr><th>Last updated</th><td>{{$inquiry->updated_at->format('d M Y, h:i A')}}</td></tr>
                </table>

                <h4 class="ut-timeline__title"><i class="fas fa-stream"></i> Progress Updates</h4>
                <ol class="ut-timeline">
                    <li class="ut-timeline__item {{$inquiry->updates->isEmpty() ? 'is-current' : ''}}">
                        <div class="ut-timeline__meta">
                            <span class="ut-timeline__status">{{$statuses['new'] ?? 'Received'}}</span>
                            <time datetime="{{$inquiry->created_at->toIso8601String()}}">{{$inquiry->created_at->format('d M Y, h:i A')}}</time>
                        </div>
                        <p>Your request was submitted successfully and is waiting for review by our team.</p>
                    </li>
                    @foreach($inquiry->updates->reverse() as $update)
                    <li class="ut-timeline__item {{$loop->last ? 'is-current' : ''}}">
                        <div class="ut-timeline__meta">
                            <span class="ut-timeline__status">{{$update->statusLabel()}}</span>
                            <time datetime="{{$update->created_at->toIso8601String()}}">{{$update->created_at->format('d M Y, h:i A')}}</time>
                        </div>
                        @if($update->message)<p>{!! nl2br(e($update->message)) !!}</p>@endif
                    </li>
                    @endforeach
                </ol>
                <p class="mt-3 mb-0" style="font-size:14px;color:var(--ut-muted)">This shows the status recorded by our team. Visa and employment decisions are made by the relevant authorities and employers.</p>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
