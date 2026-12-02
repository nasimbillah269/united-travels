@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle('Inquiry '.$inquiry->reference)}}</title>
@endsection

@section('contents')
<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">{{$inquiry->reference}}</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.inquiries')}}">Inquiries</a></li>
                    <li class="breadcrumb-item active">{{$inquiry->reference}}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    @include(adminTheme().'alerts')
    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header"><h4 class="card-title">{{$inquiry->typeLabel()}}</h4></div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        @foreach([
                            'Name' => $inquiry->name, 'Mobile / WhatsApp' => $inquiry->phone, 'Email' => $inquiry->email,
                            'Service' => $inquiry->service, 'Destination' => $inquiry->destination, 'Employment category' => $inquiry->category,
                            'Age' => $inquiry->age, 'Qualification' => $inquiry->qualification, 'Experience' => $inquiry->experience,
                        ] as $label => $value)
                            @if($value)<tr><th style="width:35%">{{$label}}</th><td>{{$value}}</td></tr>@endif
                        @endforeach
                        @foreach($inquiry->details ?? [] as $label => $value)
                            <tr><th>{{ucwords(str_replace('_', ' ', $label))}}</th><td>{{$value}}</td></tr>
                        @endforeach
                        @if($inquiry->message)<tr><th>Message</th><td>{!! nl2br(e($inquiry->message)) !!}</td></tr>@endif
                        <tr><th>Received</th><td>{{$inquiry->created_at->format('d M Y, h:i A')}} ({{$inquiry->ip}})</td></tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h4 class="card-title">Status</h4></div>
                <div class="card-body">
                    <p class="text-muted">Status changes and messages to the client appear on the Track Application page as a timeline.</p>
                    <form action="{{route('admin.inquiriesUpdate', $inquiry)}}" method="post">
                        @csrf
                        <div class="form-group">
                            <select name="status" class="form-control">
                                @foreach(config('united.inquiry_statuses') as $key => $label)
                                <option value="{{$key}}" @selected($inquiry->status == $key)>{{$label}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Message to client <small class="text-muted">(shown on the Track Application page)</small></label>
                            <textarea name="client_message" rows="3" class="form-control" maxlength="1000" placeholder="e.g. Your documents have been verified. Medical test is scheduled for next week.">{{old('client_message')}}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Internal note (not shown to the client)</label>
                            <textarea name="admin_note" rows="5" class="form-control">{{old('admin_note', $inquiry->admin_note)}}</textarea>
                        </div>
                        <button class="btn btn-success">Save</button>
                    </form>
                    <hr>
                    <h6 class="mb-2" style="font-weight:700">Client timeline</h6>
                    <ul class="list-unstyled mb-0">
                        @foreach($inquiry->updates as $update)
                        <li class="d-flex align-items-start py-2" style="border-bottom:1px solid #eef1f6;gap:10px">
                            <div class="flex-grow-1">
                                <span class="badge badge-light-primary">{{$update->statusLabel()}}</span>
                                <small class="text-muted ml-1">{{$update->created_at->format('d M Y, h:i A')}}</small>
                                @if($update->message)<div class="mt-1" style="font-size:13.5px">{!! nl2br(e($update->message)) !!}</div>@endif
                            </div>
                            <form action="{{route('admin.inquiriesUpdateDelete', [$inquiry, $update])}}" method="post" onsubmit="return confirm('Remove this update from the client timeline?')">
                                @csrf
                                <button class="btn btn-sm btn-link text-danger p-0" title="Remove"><i class="fa fa-trash"></i></button>
                            </form>
                        </li>
                        @endforeach
                        <li class="py-2">
                            <span class="badge badge-light-secondary">Received</span>
                            <small class="text-muted ml-1">{{$inquiry->created_at->format('d M Y, h:i A')}}</small>
                            <div class="mt-1 text-muted" style="font-size:13.5px">Request submitted online.</div>
                        </li>
                    </ul>
                    <hr>
                    <form action="{{route('admin.inquiriesDelete', $inquiry)}}" method="post" onsubmit="return confirm('Delete this inquiry?')">
                        @csrf
                        <button class="btn btn-outline-danger btn-sm">Delete inquiry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
