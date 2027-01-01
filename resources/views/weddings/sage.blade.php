<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#869478">
<title>{{ $a['couple'] }} · {{ $a['family'] }} Nuptials</title>
<link rel="preload" href="/images/sage/bouquet.webp" as="image">
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}html{scroll-behavior:smooth;scroll-padding-top:62px}
body{margin:0;text-align:center;background:#e5e3e1;color:#294740;font:500 16px/1.55 Quicksand,sans-serif;--sage:#869478;--dark:#526649;--rule:#86947870}
a,button,input{color:inherit;font:inherit}a,button{cursor:pointer;touch-action:manipulation}button,a{text-decoration:none}button{background:none;border:0}
:focus-visible{outline:3px solid #a77832;outline-offset:4px}
h1,h2,h3,p{margin:0}h2,h3{font:normal clamp(32px,5vw,52px)/1.1 Georgia,serif}
small,nav,.caps,.btn,summary{font:700 11px/1.6 Quicksand,sans-serif;text-transform:uppercase;letter-spacing:.17em}
.cover{position:relative;min-height:100svh;display:grid;place-items:center;overflow:hidden;background:radial-gradient(ellipse,#f7f5ef,#e4e2e0 78%)}
.card{position:relative;width:min(100%,62svh,790px);min-width:min(100%,500px);container-type:inline-size;isolation:isolate;animation:rise 1.25s both}
.paper{margin:16% 8%;padding:16% 4% 14%;color:white;position:relative;text-shadow:0 1px 3px #34462b44}
.paper:before,.paper:after{content:'';position:absolute;inset:0;z-index:-1;transform:skewY(-9deg);background:linear-gradient(114deg,#869478,#819071 55%,#768668);border-radius:6cqw 2cqw;box-shadow:0 14px 30px #3a4b3021}
.paper:after{inset:1.65cqw;background:none;box-shadow:none;border:1px solid #fff7}
.bloom{position:absolute;width:103%;height:auto;pointer-events:none;z-index:2;transform-origin:50% 0;animation:grow 1.8s both,wind 8s 1.8s infinite alternate ease-in-out;filter:drop-shadow(0 6px 6px #2335201c)}
.top{top:0;right:-2%;scale:-1 1;clip-path:polygon(0 0,75% 0,74% 32%,32% 43%,20% 77%,0 78%)}
.bottom{transform-origin:center;width:81%;bottom:0;left:-2%;scale:1 -1;clip-path:polygon(0 0,72% 0,72% 32%,32% 43%,20% 77%,0 78%)}
.paper .caps{font-size:clamp(10px,2.25cqw,16px);letter-spacing:.155em;font-weight:600}
h1 img{display:block;width:74%;margin:5.8% auto;animation:ink 1.6s .25s both}
.paper .request{font-size:clamp(9px,2cqw,14px)}
.date{display:block;margin:5% auto 3%;font-size:3.2cqw;letter-spacing:.18em;text-transform:uppercase;font-weight:700}
.date div{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;margin:.8cqw auto;width:90%;font-weight:500;letter-spacing:.12em;font-size:3.05cqw}
.date strong{font-size:7.5cqw;line-height:1.15;border-inline:2px solid;padding:0 2.7cqw;letter-spacing:.02em}
.place{display:block;font-size:clamp(12px,2.8cqw,19px);line-height:1.4}
.paper a:hover{text-decoration:underline}
.follow{margin:4% auto 0;font:italic 3.1cqw Georgia,serif}
.paper .reception{display:block;font-size:clamp(9px,2.15cqw,15px);letter-spacing:.095em;margin-top:1%}
.seal{position:relative;z-index:4;display:inline-grid;place-items:center;width:14cqw;height:14cqw;min-width:54px;min-height:54px;margin:5% auto 0;border-radius:50%;background:radial-gradient(ellipse at 32% 22%,#fffae5,#ddc397 60%,#b59363);box-shadow:0 5px 12px #22321c55,inset 1px 2px 3px #fff9da,inset -2px -4px 4px #88602a77;color:#835f34;animation:pulse 3s infinite}
.seal:after{position:absolute;content:'';inset:7%;border-radius:50%;border:1px solid #906839a8;box-shadow:0 1px 1px #fff6cb}
.seal svg{width:70%;filter:drop-shadow(0 1px 0 ivory)}
.paper .open{display:block;font-size:clamp(9px,1.95cqw,13px);margin:2% auto 0;width:max-content;padding:4px;position:relative;z-index:4}
nav{position:sticky;top:0;z-index:8;background:#f9f8f3f5;border-block:1px solid var(--rule);display:flex;justify-content:center;gap:clamp(14px,4vw,52px);padding:17px 5px;letter-spacing:.09em;font-size:clamp(9px,2.5vw,12px)}
nav a:hover,nav a.active{box-shadow:0 2px var(--sage)}
section,footer{position:relative;isolation:isolate;overflow:hidden;padding:clamp(64px,9vw,120px) 5%}
section:before,section:after{position:absolute;content:'';width:min(24%,245px);height:100%;background:url(/images/sage/sprig.webp) no-repeat bottom left/contain;left:-2%;bottom:-2%;z-index:-1;opacity:.33;transform-origin:bottom;animation:wind 6s ease-in-out infinite alternate}
section:after{scale:-1 -1;left:auto;right:-2%;bottom:2%;transform-origin:center}
#day,#wedding-party{background:#faf9f5}
.title{display:block;width:min(76%,385px);margin:0 auto 16px}
.caps{color:inherit}.sub{display:block;margin:14px auto 35px;color:var(--dark)}
.btn,summary{display:inline-block;border:1px solid var(--rule);background:#fbfaf5;border-radius:40px;padding:13px 20px;letter-spacing:.09em;transition:.25s}
.btn:hover,summary:hover,.primary,button[aria-pressed=true]{background:var(--dark);color:white}
.actions{display:flex;justify-content:center;flex-wrap:wrap;gap:10px;margin:24px 0}
.clock{display:flex;gap:clamp(14px,5vw,65px);justify-content:center;margin:38px auto}
.clock b{display:block;font:normal clamp(33px,6vw,64px) Georgia,serif;font-variant-numeric:tabular-nums}
.clock small{font-size:10px}
.pair,.party{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));max-width:940px;margin:35px auto;gap:36px}
.pair article{border-block:1px solid var(--rule);padding:32px 8px}
article h3{font-size:clamp(24px,3.3vw,34px);margin:15px auto}
article p{font-size:15px;max-width:340px;margin:8px auto 20px}
.map{max-width:880px;margin:auto}
iframe{display:block;width:100%;height:350px;border:6px solid white;box-shadow:0 8px 23px #3244291c;margin:18px 0}
.parents{margin-bottom:72px}.names,.parents p,.party p{font:italic bold clamp(16px,1.7vw,20px)/1.6 Georgia,serif}
.parents p{margin-top:8px}
input{background:#fffc;border:1px solid var(--rule);border-radius:30px;padding:13px 24px;width:min(100%,430px)}
output{display:block;font-size:14px;margin:12px}
.names{list-style:none;text-align:left;margin:25px auto;padding:0;max-width:970px;columns:2;column-gap:5vw;font-size:clamp(15px,1.6vw,18px)}
.names li{padding:8px 0;border-bottom:1px solid #84987838;break-inside:avoid}
.names li:hover{background:#fff6}
.party{gap:20px 34px}
.party article{padding:23px 0;border-top:1px solid var(--rule)}
.party .wide{grid-column:1/-1}
.party h3{font:bold 19px Georgia,serif;text-transform:uppercase;letter-spacing:.05em}
.party small{display:block;color:var(--dark);margin-bottom:16px;font-size:10px}
.party p{max-width:none;margin:3px auto}
.wide div{display:grid;grid-template-columns:1fr 1fr}
.symbol{height:70px;width:94px;stroke:var(--dark);stroke-width:1.45;fill:none;stroke-linecap:round;stroke-linejoin:round}
.symbol path{stroke-dasharray:300;animation:draw 3s both}
.flame{fill:#e7ba6a;transform-origin:50% 40%;animation:flicker .8s infinite alternate}
.veil{transform-origin:top center;animation:veil 4s ease-in-out infinite alternate}
footer{background:var(--sage);color:white;padding:100px 10%}
footer .bloom{width:min(65%,520px)}footer .title{width:min(68%,340px)}
.petal{position:fixed;z-index:12;pointer-events:none;background:linear-gradient(135deg,#fff,#ece4d6);width:13px;height:21px;border-radius:90% 15% 78% 30%;box-shadow:1px 2px 5px #44573630}
@keyframes rise{from{opacity:0;transform:translateY(24px)}}
@keyframes grow{from{opacity:.2;transform:scale(.8) rotate(-5deg)}}
@keyframes wind{from{rotate:-1deg}to{rotate:1.6deg}}
@keyframes ink{from{clip-path:inset(0 100% 0 0)}to{clip-path:inset(0)}}
@keyframes pulse{50%{transform:translateY(-4px);filter:brightness(1.09)}}
@keyframes draw{from{stroke-dashoffset:300}to{stroke-dashoffset:0}}
@keyframes flicker{to{transform:skewX(7deg) scaleY(.83)}}
@keyframes veil{to{transform:skewX(-8deg)}}
@media(max-width:730px){.pair,.party,.wide div{grid-template-columns:1fr}.pair,.party{gap:16px}.names{columns:1;text-align:center}.wide p:nth-child(3){padding-top:12px}.parents{gap:26px}.paper{padding-block:19% 15%}.cover{min-height:0}.card{width:min(100%,570px)}.party article{padding:15px 0}}

html:has(#letter[open]){overflow:hidden}
#letter{padding:0;border:0;margin:0;width:100%;height:100%;max-width:none;max-height:none;overflow:hidden;color:#3d5039;background:radial-gradient(ellipse at 40% 42%,#fffcf3,#eeeae0 68%,#dad5ca)}
#letter::backdrop{background:transparent}
#letter[open]{display:grid;place-items:center}
#letter:before,#letter:after{content:'';position:absolute;top:-1%;left:-1%;width:min(71vw,68svh);aspect-ratio:1.4;clip-path:polygon(0 0,75% 0,74% 32%,32% 43%,20% 77%,0 78%);pointer-events:none;background:url(/images/sage/bouquet.webp) left top/100% auto no-repeat;animation:wind 9s infinite alternate ease-in-out;transform-origin:top left}
#letter:after{scale:-1;transform-origin:center;top:auto;left:auto;bottom:-1%;right:-1%;width:min(64vw,60svh)}
h1[tabindex="-1"]:focus,#unseal:focus{outline:none}
#unseal:focus-visible .wax{outline:2px solid #ffefc6;outline-offset:4px}
#unseal{position:relative;width:min(85vw,62svh,590px);padding:0;container-type:inline-size;z-index:1;outline-offset:10px}
.mail{display:block;position:relative;aspect-ratio:1.58;background:#58674e;box-shadow:0 5px 6px #2a261f38,0 24px 42px #342d2040;border-radius:5px;perspective:1500px;animation:hoverMail 5s ease-in-out infinite}
.mail i,.note,.lid:before,.lid:after{position:absolute;inset:0;display:block;border-radius:4px}
.mail .note{inset:4% 4% 6%;background:linear-gradient(130deg,#76856c,#57694e);color:#fff;border:5px solid #faf6ec;outline:1px solid #e5cd9d;outline-offset:-12px;display:grid;place-content:center;justify-items:center;gap:3cqw;box-shadow:0 3px 10px #38312645}
.note img{width:58cqw}.note small{font-size:2.25cqw}
.mail .left{background:linear-gradient(135deg,#9da98a,#52654b);clip-path:polygon(0 0,58% 59%,0 100%)}
.mail .right{background:linear-gradient(225deg,#909f80,#465a3e);clip-path:polygon(100% 0,42% 59%,100% 100%)}
.mail .pocket{background:linear-gradient(170deg,#c1c9ac,#879976 60%,#718562);clip-path:polygon(0 100%,48% 42%,52% 42%,100% 100%)}
.pocket:after,.lid:after{content:'';position:absolute;inset:0;background:url(/images/sage/sprig.webp) bottom left/28% auto no-repeat;opacity:.39;filter:brightness(2.5)}
.mail .lid{transform-origin:top;filter:drop-shadow(0 5px 4px #2933205c);z-index:2}
.lid:before,.lid:after{content:'';clip-path:polygon(0 0,100% 0,53% 58%,50% 59%,47% 58%);background:linear-gradient(146deg,#acb89a,#829473 53%,#677658)}
.lid:after{background:linear-gradient(38deg,transparent 49.5%,#efdcb1 50%,transparent 50.5%) left top/50% 61% no-repeat,linear-gradient(-38deg,transparent 49.5%,#efdcb1 50%,transparent 50.5%) right top/50% 61% no-repeat;opacity:.8;filter:none}
.mail .grain{pointer-events:none;z-index:3;opacity:.18;mix-blend-mode:soft-light;background:url("data:image/svg+xml,%3Csvg viewBox='0 0 150 150' width='150' height='150' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='f'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.73' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Cpath fill='%23fff' filter='url(%23f)' d='M0 0h150v150H0z'/%3E%3C/svg%3E")}
.mail .wax{position:absolute;left:40%;top:37%;z-index:5;width:20%;aspect-ratio:1;display:grid;place-items:center;color:#704622;text-shadow:0 1px #fff0c1;font:italic 6.5cqw Georgia,serif;border-radius:48% 53% 45% 56%/54% 47% 52% 48%;background:linear-gradient(125deg,#916131,#ffebba 30%,#ba864a 55%,#ffdfa1 81%,#7b512d);box-shadow:inset 2px 2px 3px #ffedbe,inset -2px -3px 4px #724525,0 5px 7px #31211766;transition:transform .3s}
.wax:before{content:'';position:absolute;inset:8%;border:1px solid #805029;border-radius:50%;box-shadow:inset 1px 2px 4px #64401f99,0 1px #fff3cb}
.wax:after{content:'✦';position:absolute;top:0;right:12%;font-size:5cqw;color:white;animation:gleam 3s infinite}
#unseal:hover .wax{transform:scale(1.07)}
.mailTitle,.hint{position:absolute;left:0;width:100%;display:block}
.mailTitle{bottom:115%;font:italic 8cqw Georgia;letter-spacing:.02em}
.hint{top:115%;font-size:clamp(10px,2.6cqw,14px);letter-spacing:.17em}
#skip,#listen{position:fixed;border:1px solid #67785855;background:#fffdf5f5;color:#394a34;box-shadow:0 3px 14px #34281719;border-radius:25px;font-size:12px;font-weight:bold;padding:12px 16px;z-index:15}
#skip{top:max(16px,env(safe-area-inset-top));right:16px}
#listen{bottom:max(16px,env(safe-area-inset-bottom));right:16px}
#letter.breaking{animation:unveil .65s 3.25s both}
.breaking .mailTitle,.breaking .hint,.breaking .grain{opacity:0;transition:opacity .35s}
.breaking #unseal:focus-visible .wax{outline:none}.breaking .wax{animation:liftWax .8s both}
.breaking .mail{animation:lowerPocket 3.6s both}
.breaking .lid{animation:liftLid 1.15s .48s ease-in-out both}
.breaking .lid:before{animation:lining 1.15s .48s both}
.breaking .note{animation:takeOut 2s 1.52s both}
@keyframes hoverMail{50%{transform:translateY(-6px) rotate(-.6deg)}}
@keyframes gleam{0%,60%,100%{transform:scale(0)}80%{transform:scale(1.25) rotate(90deg)}}
@keyframes liftWax{35%{transform:scale(1.2) rotate(-15deg)}100%{transform:translate(60%,-100%) rotate(35deg) scale(1.45);opacity:0}}
@keyframes liftLid{0%{transform:rotateX(0);z-index:2}49%{z-index:2}50%,100%{z-index:-1}100%{transform:rotateX(180deg)}}
@keyframes lining{0%,49%{background-color:transparent}50%,100%{background:#f7ecd3 url(/images/sage/sprig.webp) center/32% repeat-x}}
@keyframes lowerPocket{0%{transform:none}44%,60%{transform:translateY(18%)}100%{transform:translateY(120%)}}
@keyframes takeOut{0%{transform:none}62%{transform:translateY(-108%) rotate(-3deg)}100%{transform:translateY(-133%) scale(1.19)}}
@keyframes unveil{to{opacity:0}}
@media(max-height:490px){.mailTitle{bottom:107%}.hint{top:107%}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}
</style></head>
<body>
<dialog id="letter" aria-label="Wedding invitation">
<button id="unseal" type="button" aria-label="Open {{ $a['couple'] }}’s wedding invitation with music">
<span class="mailTitle">{{ $a['couple'] }}</span>
<span class="mail" aria-hidden="true">
<span class="note"><img alt="" src="/images/sage/names.webp"><small>January 10, 2027</small></span>
<i class="left"></i><i class="right"></i><i class="pocket"></i><i class="lid"></i><i class="grain"></i>
<span class="wax"><span>K<sub style="font-size:3cqw">&amp;</sub>J</span></span>
</span>
<span class="hint caps">Tap the seal to open ♫</span>
</button>
<button type="button" id="skip">Open without music</button>
</dialog>
<audio preload="metadata" loop id="song" src="/images/sage/vows.mp3"></audio>
<button type="button" id="listen" aria-pressed="false">♫ Play music</button>

<header class="cover" id="invitation">
<div class="card">
<div class="paper">
<p class="caps">With the blessing of our<br>families we,</p>
<h1><img src="/images/sage/names.webp" alt="{{ $a['couple'] }}" fetchpriority="high"></h1>
<p class="caps request">Request the honor of your presence at our<br>wedding celebration on</p>
<a class="date" href="#day">January<div><span>Sunday</span><strong>10</strong><span>At 2:00 PM</span></div>2027</a>
<a class="place" href="#venues">Black Nazarene Church, Purok Balete Brgy.<br>Lubigan, San Jose, Tarlac</a>
<p class="follow">Reception will follow at</p>
<a class="caps reception" href="#venues">Casa Richi, Purok Balete Brgy.<br>Lubigan, San Jose Tarlac</a>
<a href="#day" class="seal" aria-label="Open wedding details"><svg viewBox="0 0 80 65" fill="none" stroke="currentColor" stroke-width="2"><circle cx="29" cy="37" r="19"/><circle cx="51" cy="37" r="19"/><path d="M44 10l4-5h7l4 5-8 8zM44 10h15M51 5v-4M39 8l-4-3M63 8l4-3"/></svg></a>
<a class="open caps" href="#day">Wedding details ↓</a>
</div>
<img class="bloom top" alt="" src="/images/sage/bouquet.webp" fetchpriority="high"><img class="bloom bottom" alt="" src="/images/sage/bouquet.webp">
</div></header>
<nav aria-label="Wedding invitation"><a href="#invitation">Invitation</a><a href="#day">The day</a><a href="#family">Sponsors</a><a href="#wedding-party">Entourage</a></nav>
<section id="day">
<h2><img class="title" src="/images/sage/family.webp" alt="{{ $a['family'] }}"></h2>
<small class="sub">Nuptials · January 10, 2027</small>
<div class="clock" role="timer"></div>
<div class="actions"><button class="btn primary" id="calendar">Add to calendar</button><button class="btn" id="share">Share invitation</button></div>
<div id="notice" role="status"></div>
<div class="pair" id="venues">
<article><small>Ceremony · 2:00 PM</small><h3>Black Nazarene Church</h3><p>Purok Balete, Brgy. Lubigan, San Jose, Tarlac</p><button class="btn" aria-pressed="true" data-venue="Black Nazarene Church">Ceremony map</button></article>
<article><small>Reception to follow</small><h3>Casa Richi</h3><p>Purok Balete, Brgy. Lubigan, San Jose, Tarlac</p><button class="btn" aria-pressed="false" data-venue="Casa Richi">Reception map</button></article>
</div>
<div class="map"><small id="which"></small><iframe title="Wedding venue map" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe><a target="_blank" rel="noopener" class="btn" id="maps">View Lubigan on Google Maps ↗</a> <button class="btn" id="copy">Copy address</button><output id="copied"></output></div>
</section>
<section id="family">
<small>The families</small>
<div class="pair parents"><div><small>Parents of the groom</small><p>{{ $a['groom_parents'] }}</p></div><div><small>Parents of the bride</small><p>{{ $a['bride_parents'] }}</p></div></div>
<h2><img class="title" src="/images/sage/principal.webp" alt="Principal Sponsors"></h2>
<small class="sub">To stand as witness to our vows</small>
<input id="find" type="search" aria-label="Search principal sponsors" placeholder="Find a principal sponsor">
<output id="results" for="find"></output>
<ul class="names" data-names="{{ $a['sponsors'] }}"></ul>
<button class="btn" id="more"></button>
</section>
<section id="wedding-party"><h2><img class="title" src="/images/sage/secondary.webp" alt="Secondary Sponsors"></h2>
<small class="sub">To assist us on our needs</small>
<div class="party" data-party="{{ $a['party'] }}"></div>
</section>
<footer><img class="bloom bottom" src="/images/sage/bouquet.webp" alt=""><img class="bloom top" src="/images/sage/bouquet.webp" alt=""><img class="title" alt="{{ $a['couple'] }}" src="/images/sage/names.webp"><small>January 10, 2027</small><div class="actions"><a class="btn" style="color:#294740" href="#invitation">Back to invitation ↑</a></div></footer>
<script>
const one=s=>document.querySelector(s),all=s=>[...document.querySelectorAll(s)],motion=!matchMedia('(prefers-reduced-motion: reduce)').matches;

const letter=one('#letter'),song=one('#song'),listen=one('#listen'),skip=one('#skip');
song.volume=.55;
function musicState(){
 listen.textContent=song.paused?'♫ Play music':'Ⅱ Pause music';
 listen.setAttribute('aria-pressed',String(!song.paused));
}
song.onplaying=song.onpause=musicState;
function playSong(){
 song.play().catch(err=>{if(err.name!=='AbortError')listen.textContent='♫ Retry music'});
}
listen.onclick=()=>{if(song.paused)playSong();else song.pause()};
let closing;
function reveal(){
 clearTimeout(closing);
 if(!letter.open)return;
 letter.close();
 window.scrollTo({top:0,behavior:'instant'});
 const title=one('h1');title.tabIndex=-1;title.focus({preventScroll:true});
 if(motion&&title.animate)one('.card').animate([{opacity:.25,transform:'translateY(36px)'},{opacity:1,transform:'none'}],{duration:850,easing:'ease-out'});
}
skip.onclick=reveal;
letter.oncancel=e=>{e.preventDefault();reveal()};
one('#unseal').onclick=e=>{
 if(letter.classList.contains('breaking'))return;
 playSong();
 if(!motion){reveal();return}
 letter.classList.add('breaking');
 skip.textContent='Skip animation';
 closing=setTimeout(reveal,3900);
};
if(!location.hash&&letter.showModal)letter.showModal();
const add=(parent,tag,text)=>{let n=document.createElement(tag);n.textContent=text;parent.append(n);return n};
const names=one('.names'),list=names.dataset.names.split('|'),more=one('#more'),find=one('#find');
let expanded=false;
function search(){
 const q=find.value.trim().toLowerCase(),matches=list.filter(n=>n.toLowerCase().includes(q));
 names.replaceChildren();const visible=q||expanded?matches:matches.slice(0,12);
 visible.forEach(n=>add(names,'li',n));
 one('#results').textContent=matches.length?visible.length+' of '+list.length+' entries':'No matches. Try a surname.';
 more.hidden=!!q;more.textContent=expanded?'Show fewer':'View all '+list.length+' entries';
}
find.oninput=search;more.onclick=()=>{expanded=!expanded;search();if(!expanded)find.scrollIntoView({block:'center'})};search();
const icons={
 Candle:'<path d="M37 65V28Q47 31 57 28V65M32 65H62M47 28V22M37 33Q43 36 43 44Q48 48 48 36Q56 39 57 33"/><path class="flame" d="M47 24Q35 21 48 3Q59 22 47 24Z"/>',
 Veil:'<g class="veil"><path d="M33 15Q47 1 61 15L82 57Q74 68 64 58Q56 68 47 58Q38 68 29 58Q20 68 12 57ZM33 15Q47 23 61 15M38 18L29 58M47 18V58M56 18L64 58"/><circle cx="47" cy="13" r="4"/></g>',
 Cord:'<path d="M47 34C6 -24 -9 84 41 40L53 28C103 -16 88 92 47 34M47 38V62M41 52H53"/><circle cx="47" cy="34" r="4"/>',
 'Ring Bearer':'<circle cx="35" cy="40" r="20"/><circle cx="59" cy="40" r="20"/><path d="M50 11L55 5H63L68 11L59 20ZM50 11H68"/>',
 'Coin Bearer':'<circle cx="41" cy="33" r="22"/><circle cx="41" cy="33" r="17"/><path d="M64 20A22 22 0 1 1 40 56M41 23L48 33L41 43L34 33Z"/>',
 'Bible Bearer':'<path d="M47 18Q30 9 13 15V55Q31 49 47 58Q63 49 81 55V15Q64 9 47 18V58M30 23V43M23 30H37M57 27L72 24M57 35L72 32M57 43L72 40"/>',
 'Flower Girl':'<path d="M47 59V30Q23 37 28 22Q30 13 40 17Q39 2 48 4Q57 3 55 17Q73 12 67 26Q65 34 47 30Q45 58 24 41Q28 55 47 54Q52 39 71 42Q64 55 47 54"/><circle cx="47" cy="23" r="5"/>'
};
const party=one('.party');
party.dataset.party.split('~').forEach((line,i)=>{
 const [role,caption,...people]=line.split('|'),box=add(party,'article','');
 if(i>=2&&i<=4)box.className='wide';
 if(i===5){const label=document.createElement('small');label.className='wide';label.textContent='To carry our symbol of love, treasure, faith and banner';box.before(label)}
 if(Object.prototype.hasOwnProperty.call(icons,role))box.innerHTML='<svg aria-hidden="true" viewBox="0 0 94 70" class="symbol">'+icons[role]+'</svg>';
 add(box,'h3',role);if(caption)add(box,'small',caption);
 const group=add(box,'div','');people.forEach(n=>add(group,'p',n));
});
const clock=one('.clock'),when=Date.parse('2027-01-10T14:00:00+08:00');
function tick(){let s=Math.floor((when-Date.now())/1000);clock.replaceChildren();if(s<=0){add(clock,'small','Sunday · 2:00 PM · Philippine time');return}
 [Math.floor(s/86400),Math.floor(s/3600)%24,Math.floor(s/60)%60,s%60].forEach((v,i)=>{const cell=add(clock,'div','');add(cell,'b',String(v).padStart(2,'0'));add(cell,'small',['Days','Hours','Minutes','Seconds'][i])})}
tick();setInterval(tick,1000);
const buttons=all('[data-venue]'),frame=one('iframe');let address;
function map(btn){
 buttons.forEach(b=>b.setAttribute('aria-pressed',String(btn===b)));
 const venue=btn.dataset.venue;address=venue+', Purok Balete, Brgy. Lubigan, San Jose, Tarlac, Philippines';
 one('#which').textContent=frame.title=venue+' · Lubigan area only · Exact pin unconfirmed';one('#copied').textContent='';
 const area='Lubigan, San Jose, Tarlac, Philippines';
 frame.src='https://www.google.com/maps?output=embed&q='+encodeURIComponent(area);
 one('#maps').href='https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(area);
}
buttons.forEach(b=>b.onclick=()=>{map(b);one('.map').scrollIntoView({block:'center'})});map(buttons[0]);
async function copy(text,label,el){try{await navigator.clipboard.writeText(text);el.textContent=label}catch{el.textContent=text}}
one('#copy').onclick=()=>copy(address,'Address copied',one('#copied'));
const url=location.href.split(/[?#]/)[0];
one('#share').onclick=async()=>{if(navigator.share){try{await navigator.share({title:document.title,url});return}catch(e){if(e.name==='AbortError')return}}copy(url,'Invitation link copied',one('#notice'))};
one('#calendar').onclick=()=>{
 const data=['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//We Want You There//Wedding//EN','BEGIN:VEVENT','UID:'+location.pathname.split('/').pop()+'@wewantyouthere.com','DTSTAMP:'+new Date().toISOString().replace(/[-:]/g,'').split('.')[0]+'Z','DTSTART:20270110T060000Z','SUMMARY:'+one('h1 img').alt+' Wedding','LOCATION:Black Nazarene Church\\, Purok Balete\\, Brgy. Lubigan\\,','  San Jose\\, Tarlac','DESCRIPTION:Reception to follow at Casa Richi.','URL:'+url,'END:VEVENT','END:VCALENDAR',''].join('\r\n');
 const a=document.createElement('a');a.href=URL.createObjectURL(new Blob([data],{type:'text/calendar;charset=utf-8'}));a.download='wedding-2027-01-10.ics';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),5000);
};
function scatter(e){if(!motion||!Element.prototype.animate)return;
 for(let i=0;i<24;i++){const petal=add(document.body,'i','');petal.className='petal';petal.style.left=(e.clientX||innerWidth/2)+'px';petal.style.top=(e.clientY||innerHeight/2)+'px';
 let x=Math.random()*640-320;petal.animate([{transform:'scale(.3)'},{transform:'translate('+x*.65+'px,-'+(50+Math.random()*210)+'px) rotate(140deg)',offset:.34},{transform:'translate('+x+'px,460px) rotate(480deg) rotateY(240deg)',opacity:0}],{duration:1400+Math.random()*1300,easing:'ease-out'}).onfinish=()=>petal.remove()}}
all('.seal,.open,footer a').forEach(n=>n.addEventListener('click',scatter));
if('IntersectionObserver' in window){
 const watch=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{if(!isIntersecting)return;
 if(target.id)all('nav a').forEach(a=>a.classList.toggle('active',a.hash==='#'+target.id));
 else if(motion&&target.animate){target.animate([{transform:'translateY(25px)',opacity:.2},{transform:'none',opacity:1}],{duration:900,easing:'ease-out'});target.querySelectorAll('path').forEach(p=>p.getAnimations?.().forEach(a=>a.currentTime=0));watch.unobserve(target)}
 }),{rootMargin:'0px 0px -12% 0px'});
 all('section,header,.title,article,.parents').forEach(n=>watch.observe(n));
}
</script></body></html>
