@extends(adminTheme().'layouts.app')
@php
    $isNew = !$job->exists;
    $val = fn ($f) => old($f, $f === 'deadline' ? $job->deadline?->format('Y-m-d') : $job->$f);
    $text = function ($f, $label, $required = false, $type = 'text', $placeholder = '') use ($val, $errors) {
    return '<div class="form-group col-md-6"><label class="font-weight-bold" for="j-'.$f.'">'.e($label).($required ? ' <span class="text-danger">*</span>' : '').'</label>'
        .'<input id="j-'.$f.'" type="'.$type.'" name="'.$f.'" value="'.e($val($f)).'" placeholder="'.e($placeholder).'" class="form-control'.($errors->has($f) ? ' is-invalid' : '').'">'
        .($errors->has($f) ? '<div class="invalid-feedback">'.e($errors->first($f)).'</div>' : '').'</div>';
};
@endphp
@section('title')
<title>{{websiteTitle($isNew ? 'New Job Opening' : 'Edit Job Opening')}}</title>
@endsection


@section('contents')
<div class="content-header row">
    <div class="content-header-left col-md-7 col-12 mb-2">
        <h3 class="content-header-title mb-0">{{$isNew ? 'New Job Opening' : $job->title}}</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.jobs')}}">Job Openings</a></li>
                    <li class="breadcrumb-item active">{{$isNew ? 'New' : 'Edit'}}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    @include(adminTheme().'alerts')
    <form action="{{$isNew ? route('admin.jobsStore') : route('admin.jobsUpdate', $job)}}" method="post">
        @csrf
        <div class="card">
            <div class="card-header"><h4 class="card-title">Position</h4></div>
            <div class="card-body"><div class="row">
                {!! $text('title', 'Job title', true, 'text', 'e.g. Warehouse Worker') !!}
                <div class="form-group col-md-6">
                    <label class="font-weight-bold" for="j-destination">Destination country <span class="text-danger">*</span></label>
                    <select id="j-destination" name="destination" class="form-control {{$errors->has('destination') ? 'is-invalid' : ''}}">
                        <option value="">— Select —</option>
                        @foreach(config('united.destinations') as $d)<option @selected($val('destination') == $d['name'])>{{$d['name']}}</option>@endforeach
                    </select>
                    @error('destination')<div class="invalid-feedback">{{$message}}</div>@enderror
                </div>
                {!! $text('city', 'City') !!}
                <div class="form-group col-md-6">
                    <label class="font-weight-bold" for="j-category">Employment category</label>
                    <select id="j-category" name="category" class="form-control">
                        <option value="">— Select —</option>
                        @foreach(config('united.categories') as $c)<option @selected($val('category') == $c['name'])>{{$c['name']}}</option>@endforeach
                    </select>
                </div>
                {!! $text('employer', 'Verified employer', true) !!}
                {!! $text('vacancies', 'Number of vacancies', false, 'number') !!}
            </div></div>
        </div>

        <div class="card">
            <div class="card-header"><h4 class="card-title">Contract details</h4></div>
            <div class="card-body"><div class="row">
                {!! $text('salary', 'Contractual salary', true, 'text', 'e.g. PLN 4,300 / month (gross)') !!}
                {!! $text('working_hours', 'Working hours', false, 'text', 'e.g. 8 hours/day, 6 days/week') !!}
                {!! $text('contract_duration', 'Contract duration', false, 'text', 'e.g. 2 years, renewable') !!}
                {!! $text('accommodation', 'Accommodation', false, 'text', 'e.g. Provided by employer') !!}
                {!! $text('experience', 'Experience / qualifications', false) !!}
                {!! $text('deadline', 'Application deadline', false, 'date') !!}
                <div class="form-group col-md-12">
                    <label class="font-weight-bold" for="j-description">More details (optional)</label>
                    <textarea id="j-description" name="description" rows="5" class="form-control">{{$val('description')}}</textarea>
                </div>
                <div class="form-group col-md-12">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="j-pub" name="is_published" value="1" @checked($val('is_published'))>
                        <label class="custom-control-label" for="j-pub">Publish on the website (I have verified the employer and contract details)</label>
                    </div>
                </div>
            </div></div>
        </div>

        <div class="card"><div class="card-body">
            <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-save"></i> {{$isNew ? 'Create job opening' : 'Save changes'}}</button>
            <a href="{{route('admin.jobs')}}" class="btn btn-outline-secondary ml-1">Cancel</a>
        </div></div>
    </form>
</div>
@endsection
