@extends('layouts.admin')
@section('content')
@php use App\Support\Cms; use App\Support\Site; $groups = []; foreach ($fields as $k => $f) { $groups[$f[3]][$k] = $f; } @endphp
@if(session('msg'))<p class="ok">{{ session('msg') }}</p>@endif
<h1>Page Texts &amp; Logo</h1>
<p style="color:#a3adb8;max-width:680px">Change the words, buttons, logo and images of the website. Leave a box empty to use the original text. Slideshow, text blocks, banners and FAQ have their own pages in the left menu.</p>
<form method="post" action="{{ url('admin/content') }}" enctype="multipart/form-data" style="max-width:700px">@csrf
@foreach($groups as $g => $list)
<h2 style="margin:30px 0 8px;font-size:18px;color:#d8b477">{{ $g }}</h2>
@foreach($list as $k => [$label, $type, $def])
  @php $cur = trim(Site::setting($k)); @endphp
  <label>{{ $label }}
  @if($type === 'area')<textarea name="s_{{ $k }}" rows="5" placeholder="{{ \Illuminate\Support\Str::limit($def, 120) }}">{{ $cur }}</textarea>
  @elseif($type === 'check')<input type="checkbox" name="s_{{ $k }}" value="1" style="width:auto" @checked($cur === '1')>
  @elseif($type === 'file')<input type="file" name="f_{{ $k }}" accept="image/*">@if($cur !== '')<img class="th" src="{{ Cms::img($cur) }}" style="max-height:70px"><span style="font-size:12px"><input type="checkbox" name="clear_{{ $k }}" value="1" style="width:auto"> remove image (use original)</span>@endif
  @else<input name="s_{{ $k }}" value="{{ $cur }}" placeholder="{{ $def }}">
  @endif
  </label>
@endforeach
@endforeach
<p><button class="pill solid">SAVE ALL</button></p></form>
@endsection
