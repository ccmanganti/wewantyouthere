<style>
/* Maison Bleu heritage edition. All decorative artwork is inline vector
   engraving or static CSS; no extra image downloads or animation libraries. */
.mb-icon{display:inline-block;width:1.35em;height:1.35em;flex:none;vertical-align:middle;overflow:visible}
.mb-button .mb-icon{width:19px;height:19px;margin-left:2px}
.mb-icon-label{display:inline-flex;align-items:center;justify-content:center;gap:8px}
.mb-icon-label .mb-icon{width:20px;height:20px}
.mb-heritage-crest{display:inline-grid;position:relative;place-items:center;width:100px;aspect-ratio:140/132;color:var(--gold);isolation:isolate;flex:none}
.mb-heritage-crest>svg{position:absolute;inset:0;width:100%;height:100%}
.mb-crest-initials{font:italic 400 clamp(17px,3vw,30px)/1 var(--serif);letter-spacing:-.09em;color:inherit;max-width:64%;overflow-wrap:anywhere}
.mb-engraved-corners{position:absolute;inset:0;display:block;pointer-events:none;color:var(--wwyt-color-b49a66,#b49a66);z-index:1;opacity:.72}
.mb-corner{position:absolute;width:clamp(33px,7vw,69px);height:auto;aspect-ratio:1}
.mb-corner-tl{left:9px;top:9px}.mb-corner-tr{right:9px;top:9px;transform:rotate(90deg)}
.mb-corner-bl{left:9px;bottom:9px;transform:rotate(-90deg)}.mb-corner-br{right:9px;bottom:9px;transform:rotate(180deg)}
.mb-intro-art{position:absolute;inset:14px;pointer-events:none;color:var(--wwyt-color-c6aa74,#c6aa74)}
.mb-intro-art .mb-engraved-corners{color:var(--wwyt-color-bda16c,#bda16c);opacity:.64}
.mb-intro-art .mb-corner{width:clamp(38px,10vw,90px);top:auto;bottom:auto}
.mb-intro-art .mb-corner-tl,.mb-intro-art .mb-corner-tr{top:0}.mb-intro-art .mb-corner-bl,.mb-intro-art .mb-corner-br{bottom:0}
.mb-intro-art .mb-corner-tl,.mb-intro-art .mb-corner-bl{left:0}.mb-intro-art .mb-corner-tr,.mb-intro-art .mb-corner-br{right:0}
.mb-intro-stage{z-index:2}.mb-intro-top,.mb-intro-bottom{z-index:3;left:48px;right:48px}
.mb-intro-heading{letter-spacing:-.045em}
.mb-envelope-back{background:linear-gradient(125deg,var(--wwyt-color-3c506a,#3c506a) 0%,var(--wwyt-color-243952,#243952) 54%,var(--wwyt-color-142339,#142339) 100%);border-color:var(--wwyt-color-c3a77085,#c3a77085)}
.mb-envelope-back:after{content:"";position:absolute;inset:6px;border:1px solid var(--wwyt-color-ddc28b30,#ddc28b30);pointer-events:none}
.mb-envelope-flap{background:linear-gradient(138deg,var(--wwyt-color-465d77,#465d77) 0%,var(--wwyt-color-263e58,#263e58) 48%,var(--wwyt-color-1c3047,#1c3047) 100%)}
.mb-envelope-pocket{background:linear-gradient(157deg,var(--wwyt-color-2e435d,#2e435d),var(--wwyt-color-1a2d45,#1a2d45) 72%,var(--wwyt-color-14263e,#14263e))}
.mb-wax span{border:3px double var(--wwyt-color-74562e,#74562e);box-shadow:inset 0 1px 2px var(--wwyt-color-51402460,#51402460);font-weight:400;letter-spacing:-.08em}
.mb-intro-letter{background:radial-gradient(ellipse at 24% 20%,var(--wwyt-color-fffdf6,#fffdf6),var(--wwyt-color-eee3ca,#eee3ca) 80%);border-color:var(--wwyt-color-ba9c63,#ba9c63)}
.mb-letter-border{position:relative;border:3px double var(--wwyt-color-b79a6699,#b79a6699)}
.mb-letter-border:before,.mb-letter-border:after{content:"";width:14px;height:14px;border:1px solid var(--wwyt-color-ae916050,#ae916050);position:absolute;pointer-events:none;transform:rotate(45deg)}
.mb-letter-border:before{left:-8px;top:-8px}.mb-letter-border:after{right:-8px;bottom:-8px}
.mb-open-caption .mb-icon{width:17px;height:17px;color:var(--wwyt-color-c6aa74,#c6aa74)}
.mb-hero-copy:before,.mb-hero-copy:after{display:none}
.mb-hero-copy .mb-engraved-corners{color:var(--wwyt-color-c8ac77,#c8ac77)}
.mb-hero-copy .mb-hero-inner{position:relative;z-index:2}
.mb-hero-crest{display:grid;width:clamp(49px,5.7vw,76px);margin:10px auto 0;color:var(--wwyt-color-d5bb87,#d5bb87)}
.mb-hero-crest .mb-crest-initials{font-size:clamp(13px,1.7vw,19px)}
.mb-xviii{margin-top:5px;font-size:clamp(58px,7.7vw,130px)}
.mb-rule{width:154px;gap:11px}
.mb-rule .mb-icon{width:19px;height:19px}
.mb-rule:before,.mb-rule:after{background:linear-gradient(90deg,transparent,currentColor)}
.mb-rule:after{background:linear-gradient(90deg,currentColor,transparent)}
.mb-letter-section{position:relative;background:radial-gradient(ellipse at 18% 28%,var(--wwyt-color-eee2cd,#eee2cd),var(--wwyt-color-f9f5ec,#f9f5ec) 75%)}
.mb-letter-copy{position:relative;isolation:isolate}
.mb-letter-stamp{position:absolute;right:0;top:-22px;width:64px;height:64px;border:1px solid var(--wwyt-color-a88c594d,#a88c594d);outline:1px solid var(--wwyt-color-a88c592c,#a88c592c);outline-offset:4px;border-radius:50%;display:grid;place-items:center;color:var(--wwyt-color-a489566e,#a489566e);transform:rotate(12deg);pointer-events:none;z-index:-1}
.mb-letter-stamp .mb-icon{width:32px;height:32px}
.mb-letter-copy>h2{position:relative}
.mb-print{border:1px solid var(--wwyt-color-cab994,#cab994);background:linear-gradient(135deg,var(--wwyt-color-fffdf6,#fffdf6),var(--wwyt-color-f6efe0,#f6efe0));box-shadow:0 14px 30px var(--wwyt-color-45331b22,#45331b22)}
.mb-print figcaption{letter-spacing:.17em}
.mb-calendar{position:relative;background:linear-gradient(135deg,var(--wwyt-color-faf4e8,#faf4e8),var(--wwyt-color-efe5d0,#efe5d0));box-shadow:8px 8px 0 var(--wwyt-color-e7dcc5,#e7dcc5)}
.mb-calendar .mb-engraved-corners .mb-corner{width:31px;opacity:.52}
.mb-cal-header,.mb-cal-grid,.mb-cal-note{position:relative;z-index:2}
.mb-cal-selected{position:relative;outline:none;background:var(--wwyt-color-17263d,#17263d)}
.mb-date-ring{position:absolute;inset:-4px;width:calc(100% + 8px);height:calc(100% + 8px);fill:none;stroke:var(--wwyt-color-b89a5f,#b89a5f);stroke-width:1.4;pointer-events:none;overflow:visible}
.mb-date-ring path{stroke-dasharray:1;stroke-dashoffset:0}
.mb-ornament-ready:not(.mb-ornament-visible) .mb-date-ring path{stroke-dashoffset:1}
.mb-ornament-ready.mb-ornament-visible .mb-date-ring path{transition:stroke-dashoffset .9s .12s cubic-bezier(.22,.72,.18,1)}
.mb-cal-note .mb-icon{width:17px;height:17px}
.mb-cinematic-edge{position:absolute;inset:clamp(12px,2vw,26px);border:1px solid var(--wwyt-color-e2c9986b,#e2c9986b);pointer-events:none;z-index:2}
.mb-timeline-number{width:45px;height:45px;border:3px double var(--wwyt-color-b69c698c,#b69c698c);color:var(--wwyt-color-ddc38f,#ddc38f)}
.mb-timeline-number .mb-icon{width:23px;height:23px}
.mb-timeline{gap:18px}
.mb-venue-crest{border:3px double var(--wwyt-color-b89d6b88,#b89d6b88);width:78px;height:78px;border-radius:50%;display:grid;place-items:center;color:var(--wwyt-color-d3b987,#d3b987);margin:17px auto 12px}
.mb-venue-crest .mb-icon{width:37px;height:37px}
.mb-venue .mb-engraved-corners,.mb-rsvp-inner .mb-engraved-corners{color:var(--wwyt-color-c9ad75,#c9ad75)}
.mb-venue .mb-engraved-corners .mb-corner{width:clamp(30px,5vw,52px)}
.mb-venue:before,.mb-rsvp-inner:before{border:1px solid var(--wwyt-color-d6bd8940,#d6bd8940)}
.mb-swatch-card{background:linear-gradient(135deg,var(--wwyt-color-fffbf2,#fffbf2),var(--wwyt-color-f6efe1,#f6efe1));border:3px double var(--wwyt-color-b49a6a88,#b49a6a88)}
.mb-swatch-card .mb-icon-label{color:var(--wwyt-color-80673d,#80673d)}
.mb-swatches i{position:relative;border-radius:50%;border:1px solid var(--wwyt-color-9b815d88,#9b815d88);box-shadow:inset 0 0 0 3px var(--wwyt-color-ffffff40,#ffffff40),0 4px 6px var(--wwyt-color-31261916,#31261916)}
.mb-swatches i:after{content:"";position:absolute;inset:4px;border-radius:50%;background:repeating-linear-gradient(45deg,var(--wwyt-color-fff2,#fff2) 0 1px,transparent 1px 3px),repeating-linear-gradient(-45deg,var(--wwyt-color-00000009,#00000009) 0 1px,transparent 1px 3px);pointer-events:none}
.mb-ornament-ready .mb-swatches>div,.mb-swatches.mb-ornament-ready>div{transition:opacity .4s var(--mb-ease),transform .5s var(--mb-ease)}
.mb-swatches.mb-ornament-ready:not(.mb-ornament-visible)>div{opacity:.72;transform:translateY(7px)}
.mb-swatches.mb-ornament-visible>div:nth-child(2){transition-delay:.06s}
.mb-swatches.mb-ornament-visible>div:nth-child(3){transition-delay:.12s}
.mb-swatches.mb-ornament-visible>div:nth-child(4){transition-delay:.18s}
.mb-swatches.mb-ornament-visible>div:nth-child(n+5){transition-delay:.24s}
.sg-book-left{background:linear-gradient(90deg,var(--wwyt-color-fbf5e8,#fbf5e8) 0%,var(--wwyt-color-f6efdf,#f6efdf) 90%,var(--wwyt-color-c8b99c,#c8b99c) 100%);position:relative}
.sg-book-left:before{content:"";position:absolute;inset:8px;border:1px solid var(--wwyt-color-ac906247,#ac906247);pointer-events:none}
.mb-book-crest{width:clamp(28px,5vw,63px)}
.mb-book-crest .mb-crest-initials{font-size:clamp(8px,1.4vw,15px)}
.sg-book-roman{font-size:clamp(28px,7.5vw,92px);line-height:.98}
.sg-book-controls button,.mb-lightbox button{display:grid;place-items:center}
.sg-book-controls button .mb-icon{width:21px;height:21px}
.sg-ticket-main{border:3px double var(--wwyt-color-b59b68,#b59b68)}
.mb-ticket-crest{display:grid;width:62px;margin:17px 0 6px;color:var(--wwyt-color-d3b987,#d3b987)}
.mb-ticket-crest .mb-crest-initials{font-size:15px}
.sg-ticket-lines{height:21px;background:repeating-linear-gradient(0deg,var(--wwyt-color-cfb78680,#cfb78680) 0 1px,transparent 1px 5px);border-inline:1px solid var(--wwyt-color-d6bd8970,#d6bd8970);opacity:.65}
.sg-ticket-stub a,.sg-finale-copy a{display:inline-flex;align-items:center;gap:6px}
.sg-ticket-stub .mb-icon,.sg-finale-copy .mb-icon{width:15px;height:15px}
.mb-gallery-label .mb-icon{width:15px;height:15px}
.mb-rsvp-heritage{width:112px;color:var(--wwyt-color-d8bf8b,#d8bf8b);margin:0 auto 20px}
.mb-rsvp-heritage .mb-crest-initials{font-size:28px}
.mb-rsvp .mb-icon-label{color:var(--wwyt-color-d1b783,#d1b783)}
.mb-footer-crest{display:grid;width:83px;margin:0 auto 16px;color:var(--wwyt-color-baa06e,#baa06e)}
.mb-footer-crest .mb-crest-initials{font-size:20px}
.mb-lightbox button .mb-icon{width:21px;height:21px}
/* Independent transform properties preserve the existing cover animation.
   Overscan is greater than the maximum translation, so edges cannot appear. */
.mb-depth-ready [data-mb-depth]{scale:1.14;translate:0 var(--mb-depth-y,0px)}
.mb-depth-active [data-mb-depth]{will-change:translate}
@media(max-width:760px){
 .mb-hero-copy .mb-engraved-corners{display:none}
 .mb-hero-crest{width:45px;margin:6px auto 0}
 .mb-hero-crest .mb-crest-initials{font-size:12px}
 .mb-xviii{font-size:clamp(45px,11vw,64px);margin:5px 0 4px}
 .mb-intro-top,.mb-intro-bottom{left:32px;right:32px}
 .mb-letter-stamp{right:5px;width:48px;height:48px;top:-13px}
 .mb-letter-stamp .mb-icon{width:26px;height:26px}
 .mb-calendar .mb-engraved-corners .mb-corner{width:25px}
 .mb-venue-crest{width:63px;height:63px}
 .mb-venue-crest .mb-icon{width:30px;height:30px}
 .mb-ticket-crest{width:48px;margin:12px 0 5px}
 .mb-ticket-crest .mb-crest-initials{font-size:12px}
 .mb-rsvp-heritage{width:95px}
 .mb-rsvp-heritage .mb-crest-initials{font-size:24px}
}
@media(max-height:650px) and (max-width:760px){.mb-hero-crest{display:none}.mb-xviii{margin-top:0}}
@media(max-width:360px){.mb-book-crest{display:none}.mb-intro-top,.mb-intro-bottom{font-size:7px}}
@media(prefers-reduced-motion:reduce){
 .mb-depth-ready [data-mb-depth]{scale:none;translate:none;will-change:auto}
 .mb-date-ring path{stroke-dashoffset:0!important;transition:none!important}
 .mb-swatches.mb-ornament-ready>div{opacity:1!important;transform:none!important;transition:none!important}
}
</style>
