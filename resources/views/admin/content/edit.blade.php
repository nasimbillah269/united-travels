@extends(adminTheme().'layouts.app')
@section('title')
<title>{{websiteTitle($section['title'])}}</title>
@endsection

@php($isList = $section['type'] === 'list')
@php($fields = $section['fields'])
@php($titleField = collect($fields)->keys()->first(fn ($f) => in_array($fields[$f]['type'], ['text']) && !in_array($f, ['slug', 'key', 'flag', 'url'])))
@if($isList)
    @php($rows = old('rows') ? array_values(old('rows')) : $rows)
@endif

@push('css')
<style>
    .ut-row { border: 1px solid #e3ebf3; border-radius: 10px; margin-bottom: 12px; background: #fff; }
    .ut-row > summary { list-style: none; cursor: pointer; padding: 12px 16px; display: flex; align-items: center; gap: 12px; font-weight: 600; }
    .ut-row > summary::-webkit-details-marker { display: none; }
    .ut-row[open] > summary { border-bottom: 1px solid #e3ebf3; background: #f8fafc; border-radius: 10px 10px 0 0; }
    .ut-row__num { width: 28px; height: 28px; border-radius: 50%; background: #06294D; color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0; }
    .ut-row__title { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .ut-row__tools .btn { padding: 4px 9px; }
    .ut-row__body { padding: 16px 16px 4px; }
</style>
@endpush

@section('contents')
<div class="content-header row">
    <div class="content-header-left col-md-7 col-12 mb-2">
        <h3 class="content-header-title mb-0"><i class="fas {{$section['icon']}}"></i> {{$section['title']}}</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{route('admin.content')}}">Website Content</a></li>
                    <li class="breadcrumb-item active">{{$section['title']}}</li>
                </ol>
            </div>
        </div>
    </div>
    <div class="content-header-right col-md-5 col-12 mb-2 text-md-right">
        <a href="{{url('/')}}" target="_blank" class="btn btn-outline-primary"><i class="fas fa-external-link-alt"></i> View website</a>
    </div>
</div>

<div class="content-body">
    @include(adminTheme().'alerts')
    @if(session('content_errors'))
    <div class="alert alert-danger">
        <strong>Nothing was saved. Please fix:</strong>
        <ul class="mb-0 mt-1">@foreach(session('content_errors') as $e)<li>{{$e}}</li>@endforeach</ul>
        <small>Images chosen before this error must be selected again.</small>
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <p class="mb-1">{{$section['help'] ?? ''}}</p>
            <small class="text-muted">
                @if($edited)
                    Last edited {{$edited->diffForHumans()}}. Use “Restore default” to go back to the original blueprint content.
                @else
                    Currently showing the default content from the website blueprint.
                @endif
            </small>
        </div>
    </div>

    <form action="{{route('admin.contentUpdate', $key)}}" method="post" enctype="multipart/form-data" id="ut-content-form">
        @csrf

        @if(!$isList)
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        @foreach($fields as $field => $def)
                            @include(adminTheme().'content.field', ['name' => "fields[$field]", 'fileName' => "files[$field]", 'def' => $def, 'value' => old("fields.$field", $values[$field] ?? ''), 'uid' => "f-$field"])
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            <div id="ut-rows">
                @foreach($rows as $i => $row)
                <details class="ut-row" @if(old('rows')) open @endif>
                    <summary>
                        <span class="ut-row__num">{{$loop->iteration}}</span>
                        <span class="ut-row__title">{{$titleField ? ($row[$titleField] ?? '') : ''}}</span>
                        <span class="ut-row__tools">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-move="up" title="Move up"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-move="down" title="Move down"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-remove title="Remove"><i class="fas fa-trash"></i></button>
                        </span>
                    </summary>
                    <div class="ut-row__body"><div class="row">
                        @foreach($fields as $field => $def)
                            @include(adminTheme().'content.field', ['name' => "rows[$i][$field]", 'fileName' => "rows[$i][$field]", 'def' => $def, 'value' => $row[$field] ?? '', 'uid' => "r$i-$field"])
                        @endforeach
                    </div></div>
                </details>
                @endforeach
            </div>

            <template id="ut-row-template">
                <details class="ut-row" open>
                    <summary>
                        <span class="ut-row__num">+</span>
                        <span class="ut-row__title">New item</span>
                        <span class="ut-row__tools">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-move="up" title="Move up"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-move="down" title="Move down"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-remove title="Remove"><i class="fas fa-trash"></i></button>
                        </span>
                    </summary>
                    <div class="ut-row__body"><div class="row">
                        @foreach($fields as $field => $def)
                            @include(adminTheme().'content.field', ['name' => "rows[__I__][$field]", 'fileName' => "rows[__I__][$field]", 'def' => $def, 'value' => '', 'uid' => "r__I__-$field"])
                        @endforeach
                    </div></div>
                </details>
            </template>

            <button type="button" class="btn btn-outline-primary mb-2" id="ut-add-row"><i class="fas fa-plus"></i> Add item</button>
        @endif

        <div class="card">
            <div class="card-body d-flex flex-wrap justify-content-between" style="gap:10px">
                <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-save"></i> Save changes</button>
                @if($edited)
                <button type="submit" form="ut-reset-form" class="btn btn-outline-danger">Restore default</button>
                @endif
            </div>
        </div>
    </form>

    @if($edited)
    <form id="ut-reset-form" action="{{route('admin.contentReset', $key)}}" method="post" onsubmit="return confirm('Restore the default content for {{$section['title']}}? Your edits to this section will be removed.')">
        @csrf
    </form>
    @endif
</div>
@endsection

@push('js')
<script>
(function () {
    var form = document.getElementById('ut-content-form');

    // Live previews for icons and images
    form.addEventListener('input', function (e) {
        if (e.target.classList.contains('ut-icon-input')) {
            var i = e.target.closest('.input-group').querySelector('.ut-icon-preview i');
            i.className = 'fas ' + e.target.value.trim();
        }
        var row = e.target.closest('.ut-row');
        if (row && e.target.type === 'text') {
            var first = row.querySelector('.ut-row__body input[type=text]:not(.ut-icon-input)');
            if (first === e.target) { row.querySelector('.ut-row__title').textContent = e.target.value || 'New item'; }
        }
    });
    form.addEventListener('change', function (e) {
        if (e.target.classList.contains('ut-image-input') && e.target.files[0]) {
            var img = e.target.closest('.d-flex').querySelector('.ut-image-preview');
            img.src = URL.createObjectURL(e.target.files[0]);
            img.style.display = '';
        }
    });

    var rows = document.getElementById('ut-rows');
    if (!rows) { return; }

    function renumber() {
        Array.prototype.forEach.call(rows.children, function (row, i) {
            row.querySelector('.ut-row__num').textContent = i + 1;
        });
    }

    rows.addEventListener('click', function (e) {
        var btn = e.target.closest('button');
        if (!btn) { return; }
        var row = btn.closest('.ut-row');
        e.preventDefault();
        if (btn.hasAttribute('data-remove')) {
            if (confirm('Remove this item?')) { row.remove(); }
        } else if (btn.getAttribute('data-move') === 'up' && row.previousElementSibling) {
            rows.insertBefore(row, row.previousElementSibling);
        } else if (btn.getAttribute('data-move') === 'down' && row.nextElementSibling) {
            rows.insertBefore(row.nextElementSibling, row);
        }
        renumber();
    });

    document.getElementById('ut-add-row').addEventListener('click', function () {
        var html = document.getElementById('ut-row-template').innerHTML.replace(/__I__/g, 'n' + Date.now());
        rows.insertAdjacentHTML('beforeend', html);
        renumber();
        rows.lastElementChild.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
})();
</script>
@endpush
