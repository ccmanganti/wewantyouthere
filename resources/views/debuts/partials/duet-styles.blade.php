<style>
/* A single paper stack extracts from the pocket. The taller portrait
   sits behind the invitation, visible above it, not beside it. */
.mb-envelope>.mb-insert-stack{position:absolute;inset:0;z-index:2;display:block;pointer-events:none;transform:translate3d(0,0,0);transition:transform .86s var(--mb-ease)}
.mb-insert-stack>.mb-intro-letter{position:absolute;display:block;z-index:2;transition:transform .86s var(--mb-ease)}
.mb-insert-stack>.mb-intro-portrait{position:absolute;left:50%;top:4%;width:43%;height:98%;z-index:1;display:block;pointer-events:none;visibility:hidden;opacity:0;transform:translate3d(-50%,0,0);transform-origin:center center;background:#f5eddd;padding:clamp(4px,1.3vw,9px);border:1px solid #bba16b;box-shadow:0 8px 20px #02081358;transition:transform .86s var(--mb-ease),opacity .3s ease}
.mb-intro-portrait-print{height:100%;width:100%;display:flex;flex-direction:column;align-items:center;gap:4px;border:1px solid #b3996b66;padding:3px 3px 16%;overflow:hidden}
.mb-intro-portrait-print img{display:block;width:100%;height:0;flex:1 1 0;min-height:0;object-fit:contain;object-position:center;background:#17243a}
.mb-intro-portrait-print>span{order:-1;font:600 clamp(6px,1.6vw,9px)/1.35 var(--sans);letter-spacing:.06em;color:#755d37;max-width:100%;overflow-wrap:anywhere;text-transform:uppercase}
.mb-intro.present-portrait.reveal-letter .mb-insert-stack{transform:translate3d(0,-36%,0)}
.mb-intro.present-portrait.reveal-letter .mb-intro-letter{transform:translate3d(0,42%,0) rotate(-2.5deg);z-index:2}
.mb-intro.present-portrait.reveal-letter .mb-intro-portrait{visibility:visible;opacity:1;transform:translate3d(-50%,-48%,0) rotate(3deg)}
.mb-intro.present-portrait.reveal-letter .mb-envelope-back,.mb-intro.present-portrait.reveal-letter .mb-envelope-pocket{transform:translate3d(0,105%,0)}
.mb-intro.present-portrait.reveal-letter .mb-flap-open{transform:translate3d(0,85%,0)}
.mb-intro.present-letter .mb-insert-stack{z-index:6}
/* A wider travel range, with actual margins around the complete photos. */
.mb-editorial-image img{inset:10%;width:80%;height:80%}
.mb-cinematic.mb-deckled-photo>img{padding-block:clamp(45px,7vw,95px)}
.mb-hero-photo>img{inset:10% 0 auto;height:80%}
.sg-finale-photo img{inset:10% 0 auto;height:80%;padding:0 12px}
.mb-depth-ready[data-mb-safe-frame] [data-mb-depth]{scale:1}
.mb-depth-ready [data-mb-art],.mb-depth-ready [data-mb-depth]{transition:none!important}
.mb-editorial-art>span{color:#d9c29932}
.mb-gallery-art>span{color:#b59a6433}

/* Newspaper typography and rule spacing, including 320px phones. */
.mb-gazette-masthead{padding-inline:2px}
.mb-gazette-edition{padding-block:14px;line-height:1.55}
.mb-gazette-title-row{padding-block:20px}
.mb-gazette-title-row h2{line-height:1.09;overflow-wrap:normal}
.mb-gazette-headline{padding-block:30px 28px}
.mb-gazette-headline h3{line-height:1.08;margin-block:12px 16px}
.mb-gazette-story p{line-height:1.68;margin-block:12px 21px}
.mb-gazette-story h4{line-height:1.22;margin-top:21px;margin-bottom:8px}
.mb-gazette-rule{margin-block:25px}
.mb-gazette-link{padding-top:13px;margin-top:3px}
.mb-gazette-footer{padding-top:18px;line-height:1.6}
@media(max-width:760px){
 .mb-hero-photo>img{inset:9% 0 auto;height:64%}
 .mb-gazette{padding-inline:16px}
 .mb-gazette-paper{padding:22px clamp(15px,4.8vw,24px) 23px}
 .mb-gazette-paper:before{inset:6px}
 .mb-gazette-edition{grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:7px 12px;font-size:8px;letter-spacing:.045em;padding:12px 2px;line-height:1.6}
 .mb-gazette-edition span:first-child{grid-column:1;grid-row:1;text-align:left}
 .mb-gazette-edition span:nth-child(2){grid-column:1/-1;grid-row:2;text-align:center}
 .mb-gazette-edition span:last-child{grid-column:2;grid-row:1;text-align:right}
 .mb-gazette-title-row{grid-template-columns:28px minmax(0,1fr) 28px;gap:8px;padding:18px 0}
 .mb-gazette-title-row h2{font-size:clamp(27px,7.7vw,44px);line-height:1.12;letter-spacing:-.055em}
 .mb-gazette-crest{width:28px}
 .mb-gazette-roman{font-size:13px}
 .mb-gazette-dateline{font-size:8px;padding-block:13px}
 .mb-gazette-headline{padding:26px 3px 24px}
 .mb-gazette-headline h3{font-size:clamp(32px,9.5vw,48px);line-height:1.1;margin-block:11px 14px}
 .mb-gazette-headline p{line-height:1.7}
 .mb-gazette-columns{gap:26px;padding-block:24px 27px}
 .mb-gazette-portrait figcaption{line-height:1.65;margin-top:12px}
 .mb-gazette-story{padding-top:23px}
 .mb-gazette-story .mb-kicker{display:block;margin-bottom:12px}
 .mb-gazette-story p{font-size:17px;line-height:1.65}
 .mb-gazette-story h4{font-size:22px}
 .mb-gazette-dropcap::first-letter{font-size:2.8em;line-height:.92;margin-top:2px;margin-right:7px}
 .mb-gazette-footer{font-size:8px;letter-spacing:.05em;gap:12px}
 .mb-gazette-footer span:last-child{text-align:right}
 .mb-cinematic.mb-deckled-photo>img{padding-block:45px}
}
@media(max-height:650px) and (max-width:760px){.mb-hero-photo>img{height:57%}}
@media(prefers-reduced-motion:reduce){
 .mb-scene-armed{animation:none!important}
 .mb-depth-ready [data-mb-art]{transition:none!important}
 .mb-intro-portrait{transition:none!important}
}

/* Scroll-scrubbed, monotonic reveals. No paused keyframes, timers or
   transitions on properties driven by scroll. All content remains readable. */
.mb-flow-item{--mb-rest:calc(1 - var(--mb-flow,1));translate:calc(var(--mb-rest)*var(--mb-flow-x,0px)) calc(var(--mb-rest)*var(--mb-flow-y,18px));rotate:calc(var(--mb-rest)*var(--mb-flow-rotate,0deg));scale:calc(1 - var(--mb-rest)*var(--mb-flow-shrink,0));opacity:calc(1 - var(--mb-rest)*var(--mb-flow-fade,.25));transition:none!important;animation:none!important}
.mb-flow-item:focus-within{--mb-flow:1!important}
.mb-flow-item.mb-flow-print{--mb-flow-x:-18px;--mb-flow-y:25px;--mb-flow-rotate:-2deg;--mb-flow-fade:.25}
.mb-flow-item.mb-flow-column{--mb-flow-x:16px;--mb-flow-y:20px;--mb-flow-fade:.28}
.mb-flow-item.mb-flow-medallion{--mb-flow-shrink:.13;--mb-flow-rotate:-9deg;--mb-flow-y:12px;--mb-flow-fade:.22}
.mb-flow-item.mb-flow-masthead{--mb-flow-shrink:.035;--mb-flow-y:12px;--mb-flow-fade:.22}
.mb-flow-item.mb-flow-photo{--mb-flow-y:30px;--mb-flow-fade:.28}
.mb-flow-item.mb-flow-swatch{--mb-flow-y:12px;--mb-flow-shrink:.06;--mb-flow-fade:.2}
.mb-flow-calendar .mb-date-ring path{stroke-dashoffset:calc(1 - var(--mb-ring-progress,1));transition:none!important}
.mb-flow-curtain .sg-finale-curtain{display:block;transition:none!important;box-shadow:none}
.mb-flow-curtain .sg-left{transform:translate3d(calc(-104% * var(--mb-curtain-progress,1)),0,0)}
.mb-flow-curtain .sg-right{transform:translate3d(calc(104% * var(--mb-curtain-progress,1)),0,0)}
.mb-flow-curtain .sg-finale-copy{opacity:clamp(.6,var(--mb-curtain-progress,1),1);transform:none;transition:none!important}
.mb-flow-curtain:focus-within{--mb-curtain-progress:1!important}
@media(prefers-reduced-motion:reduce){
 .mb-flow-item{translate:none!important;rotate:none!important;scale:none!important;opacity:1!important}
 .mb-flow-calendar .mb-date-ring path{stroke-dashoffset:0!important}
 .mb-flow-curtain .sg-finale-curtain{display:none!important}
 .mb-flow-curtain .sg-finale-copy{opacity:1!important}
}
</style>
