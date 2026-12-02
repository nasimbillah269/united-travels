@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle('Inquiries')}}</title>
@endsection

@php($statuses = config('united.inquiry_statuses'))
@php($types = config('united.inquiry_types'))
@php($badge = ['new' => 'danger', 'reviewing' => 'warning', 'contacted' => 'info', 'processing' => 'primary', 'completed' => 'success', 'closed' => 'secondary'])

@section('contents')
<div class="content-header row">
    <div class="content-header-left col-md-6 col-12 mb-2">
        <h3 class="content-header-title mb-0">Website Inquiries</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Inquiries</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    @include(adminTheme().'alerts')

    <div class="row">
        @foreach($statuses as $key => $label)
        <div class="col-xl-2 col-md-4 col-6">
            <a href="{{route('admin.inquiries', ['status' => $key])}}" class="card text-center" style="display:block">
                <div class="card-body py-1">
                    <h3 class="mb-0 text-{{$badge[$key] ?? 'dark'}}">{{$counts[$key] ?? 0}}</h3>
                    <small class="text-muted">{{$label}}</small>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{route('admin.inquiries')}}" class="row">
                <div class="col-md-4 mb-1"><input type="text" name="search" value="{{request('search')}}" class="form-control" placeholder="Reference, name, mobile or email"></div>
                <div class="col-md-3 mb-1">
                    <select name="type" class="form-control">
                        <option value="">All types</option>
                        @foreach($types as $key => $label)<option value="{{$key}}" @selected(request('type') == $key)>{{$label}}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-1">
                    <select name="status" class="form-control">
                        <option value="">All statuses</option>
                        @foreach($statuses as $key => $label)<option value="{{$key}}" @selected(request('status') == $key)>{{$label}}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-1"><button class="btn btn-success btn-block">Filter</button></div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-content">
            <div class="table-responsive">
                <table class="table table-striped table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Mobile</th>
                            <th>Service / Destination</th>
                            <th>Status</th>
                            <th>Received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inquiries as $inquiry)
                        <tr>
                            <td><strong>{{$inquiry->reference}}</strong></td>
                            <td>{{$inquiry->typeLabel()}}</td>
                            <td>{{$inquiry->name}}</td>
                            <td><a href="tel:{{$inquiry->phone}}">{{$inquiry->phone}}</a></td>
                            <td>{{collect([$inquiry->service, $inquiry->destination, $inquiry->category])->filter()->implode(' · ') ?: '—'}}</td>
                            <td><span class="badge badge-{{$badge[$inquiry->status] ?? 'secondary'}}">{{$inquiry->statusLabel()}}</span></td>
                            <td>{{$inquiry->created_at->format('d M Y, h:i A')}}</td>
                            <td class="text-nowrap">
                                <a href="{{route('admin.inquiriesShow', $inquiry)}}" class="btn btn-sm btn-primary">Open</a>
                                <form action="{{route('admin.inquiriesDelete', $inquiry)}}" method="post" class="d-inline" onsubmit="return confirm('Delete inquiry {{$inquiry->reference}}? This cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete inquiry"><i class="fa fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">No inquiries found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-1">{{$inquiries->links('pagination::bootstrap-4')}}</div>
        </div>
    </div>
</div>
@endsection
