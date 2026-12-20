@extends('layouts.app')
@section('content')
<style>
/* SAFFRON TABLE menu: horizontal category navigation inspired by the supplied reference */
body{background:#080808;color:#f7f7f7}
.menu-shell{max-width:1500px;margin:0 auto;padding:34px 30px 80px}
.menu-intro{display:flex;align-items:end;justify-content:space-between;gap:20px;margin:0 0 24px}
.menu-intro h1{font-size:clamp(34px,4vw,54px);margin:0 0 7px;text-transform:none;letter-spacing:-1px;font-weight:700}
.menu-intro p{margin:0;color:#aaa;font-size:15px}
.menu-actions{display:flex;align-items:center;gap:12px}
.menu-search{display:flex;gap:8px;width:min(360px,42vw)}
.menu-search input{min-width:0;border:1px solid #3b3b3b;border-radius:10px;background:#151515;color:#fff;padding:12px 15px}
.menu-search button{border:1px solid #555;background:#f5f5f5;color:#111;border-radius:10px;padding:0 18px;font-weight:700;cursor:pointer}
.menu-cart{border:1px solid #4a4a4a;border-radius:10px;padding:11px 15px;white-space:nowrap;font-weight:700}
.menu-cart:hover{border-color:#d8b477;color:#e6c48e}
.category-bar{display:flex;align-items:center;gap:14px;overflow-x:auto;white-space:nowrap;padding:25px 0 26px;margin:0 -30px 34px;padding-left:30px;padding-right:30px;background:#171717;border-top:1px solid #242424;border-bottom:1px solid #292929;scrollbar-width:thin;scrollbar-color:#555 #171717}
.category-bar a{display:inline-flex;align-items:center;justify-content:center;min-height:60px;padding:0 25px;border:1px solid #414141;border-radius:10px;color:#f3f3f3;background:#171717;font-size:17px;font-weight:650;transition:.18s}
.category-bar a:hover{border-color:#b99a68;color:#e8c991}
.category-bar a.active{background:#fff;color:#151515;border-color:#fff}
.menu-grid + .menu-section-head{margin-top:48px}
.menu-section-head{border-bottom:1px solid #292929;padding-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:15px;margin:0 0 22px}
.menu-section-head h2{font-size:clamp(28px,3vw,42px);text-align:left;text-transform:none;font-weight:700;letter-spacing:-.5px;margin:0}
.menu-section-head span{color:#aaa;font-size:14px}
.menu-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
.menu-item{background:#121212;border:1px solid #2b2b2b;border-radius:15px;overflow:hidden;min-width:0;transition:transform .2s,border-color .2s}
.menu-item:hover{transform:translateY(-3px);border-color:#5a5141}
.menu-item .food-image{display:block;width:100%;height:165px;background:#1d1d1d;overflow:hidden}
.menu-item .food-image img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .35s}
.menu-item:hover .food-image img{transform:scale(1.035)}
.menu-item-body{padding:19px 20px 21px}
.menu-item-title{display:flex;justify-content:space-between;gap:12px;align-items:start}
.menu-item h3{font-size:21px;line-height:1.25;margin:0 0 9px;font-weight:700}
.menu-item h3 a:hover{color:#e7c58e}
.menu-price{color:#e7c58e;font-weight:800;white-space:nowrap;font-size:16px}
.menu-description{color:#aaa;font-size:14px;line-height:1.55;min-height:43px;margin:0 0 14px}
.menu-rating{font-size:13px;color:#e8c27f;margin:0 0 10px}
.menu-rating small{color:#999}
.menu-item-footer{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:13px}
.menu-add{border:0;border-radius:9px;padding:11px 17px;background:#f3f3f3;color:#111;font-weight:800;cursor:pointer}
.menu-add:hover{background:#e6c58f}
.menu-details{font-size:13px;color:#bbb;text-decoration:underline;text-underline-offset:3px}
.menu-notice{padding:14px 17px;background:#17251b;border:1px solid #36533d;border-radius:10px;color:#cfe5d2;margin-bottom:20px}
.menu-empty{border:1px dashed #494949;border-radius:15px;text-align:center;padding:50px 20px;color:#bbb}
@media(max-width:950px){.menu-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.menu-intro{align-items:start;flex-direction:column}.menu-actions{width:100%}.menu-search{width:min(450px,100%)}}
@media(max-width:600px){.menu-item .food-image{height:155px}.menu-shell{padding:25px 16px 55px}.category-bar{margin-left:-16px;margin-right:-16px;padding-left:16px;padding-right:16px;gap:9px;padding-top:17px;padding-bottom:17px}.category-bar a{min-height:49px;padding:0 17px;font-size:14px}.menu-grid{grid-template-columns:1fr;gap:17px}.menu-item .food-image{height:220px}.menu-actions{align-items:stretch}.menu-search{flex:1;width:auto}.menu-cart{padding:11px}.menu-section-head{align-items:end}.menu-section-head h2{font-size:29px}}
.site a.menu-add{color:#111}
</style>
<section class="menu-shell">
  <div class="menu-intro">
    <div><h1>Explore our menu</h1><p>Freshly prepared favourites, made to be shared.</p></div>
    <div class="menu-actions">
      <form class="menu-search" method="get" action="{{ url('menu') }}">
        @if($category)<input type="hidden" name="c" value="{{ $category }}">@endif
        <input type="search" name="q" value="{{ $search }}" placeholder="Search dishes...">
        <button type="submit">Search</button>
      </form>
      <a class="menu-cart" href="{{ url('cart') }}">Cart · {{ array_sum(session('cart', [])) }}</a>
    </div>
  </div>

  <nav class="category-bar" aria-label="Menu categories">
    <a href="{{ url('menu') }}" class="{{ $category === 0 ? 'active' : '' }}">All</a>
    @foreach($cats as $cat)
      <a href="{{ url('menu') }}?c={{ $cat->id }}" class="{{ $category === (int) $cat->id ? 'active' : '' }}">{{ $cat->name }}</a>
    @endforeach
  </nav>

  @if(session('added'))<div class="menu-notice">Added to your cart. <a href="{{ url('cart') }}"><u>View cart</u></a></div>@endif
  @php
    if ($category) {
        $groups = [$currentName => $items];
    } else {
        $byCat = $items->groupBy('category_id');
        $groups = [];
        foreach ($cats as $cat) {
            if ($byCat->has($cat->id)) $groups[$cat->name] = $byCat[$cat->id];
        }
        $other = $items->whereNotIn('category_id', $cats->pluck('id')->all());
        if ($other->isNotEmpty()) $groups['Other'] = $other;
    }
  @endphp

  @if($items->isEmpty())
    <div class="menu-empty"><h3>No dishes found</h3><p>Try another category or search term.</p><a href="{{ url('menu') }}" class="pill">Show all dishes</a></div>
  @else
    @foreach($groups as $groupName => $groupItems)
    <div class="menu-section-head">
      <h2>{{ $groupName }}</h2>
      <span>{{ count($groupItems) }} {{ count($groupItems) === 1 ? 'item' : 'items' }}</span>
    </div>
    <div class="menu-grid">
      @foreach($groupItems as $item)
        <article class="menu-item">
          <a class="food-image" href="{{ url('item/'.$item->id) }}">{!! \App\Support\Site::pic($item->image, 'food-photo', $item->name) !!}</a>
          <div class="menu-item-body">
            <div class="menu-item-title">
              <h3><a href="{{ url('item/'.$item->id) }}">{{ $item->name }}</a></h3>
              <span class="menu-price">Rs. {{ number_format($item->price) }}</span>
            </div>
            @if($ratings->has($item->id))
              <div class="menu-rating">{{ str_repeat('★', (int) round($ratings[$item->id]->avg_rating)) }} <small>({{ $ratings[$item->id]->review_count }} reviews)</small></div>
            @endif
            <p class="menu-description">{{ $item->description }}</p>
            <div class="menu-item-footer">
              <a class="menu-details" href="{{ url('item/'.$item->id) }}">View details</a>
              <form method="post" action="{{ url('cart/add') }}">@csrf<input type="hidden" name="id" value="{{ $item->id }}"><button class="menu-add" type="submit">Add to cart +</button></form>
            </div>
          </div>
        </article>
      @endforeach
    </div>
    @endforeach
  @endif
</section>
@endsection
