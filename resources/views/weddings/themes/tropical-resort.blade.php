@php
$preview = $isPreview ?? false;
$photos = $photoUrls ?? [];
$val = fn($key, $placeholder = '') => $display($key, $placeholder);
$bride = $val('bride_name', 'Amelia');
$groom = $val('groom_name', 'Gabriel');
$photo = fn($key) => $photos[$key] ?? null;
$hasRsvp = ($premiumAccess ?? $hasPremium ?? false) && ($sections['guests'] ?? true);
$deadline = $answers['rsvp_deadline'] ?? '';
$closed = false;
if ($deadline) { try { $closed = \Carbon\CarbonImmutable::parse($deadline, 'Asia/Manila')->endOfDay()->isPast(); } catch (\Throwable $e) {} }
@endphp
<style>
.tr-invite{--cream:#faf6ed;--sand:#dfc8a7;--olive:#657057;--ink:#423a2c;--gold:#b38b53;--soft:#f4ecdf;color:var(--ink);background:var(--cream);font:16px/1.7 Georgia,serif;overflow:hidden;isolation:isolate}
.tr-invite *{box-sizing:border-box}.tr-invite h1,.tr-invite h2,.tr-invite h3,.tr-invite p{margin:0}.tr-invite h1,.tr-invite h2,.tr-invite h3{font-family:Georgia,serif;font-weight:400;line-height:1.05}.tr-invite h2{font-size:clamp(2.5rem,6vw,5rem);letter-spacing:-.045em}.tr-invite h3{font-size:2.1rem}.tr-eyebrow{font:600 11px/1.5 Arial,sans-serif;letter-spacing:.24em;text-transform:uppercase}.tr-invite a,.tr-invite button{font-family:Arial,sans-serif}.tr-invite a{color:inherit}.tr-button{display:inline-flex;align-items:center;justify-content:center;min-height:48px;padding:12px 24px;border:1px solid #b18e60;border-radius:40px;background:#655e42;color:#fff!important;font:600 12px Arial,sans-serif;letter-spacing:.12em;text-transform:uppercase;text-decoration:none;cursor:pointer}.tr-button:hover{background:#494a36}
.tr-intro{position:fixed;inset:0;z-index:1000;background:#eee6d6;display:grid;place-items:center;overflow:hidden;transition:visibility 1s,opacity 1s}.tr-intro:before,.tr-intro:after{content:"";position:absolute;inset:0 50% 0 0;background:repeating-linear-gradient(88deg,#fff8e8a8 0,#ddcdb798 5%,#fdf9f0cf 11%,#ede2cfbb 17%);box-shadow:8px 0 25px #9a82643b;transform-origin:top left;transition:transform 1.55s cubic-bezier(.45,.02,.25,1),opacity 1.35s;animation:tr-veil 5s ease-in-out infinite alternate}.tr-intro:after{inset:0 0 0 50%;transform-origin:top right;animation-delay:-2s}.tr-intro.open{pointer-events:none;opacity:0;visibility:hidden;transition-delay:1.05s}.tr-intro.open:before{animation:none;transform:translateX(-105%) rotate(-10deg)}.tr-intro.open:after{animation:none;transform:translateX(105%) rotate(10deg)}.tr-intro-card{position:relative;z-index:1;text-align:center;padding:44px 20px;width:min(90%,500px);background:#fbf7ecce;border:1px solid #c5ae8b;box-shadow:0 16px 100px #6b4d4130;border-radius:50% 50% 4px 4px;transition:opacity .6s}.tr-intro.open .tr-intro-card{opacity:0}.tr-intro-card h2{font-size:clamp(3rem,10vw,5.8rem);margin:17px 0}.tr-intro-card p{margin-bottom:25px}
.tr-rings{position:relative;width:105px;height:66px;margin:16px auto}.tr-rings i{position:absolute;width:57px;height:57px;left:5px;top:3px;border:5px solid #c9a76b;border-left-color:#8d6338;border-bottom-color:#f4d9a1;border-radius:50%;box-shadow:inset 0 0 4px #9a7145,0 3px 8px #80643b3d;transform:rotate(-30deg) scaleX(.85);animation:tr-ring 4s ease-in-out infinite}.tr-rings i+i{left:44px;top:6px;transform:rotate(30deg) scaleX(.85);animation-delay:-2s}.tr-rings i+i:before{content:"";position:absolute;top:-11px;left:19px;width:12px;height:12px;background:linear-gradient(135deg,#fff,#b9bea6,#f7f3e7);transform:rotate(45deg);border:1px solid #cab88d}
.tr-hero{position:relative;min-height:100svh;display:grid;grid-template-columns:1fr 1fr;align-items:center;max-width:1500px;margin:auto;padding:6vw 8vw;gap:5vw;background:radial-gradient(ellipse at 0% 100%,#dfd3ac88,transparent 50%)}.tr-hero-copy{position:relative;z-index:2;text-align:center}.tr-hero h1{font-size:clamp(4.5rem,10vw,10rem);line-height:.86;letter-spacing:-.07em;margin:30px 0}.tr-hero h1 em{display:block;color:#a58250;font-size:.48em;font-weight:400;line-height:1.2}.tr-date{font-size:1.3rem;margin:22px 0!important}.tr-hero-frame{position:relative;aspect-ratio:4/5;border-radius:48% 48% 2px 2px;overflow:hidden;border:9px solid #f8f4e8;outline:1px solid #b49d6e;box-shadow:0 22px 75px #75654d38;background:#e3d1b9;animation:tr-arrive 1.35s both}.tr-hero-frame img,.tr-photo img,.tr-gallery img{display:block;width:100%;height:100%;object-fit:cover;object-position:center 38%}.tr-hero-frame img{animation:tr-photo 24s ease-in-out infinite alternate}
.tr-botanical{position:absolute;pointer-events:none;width:150px;height:320px;z-index:1;bottom:-38px;left:0;transform-origin:bottom center;animation:tr-sway 7s ease-in-out infinite alternate;opacity:.8}.tr-botanical.right{left:auto;right:0;transform:scaleX(-1);animation:tr-sway-right 7s ease-in-out infinite alternate}.tr-botanical:before{content:"";position:absolute;left:50%;bottom:0;height:100%;width:2px;background:#657057;transform:rotate(-19deg);transform-origin:bottom}.tr-botanical i{display:block;position:absolute;width:83px;height:25px;background:linear-gradient(20deg,#455747,#a4aa80);border-radius:100% 0 100% 0;left:36%;bottom:calc(var(--i)*34px);transform:rotate(calc(-60deg + var(--i)*3deg));transform-origin:0 50%}.tr-botanical i:nth-child(even){left:13%;transform:rotate(145deg)}.tr-petals{position:absolute;inset:0;overflow:hidden;pointer-events:none}.tr-petals i{position:absolute;top:-50px;left:calc(var(--i)*8%);width:16px;height:23px;border-radius:90% 10% 70% 30%;background:linear-gradient(135deg,#fff8e8,#d9b494);opacity:0;animation:tr-petal calc(12s + var(--i)*.8s) linear infinite;animation-delay:calc(var(--i)*-1.6s)}
.tr-section{position:relative;padding:clamp(65px,10vw,145px) max(7vw,24px);text-align:center}.tr-section>p{max-width:660px;margin:24px auto}.tr-section h2{margin:14px 0 24px}.tr-story{display:grid;grid-template-columns:1fr 1fr;gap:7vw;align-items:center;background:#eee3cc}.tr-story-copy{text-align:left}.tr-story-copy p{margin:20px 0}.tr-photo{aspect-ratio:4/5;overflow:hidden;border-radius:3px 3px 48% 48%;border:8px solid #f9f4e7;box-shadow:0 10px 40px #69543c2b}.tr-photo-stack{position:relative;margin:0 12% 0 0}.tr-photo-stack .tr-photo:nth-child(2){position:absolute;width:44%;right:-14%;bottom:-10%;border-radius:50% 50% 3px 3px;transform:rotate(6deg)}
.tr-milestones{background:#414c3b;color:#f7eedb}.tr-milestones .tr-eyebrow{color:#d3b783}.tr-schedule{display:grid;grid-template-columns:1fr 1fr;max-width:1000px;margin:42px auto 0;gap:28px}.tr-event{padding:38px 22px;border:1px solid #c4b18b80;border-radius:48% 48% 3px 3px;background:#ffffff08}.tr-event .tr-time{font-size:2.6rem;color:#eac991;margin:16px 0}.tr-event p{margin:10px 0}.tr-candles{display:flex;justify-content:center;align-items:end;gap:18px;margin:0 auto 32px;height:92px}.tr-candles i{position:relative;width:27px;height:65px;background:linear-gradient(90deg,#b7a680,#f5e5bc 45%,#d8c49a);border-radius:50% 50% 4px 4px/5px 5px 4px 4px;box-shadow:0 0 24px #f8c87945}.tr-candles i:nth-child(2){height:82px}.tr-candles i:before{content:"";position:absolute;left:8px;top:-21px;width:12px;height:22px;border-radius:75% 25% 65% 35%;background:linear-gradient(#ffecb0,#fbc265 67%,#d88339);box-shadow:0 0 24px 7px #f0af5470;animation:tr-flame 1.6s infinite alternate}.tr-candles i:nth-child(2):before{animation-delay:-.8s}
.tr-family{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;max-width:830px;margin:32px auto}.tr-family>div{padding:30px;border:1px solid #cdb898}.tr-family p{white-space:pre-line;margin:10px 0}.tr-family h3{font-size:1.5rem}.tr-swatches{display:flex;justify-content:center;gap:9px;flex-wrap:wrap;margin:25px 0}.tr-swatches i{height:65px;width:65px;border-radius:50%;border:2px solid #fff8e7;box-shadow:0 0 0 1px #c7b494}.tr-attire{background:#e4d6bd}.tr-gallery{display:grid;grid-template-columns:1.25fr 1fr 1fr;gap:14px;max-width:1120px;margin:36px auto}.tr-gallery figure{margin:0;aspect-ratio:3/4;overflow:hidden;border-radius:48% 48% 2px 2px;border:5px solid white}.tr-gallery figure:nth-child(2){transform:translateY(30px);border-radius:2px 2px 45% 45%}.tr-gallery img{transition:transform .7s}.tr-gallery figure:hover img{transform:scale(1.06)}
.tr-gift{padding-top:80px;background:#f4ebd9}.tr-flower{position:relative;width:88px;height:88px;margin:0 auto 25px;animation:tr-bloom 8s ease-in-out infinite alternate}.tr-flower i{position:absolute;width:32px;height:48px;left:28px;top:0;border-radius:50%;background:linear-gradient(#fff9ea,#e3bd95);transform-origin:center 44px;transform:rotate(calc(var(--i)*45deg));box-shadow:inset 0 0 5px #ad865a38}.tr-flower:after{content:"";position:absolute;inset:35px;border-radius:50%;background:#b58f4c}
.tr-close{display:grid;grid-template-columns:1fr 1fr;gap:5vw;align-items:center;background:#ddd0b3}.tr-close .tr-photo{border-radius:45% 45% 4px 4px}.tr-invite form{display:grid;gap:12px;text-align:left;margin:25px auto;max-width:440px}.tr-invite input,.tr-invite select,.tr-invite textarea{width:100%;padding:12px;border:1px solid #b8a88d;border-radius:5px;background:#fffaf1;color:#423a2c;font:16px Arial,sans-serif}.tr-invite label{font:12px Arial,sans-serif}.tr-invite .tr-footer{padding:36px;text-align:center;background:#414c3b;color:#f7eedb}.tr-reveal{transition:opacity .9s,transform .9s}.tr-reveal.waiting{opacity:0;transform:translateY(30px)}
@keyframes tr-veil{to{filter:brightness(1.1);transform:skewX(2deg)}}@keyframes tr-ring{50%{filter:brightness(1.24)}}@keyframes tr-arrive{from{opacity:0;transform:translateY(20px)}}@keyframes tr-photo{to{transform:scale(1.06)}}@keyframes tr-sway{to{transform:rotate(8deg)}}@keyframes tr-sway-right{to{transform:scaleX(-1) rotate(8deg)}}@keyframes tr-petal{0%{opacity:0;transform:translate(0,0) rotate(0)}10%{opacity:.75}90%{opacity:.55}100%{opacity:0;transform:translate(90px,110vh) rotate(500deg)}}@keyframes tr-flame{to{transform:scale(.82,1.15) rotate(8deg);opacity:.8}}@keyframes tr-bloom{to{transform:rotate(18deg) scale(1.06)}}
@media(max-width:700px){.tr-hero{grid-template-columns:1fr;min-height:auto;padding:65px 8vw 42px;gap:34px}.tr-hero h1{font-size:clamp(4rem,18vw,7rem)}.tr-hero-frame{max-width:430px;width:100%;margin:auto}.tr-story,.tr-close{grid-template-columns:1fr;gap:50px}.tr-story-copy{text-align:center}.tr-photo-stack{margin:0 12% 0 0}.tr-schedule,.tr-family{grid-template-columns:1fr}.tr-gallery{gap:7px}.tr-gallery figure{border-width:3px}.tr-botanical{width:80px;height:210px;opacity:.45}.tr-botanical i{width:44px;height:14px;bottom:calc(var(--i)*22px)}.tr-swatches i{width:49px;height:49px}}
@media(prefers-reduced-motion:reduce){.tr-invite *, .tr-invite *:before,.tr-invite *:after{animation:none!important;transition:none!important}.tr-reveal.waiting{opacity:1;transform:none}.tr-intro.open{display:none}}@media print{.tr-intro,.tr-petals,.tr-button{display:none!important}.tr-reveal.waiting{opacity:1;transform:none}}
</style>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Great+Vibes&display=swap">
<style>
.tr-invite{--bloom:url('/wwyt-assets/island-bloom.webp');--script:'Great Vibes','Apple Chancery',cursive;--book:'Cormorant Garamond',Georgia,serif;font:500 clamp(19px,1.55vw,24px)/1.55 var(--book);background:#fcf5e8}
.tr-invite :is(h1,h2,h3){font-family:var(--book);letter-spacing:-.035em;text-wrap:balance}
.tr-invite .tr-eyebrow{font-size:11px;letter-spacing:.24em}
.tr-intro{background:#f8e7cf;isolation:isolate;overflow:auto;padding:18px;transition:background 1.35s,visibility 1.6s}
.tr-intro.open{background:transparent;transition-delay:0s;opacity:1}
.tr-intro:before,.tr-intro:after{animation:none;background:linear-gradient(100deg,#fff4,transparent 40%,#fff2),var(--bloom) left top/200% 100% no-repeat;box-shadow:none;pointer-events:none}
.tr-intro:after{background-position:right bottom}
.tr-intro-card{background:none;border:0;box-shadow:none;width:min(60vw,690px);padding:0;animation:tr-arrive 1.1s both}
.tr-intro.open .tr-intro-card{animation:none}
.tr-intro-card .tr-rings,.tr-botanical,.tr-flower{display:none}
.tr-intro-card h2,.tr-hero h1,.tr-close h2{font:400 clamp(70px,8.5vw,145px)/1.1 var(--script);letter-spacing:0}
.tr-intro-card h2{margin:20px 0 10px;white-space:nowrap}
.tr-intro-card h2 em{font:italic 500 .62em var(--book);color:#956427}
.tr-intro-card p,.tr-date{font:600 clamp(15px,1.6vw,22px) var(--book);letter-spacing:.13em;text-transform:uppercase}
.tr-intro-card p:before,.tr-intro-card p:after{content:"";display:inline-block;vertical-align:middle;width:8%;border-top:1px solid #a78042;margin:0 12px}
.tr-invite .tr-button{background:linear-gradient(108deg,#364432,#576348,#354032);border:1px solid #fadc9d;outline:1px solid #8c6b35;outline-offset:3px;padding:16px 29px;letter-spacing:.19em;font-size:10px;box-shadow:0 9px 22px #57390f36;transition:transform .35s}
.tr-button:hover{transform:translateY(-3px)}
.tr-crest{display:grid;place-items:center;margin:0 auto 20px;width:76px;height:88px;border:1px solid #947134;border-radius:50%;outline:1px solid #b99859;outline-offset:4px;color:#76511e;font:37px var(--script);position:relative;background:#fff4df55;box-shadow:0 0 35px #fff4dd}
.tr-crest:after,.tr-crest:before{position:absolute;content:'✦';font:18px Georgia;top:-13px;color:#93651f;animation:glint 2.2s infinite alternate}
.tr-crest:after{top:auto;bottom:-13px}
.tr-crest span{transform:translate(-9px,-6px)}.tr-crest em{position:absolute;transform:translate(9px,9px);font-style:normal}
@keyframes glint{to{filter:brightness(1.7);scale:1.18}}
.tr-hero,.tr-section{isolation:isolate;overflow:hidden}
.tr-hero{max-width:none;padding:9vw 12vw;background:linear-gradient(125deg,#fffaf0,#f4e3c8);gap:7vw}
.tr-hero:before,.tr-hero:after,#wedding-entourage:before,#wedding-entourage:after,.tr-gift:before,.tr-gift:after,.tr-close:after,.tr-story:after{content:'';position:absolute;pointer-events:none;width:min(50vw,820px);aspect-ratio:1.45;background:var(--bloom) left top/100% auto no-repeat;mask-image:linear-gradient(to bottom,#000 52%,transparent),linear-gradient(to right,#000 56%,transparent);mask-composite:intersect;left:0;top:0;mix-blend-mode:multiply;animation:orchids 10s ease-in-out infinite alternate;transform-origin:top left;z-index:-1}
.tr-hero:after,#wedding-entourage:after,.tr-gift:after,.tr-close:after,.tr-story:after{left:auto;top:auto;bottom:0;right:0;background-position:right bottom;mask-image:linear-gradient(to top,#000 55%,transparent),linear-gradient(to left,#000 60%,transparent);transform-origin:bottom right}
@keyframes orchids{to{transform:scale(1.05) rotate(1.5deg)}}
.tr-hero:before{width:36vw}.tr-hero:after{z-index:1;width:32vw}
.tr-hero-frame,.tr-photo{outline:1px solid #b8904e;outline-offset:7px;box-shadow:0 0 0 12px #fffbef,0 0 0 13px #c5a265,0 26px 68px #573a1e42}
.tr-hero h1{margin:35px auto 12px}.tr-hero h1 em{font:italic 500 .35em/1 var(--book);margin:0 0 8px}
.tr-hero-copy{padding-top:4vw;text-shadow:0 0 18px #fff8ec}
.tr-story,.tr-close{background:linear-gradient(125deg,#dfc5a0,#fff5e1 55%,#e8d1ab);padding:10vw 13vw;gap:10vw}
.tr-story:after,.tr-close:after{width:28vw}
.tr-story-copy p:first-of-type{color:#75502a;font-size:1.17em}
.tr-story-copy h2,.tr-gift h2,#wedding-gallery h2{font-style:italic}
.tr-story-copy:after,.tr-gift .tr-reveal:after{content:"❧";display:block;color:#926327;font-size:45px}
.tr-milestones,.tr-footer{background:radial-gradient(ellipse at top,#596044,#233226 78%)!important}
.tr-milestones:before,.tr-attire:before,#wedding-gallery:before{content:"";position:absolute;inset:20px;outline:1px solid #ba995d;outline-offset:5px;border:1px solid #bba36b88;pointer-events:none}
.tr-event{background:linear-gradient(135deg,#fff1,#0001);border:1px solid #d3b579;outline:1px solid #b59b6477;outline-offset:6px;padding:55px 22px 35px}
.tr-event:before{content:'✧';font:34px Georgia;color:#ebcb8e;display:block;margin-bottom:15px}
.tr-event .tr-time{font:italic 500 clamp(42px,5vw,70px) var(--book)}
.tr-schedule{gap:42px}.tr-event h3{font-size:clamp(26px,2.6vw,41px)}
.tr-candles{filter:drop-shadow(0 -16px 20px #fec46577)}
#wedding-entourage,.tr-gift{background:#fff6e6;padding:10vw 15vw}
#wedding-entourage:before,#wedding-entourage:after{width:32vw}
.tr-family{gap:0}.tr-family>div{border:0;padding:28px 12px}.tr-family>div:nth-child(odd){border-right:1px solid #bd9865}.tr-family>div:nth-child(n+3){border-top:1px solid #bd9865}
.tr-family h3{font:600 11px/1.5 Arial;letter-spacing:.17em;text-transform:uppercase;color:#805724}
.tr-family p{font-size:clamp(22px,2vw,32px);line-height:1.35}
.tr-attire{background:linear-gradient(115deg,#bea381,#f9ebd3 35%,#e5d0b0 70%,#c4a17d)}
.tr-swatches{gap:0;margin:42px 0}.tr-swatches i{width:clamp(47px,7vw,98px);height:clamp(82px,11vw,146px);border-radius:50px 50px 5px 5px;box-shadow:0 7px 15px #53381f33;transform:rotate(-12deg);position:relative}
.tr-swatches i:after{content:'';position:absolute;inset:0;border-radius:inherit;background:linear-gradient(105deg,transparent,#fff5 35%,#0001 55%,#fff3 76%,transparent)}
.tr-swatches i:nth-child(2){transform:rotate(-6deg) translateY(-8px)}.tr-swatches i:nth-child(3){transform:translateY(-12px)}.tr-swatches i:nth-child(4){transform:rotate(6deg) translateY(-8px)}.tr-swatches i:last-child{transform:rotate(12deg)}
#wedding-gallery{background:#faf0dd}.tr-gallery{grid-template-columns:repeat(3,1fr);gap:3vw}
.tr-gallery figure{outline:1px solid #ad874a;outline-offset:5px;box-shadow:0 18px 35px #50331f33}
.tr-invite img{cursor:zoom-in}.tr-invite img:focus-visible{outline:4px solid #ab7936;outline-offset:-7px}
.tr-gift .tr-reveal{max-width:580px;margin:auto;padding:clamp(26px,4vw,68px);background:#fffaf0ed;box-shadow:0 14px 60px #4e351927;outline:1px solid #c4a465;outline-offset:-10px}
.tr-gift h2{font-size:clamp(40px,5vw,66px)}.tr-close h2{font-size:clamp(62px,7vw,112px)}
.tr-invite dialog{background:#151813f5;border:0;color:white;width:100vw;max-width:none;height:100dvh;max-height:none;padding:0;margin:0}
.tr-invite dialog[open]{display:grid;place-items:center;align-content:center;gap:14px}
.tr-invite dialog img{height:79dvh;width:96vw;object-fit:contain;cursor:auto}
.tr-invite dialog button{color:#fff8e7;border:1px solid #c4a36d;background:transparent;border-radius:40px;min-width:46px;height:46px;cursor:pointer;font-size:22px;margin:0 15px}
.tr-invite dialog button:last-child{font-size:14px;padding:0 18px}
body:has(.tr-intro:not(.open)),body:has(.tr-invite dialog[open]){overflow:hidden}
body:has(.tr-intro:not(.open)) :is(.invite-share,.wwyt-audio-toolbar){visibility:hidden}
@media(min-aspect-ratio:1/1){
.tr-intro:before,.tr-intro:after{background-size:200% 100%,155% auto;background-position:left top;mask-image:linear-gradient(to right,black 55%,transparent),linear-gradient(to bottom,black 58%,transparent);mask-composite:intersect}
.tr-intro:after{background-position:right bottom;mask-image:linear-gradient(to left,black 55%,transparent),linear-gradient(to top,black 58%,transparent)}
.tr-intro-card{padding:6vh 2vw;width:min(50vw,720px);background:#fffcf1a6;border:1px solid #b08a4c;border-radius:50% 50% 4px 4px;outline:1px solid #b08a4c;outline-offset:8px;box-shadow:0 20px 65px #5f361522}
.tr-intro-card h2{font-size:min(8vw,13vh)}
}
@media(max-aspect-ratio:1/1){
.tr-intro-card{width:95%;padding:22px 8px;background:radial-gradient(ellipse,#fff5e6 15%,#fff4e2a3 48%,transparent 72%);margin-top:-4vh}
.tr-intro-card h2{font-size:min(16vw,10vh);margin:14px 0}.tr-intro-card p{font-size:14px;margin-bottom:20px}
.tr-intro-card .tr-eyebrow{font-size:9px}.tr-crest{width:54px;height:62px;font-size:29px;margin-bottom:17px}
}
@media(max-width:700px){
.tr-hero{padding:110px 10vw 78px}.tr-hero:before{width:68vw}.tr-hero:after{width:58vw}
.tr-hero h1{font-size:24vw}.tr-hero-frame{margin-top:20px}
.tr-story,.tr-close{padding:90px 11vw;gap:75px}.tr-story:after,.tr-close:after{width:59vw}
#wedding-entourage,.tr-gift{padding:110px 8vw}
#wedding-entourage:before,#wedding-entourage:after,.tr-gift:before,.tr-gift:after{width:65vw}
.tr-family>div:nth-child(odd){border-right:0}.tr-family>div+div{border-top:1px solid #bd9865}
.tr-milestones,.tr-attire,#wedding-gallery{padding:85px 10vw}
.tr-gallery{grid-template-columns:1fr 1fr;gap:20px}.tr-gallery figure:first-child{grid-column:1/-1}.tr-gallery figure:nth-child(2){transform:none}
.tr-footer{padding-bottom:110px!important}.tr-invite .tr-button{font-size:10px;padding:14px 18px}
}
@media(max-height:530px){.tr-intro-card .tr-crest{display:none}.tr-intro-card{padding:18px 6px;border-radius:6px}.tr-intro-card h2{margin:8px 0}.tr-intro-card p{margin-bottom:14px}}
</style>
<style>
.tr-tulle{position:absolute;inset:-10% 41% -10% -9%;pointer-events:none;transform-origin:top left;animation:billow 6s ease-in-out infinite alternate;background:radial-gradient(circle,#fff9 1px,transparent 1.4px) 0 0/19px 19px,repeating-linear-gradient(103deg,#fff0 0%,#fff7 5%,#fff1 9%,#ae8c6322 12%,#ffffffe0 15%,#fff0 22%);border-right:3px double #fff;box-shadow:8px 0 26px #fff9;border-radius:0 0 87% 0;transition:translate 1.85s ease,opacity 1.65s;mask-image:linear-gradient(115deg,#000 15%,#0005 55%,transparent 80%)}
.tr-tulle.mirror{scale:-1 1;transform-origin:center;inset:-10% -9% -10% 41%;animation-delay:-3s}
@keyframes billow{to{transform:skewX(-5deg) scaleX(1.09);background-position:18px 24px,50px 0}}
.tr-intro.open .tr-tulle{translate:-110% 0;opacity:0}.tr-intro.open .mirror{translate:110% 0}
.tr-hero .tr-rings{scale:1.25;margin:28px auto;perspective:300px}
.tr-hero .tr-rings i{background:linear-gradient(125deg,#8b531c,#ffde88 20%,#fffce0 31%,#ad6d1e 38%,#ffedaa 63%,#8e4914 78%,#ffdc86) border-box;border:6px solid transparent;mask:linear-gradient(white 0 0) padding-box,linear-gradient(white 0 0);mask-composite:exclude;animation:joinBands 8s ease-in-out infinite;--side:-1}
.tr-hero .tr-rings i+i{--side:1}
.tr-hero .tr-rings:after{content:'✦';color:white;text-shadow:0 0 6px #9f6313,0 0 10px gold;position:absolute;top:-7px;left:70%;animation:diamond 4s infinite}
@keyframes joinBands{0%,100%{transform:translateX(calc(var(--side)*26px)) rotateY(62deg) rotateZ(30deg)}32%,75%{transform:translateX(0) rotateY(20deg) rotateZ(-30deg)}55%{transform:rotateY(5deg) rotateZ(10deg)}}
@keyframes diamond{0%,55%,100%{transform:scale(0)}66%{transform:scale(1.35) rotate(90deg)}}
.tr-invite .tr-reply{margin-left:19px}
.tr-day{background:radial-gradient(ellipse,#fff9eb,#ead4b2);padding:70px 6vw;text-align:center}
.tr-clock{display:flex;justify-content:center;gap:clamp(13px,4vw,52px);margin:26px auto 38px}
.tr-clock span{display:grid;font:10px Arial;letter-spacing:.14em;text-transform:uppercase}
.tr-clock b{font:italic 500 clamp(36px,7vw,78px) var(--book);font-variant-numeric:tabular-nums;color:#795323;border-bottom:1px solid #bd975e;margin-bottom:10px}
.tr-day h2{font-style:italic;font-size:clamp(38px,5vw,70px);margin:15px 0}
.tr-day a{font:600 12px Arial;letter-spacing:.08em;text-underline-offset:6px}
.tr-note{background:#fff9edd9;outline:1px solid #b1925c;outline-offset:-9px;padding:32px;margin-top:24px;box-shadow:0 14px 38px #43281820;transform:rotate(-1deg)}
.tr-note summary{cursor:pointer;list-style:none;text-align:center;font:36px var(--script)}
.tr-note summary:before{content:'❦';display:block;margin:auto auto 15px;border-radius:50%;width:56px;line-height:56px;font-family:Georgia;background:radial-gradient(circle,#b69156,#926326 58%,#efd99c 61%,#a97835 68%,#d2a45c);color:#fff0be;box-shadow:2px 4px 10px #33250e44;transition:transform .7s}
.tr-note[open] summary:before{transform:rotate(30deg) scale(.85)}
.tr-note[open] p{animation:unfold .8s both;transform-origin:top}
@keyframes unfold{from{opacity:0;transform:perspective(700px) rotateX(-70deg)}}
.tr-close form{padding:26px;background:#fffbf1ed;border:1px solid #b89d67;box-shadow:0 12px 35px #583b191f}
.tr-close label{display:grid;gap:7px;font-size:14px}.tr-close [role=status],.tr-close [role=alert]{padding:18px;background:#fffaed;color:#344530}
.tr-close form .tr-button{margin:10px auto}
.tr-invite .tr-close h2{margin-bottom:12px}
@media(max-width:540px){.tr-invite .tr-reply{display:flex;width:max-content;margin:22px auto 0}.tr-close{padding-inline:6vw}.tr-close form{padding:20px}.tr-clock span{font-size:9px}.tr-close .tr-photo{margin:0 6vw}}
@media(prefers-reduced-motion:reduce){.tr-invite *{animation:none!important}}
</style>
<div class="tr-invite wedding-invite" id="wedding-invite">
@if(!$preview && !session('rsvp_success') && !$errors->any())
<div class="tr-intro" id="tr-intro" role="dialog" aria-label="Open wedding invitation">
  <div class="tr-tulle" aria-hidden="true"></div><div class="tr-tulle mirror" aria-hidden="true"></div><div class="tr-intro-card"><div class="tr-crest" aria-hidden="true"><span>{{ mb_substr($bride,0,1) }}</span><em>{{ mb_substr($groom,0,1) }}</em></div><span class="tr-eyebrow">Together with our families</span><h2>{{ $bride }} <em>&amp;</em> {{ $groom }}</h2><p>{{ $val('event_date') }}</p><button class="tr-button" id="tr-open" type="button" data-editorial-reveal>Open our invitation</button></div>
</div>
@endif
<section class="tr-hero" id="wedding-home" data-preview-section="couple">
 <div class="tr-petals" aria-hidden="true">@for($i=0;$i<13;$i++)<i style="--i:{{ $i }}"></i>@endfor</div>
 <div class="tr-botanical" aria-hidden="true">@for($i=1;$i<=8;$i++)<i style="--i:{{ $i }}"></i>@endfor</div><div class="tr-botanical right" aria-hidden="true">@for($i=1;$i<=8;$i++)<i style="--i:{{ $i }}"></i>@endfor</div>
 <div class="tr-hero-copy"><span class="tr-eyebrow">You are invited to the wedding of</span><h1><span data-field="bride_name">{{ $bride }}</span><em>and</em><span data-field="groom_name">{{ $groom }}</span></h1><div class="tr-rings" aria-hidden="true"><i></i><i></i></div><p class="tr-date" data-field="event_date">{{ $val('event_date','December 23, 2027') }}</p><a class="tr-button" href="#wedding-ceremony">Wedding details</a>@if($hasRsvp && !$closed)<a href="#wedding-guests" class="tr-button tr-reply">RSVP</a>@endif</div>
 @if($photo('hero'))<div class="tr-hero-frame"><img src="{{ $photo('hero') }}" alt="Wedding couple portrait" fetchpriority="high"></div>@endif
</section>
<section class="tr-section tr-story" data-preview-section="couple" id="wedding-story">
 <div class="tr-photo-stack tr-reveal">@if($photo('portrait_one'))<div class="tr-photo"><img src="{{ $photo('portrait_one') }}" alt="The couple together" loading="lazy"></div>@endif @if($photo('portrait_two'))<div class="tr-photo"><img src="{{ $photo('portrait_two') }}" alt="The couple with flowers" loading="lazy"></div>@endif</div>
 <div class="tr-story-copy tr-reveal"><span class="tr-eyebrow">Our new chapter</span><h2>Forever<br>begins here.</h2><p><em data-field="bride_full_name">{{ $val('bride_full_name',$bride) }}</em> &amp; <em data-field="groom_full_name">{{ $val('groom_full_name',$groom) }}</em></p><details class="tr-note" open><summary>A letter from us</summary><p data-field="couple_story">{{ $val('couple_story','We would love to celebrate our wedding with you.') }}</p></details></div>
</section>
@php
$when = null;
try {
 if ($val('event_date') && $val('event_time')) {
   $when = \Carbon\CarbonImmutable::parse($answers['event_date'].' '.$answers['event_time'], 'Asia/Manila');
 }
} catch (\Throwable $e) {}
@endphp
@if($when)
<section class="tr-day" data-ceremony="{{ $when->toIso8601String() }}">
 <div class="tr-reveal">
 <span class="tr-eyebrow">{{ $when->format('l · F j, Y') }}</span>
 <h2>The countdown to “I do”</h2>
 <div class="tr-clock" role="timer">@foreach(['Days','Hours','Minutes','Seconds'] as $unit)<span><b>00</b>{{ $unit }}</span>@endforeach</div>
 <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&amp;text={{ rawurlencode($bride.' and '.$groom.' — Wedding ceremony') }}&amp;dates={{ $when->utc()->format('Ymd\THis\Z') }}/{{ $when->addHour()->utc()->format('Ymd\THis\Z') }}&amp;location={{ rawurlencode($val('ceremony_venue')) }}" target="_blank" rel="noopener">Save the ceremony to Google Calendar</a>
 </div>
</section>
@endif
<section class="tr-section tr-milestones" id="wedding-ceremony" data-preview-section="ceremony">
 <div class="tr-candles" aria-hidden="true"><i></i><i></i><i></i></div><div class="tr-reveal"><span class="tr-eyebrow" data-field="event_date">{{ $val('event_date') }}</span><h2>Our wedding day</h2><div class="tr-schedule"><article class="tr-event"><span class="tr-eyebrow">The ceremony</span><p class="tr-time" data-field="event_time">{{ $val('event_time','09:00') }}</p><h3 data-field="ceremony_venue">{{ $val('ceremony_venue','Wedding venue') ?: $val('venue_name') }}</h3>@if($val('ceremony_address'))<p>{{ $val('ceremony_address') }}</p>@endif @if($val('ceremony_map_url'))<a href="{{ $val('ceremony_map_url') }}" target="_blank" rel="noopener">Directions</a>@endif</article>
 @if($sections['reception'] ?? true)<article class="tr-event" id="wedding-reception" data-preview-section="reception"><span class="tr-eyebrow">Reception · Approximately</span><p class="tr-time" data-field="reception_time">{{ $val('reception_time','14:00') }}</p><h3 data-field="reception_venue">{{ $val('reception_venue','Reception venue') }}</h3>@if($val('reception_address'))<p>{{ $val('reception_address') }}</p>@endif @if($val('reception_map_url'))<a href="{{ $val('reception_map_url') }}" target="_blank" rel="noopener">Directions</a>@endif</article>@endif</div></div>
</section>
@if($val('bride_parents') || $val('groom_parents') || $val('flower_girls') || $val('ring_bearer'))
<section class="tr-section" id="wedding-entourage" data-preview-section="entourage"><div class="tr-reveal"><span class="tr-eyebrow">With love and blessings</span><h2>Our beloved family</h2><div class="tr-family">
 @foreach(['bride_parents'=>'Parents of the bride','groom_parents'=>'Parents of the groom','flower_girls'=>'Flower girl','ring_bearer'=>'Ring bearer'] as $key=>$label) @if($val($key))<div><h3>{{ $label }}</h3><p data-field="{{ $key }}">{{ $val($key) }}</p></div>@endif @endforeach
 </div></div></section>@endif
@if($sections['details'] ?? true)<section class="tr-section tr-attire" id="wedding-details" data-preview-section="details"><div class="tr-reveal"><span class="tr-eyebrow">What to wear</span><h2 data-field="dress_code">{{ $val('dress_code','Smart casual') }}</h2><div class="tr-swatches" aria-hidden="true">@foreach(['#f1e4cc','#e0c5a0','#c4a889','#98856d','#7d7760'] as $tone)<i style="background:{{ $tone }}"></i>@endforeach</div><p data-field="color_motif">{{ $val('color_motif','Beige, Champagne & Earth Tones') }}</p></div></section>@endif
@if($photo('gallery_one') || $photo('gallery_two') || $photo('gallery_three'))<section class="tr-section" id="wedding-gallery" data-preview-section="couple"><div class="tr-reveal"><span class="tr-eyebrow">A little glimpse of us</span><h2>Love in every frame.</h2><p>Tap a portrait to see it in full.</p><div class="tr-gallery">@foreach(['gallery_one','gallery_two','gallery_three'] as $key)@if($photo($key))<figure><img src="{{ $photo($key) }}" alt="Wedding portrait" loading="lazy"></figure>@endif @endforeach</div></div></section>@endif
@if($val('gift_message'))<section class="tr-section tr-gift"><div class="tr-flower" aria-hidden="true">@for($i=0;$i<8;$i++)<i style="--i:{{ $i }}"></i>@endfor</div><div class="tr-reveal"><h2>With gratitude</h2><p data-field="gift_message">{{ $val('gift_message') }}</p></div></section>@endif
<section class="tr-section tr-close" id="wedding-guests" data-preview-section="guests">
 @if($photo('closing_portrait'))<div class="tr-photo tr-reveal"><img src="{{ $photo('closing_portrait') }}" alt="The wedding couple embracing" loading="lazy"></div>@endif
 <div class="tr-reveal"><span class="tr-eyebrow">With all our love</span><h2>{{ $hasRsvp && !$closed ? 'Kindly RSVP' : 'See you there.' }}</h2>
 @if($hasRsvp)
 @if($deadline)<p>RSVP by {{ $val('rsvp_deadline') }}</p>@endif
 @if($closed)<p>The RSVP deadline has passed. Please contact the couple directly for any changes.</p>
 @elseif(!$preview && isset($website))
 @if(session('rsvp_success'))<p role="status">{{ session('rsvp_success') }}</p>@endif
 @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
 <form method="POST" action="{{ route('wedding.rsvp.store', $website->slug) }}">@csrf
 <label>Your full name<input name="guest_name" value="{{ old('guest_name') }}" minlength="2" autocomplete="name" required maxlength="120"></label>
 <label>Will you attend?<select name="attendance" required><option value="attending">Joyfully accepts</option><option value="declined">Regretfully declines</option></select></label>
 @if(($answers['guest_limit'] ?? 1) > 1)
 <label>Number attending, including you<select name="party_size">@for($n=1;$n<=max(1,min(12,(int)($answers['guest_limit'] ?? 1)));$n++)<option value="{{ $n }}">{{ $n }}</option>@endfor</select></label>
 @else
 <input type="hidden" name="party_size" value="1"><small>Please reply separately for each invited guest.</small>
 @endif
 <label>Message for the couple<textarea name="message" maxlength="500" rows="3">{{ old('message') }}</textarea></label><input type="text" name="website" value="" hidden tabindex="-1" autocomplete="off"><button class="tr-button" type="submit">Send RSVP</button></form>
 @endif
 @endif
 </div>
</section><footer class="tr-footer">{{ $bride }} &amp; {{ $groom }} · {{ $val('event_date') }}</footer>
<dialog aria-label="Wedding photographs"><img alt="Wedding portrait"><div><button type="button" aria-label="Previous photograph">‹</button><span aria-live="polite"></span><button type="button" aria-label="Next photograph">›</button><button type="button">Close</button></div></dialog>
</div>
<script>
(function(){const root=document.querySelector('.tr-invite');if(!root)return;const day=root.querySelector('.tr-day');
if(day){
 const target=Date.parse(day.dataset.ceremony);
 function tick(){
 const left=Math.floor((target-Date.now())/1000);
 if(left<=0){day.querySelector('h2').textContent='Our wedding day';day.querySelector('.tr-clock').style.display='none';return}
 const values=[Math.floor(left/86400),Math.floor(left/3600)%24,Math.floor(left/60)%60,left%60];
 day.querySelectorAll('b').forEach((el,i)=>el.textContent=String(values[i]).padStart(2,'0'));
 setTimeout(tick,1000);
 }
 tick();
}
const reply=root.querySelector('.tr-close form');
if(reply){
 const attendance=reply.elements.attendance;
 attendance.value=@json(old('attendance','attending'));
 const update=()=>{const party=reply.elements.party_size;party.disabled=attendance.value==='declined';if(party.closest('label'))party.closest('label').style.display=party.disabled?'none':''};
 attendance.onchange=update;update();
 reply.onsubmit=()=>{reply.querySelector('button').disabled=true};
}
const feedback=root.querySelector('.tr-close [role=status],.tr-close [role=alert]');
if(feedback)requestAnimationFrame(()=>feedback.scrollIntoView({block:'center'}));
const album=root.querySelector('dialog');
const photos=[...root.querySelectorAll('section img')];
let position=0;
function showPhoto(index){
 position=(index+photos.length)%photos.length;
 const image=album.querySelector('img');
 image.src=photos[position].src;
 image.alt=photos[position].alt;
 album.querySelector('span').textContent=(position+1)+' / '+photos.length;
 if(!album.open)album.showModal();
}
photos.forEach((img,i)=>{
 img.tabIndex=0;
 img.setAttribute('role','button');
 img.setAttribute('aria-label','Enlarge '+img.alt);
 img.onclick=()=>showPhoto(i);
 img.onkeydown=e=>{if(['Enter',' '].includes(e.key)){e.preventDefault();showPhoto(i)}};
});
const [prev,next,close]=album.querySelectorAll('button');
prev.onclick=()=>showPhoto(position-1);
next.onclick=()=>showPhoto(position+1);
close.onclick=()=>album.close();
album.onkeydown=e=>{if(e.key==='ArrowLeft')prev.click();if(e.key==='ArrowRight')next.click()};
let startX;
album.ontouchstart=e=>startX=e.touches[0].clientX;
album.ontouchend=e=>{const dx=e.changedTouches[0].clientX-startX;if(Math.abs(dx)>60)showPhoto(position-Math.sign(dx))};
const intro=root.querySelector('#tr-intro');const open=root.querySelector('#tr-open');if(intro&&open){window.scrollTo(0,0);open.focus({preventScroll:true});open.addEventListener('click',()=>{intro.classList.add('open');intro.inert=true;root.querySelector('.tr-hero a').focus({preventScroll:true});document.dispatchEvent(new CustomEvent('wwyt:invitation-open'));setTimeout(()=>intro.remove(),2500);});}if('IntersectionObserver'in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){const observer=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.remove('waiting');observer.unobserve(e.target)}}),{threshold:.12});root.querySelectorAll('.tr-reveal').forEach(el=>{el.classList.add('waiting');observer.observe(el)});}})();
</script>
