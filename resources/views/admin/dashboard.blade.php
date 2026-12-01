@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle('Dashboard')}}</title>
@endsection

@php
    $statusBadge = ['new' => 'danger', 'reviewing' => 'warning', 'contacted' => 'info', 'processing' => 'primary', 'completed' => 'success', 'closed' => 'secondary'];
    $typeTotal = max(1, $ut['byType']->sum());
    $hour = (int) now()->format('G');
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
@endphp

@section('contents')
<div class="content-body">

    <div class="ua-hero">
        <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:18px">
            <div class="d-flex align-items-center" style="gap:18px">
                <img class="ua-hero__logo" src="{{asset(config('united.brand.logo'))}}" alt="" />
                <div>
                    <h2>{{$greeting}}, {{\Illuminate\Support\Str::before(Auth::user()->name, ' ') ?: Auth::user()->name}}</h2>
                    <p>
                        @if($ut['newInquiries'])
                            You have <strong style="color:#FFBF45">{{$ut['newInquiries']}} new {{\Illuminate\Support\Str::plural('inquiry', $ut['newInquiries'])}}</strong> waiting for a response.
                        @else
                            All website inquiries have been reviewed. {{config('united.brand.tagline')}}
                        @endif
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap" style="gap:10px">
                <a href="{{route('admin.inquiries', ['status' => 'new'])}}" class="btn btn-light"><i class="fas fa-inbox"></i> Review inquiries</a>
                <a href="{{url('/')}}" target="_blank" class="btn btn-ghost"><i class="fas fa-external-link-alt"></i> View website</a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6">
            <a href="{{route('admin.inquiries', ['status' => 'new'])}}" class="card ua-stat">
                <span class="ua-stat__icon ua-stat__icon--red"><i class="fas fa-bell"></i></span>
                <div><div class="ua-stat__num">{{$ut['newInquiries']}}</div><div class="ua-stat__label">New inquiries</div></div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('admin.inquiries')}}" class="card ua-stat">
                <span class="ua-stat__icon ua-stat__icon--blue"><i class="fas fa-inbox"></i></span>
                <div><div class="ua-stat__num">{{$ut['monthInquiries']}}</div><div class="ua-stat__label">Inquiries this month</div></div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('admin.jobs')}}" class="card ua-stat">
                <span class="ua-stat__icon ua-stat__icon--green"><i class="fas fa-briefcase"></i></span>
                <div><div class="ua-stat__num">{{$ut['openJobs']}}</div><div class="ua-stat__label">Live job openings</div></div>
            </a>
        </div>
        <div class="col-xl-3 col-md-6">
            <a href="{{route('admin.contentEdit', 'destinations')}}" class="card ua-stat">
                <span class="ua-stat__icon ua-stat__icon--gold"><i class="fas fa-globe"></i></span>
                <div><div class="ua-stat__num">{{$ut['destinations']}}</div><div class="ua-stat__label">Work permit destinations</div></div>
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Latest inquiries</h4>
                    <a href="{{route('admin.inquiries')}}" class="btn btn-sm btn-outline-primary">View all</a>
                </div>
                @if($ut['latest']->isEmpty())
                    <div class="ua-empty"><i class="fas fa-inbox"></i>No inquiries yet. Form submissions from the website will appear here.</div>
                @else
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>Reference</th><th>Name</th><th>Type</th><th>Status</th><th>Received</th></tr></thead>
                        <tbody>
                            @foreach($ut['latest'] as $inq)
                            <tr style="cursor:pointer" onclick="location.href='{{route('admin.inquiriesShow', $inq)}}'">
                                <td><strong>{{$inq->reference}}</strong></td>
                                <td>{{$inq->name}}<br><small class="text-muted">{{$inq->phone}}</small></td>
                                <td>{{$inq->typeLabel()}}</td>
                                <td><span class="badge badge-{{$statusBadge[$inq->status] ?? 'secondary'}}">{{$inq->statusLabel()}}</span></td>
                                <td><small>{{$inq->created_at->diffForHumans()}}</small></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Quick actions</h4></div>
                <div class="card-body">
                    <div class="ua-quick">
                        <a href="{{route('admin.jobsCreate')}}"><i class="fas fa-plus"></i>Add job opening</a>
                        <a href="{{route('admin.contentEdit', 'home')}}"><i class="fas fa-home"></i>Homepage hero</a>
                        <a href="{{route('admin.contentEdit', 'contact')}}"><i class="fas fa-address-card"></i>Contact info</a>
                        <a href="{{route('admin.contentEdit', 'services')}}"><i class="fas fa-concierge-bell"></i>Services</a>
                        <a href="{{route('admin.contentEdit', 'faqs')}}"><i class="fas fa-question-circle"></i>FAQs</a>
                        <a href="{{route('admin.content')}}"><i class="fas fa-globe"></i>All content</a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h4 class="card-title mb-0">Inquiries by type</h4></div>
                <div class="card-body">
                    @if($ut['byType']->isEmpty())
                        <div class="ua-empty" style="padding:10px"><i class="fas fa-chart-bar"></i>No data yet.</div>
                    @else
                    <div class="ua-bars">
                        @foreach($ut['byType']->sortDesc() as $type => $total)
                        <div>
                            <div class="ua-bar__row"><span>{{config('united.inquiry_types.'.$type, ucfirst($type))}}</span><span>{{$total}}</span></div>
                            <div class="ua-bar__track"><div class="ua-bar__fill" style="width: {{round($total / $typeTotal * 100)}}%"></div></div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body d-flex justify-content-between" style="gap:10px">
                    <div><div class="ua-stat__num" style="font-size:1.3rem">{{$reports['pages']}}</div><div class="ua-stat__label">Pages</div></div>
                    <div><div class="ua-stat__num" style="font-size:1.3rem">{{$reports['posts']}}</div><div class="ua-stat__label">Posts (30 days)</div></div>
                    <div><div class="ua-stat__num" style="font-size:1.3rem">{{$reports['users']}}</div><div class="ua-stat__label">Customers</div></div>
                    <div><div class="ua-stat__num" style="font-size:1.3rem">{{$ut['editedSections']}}</div><div class="ua-stat__label">Edited sections</div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
