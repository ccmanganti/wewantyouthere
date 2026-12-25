<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#120609">
<link rel="preload" as="image" href="/images/velvet/gate.webp" fetchpriority="high">
<link rel="preload" as="image" href="/images/velvet/rose.webp" fetchpriority="high">
@if($countPhotos)
<link rel="preload" as="image" href="{{ $albumPhotoList[$openerIndex] }}" fetchpriority="high">
<link rel="preload" as="image" href="{{ $albumPhotoList[$coverIndex] }}" fetchpriority="high">
@endif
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
.venue-map{position:relative;margin:26px auto;width:min(100%,800px);padding:5px;border:1px solid var(--gold);background:#2a0812;box-shadow:0 14px 36px #0b000968}
.venue-map iframe{display:block;border:0;width:100%;height:clamp(310px,45svh,440px);background:#f3e2c9}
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
/* The jacket sits above the invitation only while the seal is closed. */
#jacket{position:fixed;inset:0;z-index:100;display:grid;place-items:center;background:radial-gradient(ellipse at 48% 36%,#64142666,#0e0308d9 76%),repeating-linear-gradient(107deg,#160409,#5a091c 6%,#20000a 10%,#750d26 15%,#160409 18%);transition:opacity .72s 1.95s;overflow:hidden}
#jacket[hidden]{display:none}
html:has(#jacket:not([hidden])){overflow:hidden}
#jacket.opening{opacity:0;pointer-events:none}
.folio{width:min(90vw,55svh,600px);aspect-ratio:2/3;position:relative;container-type:inline-size;perspective:1600px;filter:drop-shadow(0 24px 28px #080001ba)}
.leaf{position:absolute;inset:0 50% 0 0;background:#420717 url('/images/velvet/gate.webp') left center/200% 100%;transform-origin:left;transition:transform 1.42s 1.03s cubic-bezier(.6,.02,.17,1);backface-visibility:hidden;box-shadow:inset 0 0 1px #f7ce93}
.leaf.right{inset:0 0 0 50%;transform-origin:right;background-position:right}
.opening .leaf{transform:rotateY(-122deg)}
.opening .right{transform:rotateY(122deg)}
.inner{position:absolute;inset:1%;display:grid;place-items:center;background:#2c040d;border:5px double #be8b4e;overflow:hidden}
.inner img{width:100%;height:100%;object-fit:cover;position:absolute;inset:0}
.inner .pen{position:absolute;bottom:8%;font-size:13cqw;color:#fff1d8;text-shadow:0 2px 5px black}
.lettering,.prompt{position:absolute;inset:21% 8% auto;pointer-events:none;color:#f5d197;text-shadow:0 -1px 0 #fff4cc,0 2px 1px #2b0806,0 4px 7px #100004;transition:opacity .45s .55s}
.lettering .pen{display:block;color:inherit;font-size:11cqw;line-height:1.1}
.folio .tag{font-size:2.4cqw;letter-spacing:.24em;text-shadow:0 1px 2px black;color:#ffdfad}
.prompt{inset:68% 10% auto}
.prompt b{display:block;font:italic 5.4cqw Georgia;margin-bottom:2.5cqw}
.opening :is(.prompt,.lettering){opacity:0}
#seal{position:absolute;inset:35% 27% auto;width:46%;aspect-ratio:1;border-radius:50%;padding:0;display:grid;place-items:center;perspective:640px;isolation:isolate;filter:drop-shadow(2px 12px 9px #130006ce)}
#seal:before{content:"";position:absolute;inset:9%;border-radius:50%;background:repeating-conic-gradient(#fce1a1 0deg,#58320c 3deg,#ffdb8b 6deg);border:.9cqw double #d4ac70;box-shadow:0 0 0 .8cqw #4b180b,0 0 0 1cqw #efc38b;transition:.65s .65s}
#seal img{width:85%;position:relative;animation:pulseRose 3s infinite alternate ease-in-out;z-index:2;pointer-events:none;transition:width .5s}
#seal:hover img{width:92%}
@keyframes pulseRose{to{transform:scale(1.055) rotate(3deg);filter:brightness(1.18)}}
#seal span{position:absolute;width:41%;height:53%;bottom:50%;left:29.5%;transform-origin:50% 100%;transform:rotate(var(--angle)) translateY(-4%) rotateX(68deg);border-radius:70% 34% 60% 55%;background:radial-gradient(ellipse at 48% 105%,#210009 24%,#760017 68%,#e32642 90%,#f8b98a);box-shadow:inset 1px 2px 2px #ffc685ad,0 3px 6px #1d000d;opacity:0}
.opening #seal span{animation:flower 1.65s var(--wait) cubic-bezier(.3,0,.18,1) both}
@keyframes flower{
0%{opacity:0}
18%{opacity:1}
48%{opacity:1;transform:rotate(var(--angle)) translateY(-42%) rotateX(8deg)}
100%{opacity:0;transform:rotate(calc(var(--angle) + 43deg)) translateY(-330%) rotateX(178deg) rotateY(55deg)}
}
.opening #seal img{animation:release 1.42s both}
@keyframes release{0%{transform:scale(1)}55%{transform:scale(1.43) rotate(32deg);opacity:1}100%{opacity:0;transform:scale(.4) rotate(98deg)}}
.opening #seal:before{opacity:0;transform:scale(.6)}
.skip{position:absolute;bottom:1svh;font-size:10px;letter-spacing:.18em;padding:8px 16px;text-transform:uppercase;color:#e5c690}
#repeat{display:block;margin:18px auto 0;padding:8px;text-decoration:underline;text-underline-offset:5px;font:italic 16px Georgia}
.bloom{background:url('/images/velvet/rose.webp') center/contain no-repeat}
.bloom.seen{animation:pulseRose 4s infinite alternate}
.light{box-shadow:inset 0 0 80px #80422f40}
.light h2,.cardstock h3{text-shadow:0 1px #fff8e9,0 -1px 1px #a87560}
.light:before,.cardstock:before{content:'';position:absolute;inset:0;background:url("data:image/svg+xml,%3Csvg viewBox='0 0 150 150' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='grain'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.78' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Cpath fill='%23000' filter='url(%23grain)' opacity='.27' d='M0 0H150V150H0Z'/%3E%3C/svg%3E") 0 0/150px;mix-blend-mode:multiply;pointer-events:none}
.cardstock{margin:32px auto;position:relative;background:linear-gradient(110deg,#ecd0ac,#fff2d9 52%,#f2dbbb);color:#360516;--gold:#7d1531;max-width:720px;padding:45px 24px;outline:4px double #946338;outline-offset:-12px;box-shadow:0 3px #91694a,0 8px #dcba91,0 30px 54px #0009}
.cardstock .pen{font-size:clamp(44px,7vw,80px)}
.cardstock .tag{letter-spacing:.15em}
.cardstock p{font-size:18px}
.calendar{display:grid;grid-template-columns:repeat(7,1fr);max-width:350px;margin:20px auto;gap:5px;font:16px/2 Georgia}
.calendar b{border-radius:50%;background:#700d24;color:ivory;box-shadow:0 1px 3px #42101188}
.calendar small{color:#762235}
.triptych{display:flex;justify-content:center;align-items:center;margin:60px auto 25px;max-width:1020px}
.triptych img{width:32%;aspect-ratio:2/3;object-fit:cover;border:6px solid #f9e3c5;box-shadow:0 12px 30px #0008;outline:1px solid #bc944b;transition:transform 1.35s cubic-bezier(.15,.85,.28,1)}
.triptych img:nth-child(2){z-index:1;width:36%}
.triptych.seen img:first-child{transform:rotate(-8deg) translateX(6%)}
.triptych.seen img:last-child{transform:rotate(8deg) translateX(-6%)}
@media(max-width:760px){.folio{width:min(94vw,55svh)}.triptych img{border-width:3px}.cardstock{padding:34px 19px}.cardstock p{font-size:16px}}

/* Keep the portrait and its frame stable during decoding. */
.frame,.plate,.album button{background:#350a15}
.frame>img{object-position:50% 45%}
.album img{aspect-ratio:2/3}
dialog img{width:min(88vw,52svh);aspect-ratio:2/3;object-fit:contain}
dialog a{display:block;padding:8px 0 12px;font:italic 16px Georgia;color:var(--gold);text-decoration:underline}
#seal:after,.bloom:after{content:"";position:absolute;inset:1%;background:linear-gradient(115deg,transparent 32%,#ffc9997a 48%,transparent 56%) 100% 0/320% 100%;mask:url('/images/velvet/rose.webp') center/contain no-repeat;pointer-events:none;z-index:3;animation:gleam 5s infinite}
#seal:after{inset:8%}
.opening #seal:after{opacity:0}
@keyframes gleam{0%,12%{background-position:100% 0}65%,100%{background-position:0 0}}
#seal span{opacity:1;transform:rotate(var(--angle)) translateY(-2%) rotateX(54deg);animation:breath 3.6s calc(var(--wait)*-8) ease-in-out infinite alternate}
@keyframes breath{to{transform:rotate(calc(var(--angle) + 6deg)) translateY(-18%) rotateX(36deg)}}
#jacket:not(.opening) #seal img{animation:heart 3.6s ease-in-out alternate infinite}
@keyframes heart{from{transform:scale(.87) rotate(-6deg)}to{transform:scale(1.06) rotate(6deg);filter:brightness(1.18)}}
.leaf:after{content:"";position:absolute;inset:0;background:linear-gradient(100deg,transparent 38%,#fff0aa36 49%,transparent 62%) 100% 0/300% 100%;mix-blend-mode:screen;animation:gleam 9s infinite}
.right:after{transform:scaleX(-1)}
.bloom{position:relative;isolation:isolate;pointer-events:auto;cursor:pointer;border-radius:50%}
.bloom:before{content:"";position:absolute;inset:0;background:inherit;z-index:-1;animation:outerRose 4.5s ease-in-out infinite alternate}
@keyframes outerRose{from{transform:rotate(-20deg) scale(.82)}to{transform:rotate(38deg) scale(1.15);filter:brightness(.8)}}
.bloom.seen{animation:blossom 1.6s cubic-bezier(.16,.76,.29,1) both}
@keyframes blossom{from{transform:rotate(-90deg) scale(.2)}to{transform:none}}
.bloom i{position:absolute;left:38%;bottom:46%;height:38%;width:24%;border-radius:78% 18% 78% 32%;background:radial-gradient(at 45% 110%,#300008,#9d0328 64%,#e75156);transform-origin:50% 100%;animation:shower 1.45s ease-out both;pointer-events:none}
@keyframes shower{0%{opacity:0;transform:rotate(var(--r)) scale(.2)}28%{opacity:1}100%{transform:rotate(calc(var(--r) + 42deg)) translateY(-245%) rotateX(240deg);opacity:0}}
#gifts{background:#130408;padding:0;isolation:isolate}
.desk{display:grid;align-items:center;grid-template-columns:65% 35%;max-width:1680px;margin:auto}
.scene{position:relative;width:110%;aspect-ratio:3/2;mask-image:linear-gradient(90deg,#000 63%,transparent)}
.scene img{display:block;width:100%;height:100%;object-fit:cover}
.scene:before,.scene:after{content:"";position:absolute;pointer-events:none;mix-blend-mode:screen}
.scene:before{inset:0;background:radial-gradient(ellipse at 12% 4%,#ffdc90bf,transparent 36%);animation:candlelight 2.4s ease-in-out infinite alternate}
@keyframes candlelight{0%,38%,64%{opacity:.38}35%,72%{opacity:.68}100%{opacity:.5}}
.scene:after{width:9%;aspect-ratio:1;top:38%;left:55%;background:radial-gradient(closest-side,#ffecd2,transparent 62%),linear-gradient(90deg,transparent 48%,#ffeab7 50%,transparent 52%),linear-gradient(transparent 48%,#ffeab7 50%,transparent 52%);animation:flash 4s ease-in-out infinite}
@keyframes flash{0%,50%,100%{opacity:0;transform:scale(.15) rotate(0)}68%{opacity:.95;transform:scale(1) rotate(52deg)}90%{opacity:0;transform:scale(.4) rotate(92deg)}}
.desk .cardstock{width:110%;margin:70px 0 70px -25%;transform:rotate(3deg);padding:clamp(35px,4vw,78px) 8%;box-shadow:0 3px #ba9266,0 6px #fae2c2,0 26px 52px #000c}
.desk .cardstock.seen{animation:slideNote 1.4s ease-out both}
@keyframes slideNote{from{opacity:0;transform:translate(28%,20%) rotate(13deg)}to{opacity:1;transform:rotate(3deg)}}
.desk .bloom{position:absolute;top:-43px;left:calc(50% - 45px)}
.desk h3{margin-top:20px}
@media(max-width:850px){
 .desk{display:block}
 .scene{width:100%;mask-image:linear-gradient(#000 75%,transparent)}
 .desk .cardstock{width:84%;margin:-4% auto 64px;padding:48px 8% 32px}
 .desk .cardstock .pen{font-size:43px}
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
<div id="jacket" hidden role="dialog" aria-modal="true" aria-label="Open the invitation">
 <div class="folio">
  <div class="inner">
   @if($countPhotos)<img src="{{ $albumPhotoList[$openerIndex] }}" alt="" fetchpriority="high">@endif
   <span class="pen">{{ $first }}</span>
  </div>
  <div class="leaf"></div><div class="leaf right"></div>
  <div class="lettering"><span class="pen">{{ $displayName }}</span><span class="tag">XVIII</span></div>
  <button id="seal" type="button" aria-label="Tap the rose to open the invitation">
   @for($petal=0;$petal<18;$petal++)
   <span style="--angle:{{ $petal*20 }}deg;--wait:{{ ($petal%4)*65 }}ms"></span>
   @endfor
   <img src="/images/velvet/rose.webp" alt="" fetchpriority="high">
  </button>
  <div class="prompt"><b>Tap the rose to open</b><span class="tag">{{ $date?->format('d · m · Y') }}</span></div>
 </div>
 <button type="button" class="skip">Skip to RSVP</button>
</div>
<div id="pages">
<header id="top" tabindex="-1">
<div class="folds"></div><div class="dust" aria-hidden="true"></div>
<nav><a class="pen" href="#top">{{ $initials }}</a><a href="#evening">Details</a><a href="#traditions">Traditions</a><a href="#rsvp">RSVP</a></nav>
<div class="cover">
<div>
<div class="tag">You’re invited to the debut of</div>
<h1>{{ $parts[0] }} <em>{{ $parts[1] ?? '' }}</em></h1>
<div class="jewel"><i></i></div>
<p class="tag">{{ $date?->format('F j, Y') }} &nbsp; ✦ &nbsp; {{ $time('event_time') }}</p>
<a href="#invitation" class="action">Read the invitation ↓</a>
<button type="button" id="repeat">Replay the rose opening</button>
</div>
@if($countPhotos)
<div class="frame"><img src="{{ $albumPhotoList[$coverIndex] }}" alt="{{ $name }}" fetchpriority="high"><div class="bloom"></div><div class="bloom"></div></div>
@endif
</div>
</header>
<section class="light inset" id="invitation">
<div class="pair">
@if($countPhotos)
<div class="plate"><img fetchpriority="low" src="{{ $albumPhotoList[$letterIndex] }}" alt="{{ $first }} in velvet"><div class="bloom"></div></div>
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
@if($start && $date)
<section class="stage" id="keepsake">
<div class="folds"></div>
<div class="cardstock" data-rise>
<div class="tag">Save the date</div>
<p class="pen" style="font-size:clamp(38px,6vw,66px);margin:18px auto">{{ $date->format('F Y') }}</p>
<div class="calendar" aria-hidden="true">
@foreach(['S','M','T','W','T','F','S'] as $dayName)<small>{{ $dayName }}</small>@endforeach
@for($space=0;$space<$firstWeekday;$space++)<span></span>@endfor
@for($day=1;$day<=$daysInMonth;$day++)
@if($day===$date->day)<b>{{ $day }}</b>@else<span>{{ $day }}</span>@endif
@endfor
</div>
<p>{{ $date->format('l, F j') }} · {{ $time('event_time') }}</p>
<button class="action" type="button" id="saveDate" data-start="{{ $ics['start'] }}" data-title="{{ $ics['title'] }}" data-place="{{ $ics['venue'] }}">Add to calendar</button>
</div>
</section>
@endif
<section id="evening" class="stage inset">
<div class="folds"></div><div class="dust" aria-hidden="true"></div>
<div data-rise>
<p class="tag">Vampire velvet</p>
<h2>The <em>evening</em></h2>
<div class="when"><span class="tag">{{ $date?->format('l') }}</span><b class="number">{{ $date?->format('d') }}</b><span class="tag">{{ $time('event_time') }}</span></div>
<p class="tag">{{ $date?->format('F Y') }} · Philippine time</p>
<h3>{{ $venue }}</h3>
<p>{{ $address }}</p>
@if($website && $section('map') && filled($venue))
@php
    // Maps short links are for navigation. The embed expects a place query.
    $embedQuery = filter_var($mapQuery, FILTER_VALIDATE_URL) ? trim($venue.', '.$address, ', ') : $mapQuery;
@endphp
<div class="venue-map">
 <iframe title="Map of {{ $venue }}" src="https://www.google.com/maps?q={{ rawurlencode($embedQuery) }}&amp;z=16&amp;output=embed" width="800" height="400" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
</div>
@endif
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
<p class="tag">Black &amp; ruby red</p>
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
@if($countPhotos>=6)
<section class="light inset">
 <p class="tag">Portraits of the debutante</p>
 <h2>{{ $first }} at <em>eighteen</em></h2>
 <div class="triptych" data-rise>
 @foreach([4,5,3] as $position)
 <img loading="lazy" src="{{ $albumPhotoList[$position] }}" alt="{{ $first }}, portrait {{ $position+1 }}">
 @endforeach
 </div>
</section>
@endif
<section id="gallery">
<p class="tag">XVIII</p><h2>In <em>velvet</em></h2>
<div class="album">
@foreach($photoList as $idx=>$url)
<button type="button" data-full="{{ $url }}" aria-label="Enlarge portrait {{ $idx+1 }}"><img fetchpriority="low" decoding="async" width="600" height="900" src="{{ $albumPhotoList[$idx] }}" alt="{{ $first }}, portrait {{ $idx+1 }}"></button>
@endforeach
</div>
<dialog aria-label="Portrait viewer"><img alt=""><button aria-label="Previous portrait">‹</button><span></span><button aria-label="Next portrait">›</button><button aria-label="Close viewer">×</button><a target="_blank" rel="noopener">View original</a></dialog>
</section>
@endif
@if(filled($answers['gift_message'] ?? null))
<section class="stage inset" id="gifts">
 <div class="desk">
 <div class="scene"><img loading="lazy" src="/images/velvet/jewel.webp" alt="Ruby pendant on a black ribbon beside candlelight and velvet"></div>
 <div class="cardstock" data-rise>
  <div class="bloom" style="width:90px"></div>
  <h3>A note on <em>gifts</em></h3>
  <p>{{ $answers['gift_message'] }}</p>
  <div class="pen">{{ $first }}</div>
 </div></div>
</section>
@endif
<section id="rsvp" tabindex="-1" class="stage inset"><div class="folds"></div>
<div class="pair"><div>
<div class="bloom" style="margin:auto"></div>
<p class="tag">A seat for you</p>
<h2>Kindly <em>RSVP</em></h2>
<p>{{ $answers['rsvp_note'] ?? '' }}</p>
@if($deadline)<p>Please reply by {{ $deadline->format('F j, Y') }}.</p>@endif
</div><div>@include('debuts.partials.rsvp-form')</div></div></section>
<footer><a href="#top" class="pen">{{ $displayName }}</a><p class="tag">{{ $date?->format('d · m · Y') }}</p></footer></div>
<script>
(()=>{
const all=s=>Array.from(document.querySelectorAll(s)),one=s=>document.querySelector(s);
const gate=one('#jacket'),pages=one('#pages'),seal=one('#seal'),repeat=one('#repeat');
let timer;
function closeGate(){
 clearTimeout(timer);
 gate.classList.remove('opening');gate.hidden=false;pages.inert=true;
 seal.focus({preventScroll:true});
}
function reveal(target){
 clearTimeout(timer);
 gate.hidden=true;pages.inert=false;gate.classList.remove('opening');
 target.focus({preventScroll:true});
 target.scrollIntoView({behavior:'instant',block:'start'});
}
seal.onclick=()=>{
 if(gate.classList.contains('opening'))return;
 gate.classList.add('opening');
 timer=setTimeout(()=>reveal(one('#top')),matchMedia('(prefers-reduced-motion:reduce)').matches?0:2700);
};
one('.skip').onclick=()=>reveal(one('#rsvp'));
repeat.onclick=closeGate;
gate.onkeydown=e=>{
 if(e.key==='Escape')reveal(one('#top'));
 if(e.key==='Tab'){e.preventDefault();(document.activeElement===seal?one('.skip'):seal).focus()}
};
if(!location.hash && one('#mb-rsvp-status')?.hidden)closeGate();
window.addEventListener('hashchange',()=>{if(!gate.hidden && location.hash)reveal(document.getElementById(location.hash.slice(1))||one('#top'))});
const save=one('#saveDate');
if(save)save.onclick=()=>{
 const {title,start,place}=save.dataset;
 const clean=s=>s.replace(/\\/g,'\\\\').replace(/\r?\n/g,'\\n').replace(/[,;]/g,'\\$&');
 const stamp=new Date().toISOString().replace(/[-:]/g,'').split('.')[0]+'Z';
 const lines=['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//We Want You There//Debut//EN','BEGIN:VEVENT','UID:'+location.pathname.slice(1).replace(/\//g,'-')+'@wewantyouthere.com','DTSTAMP:'+stamp,'DTSTART:'+start,'SUMMARY:'+clean(title),'LOCATION:'+clean(place),'END:VEVENT','END:VCALENDAR',''];
 const a=document.createElement('a');
 a.href=URL.createObjectURL(new Blob([lines.join('\r\n')],{type:'text/calendar;charset=utf-8'}));a.download='debut.ics';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),15000);
};
const observe=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{
 if(!isIntersecting)return;
 target.classList.add('seen');
 observe.unobserve(target);
}),{threshold:.04});
all('[data-rise],.bloom').forEach(el=>observe.observe(el));
const quiet=matchMedia('(prefers-reduced-motion:reduce)');
all('.bloom').forEach(rose=>{
 rose.setAttribute('role','button');rose.tabIndex=0;
 rose.setAttribute('aria-label','Scatter rose petals');
 rose.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();rose.click()}};
 rose.onclick=()=>{
  if(quiet.matches||rose.childElementCount)return;
  for(let i=0;i<14;i++){
   const petal=document.createElement('i');
   petal.style.setProperty('--r',i*360/14+'deg');
   petal.style.animationDelay=(i%4)*.055+'s';
   rose.append(petal);
  }
  setTimeout(()=>rose.replaceChildren(),1800);
 };
});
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
 const preview=item.querySelector('img');
 img.src=preview.currentSrc || preview.src;
 img.alt=preview.alt;
 dialog.querySelector('a').href=item.dataset.full;
 for(const offset of [-1,1])items[(index+offset+items.length)%items.length].querySelector('img').decode().catch(()=>{});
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