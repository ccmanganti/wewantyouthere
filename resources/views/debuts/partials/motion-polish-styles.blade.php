<style>
/* Maison Bleu motion system: physical layers, stable frames, restrained timing. */
:root{--mb-ease:cubic-bezier(.22,.72,.18,1);--mb-fold:cubic-bezier(.45,.08,.25,1)}
/* One flat compositing plane: no intersecting 3D faces or animated filters. */
.mb-intro{position:fixed;inset:0;z-index:100;background:radial-gradient(ellipse at 50% 40%,var(--wwyt-color-30445e,#30445e),var(--wwyt-color-15253c,#15253c) 50%,var(--wwyt-color-0b1321,#0b1321) 90%);color:var(--wwyt-color-e8d8b8,#e8d8b8);display:flex;align-items:center;justify-content:center;overflow:hidden;isolation:isolate;transition:opacity .52s var(--mb-ease),visibility .52s;overscroll-behavior:contain}
.mb-intro[hidden]{display:none!important}.mb-intro.dismiss{opacity:0;visibility:hidden;pointer-events:none}
.mb-intro-active #mb-main{visibility:hidden}
.mb-intro:after{content:"";position:absolute;inset:14px;border:1px solid var(--wwyt-color-c5a67166,#c5a67166);pointer-events:none}
.mb-intro-top,.mb-intro-bottom{position:absolute;left:30px;right:30px;display:flex;justify-content:space-between;gap:12px;font:9px/1.5 var(--sans);letter-spacing:.13em;color:var(--wwyt-color-c8b48d,#c8b48d);transition:opacity .3s}
.mb-intro-top{top:max(28px,env(safe-area-inset-top))}.mb-intro-bottom{bottom:max(28px,env(safe-area-inset-bottom))}
.mb-intro-stage{width:min(90vw,600px);display:flex;flex-direction:column;align-items:center;gap:24px;position:relative;transform:translateY(clamp(15px,5svh,46px))}
.mb-intro-heading{margin:0;text-align:center;font-size:clamp(25px,5.8vw,44px);font-weight:400;letter-spacing:-.035em;transition:opacity .28s;color:var(--wwyt-color-eee0c5,#eee0c5)}.mb-intro-heading em{font-weight:400;color:var(--wwyt-color-d1b584,#d1b584)}
.mb-envelope{position:relative;display:block;width:min(81vw,440px,82svh);aspect-ratio:1.6;background:none;border:0;padding:0;isolation:isolate;transform:none;animation:none;filter:none;perspective:none;transform-style:flat;overflow:visible}
.mb-envelope:focus-visible{outline:2px solid var(--wwyt-color-e4d2a9,#e4d2a9);outline-offset:10px}
.mb-envelope>span{position:absolute;display:block}
.mb-envelope-back{inset:0;background:linear-gradient(135deg,var(--wwyt-color-3b506a,#3b506a),var(--wwyt-color-1d304b,#1d304b) 64%,var(--wwyt-color-14253c,#14253c));border:1px solid var(--wwyt-color-ad946277,#ad946277);border-radius:3px;box-shadow:0 20px 35px var(--wwyt-color-03080e80,#03080e80);z-index:0;transition:transform .82s var(--mb-ease),opacity .5s ease}
.mb-flap-open{top:0;left:0;right:0;height:57%;background:linear-gradient(180deg,var(--wwyt-color-d4bc8b,#d4bc8b),var(--wwyt-color-8b7044,#8b7044));clip-path:polygon(0 100%,50% 0,100% 100%);transform-origin:50% 100%;transform:translateY(-100%) scaleY(0);z-index:1;opacity:0;transition:transform .33s var(--mb-ease),opacity .16s}
.mb-envelope-flap{top:0;left:0;right:0;height:57%;clip-path:polygon(0 0,100% 0,50% 100%);background:linear-gradient(145deg,var(--wwyt-color-48617b,#48617b),var(--wwyt-color-273d56,#273d56) 65%,var(--wwyt-color-1b3048,#1b3048));transform-origin:50% 0;z-index:5;transform:none;transition:transform .31s var(--mb-fold),opacity .16s .16s;filter:none;perspective:none}
.mb-envelope-flap:after{content:"";position:absolute;inset:5px 7px;background:var(--wwyt-color-d5ba7c66,#d5ba7c66);clip-path:polygon(0 0,100% 0,50% 100%,0 0,1% 1%,50% 97%,99% 1%,1% 1%)}
.mb-envelope-pocket{inset:0;z-index:3;background:linear-gradient(155deg,var(--wwyt-color-2e455f,#2e455f),var(--wwyt-color-1a2c44,#1a2c44) 70%,var(--wwyt-color-15263d,#15263d));clip-path:polygon(0 0,50% 57%,100% 0,100% 100%,0 100%);border:1px solid var(--wwyt-color-ac95674d,#ac95674d);transition:transform .82s var(--mb-ease),opacity .5s ease}
.mb-envelope-pocket:before,.mb-envelope-pocket:after{content:"";position:absolute;inset:0;pointer-events:none}
.mb-envelope-pocket:before{background:linear-gradient(20deg,var(--wwyt-color-142339,#142339),var(--wwyt-color-344b62,#344b62));clip-path:polygon(0 0,50% 57%,0 100%)}
.mb-envelope-pocket:after{background:linear-gradient(150deg,var(--wwyt-color-425870,#425870),var(--wwyt-color-15283e,#15283e));clip-path:polygon(100% 0,50% 57%,100% 100%)}
.mb-intro-letter{left:8%;right:8%;top:6%;height:88%;z-index:2;background:linear-gradient(130deg,var(--wwyt-color-fffaf0,#fffaf0),var(--wwyt-color-eee1c8,#eee1c8));color:var(--wwyt-color-16243a,#16243a);padding:7px;border:1px solid var(--wwyt-color-c2a974,#c2a974);box-shadow:0 7px 18px var(--wwyt-color-0004,#0004);transition:transform .82s var(--mb-ease);transform:translateY(0);text-align:center;overflow:hidden}
.mb-letter-border{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:clamp(3px,1vw,8px);height:100%;padding:6px;border:1px solid var(--wwyt-color-a98d59aa,#a98d59aa);overflow:hidden}
.mb-letter-crest{font:italic clamp(15px,3vw,23px)/1 var(--serif);color:var(--wwyt-color-927242,#927242);padding:0 9px 4px;border-bottom:1px solid var(--wwyt-color-a48956,#a48956)}
.mb-letter-border small,.mb-letter-bottom,.mb-letter-date{font:600 clamp(7px,1.55vw,10px)/1.3 var(--sans);letter-spacing:.1em;color:var(--wwyt-color-725e3c,#725e3c);text-transform:uppercase}
.mb-letter-border strong{font:400 clamp(18px,5.2vw,35px)/1.02 var(--serif);letter-spacing:-.045em;color:var(--wwyt-color-16243a,#16243a);overflow-wrap:anywhere;max-width:100%}
.mb-wax{left:50%;top:56.5%;z-index:7;width:clamp(44px,11.5vw,72px);aspect-ratio:1;border-radius:47% 45% 49% 46%;transform:translate(-50%,-50%) rotate(-5deg);display:grid!important;place-items:center;background:radial-gradient(ellipse at 31% 22%,var(--wwyt-color-e6cca0,#e6cca0),var(--wwyt-color-b79861,#b79861) 36%,var(--wwyt-color-8a6a37,#8a6a37) 75%,var(--wwyt-color-b89c65,#b89c65) 96%);box-shadow:inset 0 0 0 2px var(--wwyt-color-dcbf89,#dcbf89),0 5px 8px var(--wwyt-color-0007,#0007);transition:transform .28s var(--mb-ease),opacity .24s ease}
.mb-wax span{display:grid;place-items:center;width:72%;aspect-ratio:1;border:1px solid var(--wwyt-color-715632,#715632);border-radius:50%;font:italic clamp(13px,3.8vw,23px)/1 var(--serif);color:var(--wwyt-color-4e3b25,#4e3b25);text-shadow:0 1px 0 var(--wwyt-color-eed5a1,#eed5a1)}
.mb-open-caption{font:600 10px/1.6 var(--sans);letter-spacing:.16em;text-align:center;color:var(--wwyt-color-d8c5a0,#d8c5a0);display:flex;gap:10px;align-items:center;margin:0;transition:opacity .25s}.mb-open-caption span{color:var(--wwyt-color-b19a6b,#b19a6b)}
.mb-intro.opening .mb-wax{transform:translate(-50%,-50%) scale(.88);opacity:0}
.mb-intro.opening .mb-intro-heading,.mb-intro.opening .mb-open-caption{opacity:0}
.mb-intro.unsealed .mb-envelope-flap{transform:scaleY(0);opacity:0;pointer-events:none}
.mb-intro.unsealed .mb-flap-open{transform:translateY(-100%) scaleY(1);opacity:1;transition-delay:.23s}
.mb-intro.reveal-letter .mb-intro-letter{transform:translateY(-38%);z-index:2}
.mb-intro.reveal-letter .mb-envelope-back,.mb-intro.reveal-letter .mb-envelope-pocket{transform:translateY(70%)}
.mb-intro.reveal-letter .mb-flap-open{transform:translateY(23%) scaleY(1);transition:transform .82s var(--mb-ease),opacity .5s ease}
.mb-intro.present-letter .mb-envelope-back,.mb-intro.present-letter .mb-envelope-pocket,.mb-intro.present-letter .mb-flap-open{opacity:0}
.mb-intro.present-letter .mb-intro-letter{z-index:6}
/* Do not hide the full hero behind a second opaque mask during the crossfade. */
.sg-hero-open .mb-hero-photo>img{animation:mb-cover-settle .72s var(--mb-ease) both}
.sg-hero-open .mb-hero-inner>*{animation:mb-cover-type .55s var(--mb-ease) both}
.sg-hero-open .mb-hero-inner>*:nth-child(2){animation-delay:.04s}
.sg-hero-open .mb-hero-inner>*:nth-child(3){animation-delay:.12s}
.sg-hero-open .mb-hero-inner>*:nth-child(n+4){animation-delay:.19s}
@keyframes mb-cover-settle{from{transform:scale(1.018)}to{transform:scale(1)}}
@keyframes mb-cover-type{from{opacity:.38;transform:translateY(12px)}to{opacity:1;transform:none}}
/* Fixed book geometry, two decoded photo layers, no overflowing or shifting pages. */
.sg-book{isolation:isolate;filter:none;box-shadow:0 15px 26px var(--wwyt-color-20180f24,#20180f24)}
.sg-book-spread{grid-template-columns:minmax(0,1fr) minmax(0,1fr);grid-template-rows:minmax(0,1fr);aspect-ratio:1.53;min-height:0}
.sg-book-left,.sg-book-right{min-height:0;min-width:0}
.sg-book-right{padding:14px 14px 24px;overflow:hidden}
.sg-book-image{position:relative;width:100%;height:100%;overflow:hidden;background:var(--wwyt-color-e9dfce,#e9dfce);isolation:isolate;touch-action:pan-y}
.sg-book-image img{position:absolute;inset:0;width:100%;height:100%;max-height:none;object-fit:contain;object-position:center;backface-visibility:hidden;-webkit-backface-visibility:hidden;transform-origin:left center;background:var(--wwyt-color-eee5d6,#eee5d6)}
.sg-book-page{z-index:0;opacity:0;pointer-events:none}#sg-book-current{z-index:1;opacity:1}.sg-book-page.sg-incoming{z-index:2}
.sg-book-controls[aria-busy=true] button{cursor:progress}
.sg-book-controls span{min-width:115px;letter-spacing:.1em}
/* A softly revealed ticket, without the detached/jittering stub. */
.sg-ticket-stub{animation:none!important}
.sg-ticket.sg-scene-ready{opacity:1;transform:none}
.sg-ticket.sg-scene-ready .sg-ticket-main,.sg-ticket.sg-scene-ready .sg-ticket-stub{transition:opacity .8s var(--mb-ease),transform 1s var(--mb-ease)}
.sg-ticket.sg-scene-ready:not(.sg-scene-visible) .sg-ticket-main{opacity:.22;transform:translateY(14px)}
.sg-ticket.sg-scene-ready:not(.sg-scene-visible) .sg-ticket-stub{opacity:.3;transform:translateX(7px)}
.sg-ticket.sg-scene-ready.sg-scene-visible .sg-ticket-main,.sg-ticket.sg-scene-ready.sg-scene-visible .sg-ticket-stub{opacity:1;transform:none}
/* Curtain scene has a natural scroll height, one reveal, and no sticky trap. */
.sg-finale{height:auto;overflow:hidden}
.sg-finale-pin{position:relative;top:auto;height:clamp(430px,78svh,760px);isolation:isolate}
.sg-finale-photo img{transform:none;object-position:50% 32%}
.sg-finale-curtain{display:none;pointer-events:none;width:51%;will-change:auto;background:repeating-linear-gradient(90deg,var(--wwyt-color-0a1426,#0a1426) 0%,var(--wwyt-color-25384f,#25384f) 10%,var(--wwyt-color-101d32,#101d32) 23%);box-shadow:0 0 18px var(--wwyt-color-0007,#0007)}
.sg-finale.sg-scene-ready .sg-finale-curtain{display:block;transition:transform 1.5s var(--mb-ease)}
.sg-finale.sg-scene-ready .sg-left{transform:translate3d(-3%,0,0)}
.sg-finale.sg-scene-ready .sg-right{transform:translate3d(3%,0,0)}
.sg-finale.sg-scene-visible .sg-left{transform:translate3d(-104%,0,0)}
.sg-finale.sg-scene-visible .sg-right{transform:translate3d(104%,0,0)}
.sg-finale.sg-scene-ready .sg-finale-copy{opacity:0;transform:translateY(12px);transition:opacity .85s .35s var(--mb-ease),transform .85s .35s var(--mb-ease)}
.sg-finale.sg-scene-visible .sg-finale-copy{opacity:1;transform:none}
.sg-finale.sg-scene-ready:focus-within .sg-left{transform:translate3d(-104%,0,0)}
.sg-finale.sg-scene-ready:focus-within .sg-right{transform:translate3d(104%,0,0)}
.sg-finale.sg-scene-ready:focus-within .sg-finale-copy{opacity:1;transform:none}
/* Content never disappears entirely while the visitor scrolls quickly. */
.mb-js .mb-reveal{opacity:.75;transform:translateY(7px);transition:opacity .42s var(--mb-ease),transform .45s var(--mb-ease)}
.mb-js .mb-reveal.is-visible{opacity:1;transform:none}
/* Subtle stationery entrance, readable at every frame. */
.mb-rsvp-form:not([hidden]){animation:mb-reply-settle .48s var(--mb-ease) both;transform-origin:top center}
@keyframes mb-reply-settle{from{opacity:.45;transform:translateY(-6px)}to{opacity:1;transform:none}}
@media(max-width:760px){
 .mb-hero{display:grid;grid-template-columns:minmax(0,1fr);grid-template-rows:minmax(0,1fr);min-height:100svh}
 .mb-hero-photo{grid-area:1/1;min-height:min(620px,100svh);max-height:none;aspect-ratio:auto;align-self:stretch}
 .mb-hero-photo>img{object-position:50% 28%}
 .mb-hero-photo:before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,var(--wwyt-color-0a122027,#0a122027) 0%,transparent 24%,transparent 37%,var(--wwyt-color-0a12208c,#0a12208c) 62%,var(--wwyt-color-0a1220,#0a1220) 100%);z-index:1;pointer-events:none}
 .mb-hero-photo:after{z-index:2}
 .mb-photo-caption{z-index:3;top:max(26px,env(safe-area-inset-top));bottom:auto;left:26px;right:26px}
 .mb-hero-copy{grid-area:1/1;align-self:end;z-index:3;margin:0 13px 13px;padding:10px 15px max(17px,env(safe-area-inset-bottom));border:0;background:none}
 .mb-hero-copy:before,.mb-hero-copy:after,.mb-hero-copy .mb-overline{display:none}
 .mb-hero-inner{padding:14px 0 10px;text-shadow:0 2px 18px var(--wwyt-color-07101d,#07101d)}
 .mb-xviii{font-size:clamp(45px,11vw,65px);margin:9px 0 4px}
 .mb-hero h1{font-size:clamp(35px,9.2vw,59px);line-height:1.03;margin-bottom:12px}
 .mb-hero-sub{font-size:22px;margin:7px 0}
 .mb-hero-inner .mb-rule{margin:12px auto}
 .mb-hero-inner .mb-date{margin:11px 0 14px;font-size:9px}
 .mb-hero-inner .mb-button{min-height:43px;padding:10px 14px;background:var(--wwyt-color-0a122055,#0a122055)}
 .mb-hero-monogram{min-height:100%;justify-content:flex-start;padding-top:11vh}
}
@media(max-width:600px){
 .sg-book-spread{aspect-ratio:1.15;min-height:0}
 .sg-book-left{padding:10px 6px}
 .sg-book-left p{font-size:clamp(16px,4.7vw,27px)}
 .sg-book-right{padding:7px 7px 20px}
 .sg-finale-pin{height:clamp(450px,75svh,650px)}
 .mb-intro-stage{gap:22px}
 .mb-letter-border{gap:4px}
 .mb-letter-crest{font-size:18px}
 .mb-letter-border strong{font-size:clamp(21px,6vw,30px)}
}
@media(max-height:560px) and (orientation:landscape){
 .mb-intro-stage{gap:8px;transform:translateY(6px)}
 .mb-envelope{width:min(42vw,280px,62svh)}
 .mb-intro-heading{font-size:22px}
 .mb-intro-top,.mb-intro-bottom{display:none}
}
.sg-ticket{filter:none;box-shadow:0 15px 25px var(--wwyt-color-211b2020,#211b2020)}
.sg-finale-curtain{box-shadow:none;transition-duration:1s!important}
@media(prefers-reduced-motion:reduce){
 .mb-intro,.mb-intro *,.sg-hero-open .mb-hero-inner>*,.sg-hero-open .mb-hero-photo>img,.mb-rsvp-form,.sg-ticket,.sg-ticket *,.sg-finale *{animation:none!important;transition:none!important}
 .sg-finale-curtain{display:none!important}.sg-finale-copy{opacity:1!important;transform:none!important}
}
</style>
