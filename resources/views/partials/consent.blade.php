<div id="cc" hidden role="dialog" aria-label="Cookie consent" style="position:fixed;left:16px;right:16px;bottom:16px;z-index:100;max-width:640px;margin:0 auto;background:#fff;color:#111;border:1px solid #ccc;border-radius:12px;padding:16px;font:14px/1.5 Arial,sans-serif;box-shadow:0 8px 30px #0006">
<p style="margin:0 0 12px;font-size:14px">We use necessary cookies for login and your cart. With your permission we also use analytics cookies. <a href="{{ url('privacy') }}" style="color:#111;text-decoration:underline">Privacy Policy</a></p>
<button type="button" data-cc="yes" style="padding:9px 18px;border:1px solid #111;border-radius:8px;background:#111;color:#fff;cursor:pointer">Accept</button>
<button type="button" data-cc="no" style="padding:9px 18px;border:1px solid #111;border-radius:8px;background:#fff;color:#111;cursor:pointer">Reject</button></div>
<script>
(function(){
  var box=document.getElementById('cc'), id=@json(config('services.ga.id')), choice=null;
  try{choice=localStorage.getItem('cc')}catch(e){}
  function analytics(){
    if(!id)return;
    var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+id;document.head.appendChild(s);
    window.dataLayer=window.dataLayer||[];window.gtag=function(){dataLayer.push(arguments)};gtag('js',new Date());gtag('config',id);
  }
  if(choice==='yes')analytics(); else if(!choice)box.hidden=false;
  box.querySelectorAll('[data-cc]').forEach(function(b){b.onclick=function(){
    try{localStorage.setItem('cc',b.dataset.cc)}catch(e){}
    box.hidden=true; if(b.dataset.cc==='yes')analytics();
  }});
})();
</script>
