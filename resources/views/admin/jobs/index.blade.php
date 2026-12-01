@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle('Job Openings')}}</title>
@endsection

@section('contents')
<div class="content-header row">
    <div class="content-header-left col-md-7 col-12 mb-2">
        <h3 class="content-header-title mb-0">Job Openings</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Job Openings</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-5 col-12 mb-2 text-md-right">
        <a href="{{route('admin.jobsCreate')}}" class="btn btn-success"><i class="fas fa-plus"></i> New Job Opening</a>
    </div>
</div>

<div class="content-body">
    @include(adminTheme().'alerts')
    <div class="alert alert-warning">Publish only verified vacancies with real employer, salary and contract details. Published jobs appear on the website’s Opportunities page and on the destination page until the application deadline.</div>

    <div class="card">
        <div class="card-body">
            <form action="{{route('admin.jobs')}}" class="row">
                <div class="col-md-5 mb-1"><input type="text" name="search" value="{{request('search')}}" class="form-control" placeholder="Job title or employer"></div>
                <div class="col-md-5 mb-1">
                    <select name="destination" class="form-control">
                        <option value="">All destinations</option>
                        @foreach(config('united.destinations') as $d)<option @selected(request('destination') == $d['name'])>{{$d['name']}}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-1"><button class="btn btn-success btn-block">Filter</button></div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-bordered mb-0">
                <thead><tr><th>Job</th><th>Destination</th><th>Employer</th><th>Salary</th><th>Deadline</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($jobs as $job)
                    <tr>
                        <td><strong>{{$job->title}}</strong>@if($job->category)<br><small class="text-muted">{{$job->category}}</small>@endif</td>
                        <td>{{$job->destination}}@if($job->city), {{$job->city}}@endif</td>
                        <td>{{$job->employer}}</td>
                        <td>{{$job->salary}}</td>
                        <td>{{$job->deadline?->format('d M Y') ?? '—'}}</td>
                        <td>
                            @if(!$job->is_published)<span class="badge badge-secondary">Draft</span>
                            @elseif($job->isClosed())<span class="badge badge-warning">Closed</span>
                            @else<span class="badge badge-success">Live</span>@endif
                        </td>
                        <td class="text-nowrap">
                            <a href="{{route('admin.jobsEdit', $job)}}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{route('admin.jobsDelete', $job)}}" method="post" class="d-inline" onsubmit="return confirm('Delete this job opening?')">@csrf<button class="btn btn-sm btn-outline-danger">Delete</button></form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-3">No job openings yet. <a href="{{route('admin.jobsCreate')}}">Add the first one</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-1">{{$jobs->links('pagination::bootstrap-4')}}</div>
    </div>
</div>
@endsection
