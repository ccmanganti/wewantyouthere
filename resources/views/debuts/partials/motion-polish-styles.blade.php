<style>
/* Maison Bleu motion system: physical layers, stable frames, restrained timing. */
:root{--mb-ease:cubic-bezier(.22,.72,.18,1);--mb-fold:cubic-bezier(.45,.08,.25,1)}
.mb-intro{transition:opacity 850ms var(--mb-ease),visibility 850ms;isolation:isolate}
.mb-intro-stage{gap:clamp(22px,4vh,32px)}
.mb-envelope{perspective:1400px;transform-style:preserve-3d;filter:none;animation:mb-float 6s ease-in-out infinite}
.mb-envelope-back{box-shadow:0 26px 48px #0308108c,0 3px 8px #0005;border-radius:2px;background:linear-gradient(135deg,#334a64,#1a2f48 53%,#142339);transition:transform 1.05s var(--mb-ease),opacity .65s ease}
.mb-envelope-pocket,.mb-envelope-fold-left,.mb-envelope-fold-right{transition:transform 1.05s var(--mb-ease),opacity .65s ease}
.mb-envelope-pocket{background:linear-gradient(157deg,#2c4058 0%,#192c44 75%,#142238);box-shadow:inset 0 -4px 12px #0003}
.mb-envelope-fold-left{background:linear-gradient(36deg,#192a40,#344a63)}
.mb-envelope-fold-right{background:linear-gradient(144deg,#3b5067,#172a42)}
/* The hinge is a real two-sided surface, not two independently rotating triangles. */
.mb-envelope-flap{height:65%;clip-path:none;filter:none;background:none;border:0;transform-style:preserve-3d;backface-visibility:visible;transition:transform 1.05s var(--mb-fold),opacity .65s ease;transform-origin:50% 0;z-index:5}
.mb-envelope-flap:before,.mb-envelope-flap:after{display:none}
.mb-flap-face{position:absolute;inset:0;display:block;clip-path:polygon(0 0,100% 0,50% 100%);backface-visibility:hidden;-webkit-backface-visibility:hidden;overflow:hidden}
.mb-flap-front{background:linear-gradient(155deg,#465b73,#263d56 53%,#1a2d45 96%);transform:translateZ(.5px)}
.mb-flap-back{transform:rotateX(180deg);background:linear-gradient(10deg,#a78d5f,#dfcba1 42%,#b49a6b 80%,#7e6946)}
.mb-flap-face:before{content:"";position:absolute;inset:0;background:repeating-linear-gradient(45deg,#e7dfcc0f 0 1px,transparent 1px 3px),repeating-linear-gradient(-45deg,#0000000a 0 1px,transparent 1px 3px);pointer-events:none}
.mb-flap-face:after{content:"";position:absolute;inset:4px 6px 7px;background:#dac39465;clip-path:polygon(0 0,100% 0,50% 100%,0 0,1% 1%,50% 98%,99% 1%,1% 1%)}
.mb-intro-letter{z-index:2;background:radial-gradient(ellipse at 30% 20%,#fffaf0,#eee3cb 80%);box-shadow:0 9px 24px #0005;transition:transform 1.12s var(--mb-ease),box-shadow .8s ease}
.mb-letter-border{gap:clamp(5px,1vw,9px);padding:clamp(6px,2vw,14px)}
.mb-letter-border strong{font-size:clamp(21px,5.5vw,36px);line-height:1.04}
.mb-letter-bottom{white-space:nowrap}
.mb-wax{background:radial-gradient(ellipse at 32% 22%,#efd6a3 0%,#c0a26b 29%,#94743c 66%,#bfa06a 90%);transition:transform .58s var(--mb-ease),opacity .48s ease;box-shadow:inset 0 0 0 2px #e6c18b,0 5px 8px #0008,inset 0 -5px 8px #5b472d88}
.mb-intro.opening .mb-envelope{animation:none;transform:rotate(0);transition:transform .55s var(--mb-ease)}
.mb-intro.opening .mb-wax{transform:translate(-50%,-50%) rotate(17deg) scale(.96) translateY(10px);opacity:0;pointer-events:none}
.mb-intro.unsealed .mb-envelope-flap{transform:rotateX(178deg);z-index:5}
.mb-intro.reveal-letter .mb-envelope-flap{transform:translateY(54%) rotateX(178deg);z-index:1;transition:transform 1.05s var(--mb-ease),opacity .65s ease}
.mb-intro.reveal-letter .mb-envelope-back,.mb-intro.reveal-letter .mb-envelope-pocket,.mb-intro.reveal-letter .mb-envelope-fold-left,.mb-intro.reveal-letter .mb-envelope-fold-right{transform:translateY(35%)}
.mb-intro.reveal-letter .mb-intro-letter{transform:translateY(-89%);z-index:2}
.mb-intro.present-letter .mb-envelope-back,.mb-intro.present-letter .mb-envelope-pocket,.mb-intro.present-letter .mb-envelope-fold-left,.mb-intro.present-letter .mb-envelope-fold-right{transform:translateY(62%) scale(.98);opacity:0}
.mb-intro.present-letter .mb-envelope-flap{transform:translateY(95%) rotateX(178deg);opacity:0}
.mb-intro.present-letter .mb-intro-letter{transform:translateY(-7%) scale(1.13);z-index:8;box-shadow:0 22px 48px #0006;transition:transform 1s var(--mb-ease),box-shadow 1s ease}
.mb-intro.present-letter .mb-intro-top,.mb-intro.present-letter .mb-intro-bottom{opacity:.45}
/* Do not hide the full hero behind a second opaque mask during the crossfade. */
.sg-hero-open .mb-hero-photo>img{animation:mb-cover-settle 1.9s var(--mb-ease) both}
.sg-hero-open .mb-hero-inner>*{animation:mb-cover-type 1.05s var(--mb-ease) both}
.sg-hero-open .mb-hero-inner>*:nth-child(2){animation-delay:.04s}
.sg-hero-open .mb-hero-inner>*:nth-child(3){animation-delay:.12s}
.sg-hero-open .mb-hero-inner>*:nth-child(n+4){animation-delay:.19s}
@keyframes mb-cover-settle{from{transform:scale(1.045)}to{transform:scale(1)}}
@keyframes mb-cover-type{from{opacity:.38;transform:translateY(12px)}to{opacity:1;transform:none}}
/* Fixed book geometry, two decoded photo layers, no overflowing or shifting pages. */
.sg-book{isolation:isolate;filter:drop-shadow(0 15px 19px #20180f29)}
.sg-book-spread{grid-template-columns:minmax(0,1fr) minmax(0,1fr);grid-template-rows:minmax(0,1fr);aspect-ratio:1.53;min-height:0}
.sg-book-left,.sg-book-right{min-height:0;min-width:0}
.sg-book-right{padding:14px 14px 24px;overflow:hidden}
.sg-book-image{position:relative;width:100%;height:100%;overflow:hidden;background:#e9dfce;perspective:1000px;isolation:isolate;touch-action:pan-y}
.sg-book-image img{position:absolute;inset:0;width:100%;height:100%;max-height:none;object-fit:contain;object-position:center;backface-visibility:hidden;-webkit-backface-visibility:hidden;transform-origin:left center;background:#eee5d6}
#sg-book-current{z-index:2}#sg-book-next{z-index:1;opacity:0}#sg-book-next:not([src]){visibility:hidden}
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
.sg-finale-curtain{display:none;pointer-events:none;width:51%;will-change:auto;background:repeating-linear-gradient(90deg,#0a1426 0%,#25384f 10%,#101d32 23%);box-shadow:0 0 18px #0007}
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
.mb-js .mb-reveal{opacity:.38;transform:translateY(12px);transition:opacity .65s var(--mb-ease),transform .7s var(--mb-ease)}
.mb-js .mb-reveal.is-visible{opacity:1;transform:none}
/* Subtle stationery entrance, readable at every frame. */
.mb-rsvp-form:not([hidden]){animation:mb-reply-settle .48s var(--mb-ease) both;transform-origin:top center}
@keyframes mb-reply-settle{from{opacity:.45;transform:translateY(-6px)}to{opacity:1;transform:none}}
@media(max-width:760px){
 .mb-hero{display:grid;grid-template-columns:minmax(0,1fr);grid-template-rows:minmax(0,1fr);min-height:100svh}
 .mb-hero-photo{grid-area:1/1;min-height:min(620px,100svh);max-height:none;aspect-ratio:auto;align-self:stretch}
 .mb-hero-photo>img{object-position:50% 28%}
 .mb-hero-photo:before{content:"";position:absolute;inset:0;background:linear-gradient(180deg,#0a122027 0%,transparent 24%,transparent 37%,#0a12208c 62%,#0a1220 100%);z-index:1;pointer-events:none}
 .mb-hero-photo:after{z-index:2}
 .mb-photo-caption{z-index:3;top:max(26px,env(safe-area-inset-top));bottom:auto;left:26px;right:26px}
 .mb-hero-copy{grid-area:1/1;align-self:end;z-index:3;margin:0 13px 13px;padding:10px 15px max(17px,env(safe-area-inset-bottom));border:0;background:none}
 .mb-hero-copy:before,.mb-hero-copy:after,.mb-hero-copy .mb-overline{display:none}
 .mb-hero-inner{padding:14px 0 10px;text-shadow:0 2px 18px #07101d}
 .mb-xviii{font-size:clamp(45px,11vw,65px);margin:9px 0 4px}
 .mb-hero h1{font-size:clamp(35px,9.2vw,59px);line-height:1.03;margin-bottom:12px}
 .mb-hero-sub{font-size:22px;margin:7px 0}
 .mb-hero-inner .mb-rule{margin:12px auto}
 .mb-hero-inner .mb-date{margin:11px 0 14px;font-size:9px}
 .mb-hero-inner .mb-button{min-height:43px;padding:10px 14px;background:#0a122055}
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
 .mb-intro-stage{gap:5px;transform:translateY(10px)}
 .mb-envelope{width:min(48vw,300px)}
 .mb-intro.reveal-letter .mb-intro-letter{transform:translateY(-64%)}
 .mb-intro.present-letter .mb-intro-letter{transform:translateY(-7%) scale(1.04)}
 .mb-intro.reveal-letter .mb-envelope-back,.mb-intro.reveal-letter .mb-envelope-pocket,.mb-intro.reveal-letter .mb-envelope-fold-left,.mb-intro.reveal-letter .mb-envelope-fold-right{transform:translateY(44%)}
 .mb-intro.reveal-letter .mb-envelope-flap{transform:translateY(68%) rotateX(178deg)}
}
@media(prefers-reduced-motion:reduce){
 .mb-intro,.mb-intro *,.sg-hero-open .mb-hero-inner>*,.sg-hero-open .mb-hero-photo>img,.mb-rsvp-form,.sg-ticket,.sg-ticket *,.sg-finale *{animation:none!important;transition:none!important}
 .sg-finale-curtain{display:none!important}.sg-finale-copy{opacity:1!important;transform:none!important}
}
</style>
