{{--
    One editor field.
    @param string $name   input name (e.g. fields[title] or rows[3][title])
    @param array  $def    field schema from config/united_admin.php
    @param mixed  $value  current value
    @param string $uid    unique id for label/for
--}}
@php($required = !empty($def['required']))
<div class="form-group {{in_array($def['type'], ['textarea', 'lines', 'image']) ? 'col-md-12' : 'col-md-6'}}">
    <label for="{{$uid}}" class="font-weight-bold">{{$def['label']}} @if($required)<span class="text-danger">*</span>@endif</label>

    @switch($def['type'])
        @case('textarea')
            <textarea id="{{$uid}}" name="{{$name}}" rows="3" class="form-control">{{$value}}</textarea>
            @break

        @case('lines')
            <textarea id="{{$uid}}" name="{{$name}}" rows="4" class="form-control" placeholder="One item per line">{{is_array($value) ? implode("\n", $value) : $value}}</textarea>
            @break

        @case('select')
            <select id="{{$uid}}" name="{{$name}}" class="form-control">
                <option value="">— Select —</option>
                @foreach(config('united.'.$def['options'], []) as $optKey => $opt)
                <option value="{{$optKey}}" @selected($value == $optKey)>{{$opt['name'] ?? $optKey}}</option>
                @endforeach
            </select>
            @break

        @case('icon')
            <div class="input-group">
                <div class="input-group-prepend"><span class="input-group-text ut-icon-preview" style="width:46px;justify-content:center"><i class="fas {{$value}}"></i></span></div>
                <input id="{{$uid}}" type="text" name="{{$name}}" value="{{$value}}" class="form-control ut-icon-input" placeholder="e.g. fa-passport" />
            </div>
            <small class="text-muted">Font Awesome 5 icon name. <a href="https://fontawesome.com/v5/search?m=free&s=solid" target="_blank" rel="noopener">Browse icons</a></small>
            @break

        @case('image')
            <div class="d-flex align-items-center" style="gap:16px">
                <img src="{{$value ? asset($value) : ''}}" alt="" class="ut-image-preview" style="width:120px;height:86px;object-fit:cover;border-radius:8px;border:1px solid #e3ebf3;background:#f5f7fa;{{$value ? '' : 'display:none'}}" />
                <div class="flex-grow-1">
                    <input type="hidden" name="{{$name}}" value="{{$value}}" />
                    <input id="{{$uid}}" type="file" name="{{$fileName}}" accept="image/jpeg,image/png,image/webp" class="form-control-file ut-image-input" />
                    <small class="text-muted d-block mt-1">JPG, PNG or WebP, up to 4 MB. Leave empty to keep the current image.</small>
                </div>
            </div>
            @break

        @default
            <input id="{{$uid}}" type="text" name="{{$name}}" value="{{$value}}" class="form-control" />
    @endswitch
</div>
