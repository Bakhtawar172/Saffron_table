@php $slides = \App\Support\Cms::slides(); @endphp
@if(count($slides))
<section class="cms-slider" aria-roledescription="carousel" aria-label="Highlights">
  @foreach($slides as $i => $s)
  <div class="cms-slide {{ $i === 0 ? 'on' : '' }}">
    @if($s->image)<img src="{{ \App\Support\Cms::img($s->image) }}" alt="{{ $s->title }}" @if($i) loading="lazy" @endif>@endif
    <div class="cms-cap">
      @if($s->title)<h2>{{ $s->title }}</h2>@endif
      @if($s->subtitle)<p>{{ $s->subtitle }}</p>@endif
      @if($s->button_text)<a class="hm-pill" href="{{ \App\Support\Cms::link($s->button_url) }}">{{ $s->button_text }}</a>@endif
    </div>
  </div>
  @endforeach
  @if(count($slides) > 1)
  <button class="cms-nav prev" aria-label="Previous slide" type="button">‹</button><button class="cms-nav next" aria-label="Next slide" type="button">›</button>
  <div class="cms-dots">@foreach($slides as $i => $s)<button type="button" aria-label="Slide {{ $i + 1 }}" class="{{ $i === 0 ? 'on' : '' }}"></button>@endforeach</div>
  <script>
  (function(){var w=document.currentScript.parentNode,sl=w.querySelectorAll('.cms-slide'),dots=w.querySelectorAll('.cms-dots button'),i=0,t;
  function go(n){sl[i].classList.remove('on');dots[i].classList.remove('on');i=(n+sl.length)%sl.length;sl[i].classList.add('on');dots[i].classList.add('on')}
  function auto(){clearInterval(t);t=setInterval(function(){go(i+1)},5500)}
  w.querySelector('.prev').onclick=function(){go(i-1);auto()};w.querySelector('.next').onclick=function(){go(i+1);auto()};
  dots.forEach(function(d,n){d.onclick=function(){go(n);auto()}});
  var x0=null;w.addEventListener('touchstart',function(e){x0=e.touches[0].clientX},{passive:true});
  w.addEventListener('touchend',function(e){if(x0===null)return;var d=e.changedTouches[0].clientX-x0;if(Math.abs(d)>40){go(i+(d<0?1:-1));auto()}x0=null});
  w.addEventListener('mouseenter',function(){clearInterval(t)});w.addEventListener('mouseleave',auto);auto()})();
  </script>
  @endif
</section>
@endif
