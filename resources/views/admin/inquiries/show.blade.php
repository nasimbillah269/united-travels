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
                    <p class="text-muted">The status label is what the client sees on the Track Application page.</p>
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
                            <label>Internal note (not shown to the client)</label>
                            <textarea name="admin_note" rows="5" class="form-control">{{old('admin_note', $inquiry->admin_note)}}</textarea>
                        </div>
                        <button class="btn btn-success">Save</button>
                    </form>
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
