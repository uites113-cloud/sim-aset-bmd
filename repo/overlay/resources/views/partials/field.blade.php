{{-- Parameter: name, label, [type=text|select|textarea|date|number], [value], [options], [col=6], [hint] --}}
@php
    $t = $type ?? 'text';
    $v = old($name, $value ?? '');
@endphp
<div class="col-md-{{ $col ?? 6 }}">
    <label class="form-label small fw-semibold mb-1">{{ $label }}</label>
    @if($t === 'select')
        <select name="{{ $name }}" class="form-select @error($name) is-invalid @enderror">
            <option value="">— pilih —</option>
            @foreach($options as $k => $o)
                <option value="{{ $k }}" @selected((string) $v === (string) $k)>{{ $o }}</option>
            @endforeach
        </select>
    @elseif($t === 'textarea')
        <textarea name="{{ $name }}" rows="{{ $rows ?? 2 }}" class="form-control @error($name) is-invalid @enderror">{{ $v }}</textarea>
    @else
        <input type="{{ $t }}" name="{{ $name }}" value="{{ $v }}" class="form-control @error($name) is-invalid @enderror">
    @endif
    @isset($hint)<div class="form-text">{{ $hint }}</div>@endisset
    @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
