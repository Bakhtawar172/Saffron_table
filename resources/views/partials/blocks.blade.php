@foreach(\App\Support\Cms::blocks($page, $pos) as $b)
<section class="cms-block cms-{{ $b->style }} cms-al-{{ $b->align }}"><div class="hm-wrap">
@if($b->title)<h2 class="hm-h2">{{ $b->title }}</h2>@endif
<div class="cms-body">{!! \App\Support\Cms::fixLinks($b->body ?? '') !!}</div></div></section>
@endforeach
