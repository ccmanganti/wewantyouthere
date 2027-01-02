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

nav:after{content:'';position:absolute;inset:auto 0 -1px;height:3px;background:linear-gradient(90deg,#536b50,#cfab63);transform-origin:left;transform:scaleX(var(--read,0))}
section{padding-block:clamp(84px,13svh,162px)}
#day,#kin,#lights,#wish{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:90svh}
#bands,#rose{width:min(100%,340px);display:block;color:#465c41}
#bands svg,#rose svg{width:100%;display:block;overflow:visible;filter:drop-shadow(0 6px 5px #50371221);margin:0 auto 12px}
#bands .bandA,#bands .bandB,.overlap{transition:transform 1s ease,opacity .45s}
#bands:not(.joined) .bandA{transform:translateX(-46px) rotate(-8deg)}
#bands:not(.joined) .bandB{transform:translateX(46px)}
#bands:not(.joined) .overlap{opacity:0}
#bands.joined .overlap{transition-delay:.9s}
.glint{transform-origin:98px 65px;animation:gleam 3s infinite}
#month,#wishCard{width:min(100%,440px);padding:35px 16px;margin:30px auto 0;background:#fffdf8;border:1px solid #d5c79e;box-shadow:0 13px 38px #38442516;animation:rise .65s both}
#dates{display:grid;grid-template-columns:repeat(7,1fr);gap:6px 0;margin:22px auto;align-items:center}
#dates>*{line-height:32px}#dates strong{background:#60765b;border-radius:50%;color:white;width:32px;justify-self:center;box-shadow:0 0 0 3px #e9d7a6}
#venues,#kin,#wish{background:#efece3}
#venues h2,#kin h2,#lights h2,#wish h2{font-style:italic;margin:15px auto 35px;font-size:clamp(39px,6vw,70px)}
#venues article{padding:50px 16px;background:#fffcf5;box-shadow:0 12px 36px #66573714;border:1px solid #aba98977;border-radius:46% 46% 5px 5px/30% 30% 5px 5px}
.etch{display:block;width:150px;margin:0 auto 26px;stroke:#91733c;stroke-width:1.7;fill:none;stroke-linejoin:round;stroke-linecap:round}
.traced .etch path{stroke-dasharray:1;animation:traceScene 2.6s ease-out both}
@keyframes traceScene{from{stroke-dashoffset:1}to{stroke-dashoffset:0}}
#lights{color:#fff9e7;background:radial-gradient(ellipse at 50% 55%,#53624b,#233d34 78%)}
#lights p{max-width:440px;font-family:Georgia;font-style:italic;font-size:18px}
.tapers{display:flex;margin:90px auto 20px;width:min(100%,510px);align-items:end}
.tapers button{flex:1;display:grid;justify-items:center;gap:26px;padding:12px 0;color:#fff6dc;background:transparent}
.wick{position:relative;display:block;width:clamp(34px,8vw,58px);height:125px;border-radius:50% 50% 6px 6px/5% 5% 3px 3px;background:linear-gradient(90deg,#ac9e85,#fff4d8 35%,#eaddbf 72%,#978f7c);border-bottom:9px double #bb9953;box-shadow:0 13px 10px -8px #152820}
.tapers button:nth-child(2) .wick{height:178px}
.wick:before,.wick:after,.wick i{content:'';position:absolute;left:50%;top:-9px;width:2px;height:15px;background:#493629}
.wick i{width:21px;height:40px;margin-left:-10px;top:-39px;transform-origin:bottom;border-radius:80% 20% 60% 40%;background:radial-gradient(ellipse at 50% 73%,white,#fff8bd 38%,#ffad3c 77%);opacity:0;transition:opacity .6s;animation:flicker .8s infinite alternate}
.wick:after{width:220px;height:220px;top:-130px;margin-left:-110px;background:radial-gradient(#ffc34d88,transparent 68%);pointer-events:none;opacity:0;transition:opacity .8s}
.tapers [aria-pressed=true] .wick i,.tapers [aria-pressed=true] .wick:after{opacity:1}
#blessing{min-height:70px;color:#ffe5af}#allLights{color:#374c34}
#kin{min-height:75svh}
.parents{width:min(100%,860px);margin:10px auto}
.parents div{padding:35px 0;border-block:1px solid #bba36e88}
.parents p{font-size:clamp(21px,3vw,30px);max-width:310px;margin:18px auto}
#family{background:#f8f5ed}
.party article{padding:48px 0}
.party button{margin-top:18px}
.party .meaning{font:italic 17px/1.6 Georgia;color:#526649;max-width:370px;margin:20px auto 0;animation:rise .6s both}
#rose svg{max-width:244px;transition:transform 1.4s}
#rose g path{transform-origin:120px 110px;transform:scale(calc(var(--size)*.72),calc(var(--size)*.58));transition:transform 1.1s var(--delay)}
#rose[aria-expanded=true] g path{transform:scale(var(--size))}
#rose[aria-expanded=true] svg{transform:rotate(28deg)}
#wishCard textarea{display:block;width:100%;font:italic 19px/1.65 Georgia;color:inherit;background:transparent;border:1px solid var(--rule);padding:16px;margin-top:16px;resize:vertical}
#bands[aria-expanded=true],#rose[aria-expanded=true]{color:var(--dark);background:transparent}
footer .actions,footer .title,footer small{position:relative;z-index:3}
footer .bloom{width:min(47%,360px)}
#replay{color:#294740}
#allLights:hover,footer .btn:hover{background:#fff1cb;color:#263825;box-shadow:0 0 20px #f4db9160}
#lights .tapers button:hover .wick{box-shadow:0 0 21px #ffe9ac55}
#month,#wishCard{scroll-margin-top:min(18vh,140px)}
#lights .tapers button:focus-visible{outline-color:#f9de9e}
@media(max-width:500px){nav{gap:clamp(5px,2.4vw,11px);font-size:clamp(8px,2.34vw,10px);letter-spacing:.02em}.tapers .caps{letter-spacing:.08em}#venues .pair{gap:42px}#listen{padding:10px 13px}}

[hidden]{display:none!important}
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
<nav aria-label="Wedding invitation"><a href="#invitation">Invitation</a><a href="#day">The day</a><a href="#venues">Venues</a><a href="#family">Sponsors</a><a href="#wedding-party">Entourage</a><a href="#wish">Wishes</a></nav>
<section id="day">
<h2><img class="title" src="/images/sage/family.webp" alt="{{ $a['family'] }}"></h2>
<small class="sub">Nuptials · January 10, 2027</small>
<button id="bands" aria-expanded="false" aria-controls="month">
<svg viewBox="0 0 360 175" aria-hidden="true">
<defs><linearGradient id="metal" x2="1" y2=".7"><stop stop-color="#a77835"/><stop offset=".25" stop-color="#ffedb4"/><stop offset=".47" stop-color="#bb873c"/><stop offset=".7" stop-color="#fff3bf"/><stop offset="1" stop-color="#926328"/></linearGradient></defs>
<g fill="none" stroke="url(#metal)" stroke-width="8">
<g class="bandA"><circle cx="145" cy="98" r="59"/><circle cx="145" cy="98" r="53" stroke-width="1"/></g>
<g class="bandB"><circle cx="215" cy="98" r="59"/><circle cx="215" cy="98" r="53" stroke-width="1"/>
<path d="M195 19L204 9H226L235 19L215 39Z M195 19H235 M204 9L215 39L226 9" fill="#fffcf0" stroke-width="2"/></g>
<path class="overlap" d="M188 58A59 59 0 0 0 168 44"/></g>
<path class="glint" fill="#fff" stroke="#be984f" d="M98 45Q100 64 118 65Q100 67 98 85Q96 67 78 65Q96 64 98 45"/>
</svg><span class="caps">Tap the rings for the calendar</span></button>
<div id="month" hidden><h3>January 2027</h3><div id="dates"></div><a href="#venues" class="btn primary">Sunday the 10th · View venues ↓</a></div>
<div class="clock" role="timer"></div>
<div class="actions"><button class="btn primary" id="calendar">Add to calendar</button><button class="btn" id="share">Share invitation</button></div>
<div id="notice" role="status"></div>
</section>
<section id="venues"><small>Sunday · January 10</small><h2>Where we gather</h2>
<div class="pair">
<article><svg class="etch" aria-hidden="true" viewBox="0 0 160 120"><path pathLength="1" d="M12 104H148M29 104V59L61 35V104M99 104V35L131 59V104M20 60L61 28M140 60L99 28M61 35L80 16L99 35M80 16V2M74 8H86M70 104V81Q70 72 80 67Q90 72 90 81V104M38 84V70Q44 58 50 70V84ZM110 84V70Q116 58 122 70V84ZM80 37a9 9 0 1 1-.1 0M61 59H99M54 109H106M49 114H111"/></svg><small>Ceremony · 2:00 PM</small><h3>Black Nazarene Church</h3><p>Purok Balete, Brgy. Lubigan, San Jose, Tarlac</p><button class="btn" aria-pressed="true" data-venue="Black Nazarene Church">Ceremony map</button></article>
<article><svg class="etch" aria-hidden="true" viewBox="0 0 160 120"><path pathLength="1" d="M10 107H150M33 107V41M127 107V41M20 40Q65 35 80 9Q95 35 140 40ZM30 45Q80 90 130 45M44 55v8a3 3 0 1 0 .1 0M80 67v7a3 3 0 1 0 .1 0M116 55v8a3 3 0 1 0 .1 0M48 106L55 86H105L112 106M54 86H106M76 86L70 73Q80 78 90 73L84 86M16 107Q8 94 11 80Q24 88 24 107M136 107Q136 88 149 80Q152 94 144 107"/></svg><small>Reception to follow</small><h3>Casa Richi</h3><p>Purok Balete, Brgy. Lubigan, San Jose, Tarlac</p><button class="btn" aria-pressed="false" data-venue="Casa Richi">Reception map</button></article>
</div>
<div class="map"><small id="which"></small><iframe title="Wedding venue map" loading="lazy" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe><a target="_blank" rel="noopener" class="btn" id="maps">View Lubigan on Google Maps ↗</a> <button class="btn" id="copy">Copy address</button><output id="copied"></output></div>
</section>
<section id="lights">
<small>For the newlyweds</small><h2>Light a candle</h2>
<p>Tap each candle to wish {{ $a['couple'] }} a lifetime of love, joy and peace.</p>
<div class="tapers">
<button aria-pressed="false" data-light="0"><span class="wick"><i></i></span><span class="caps">Love</span></button><button aria-pressed="false" data-light="1"><span class="wick"><i></i></span><span class="caps">Joy</span></button><button aria-pressed="false" data-light="2"><span class="wick"><i></i></span><span class="caps">Peace</span></button>
</div>
<p id="blessing" aria-live="polite">Choose a candle to begin.</p>
<button class="btn" id="allLights">Light all three</button>
</section>
<section id="kin"><small>With the blessing of</small><h2>Our families</h2>
<div class="pair parents"><div><small>Parents of the groom</small><p>{{ $a['groom_parents'] }}</p></div><div><small>Parents of the bride</small><p>{{ $a['bride_parents'] }}</p></div></div>
</section>
<section id="family"><h2><img class="title" src="/images/sage/principal.webp" alt="Principal Sponsors"></h2>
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
<section id="wish"><small>For {{ $a['couple'] }}</small><h2>A wedding wish</h2>
<button id="rose" aria-expanded="false" aria-controls="wishCard"><svg aria-hidden="true" viewBox="0 0 240 220"><defs><radialGradient id="silk"><stop stop-color="#ddcaa8"/><stop offset=".6" stop-color="#faf6eb"/><stop offset="1" stop-color="#fff"/></radialGradient></defs>
<path fill="#708461" d="M119 112Q21 147 9 50Q87 46 119 112M115 109Q197 68 232 149Q159 179 115 109M108 102Q56 111 37 196Q120 189 108 102"/>
<g transform="rotate(0 120 110)"><path style="--delay:0s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(45 120 110)"><path style="--delay:0.055s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(90 120 110)"><path style="--delay:0.11s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(135 120 110)"><path style="--delay:0.165s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(180 120 110)"><path style="--delay:0.22s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(225 120 110)"><path style="--delay:0.275s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(270 120 110)"><path style="--delay:0.33s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(315 120 110)"><path style="--delay:0.385s;--size:1" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(22 120 110)"><path style="--delay:0.12s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(67 120 110)"><path style="--delay:0.175s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(112 120 110)"><path style="--delay:0.22999999999999998s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(157 120 110)"><path style="--delay:0.28500000000000003s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(202 120 110)"><path style="--delay:0.33999999999999997s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(247 120 110)"><path style="--delay:0.395s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(292 120 110)"><path style="--delay:0.45s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(337 120 110)"><path style="--delay:0.505s;--size:0.77" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(44 120 110)"><path style="--delay:0.24s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(89 120 110)"><path style="--delay:0.295s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(134 120 110)"><path style="--delay:0.35s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(179 120 110)"><path style="--delay:0.405s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(224 120 110)"><path style="--delay:0.45999999999999996s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(269 120 110)"><path style="--delay:0.515s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(314 120 110)"><path style="--delay:0.5700000000000001s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g><g transform="rotate(359 120 110)"><path style="--delay:0.625s;--size:0.54" d="M120 114C98 87 55 32 102 18Q120 10 129 17C166 8 179 67 120 114" fill="url(#silk)" stroke="#dfd4b9" stroke-width="1.2"/></g>
<circle cx="120" cy="110" r="12" fill="url(#metal)"/></svg><span class="caps">Tap the flower to write a wish</span></button>
<div hidden id="wishCard"><label for="words">Your message to {{ $a['couple'] }}</label>
<textarea id="words" maxlength="500" rows="4" placeholder="May your marriage be filled with…"></textarea>
<div class="actions"><button id="copyWish" class="btn">Copy wish</button><button id="sendWish" class="btn primary">Share wish</button></div>
<output id="wishState">Only you can see this until you share it.</output></div>
</section>
<footer><img class="bloom bottom" src="/images/sage/bouquet.webp" alt=""><img class="bloom top" src="/images/sage/bouquet.webp" alt=""><img class="title" alt="{{ $a['couple'] }}" src="/images/sage/names.webp"><small>January 10, 2027</small><div class="actions"><a class="btn" style="color:#294740" href="#invitation">Back to invitation ↑</a><button class="btn" id="replay">Replay envelope</button></div></footer>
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

const bands=one('#bands'),month=one('#month'),rose=one('#rose');
'SMTWTFS'.split('').forEach(day=>add(one('#dates'),'small',day));
for(let i=-4;i<=31;i++)add(one('#dates'),i===10?'strong':'span',i>0?i:'');
function togglePanel(button,panel,openText,closedText){
 const open=panel.hidden;
 panel.hidden=!open;button.setAttribute('aria-expanded',String(open));
 button.querySelector('span').textContent=open?openText:closedText;
 if(open)panel.scrollIntoView({block:'center'});
}
bands.onclick=()=>{
 togglePanel(bands,month,'Close calendar','Tap the rings for the calendar');
 bands.classList.add('joined');
 if(motion&&bands.animate)bands.animate([{transform:'scale(1)'},{transform:'scale(1.09)'},{transform:'scale(1)'}],500);
};
const tapers=all('[data-light]'),prayers=['May love bring you closer every day.','May laughter fill your home.','May you find peace in each other.'];
function illuminate(){
 const lit=tapers.filter(b=>b.getAttribute('aria-pressed')==='true');
 one('#allLights').textContent=lit.length===3?'Blow out the candles':'Light all three';
 one('#blessing').textContent=lit.length===3?'May love, joy and peace fill your home, today and always.':lit.map(b=>prayers[b.dataset.light]).join(' ')||'Choose a candle to begin.';
}
tapers.forEach(b=>b.onclick=()=>{b.setAttribute('aria-pressed',String(b.getAttribute('aria-pressed')!=='true'));illuminate()});
one('#allLights').onclick=()=>{
 const light=tapers.some(b=>b.getAttribute('aria-pressed')!=='true');
 tapers.forEach(b=>b.setAttribute('aria-pressed',String(light)));illuminate();
};
const meanings={Candle:'The candles represent the light that guides the couple through married life.',Veil:'A single veil rests over the couple, a sign of the home they will share.',Cord:'The cord loops into a figure eight, a symbol of a lasting bond.','Ring Bearer':'The unbroken circle of each ring represents enduring love.','Coin Bearer':'The coins represent a promise to share what life brings.','Bible Bearer':'The Bible represents the faith that guides the couple.','Flower Girl':'Petals along the aisle welcome the bride and mark the start of a new chapter.'};
all('.party article').forEach(box=>{
 const meaning=meanings[box.querySelector('h3').textContent];
 if(!meaning)return;
 const b=add(box,'button','What it means'),p=add(box,'p',meaning);
 p.hidden=true;p.className='meaning';b.className='btn';b.setAttribute('aria-expanded','false');
 b.onclick=()=>{p.hidden=!p.hidden;b.textContent=p.hidden?'What it means':'Close';b.setAttribute('aria-expanded',String(!p.hidden));
 const icon=box.querySelector('svg');if(!p.hidden&&motion&&icon.animate)icon.animate([{transform:'scale(.85)'},{transform:'scale(1.18)'},{transform:'scale(1)'}],700)};
});
rose.onclick=e=>{
 togglePanel(rose,one('#wishCard'),'Fold the flower','Tap the flower to write a wish');
 if(!one('#wishCard').hidden)scatter(e);
};
const words=one('#words'),state=one('#wishState');
words.oninput=()=>state.textContent='Only you can see this until you share it.';
async function wish(share){
 const text=words.value.trim();
 if(!text){state.textContent='Write a wish first.';words.focus();return}
 if(share&&navigator.share){
 try{await navigator.share({text});return}catch(err){if(err.name==='AbortError')return}
 }
 try{await navigator.clipboard.writeText(text);state.textContent='Copied. Paste your wish into a message to the couple.'}
 catch{words.select();state.textContent='Your wish is selected. Copy it to share.'}
}
one('#copyWish').onclick=()=>wish(false);
one('#sendWish').onclick=()=>wish(true);
if(!navigator.share)one('#sendWish').hidden=true;
one('#replay').onclick=()=>{
 song.pause();song.currentTime=0;
 history.replaceState(null,'',location.pathname+location.search);
 window.scrollTo({top:0,behavior:'instant'});
 letter.classList.remove('breaking');skip.textContent='Open without music';letter.showModal();
};
const links=all('nav a'),stops=links.map(a=>one(a.hash)),bar=one('nav');
let pending=false;
function readPosition(){
 pending=false;
 const page=document.documentElement;
 bar.style.setProperty('--read',String(Math.min(1,scrollY/Math.max(1,page.scrollHeight-innerHeight))));
 let current=0;
 stops.forEach((s,i)=>{if(s.getBoundingClientRect().top<innerHeight*.42)current=i});
 if(one('#lights').getBoundingClientRect().top<innerHeight*.42&&one('#family').getBoundingClientRect().top>=innerHeight*.42)current=-1;
 links.forEach((a,i)=>a.classList.toggle('active',i===current));
}
function queueRead(){if(!pending){pending=true;requestAnimationFrame(readPosition)}}
addEventListener('scroll',queueRead,{passive:true});addEventListener('resize',queueRead);readPosition();
if('IntersectionObserver' in window){
 const scenes=new IntersectionObserver(entries=>entries.forEach(({target,isIntersecting})=>{
 if(!isIntersecting)return;
 scenes.unobserve(target);target.classList.add('traced');
 if(target===bands)target.classList.add('joined');
 if(!motion||!target.animate)return;
 const side=target.closest('.pair')?(target.matches(':first-child')?-1:1):0;
 target.animate([{transform:'translate('+side*36+'px,38px)',opacity:0},{transform:'none',opacity:1}],{duration:950,easing:'cubic-bezier(.22,.68,.26,1)'});
 target.querySelectorAll('.symbol path').forEach(p=>p.getAnimations?.().forEach(a=>a.currentTime=0));
 }),{rootMargin:'0px 0px -8% 0px'});
 all('section h2,article,.parents div,#bands,.clock,.map,.tapers button,#rose,.names li,footer .title').forEach(n=>scenes.observe(n));
}else bands.classList.add('joined');

</script></body></html>