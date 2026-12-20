@extends('layouts.admin')
@section('content')
@php use App\Support\Cms; @endphp
@if(session('msg'))<p class="ok">{{ session('msg') }}</p>@endif
<h1>{{ $ttl }}</h1>
@if($mode === 'form')
<form method="post" action="{{ url('admin/crud') }}?t={{ $t }}{{ $id ? '&id='.$id : '' }}" enctype="multipart/form-data" style="max-width:560px">@csrf
@foreach($F as $k => $ty)
  @php $val = $r[$k] ?? ''; @endphp
  <label>{{ $k === 'category_id' ? 'Category' : ucfirst(str_replace('_', ' ', $k)) }}
  @if($ty === 'rich')<input type="hidden" name="{{ $k }}" class="rich-val" value="{{ $val }}"><div class="rich-bar"><button type="button" data-c="bold"><b>B</b></button><button type="button" data-c="italic"><i>I</i></button><button type="button" data-c="underline"><u>U</u></button><button type="button" data-c="formatBlock" data-v="h2">Big title</button><button type="button" data-c="formatBlock" data-v="h3">Sub title</button><button type="button" data-c="formatBlock" data-v="p">Normal</button><button type="button" data-c="insertUnorderedList">• List</button><button type="button" data-c="justifyCenter">Center</button><button type="button" data-c="justifyLeft">Left</button><button type="button" data-link="1">Link</button><label class="rich-col">Colour <input type="color" data-c="foreColor" value="#d8b477" style="width:34px;height:26px;padding:0"></label><button type="button" data-c="removeFormat">Clear</button></div><div class="rich-ed" contenteditable="true">{!! $val !!}</div>
  @elseif(str_starts_with($ty, 'sel:'))@php $opts = explode('|', substr($ty, 4)); @endphp<select name="{{ $k }}">@foreach($opts as $o)<option value="{{ $o }}" @selected(($r[$k] ?? $opts[0]) === $o)>{{ ucfirst(str_replace('_', ' ', $o)) }}</option>@endforeach</select>
  @elseif($ty === 'area')<textarea name="{{ $k }}">{{ $val }}</textarea>
  @elseif($ty === 'check')<input type="checkbox" name="{{ $k }}" value="1" style="width:auto" @checked(($r[$k] ?? ($k === 'active')))>
  @elseif($ty === 'file')<input type="hidden" name="old_{{ $k }}" value="{{ $val }}"><input type="file" name="{{ $k }}" accept="image/*">@if($val)<img class="th" src="{{ Cms::img($val) }}">@endif
  @elseif($ty === 'scat')<select name="{{ $k }}" required><option value="">-- Choose category --</option>@foreach($scats as $c)<option value="{{ $c['id'] }}" @selected(($r[$k] ?? 0) == $c['id'])>{{ $c['name'] }}</option>@endforeach</select>
  @elseif($ty === 'cat')<select name="{{ $k }}" required><option value="">-- Choose category --</option>@foreach($cats as $c)<option value="{{ $c['id'] }}" @selected(($r[$k] ?? 0) == $c['id'])>{{ $c['name'] }}</option>@endforeach</select>
  @else<input name="{{ $k }}" value="{{ $val }}"@if($ty === 'num') type="number" step="0.01"@endif>
  @endif
  </label>
@endforeach
<button class="pill solid">SAVE</button> <a class="pill" href="{{ url('admin/crud') }}?t={{ $t }}">CANCEL</a></form>
@if(in_array('rich', $F, true))
<style>.rich-bar{display:flex;flex-wrap:wrap;gap:6px;margin:6px 0}.rich-bar button{background:#222830;color:#fff;border:1px solid #39424c;border-radius:6px;padding:5px 9px;cursor:pointer;font-size:12px}.rich-col{display:flex;align-items:center;gap:5px;font-size:12px;color:#a3adb8}.rich-ed{min-height:180px;background:#0b0e12;border:1px solid #39424c;border-radius:8px;padding:12px;color:#f5f6f7;line-height:1.5;outline:none}.rich-ed:focus{border-color:#d8b477}.rich-ed h2,.rich-ed h3{margin:.4em 0}</style>
<script>
document.querySelectorAll('.rich-ed').forEach(function(ed){
  var bar=ed.previousElementSibling, hid=bar.previousElementSibling;
  bar.addEventListener('mousedown',function(e){if(e.target.tagName!=='INPUT')e.preventDefault()});
  bar.querySelectorAll('button').forEach(function(b){b.addEventListener('click',function(){
    ed.focus();
    if(b.dataset.link){var u=prompt('Link address (https://… or /menu)');if(u)document.execCommand('createLink',false,u);return}
    document.execCommand(b.dataset.c,false,b.dataset.v||null);
  })});
  var col=bar.querySelector('input[type=color]');col.addEventListener('input',function(){ed.focus();document.execCommand('foreColor',false,col.value)});
  ed.closest('form').addEventListener('submit',function(){hid.value=ed.innerHTML});
});
</script>
@endif
@else
@php $names = isset($F['category_id']) ? \Illuminate\Support\Facades\DB::table($t === 'items' ? 'categories' : 'sweet_categories')->pluck('name', 'id') : null; @endphp
<p><a class="pill solid" href="{{ url('admin/crud') }}?t={{ $t }}&new=1">+ ADD NEW</a></p>
<table><tr>@if(isset($F['image']))<th></th>@endif @foreach($cols as $c)<th>{{ ucfirst($c) }}</th>@endforeach @if($names)<th>Category</th>@endif<th></th></tr>
@foreach($rows as $r)
<tr>@if(isset($F['image']))<td>@if($r['image'])<img class="th" src="{{ Cms::img($r['image']) }}">@endif</td>@endif
@foreach($cols as $c)<td>{{ $r[$c] }}</td>@endforeach
@if($names)<td>{{ $names[$r['category_id']] ?? 'No category' }}</td>@endif
<td><a class="pill sm" href="{{ url('admin/crud') }}?t={{ $t }}&id={{ $r['id'] }}">Edit</a><form method="post" action="{{ url('admin/crud') }}?t={{ $t }}" style="display:inline" onsubmit="return confirm('Delete?')">@csrf<button class="pill sm" name="del" value="{{ $r['id'] }}">Delete</button></form></td></tr>
@endforeach</table>
@endif
@endsection
