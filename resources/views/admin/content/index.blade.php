@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle('Website Content')}}</title>
@endsection

@section('contents')
<div class="content-header row">
    <div class="content-header-left col-md-7 col-12 mb-2">
        <h3 class="content-header-title mb-0">Website Content</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Website Content</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-5 col-12 mb-2 text-md-right">
        <a href="{{route('admin.jobs')}}" class="btn btn-primary"><i class="fas fa-briefcase"></i> Job Openings</a>
        <a href="{{route('admin.inquiries')}}" class="btn btn-outline-primary"><i class="fas fa-inbox"></i> Inquiries</a>
    </div>
</div>

<div class="content-body">
    @include(adminTheme().'alerts')
    <p class="text-muted">Edit the text, images and lists shown on the website. Changes go live as soon as you save. Sections marked <span class="badge badge-success">Edited</span> differ from the original blueprint content.</p>

    @foreach($groups as $group => $keys)
    <h5 class="mt-2 mb-1 text-uppercase" style="letter-spacing:.08em">{{$group}}</h5>
    <div class="row">
        @foreach($keys as $k)
        @php($s = $sections[$k])
        <div class="col-xl-3 col-lg-4 col-md-6">
            <a href="{{route('admin.contentEdit', $k)}}" class="card" style="display:block;color:inherit">
                <div class="card-body d-flex align-items-center" style="gap:14px">
                    <span style="width:46px;height:46px;border-radius:12px;background:#eef4fb;color:#0752B0;display:inline-flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0"><i class="fas {{$s['icon']}}"></i></span>
                    <div style="min-width:0">
                        <strong class="d-block">{{$s['title']}}</strong>
                        <small class="text-muted">
                            {{$s['type'] === 'list' ? count(config('united.'.$k, [])).' items' : 'Settings'}}
                            @if(isset($edited[$k]))<span class="badge badge-success ml-1">Edited</span>@endif
                        </small>
                    </div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endforeach
</div>
@endsection
