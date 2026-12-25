<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#120609">
<title>{{ $name }} | XVIII</title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:ital,opsz,wght@0,72,400;1,72,400&family=Great+Vibes&family=Montserrat:wght@500;600&display=swap">
<style>
*{box-sizing:border-box}html{scroll-behavior:smooth;background:#10070a;color:#fff2df;--gold:#e7c697;--line:#caa47470;--wine:#67051e}
body{margin:0;text-align:center;font:19px/1.6 Georgia,serif;overflow-x:hidden}
button,input,textarea{font:inherit;color:inherit}button,a{cursor:pointer;color:inherit;background:none;text-decoration:none;border:none}
:focus-visible{outline:3px solid #eab35d;outline-offset:4px}
h1,h2,h3,p{margin:0 auto;font-weight:400;text-wrap:balance}
h1,h2,h3,.number{font:400 clamp(44px,5.5vw,88px)/1.1 'Bodoni Moda','Times New Roman',serif;letter-spacing:-.045em}
h3{font-size:clamp(30px,3.2vw,48px)}
em,.pen{font:400 1.17em/1 'Great Vibes',Georgia,cursive;color:var(--gold);letter-spacing:0}
p{max-width:490px;margin:1em auto}
.tag,.action,.mb-button,nav,summary small,.mb-rsvp-card-caption{font:600 11px/1.7 Montserrat,Arial,sans-serif;text-transform:uppercase;letter-spacing:.24em;color:var(--gold)}
.action,.mb-button{display:inline-flex;align-items:center;justify-content:center;gap:16px;padding:15px 26px;border:1px solid #d6b183;background:linear-gradient(110deg,#450818,#8e102b,#400510);color:#fff2db;transition:.35s}
.action:hover,.mb-button:hover{box-shadow:0 0 33px #de395877;transform:translateY(-3px)}
section,header,footer{position:relative;isolation:isolate;overflow:hidden;padding:clamp(75px,9vw,145px) 6vw}
header,.stage{background:radial-gradient(ellipse at 50% 45%,#62081d99,transparent 68%),linear-gradient(90deg,#100309,#380813 50%,#100309)}
header{min-height:100svh;display:grid;align-content:center;padding:92px 6vw 72px}
nav{position:absolute;top:0;left:5%;right:5%;height:74px;display:flex;align-items:center;gap:3vw;border-bottom:1px solid var(--line);z-index:3}
nav a:hover{color:white}nav .pen{font-size:32px;margin-right:auto;text-transform:none}
.cover,.pair{display:grid;align-items:center;grid-template-columns:1fr 1fr;max-width:1200px;margin:auto;width:100%;gap:6%}
.cover>*{min-width:0}.cover{gap:1%;grid-template-columns:54% 45%}
h1{font-size:clamp(72px,8.6vw,146px);margin:18px auto 0}
h1 em{display:block;margin:-.12em 0 0 .55em}
.frame{position:relative;margin:auto;width:min(90%,48svh,470px);aspect-ratio:2/3;border-radius:50% 50% 3px 3px / 33% 33% 3px 3px;padding:7px;border:1px solid var(--gold)}
.frame:before,header:after,.inset:after{content:"";position:absolute;inset:-8px;border:1px solid var(--line);border-radius:inherit;pointer-events:none}
header:after,.inset:after{inset:14px}
.frame img,.plate img,.album img{width:100%;height:100%;display:block;object-fit:cover;border-radius:inherit}
.frame img{object-position:30% center}
.frame:after{content:'✦';position:absolute;top:-30px;left:50%;transform:translateX(-50%);color:var(--gold);font-size:32px;text-shadow:0 0 14px #ffcc75}
.bloom{width:150px;aspect-ratio:1;filter:drop-shadow(0 9px 8px #100108aa);pointer-events:none}
.frame .bloom{position:absolute;bottom:-7%;left:-16%;width:48%}
.frame .bloom:last-child{left:auto;right:-11%;width:32%;bottom:-4%}
.bloom svg{width:100%;overflow:visible}
.bloom path{transform-origin:0 0;animation:unfurl 2.6s cubic-bezier(.22,.7,.17,1) both;animation-delay:var(--delay)}
@keyframes unfurl{from{transform:scale(.12) rotate(-64deg)}to{transform:scale(1) rotate(0)}}
.folds{position:absolute;inset:0;pointer-events:none;z-index:-1;background:repeating-linear-gradient(96deg,#120007 0%,#59091d 4%,#930f2c 6%,#2a000f 9%,#0d0005 11%);mask-image:linear-gradient(90deg,black,transparent 26%,transparent 78%,black);opacity:.68;animation:billow 9s ease-in-out infinite alternate}
@keyframes billow{to{transform:scaleX(1.13) skewX(-3deg)}}
.jewel{margin:15px auto 25px;display:flex;align-items:center;justify-content:center;gap:20px}
.jewel:before,.jewel:after{content:'';height:1px;width:105px;background:linear-gradient(90deg,transparent,var(--gold))}
.jewel:after{transform:scaleX(-1)}
.jewel i{display:block;width:20px;height:27px;border:3px double #f7d49a;border-radius:50%;background:radial-gradient(ellipse at 30% 20%,white,crimson 15%,#470012 60%,red);animation:glint 3s infinite alternate}
@keyframes glint{to{box-shadow:0 0 22px #ff475d;transform:rotateY(38deg)}}
.dust{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:1}
.dust i{position:absolute;left:var(--x);top:-30px;width:var(--s);height:calc(var(--s)*1.6);border-radius:90% 10% 80% 20%;background:linear-gradient(45deg,#600619,#eb344a);animation:fall var(--d) linear infinite;animation-delay:var(--t)}
.dust i:nth-child(odd){height:3px;width:3px;background:#ffe0af;box-shadow:0 0 8px #ffd37c}
@keyframes fall{0%{opacity:0}15%,75%{opacity:.8}100%{top:105%;transform:translateX(65px) rotate(515deg) rotateY(620deg);opacity:0}}
.light{background:radial-gradient(ellipse,#fff4e4,#e4caae);color:#370e18;--gold:#7a1425;--line:#7a142555}
.plate{width:83%;margin:auto;position:relative;box-shadow:0 18px 40px #24081344;outline:1px solid var(--gold);outline-offset:9px;transform:rotate(-4deg)}
.plate img{aspect-ratio:4/5;object-position:50% 65%}
.plate .bloom{position:absolute;right:-20%;bottom:-10%;width:47%}
.when{display:flex;align-items:center;justify-content:center;gap:22px;margin:26px auto}
.when span{border-block:1px solid var(--line);padding:10px 0}
.number{font-size:80px}
.clock{display:flex;justify-content:center;gap:clamp(14px,4vw,55px);margin:36px auto 0}
.clock strong{display:block;font:36px Georgia;letter-spacing:0;color:#fff2df}
.art{display:block;width:125px;margin:0 auto 20px;overflow:visible;stroke:var(--gold);stroke-width:1.25;fill:none}
.skirt{transform-origin:60px 45px;animation:sway 3s ease-in-out infinite alternate}
@keyframes sway{from{transform:skewX(-4deg)}to{transform:skewX(4deg)}}
.flame{fill:#ffbe5d;filter:drop-shadow(0 0 6px orange);transform-box:fill-box;transform-origin:bottom;animation:flicker .48s ease infinite alternate}
@keyframes flicker{to{transform:scaleY(.75) skewX(9deg)}}
.book{max-width:930px;margin:44px auto 0;border-bottom:1px solid var(--line)}
details{border-top:1px solid var(--line)}
summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:20px;padding:22px 8px;text-align:left;font:clamp(24px,4vw,42px) 'Bodoni Moda',Georgia}
summary::-webkit-details-marker{display:none}
summary:after{content:'+';margin-left:auto;color:var(--gold)}
details[open] summary:after{content:'−'}
ol{columns:2;column-gap:50px;text-align:left;list-style:decimal-leading-zero;padding:0 20px 20px 48px}
li{padding:6px;break-inside:avoid}
li::marker{color:var(--gold);font:italic 15px Georgia}
details[open] ol,.seen{animation:rise 1s both}
@keyframes rise{from{opacity:0;transform:translateY(32px)}to{opacity:1;transform:none}}
.album{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;max-width:1300px;margin:45px auto 0}
.album button{padding:0;overflow:hidden;aspect-ratio:2/3;border:1px solid var(--line)}
.album img{transition:transform .9s}
.album button:hover img{transform:scale(1.08)}
dialog{background:#12070b;color:white;border:1px solid var(--gold);padding:9px;max-width:96vw}
dialog::backdrop{background:#080004ee}
dialog img{display:block;max-width:88vw;max-height:78svh;margin:auto}
dialog button{font-size:24px;min-width:50px;min-height:48px}
.mb-rsvp-trap{display:none}
form{background:#13090be6;border:1px solid var(--line);padding:clamp(18px,4vw,52px);text-align:left}
form label,form small,form button{display:block}
form small{font:13px/1.5 Montserrat,Arial;color:#dbc3ae;margin-top:12px}
form label{margin:12px 0}
input:not([type=radio]),textarea{background:#ffffff09;border:1px solid var(--line);width:100%;padding:12px;display:block;border-radius:0;font-size:17px}
input[type=radio]{accent-color:#ce2443;margin-right:12px}
fieldset{border:1px solid var(--line)}
.mb-button{width:100%}.mb-button svg{width:20px}
.mb-rsvp-status:not([hidden]){padding:24px;border:1px solid var(--gold);margin-bottom:15px}
footer{padding:52px 20px}.pen{font-size:52px}
@media(max-width:760px){
nav{font-size:9px;letter-spacing:.1em;gap:12px;height:58px;left:8%;right:8%}nav .pen{font-size:24px}
.cover,.pair{grid-template-columns:100%;gap:48px}
.cover{gap:25px}.cover .frame{grid-row:1;width:min(56vw,31svh);aspect-ratio:4/5}
header{padding:96px 7vw 45px}
h1{font-size:clamp(46px,13vw,80px);margin:6px auto}h1 em{display:inline;margin:0}
.tag{font-size:10px;letter-spacing:.16em}
.jewel{margin:12px auto}.jewel i{width:14px;height:20px}
.plate{width:70%}ol{columns:1;font-size:17px}
.album{grid-template-columns:repeat(2,1fr);gap:7px}
section{padding-inline:8vw}.when{gap:13px}.number{font-size:60px}
}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;animation:none!important;transition:none!important}.dust{display:none}}
</style></head>
<body>
@php
    $parts = explode(' ', $displayName, 2);
    $pin = preg_match('~^https://maps\.app\.goo\.gl/[a-zA-Z0-9]+(?:\?.*)?$~D', $mapQuery)
        ? $mapQuery : 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($mapQuery);
    $groups = ['eighteen_roses'=>'Roses','eighteen_candles'=>'Candles','eighteen_treasures'=>'Treasures','eighteen_bills'=>'Blue Bills','other_participants'=>'Shots','eighteen_gifts'=>'Gifts','godparents'=>'Godparents'];
@endphp
<header id="top">
<div class="folds"></div><div class="dust" aria-hidden="true"></div>
<nav><a class="pen" href="#top">{{ $initials }}</a><a href="#evening">Details</a><a href="#traditions">Traditions</a><a href="#rsvp">RSVP</a></nav>
<div class="cover">
<div>
<div class="tag">You’re invited to the debut of</div>
<h1>{{ $parts[0] }} <em>{{ $parts[1] ?? '' }}</em></h1>
<div class="jewel"><i></i></div>
<p class="tag">{{ $date?->format('F j, Y') }} &nbsp; ✦ &nbsp; {{ $time('event_time') }}</p>
<a href="#invitation" class="action">Open invitation ↓</a>
</div>
@if($countPhotos)
<div class="frame"><img src="{{ $albumPhotoList[$coverIndex] }}" alt="{{ $name }}" fetchpriority="high"><div class="bloom"></div><div class="bloom"></div></div>
@endif
</div>
</header>
<section class="light inset" id="invitation">
<div class="pair">
@if($countPhotos)
<div class="plate"><img src="{{ $albumPhotoList[$letterIndex] }}" alt="{{ $first }} in velvet"><div class="bloom"></div></div>
@endif
<div data-rise>
<p class="tag">Together with her parents</p>
@foreach($family as $parent)
<div>{{ $parent }}</div>
@endforeach
<div class="jewel"><i></i></div>
<h2>{{ $name }}</h2>
<p>invites you to celebrate her eighteenth birthday.</p>
<p><i>{{ $answers['host_message'] ?? '' }}</i></p>
<div class="pen">{{ $first }}</div>
</div></div></section>
<section id="evening" class="stage inset">
<div class="folds"></div><div class="dust" aria-hidden="true"></div>
<div data-rise>
<p class="tag">Vampire velvet</p>
<h2>The <em>evening</em></h2>
<div class="when"><span class="tag">{{ $date?->format('l') }}</span><b class="number">{{ $date?->format('d') }}</b><span class="tag">{{ $time('event_time') }}</span></div>
<p class="tag">{{ $date?->format('F Y') }} · Philippine time</p>
<h3>{{ $venue }}</h3>
<p>{{ $address }}</p>
<a class="action" href="{{ $pin }}" target="_blank" rel="noopener noreferrer">Open Google Maps ↗</a>
<div class="clock tag" data-start="{{ $start?->toIso8601String() }}"></div>
</div></section>
<section class="light inset">
<div class="pair"><div data-rise>
<svg class="art" viewBox="0 0 120 145" aria-hidden="true">
<defs><linearGradient id="silk"><stop stop-color="#18050c"/><stop offset=".33" stop-color="#632132"/><stop offset=".44" stop-color="#13080b"/><stop offset=".78" stop-color="#400f1e"/><stop offset="1" stop-color="#140008"/></linearGradient></defs>
<path d="M54 9a6 6 0 1 1 6 6v5L29 31h62L60 20"/>
<path fill="url(#silk)" d="M35 24Q50 26 60 35Q70 26 85 24L96 43 80 49 76 36 70 59H50L44 36 40 49 24 43Z"/>
<g class="skirt" fill="url(#silk)"><path d="M50 54Q42 107 8 130Q54 150 112 130Q78 107 70 54Z"/><path d="M50 54L22 105Q56 120 98 105L70 54Z"/><path d="M50 54L34 80Q60 96 86 80L70 54Z"/><path stroke="#cb183b" stroke-width="5" d="M48 54L72 54"/></g></svg>
<p class="tag">Dress code</p><h2>{{ $attire }}</h2>
<p>{{ $motif }}</p>
<div class="jewel"><i></i></div>
<p class="tag">A note on gifts</p><p>{{ $answers['gift_message'] ?? '' }}</p>
</div>
@if($countPhotos)
<div class="plate" style="transform:rotate(4deg)"><img loading="lazy" src="{{ $albumPhotoList[$showcasePrimary] }}" alt="{{ $first }} in her debut gown" style="aspect-ratio:2/3"></div>
@endif
</div></section>
<section id="traditions" class="stage">
<div class="folds"></div>
<svg class="art" viewBox="0 0 120 105" aria-hidden="true">
<path d="M60 85Q60 63 29 63V56M60 85Q60 63 91 63V56M60 36V84Q60 96 40 97H80Q60 96 60 84Z"/>
@foreach([29,60,91] as $x)
<g transform="translate({{ $x }} {{ $x===60 ? 0 : 20 }})"><path d="M-5 19h10v18H-5Z M-10 37Q0 48 10 37Z"/><path class="flame" d="M0 16Q-8 13 1 0Q8 14 0 16Z"/></g>
@endforeach
</svg>
<h2>The <em>traditions</em></h2>
<div class="book" data-rise>
@foreach($groups as $key=>$label)
@if(!empty($people[$key]))
<details name="tradition">
<summary><small>{{ sprintf('%02d',count($people[$key])) }}</small> {{ $label }}</summary><ol>
@foreach($people[$key] as $person)
<li>{{ $person }}</li>
@endforeach
</ol></details>
@endif
@endforeach
</div></section>
@if($countPhotos && $section('gallery'))
<section id="gallery">
<p class="tag">XVIII</p><h2>In <em>velvet</em></h2>
<div class="album">
@foreach($photoList as $idx=>$url)
<button type="button" data-rise data-full="{{ $url }}" aria-label="Enlarge portrait {{ $idx+1 }}"><img loading="lazy" src="{{ $albumPhotoList[$idx] }}" alt="{{ $first }}, portrait {{ $idx+1 }}"></button>
@endforeach
</div>
<dialog aria-label="Portrait viewer"><img alt=""><button aria-label="Previous portrait">‹</button><span></span><button aria-label="Next portrait">›</button><button aria-label="Close viewer">×</button></dialog>
</section>
@endif
<section id="rsvp" class="stage inset"><div class="folds"></div>
<div class="pair"><div>
<div class="bloom" style="margin:auto"></div>
<p class="tag">A seat for you</p>
<h2>Kindly <em>RSVP</em></h2>
<p>{{ $answers['rsvp_note'] ?? '' }}</p>
@if($deadline)<p>Please reply by {{ $deadline->format('F j, Y') }}.</p>@endif
</div><div>@include('debuts.partials.rsvp-form')</div></div></section>
<footer><a href="#top" class="pen">{{ $displayName }}</a><p class="tag">{{ $date?->format('d · m · Y') }}</p></footer>
<script>
(()=>{
const all=s=>Array.from(document.querySelectorAll(s)),one=s=>document.querySelector(s);
const observe=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{
 if(!isIntersecting)return;
 if(target.matches('.bloom')){
 const id='ruby'+all('.bloom').indexOf(target);
 let art='<svg viewBox="-100 -100 200 200" aria-hidden="true"><defs><linearGradient id="'+id+'" x2="25%" y2="100%"><stop stop-color="#ff6c72"/><stop offset=".11" stop-color="#bb1033"/><stop offset=".6" stop-color="#560016"/><stop offset="1" stop-color="#20000a"/></linearGradient></defs>';
 for(let n=0;n<26;n++){
 const scale=Math.pow(.914,n);
 art+='<g transform="rotate('+n*137.5+') scale('+scale+')"><path style="--delay:'+((25-n)*.042)+'s" fill="url(#'+id+')" stroke="#ff878140" d="M-4 13C-47 4 -90 -61 -52 -80C-30 -95 -16 -77 9 -90C55 -109 84 -37 -4 13Z"/></g>';
 }
 target.innerHTML=art+'</svg>';
 }else target.classList.add('seen');
 observe.unobserve(target);
}),{threshold:.04});
all('[data-rise],.bloom').forEach(el=>observe.observe(el));
all('.dust').forEach(layer=>{
 for(let j=0;j<28;j++){
 const dot=document.createElement('i');
 dot.style.cssText='--x:'+Math.random()*100+'%;--d:'+(9+Math.random()*12)+'s;--t:-'+Math.random()*20+'s;--s:'+(4+Math.random()*6)+'px';
 layer.append(dot);
 }
});
const clock=one('.clock'),start=Date.parse(clock.dataset.start);
function tick(){
 const t=Math.floor((start-Date.now())/1000);
 if(!(t>0)){clock.hidden=true;clock.textContent='';return}
 clock.innerHTML=[Math.floor(t/86400),Math.floor(t/3600)%24,Math.floor(t/60)%60,t%60].map((v,i)=>'<div><strong>'+String(v).padStart(2,'0')+'</strong>'+['Days','Hours','Min','Sec'][i]+'</div>').join('');
 setTimeout(tick,1000)
}
tick();
const items=all('[data-full]'),dialog=one('dialog');
if(dialog){
 let index=0;
 function show(i){
 index=(i+items.length)%items.length;
 const item=items[index],img=dialog.querySelector('img');
 img.src=item.dataset.full;img.alt=item.querySelector('img').alt;
 dialog.querySelector('span').textContent=(index+1)+' / '+items.length;
 if(!dialog.open)dialog.showModal();
 }
 items.forEach((item,i)=>item.onclick=()=>show(i));
 const [prev,next,close]=all('dialog button');
 prev.onclick=()=>show(index-1);next.onclick=()=>show(index+1);close.onclick=()=>dialog.close();
 dialog.onkeydown=e=>{if(e.key==='ArrowLeft')prev.click();if(e.key==='ArrowRight')next.click()};
}
const status=one('#mb-rsvp-status');
if(status&&!status.hidden){status.scrollIntoView({block:'center'});status.focus({preventScroll:true})}
const plus=one('#mb-rsvp-plus-one');
if(plus){
 const update=()=>{
 plus.hidden=!!one('[value="declined"]:checked');
 const details=one('#mb-companion-details');
 details.hidden=plus.hidden||!one('[value="with_companion"]:checked');
 details.querySelector('input').disabled=details.hidden;
 all('#mb-rsvp-plus-one input[type=radio]').forEach(r=>r.disabled=plus.hidden)
 };
 one('form').onchange=update;update();
}
})();
</script>
</body></html>