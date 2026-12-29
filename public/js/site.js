var fa=function(n){return String(n).replace(/\d/g,function(d){return "۰۱۲۳۴۵۶۷۸۹"[d]})};
var CFG=window.SHAHDIN||{};
var CSRF=(document.querySelector('meta[name="csrf-token"]')||{}).content||"";

/* sliders: peek + snap + dots + counter + arrows */
document.querySelectorAll("[data-slider]").forEach(function(slider){
  var track=slider.querySelector(".track"), items=[].slice.call(track.children);
  var dotsBox=slider.querySelector(".dots"), counter=slider.querySelector(".counter");
  var prev=slider.querySelector(".prev"), next=slider.querySelector(".next");
  if(!items.length)return;
  if(dotsBox)items.forEach(function(_,i){
    var d=document.createElement("button");d.type="button";d.className="dot";d.setAttribute("aria-label","اسلاید "+fa(i+1));
    d.innerHTML="<i></i>";d.addEventListener("click",function(){go(i)});dotsBox.appendChild(d);
  });
  var dots=dotsBox?[].slice.call(dotsBox.children):[];
  function step(){return items.length>1?Math.abs(items[1].offsetLeft-items[0].offsetLeft):track.clientWidth}
  function idx(){return Math.min(items.length-1,Math.max(0,Math.round(Math.abs(track.scrollLeft)/step())))}
  function go(i){track.scrollTo({left:-i*step(),behavior:"smooth"})}
  function sync(){var i=idx();dots.forEach(function(d,j){d.classList.toggle("on",j===i)});
    if(counter)counter.textContent=fa(i+1)+" از "+fa(items.length)}
  var t;track.addEventListener("scroll",function(){clearTimeout(t);t=setTimeout(sync,60)},{passive:true});
  if(prev)prev.addEventListener("click",function(){go(Math.max(0,idx()-1))});
  if(next)next.addEventListener("click",function(){go(Math.min(items.length-1,idx()+1))});
  slider._go=function(d){go(Math.min(items.length-1,Math.max(0,idx()+d)))};
  sync();
});
var deal=document.getElementById("dealSlider");
var dealPrev=document.querySelector("[data-deal-prev]"), dealNext=document.querySelector("[data-deal-next]");
if(deal&&dealPrev&&dealNext){
  dealPrev.addEventListener("click",function(){deal._go(-1)});
  dealNext.addEventListener("click",function(){deal._go(1)});
}

/* countdown to end of current week (Friday 23:59) */
function pad(n){return fa(String(n).padStart(2,"0"))}
function tick(){
  if(!document.getElementById("cdD"))return;
  var now=new Date(), end=new Date(now); end.setHours(23,59,59,999);
  end.setDate(end.getDate()+((5-end.getDay()+7)%7||7));
  var s=Math.max(0,Math.floor((end-now)/1000));
  document.getElementById("cdD").textContent=fa(Math.floor(s/86400));
  document.getElementById("cdH").textContent=pad(Math.floor(s%86400/3600));
  document.getElementById("cdM").textContent=pad(Math.floor(s%3600/60));
  document.getElementById("cdS").textContent=pad(s%60);
}
tick();setInterval(tick,1000);

/* cart + toast */
var cart=CFG.cartCount||0;
var toast=document.getElementById("toast"), toastText=document.getElementById("toastText"), toastT;
function showToast(msg){
  if(!toast)return;
  toastText.textContent=msg;toast.classList.add("show");
  clearTimeout(toastT);toastT=setTimeout(function(){toast.classList.remove("show")},2600);
}
function setCart(n){
  cart=n;
  document.querySelectorAll(".cartBadge").forEach(function(b){
    b.textContent=fa(cart);b.classList.toggle("on",cart>0);
  });
}
document.querySelectorAll("[data-add]").forEach(function(btn){
  btn.addEventListener("click",function(){
    if(btn.classList.contains("done")||btn.disabled)return;
    var url=btn.getAttribute("data-url");
    if(!url)return;
    fetch(url,{
      method:"POST",
      headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":CSRF},
      body:JSON.stringify({qty:1})
    }).then(function(r){if(!r.ok)throw new Error();return r.json()}).then(function(data){
      setCart(data.count);
      var label=btn.querySelector("span")||btn, old=label.textContent;
      btn.classList.add("done");label.textContent="افزوده شد";
      showToast(data.message||"به سبد خرید اضافه شد");
      setTimeout(function(){btn.classList.remove("done");label.textContent=old},2200);
    }).catch(function(){showToast("افزودن به سبد خرید انجام نشد؛ دوباره تلاش کنید.")});
  });
});
var bbCart=document.getElementById("bbCart");
if(bbCart)bbCart.addEventListener("click",function(e){
  if(cart<=0){e.preventDefault();showToast("سبد خرید شما خالی است");}
});

/* drawer + search + newsletter */
var drawer=document.getElementById("drawer");
function setDrawer(o){if(!drawer)return;drawer.classList.toggle("open",o);drawer.setAttribute("aria-hidden",String(!o))}
var burger=document.getElementById("burger");
if(burger)burger.addEventListener("click",function(){setDrawer(true)});
var drawerX=document.getElementById("drawerX");
if(drawerX)drawerX.addEventListener("click",function(){setDrawer(false)});
var scrim=document.getElementById("scrim");
if(scrim)scrim.addEventListener("click",function(){setDrawer(false)});
if(drawer)drawer.querySelectorAll("a").forEach(function(a){a.addEventListener("click",function(){setDrawer(false)})});

var sRow=document.getElementById("searchRow"), sIn=document.getElementById("searchInput");
var searchBtn=document.getElementById("searchBtn");
if(searchBtn&&sRow){
  searchBtn.addEventListener("click",function(){
    sRow.classList.toggle("open");if(sRow.classList.contains("open"))sIn.focus();
  });
}
function doSearch(){
  var q=(sIn.value||"").trim();if(!q)return;
  window.location.href=CFG.searchUrl+"?q="+encodeURIComponent(q);
}
var searchGo=document.getElementById("searchGo");
if(searchGo)searchGo.addEventListener("click",doSearch);
if(sIn)sIn.addEventListener("keydown",function(e){if(e.key==="Enter"){e.preventDefault();doSearch();}});

var newsForm=document.getElementById("newsForm");
if(newsForm)newsForm.addEventListener("submit",function(e){
  e.preventDefault();
  var email=newsForm.querySelector('input[name="email"]').value.trim();
  fetch(CFG.newsletterUrl,{
    method:"POST",
    headers:{"Content-Type":"application/json","Accept":"application/json","X-CSRF-TOKEN":CSRF},
    body:JSON.stringify({email:email})
  }).then(function(r){return r.json().then(function(d){return {ok:r.ok,data:d}})}).then(function(res){
    if(!res.ok){
      var msg=(res.data&&res.data.errors&&res.data.errors.email&&res.data.errors.email[0])||(res.data&&res.data.message)||"ثبت ایمیل انجام نشد.";
      showToast(msg);return;
    }
    newsForm.style.display="none";
    var ok=document.getElementById("newsOk"), okText=document.getElementById("newsOkText");
    if(okText)okText.textContent=res.data.message||CFG.newsletterSuccess;
    if(ok)ok.style.display="flex";
  }).catch(function(){showToast("ارتباط با سرور برقرار نشد.")});
});
