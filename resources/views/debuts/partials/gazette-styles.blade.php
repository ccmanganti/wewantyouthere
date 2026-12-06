<style>
/* Gazette edition: preserve photographic composition and stage individual
   sections with short, one-shot transforms. Content is never hidden pending JS. */
.mb-gazette{background:#d9cdb8;position:relative;isolation:isolate;padding-block:clamp(64px,9vw,115px)}
.mb-gazette-paper{max-width:850px;margin:auto;padding:clamp(16px,4vw,46px);background:linear-gradient(116deg,#f8f2e3,#ede1c7 51%,#f7f0df 100%);color:#34312c;position:relative;border:1px solid #9f8f704d;box-shadow:7px 12px 0 #bcab8b66,0 16px 32px #3c34281c}
.mb-gazette-paper:before{content:"";position:absolute;left:10px;right:10px;top:8px;bottom:8px;border:1px solid #b6a58445;pointer-events:none}
.mb-gazette-masthead{border-top:3px double #514a3a;border-bottom:3px double #514a3a}
.mb-gazette-edition{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:8px;font:600 9px/1.45 var(--sans);letter-spacing:.1em;padding:9px 0;color:#5f5140}
.mb-gazette-edition span:last-child{text-align:right}
.mb-gazette-title-row{display:grid;grid-template-columns:62px minmax(0,1fr) 62px;align-items:center;gap:12px;padding:12px 0;border-top:1px solid #a39577;border-bottom:1px solid #a39577}
.mb-gazette-title-row h2{font:700 clamp(30px,6.5vw,72px)/.95 "Baskerville",Georgia,serif;letter-spacing:-.065em;text-align:center;color:#292a27}
.mb-gazette-crest{width:62px;color:#6f6044}
.mb-gazette-crest .mb-crest-initials{font-size:15px}
.mb-gazette-roman{font:italic 27px/1 var(--serif);text-align:right;color:#6f6044}
.mb-gazette-dateline{font-size:8px}
.mb-gazette-headline{padding:clamp(20px,3.5vw,40px) 0 22px;text-align:center;border-bottom:1px solid #99866c}
.mb-gazette-headline .mb-kicker{color:#766344}
.mb-gazette-headline h3{font:400 clamp(35px,6.7vw,70px)/.98 var(--serif);letter-spacing:-.065em;margin:9px 0 12px}
.mb-gazette-headline p{font:600 10px/1.5 var(--sans);letter-spacing:.12em;text-transform:uppercase;color:#65533d;margin:0}
.mb-gazette-columns{display:grid;grid-template-columns:minmax(0,1.04fr) minmax(0,.96fr);gap:clamp(16px,3.5vw,36px);padding:24px 0 25px}
.mb-gazette-portrait{margin:0;min-width:0}
.mb-gazette-portrait img{width:100%;height:auto;display:block;object-fit:contain;background:#20252c;border:4px double #a89776}
.mb-gazette-portrait figcaption{font:600 8px/1.5 var(--sans);letter-spacing:.1em;margin-top:9px;color:#5f5140}
.mb-gazette-story{border-left:1px solid #a99876;padding-left:clamp(12px,2.5vw,26px);min-width:0}
.mb-gazette-story .mb-kicker{color:#766344}
.mb-gazette-story p{font:400 clamp(15px,2vw,18px)/1.55 var(--serif);margin:9px 0 15px;color:#3d382d;overflow-wrap:anywhere}
.mb-gazette-dropcap::first-letter{float:left;font-size:3.3em;line-height:.78;margin:5px 7px 0 0;color:#6d512d}
.mb-gazette-story h4{font:700 clamp(19px,2.5vw,24px)/1.1 var(--serif);margin:15px 0 5px}
.mb-gazette-rule{height:3px;border-block:1px solid #a99876;margin:19px 0}
.mb-gazette-link{display:inline-flex;gap:8px;align-items:center;padding-top:7px;border-top:1px solid #9e8963;color:#4b3922;font:600 10px/1.5 var(--sans);letter-spacing:.12em;text-transform:uppercase;text-decoration:none}
.mb-gazette-link .mb-icon{width:17px;height:17px}
.mb-gazette-text-only{grid-template-columns:1fr}.mb-gazette-text-only .mb-gazette-story{border:0;padding:0}
.mb-gazette-footer{border-top:3px double #514a3a;display:flex;justify-content:space-between;gap:12px;padding:12px 0 0;font:600 9px/1.5 var(--sans);letter-spacing:.13em;color:#5f5140}
/* Match the complete original aspect ratio. Keep all original images intact. */
.mb-print img{aspect-ratio:2/3;object-fit:contain;background:#17202d}
.mb-editorial-image,.mb-editorial-small .mb-editorial-image{aspect-ratio:var(--mb-image-ratio,2/3)}
.mb-editorial-image img{object-fit:contain;object-position:center center;inset:3.5%;width:93%;height:93%;background:#192737}
.mb-depth-ready[data-mb-safe-frame] [data-mb-depth]{scale:1}
.mb-cinematic.mb-deckled-photo{background:#101c30;padding:0;aspect-ratio:auto;max-height:none}
.mb-cinematic.mb-deckled-photo:after{display:none}
.mb-cinematic.mb-deckled-photo>img{display:block;position:relative;aspect-ratio:var(--mb-image-ratio,3/2);max-height:760px;width:100%;height:auto;object-fit:contain;object-position:center;padding:clamp(28px,4vw,54px) clamp(12px,2.3vw,32px) 10px;background:none}
.mb-deckled-photo .mb-cinematic-edge{inset:clamp(25px,3vw,45px) clamp(10px,2vw,24px) clamp(42px,6vw,75px)}
.mb-deckled-photo .mb-cinematic-caption{position:relative;left:auto;right:auto;bottom:auto;padding:14px 22px clamp(36px,5vw,66px);z-index:3}
.mb-hero-photo{background:radial-gradient(ellipse at 50% 34%,#28384d,#0b1321 76%)}
.mb-hero-photo>img{inset:3% 0 auto;height:94%;object-fit:contain;object-position:50% 0}
.mb-depth-ready.mb-hero-photo [data-mb-depth]{scale:1}
.sg-finale-photo{background:#0a1220;bottom:clamp(140px,23%,220px)}
.sg-finale-photo img{height:100%;width:100%;object-fit:contain;object-position:center center;inset:0;position:absolute;padding:12px}
.sg-finale-photo:after{background:linear-gradient(0deg,#0a1220 0%,transparent 13%)}
.sg-finale-copy{justify-content:end;padding-bottom:clamp(28px,5vw,60px)}
.sg-finale-copy h2{font-size:clamp(34px,6vw,65px);margin:12px 0 16px}
.mb-editorial-gallery .mb-gallery-image{aspect-ratio:var(--mb-image-ratio,2/3)}
.mb-editorial-gallery .mb-gallery-print:nth-child(3) .mb-gallery-image{aspect-ratio:var(--mb-image-ratio,2/3)}
.mb-editorial-gallery .mb-gallery-image img{object-fit:contain;object-position:center center}
.mb-editorial-gallery .mb-gallery-print:nth-child(3) img{object-position:center center}
.mb-editorial-gallery .mb-gallery-print:nth-child(3):not(.mb-gallery-wide){grid-column:span 4}
.mb-editorial-gallery .mb-gallery-print.mb-gallery-wide{grid-column:1/-1}
.mb-editorial-gallery .mb-gallery-print.mb-gallery-wide .mb-gallery-image{aspect-ratio:var(--mb-image-ratio,3/2)}
@media(max-width:760px){
 .mb-hero-photo>img{height:72%;object-fit:contain;object-position:center top}
 .mb-hero-photo:before{background:linear-gradient(180deg,transparent 26%,#0a122019 41%,#0a122077 58%,#0a1220 77%)}
 .mb-editorial-gallery .mb-gallery-print:nth-child(3):not(.mb-gallery-wide){grid-column:span 1}
 .mb-editorial-gallery .mb-gallery-print.mb-gallery-wide{grid-column:1/-1}
 .mb-gazette{padding:62px 20px}
 .mb-gazette-paper{padding:16px 13px}
 .mb-gazette-title-row{grid-template-columns:34px minmax(0,1fr) 34px;gap:6px;padding:10px 0}
 .mb-gazette-crest{width:34px}.mb-gazette-crest .mb-crest-initials{font-size:8px}
 .mb-gazette-roman{font-size:15px}
 .mb-gazette-edition{font-size:7px;letter-spacing:.03em;gap:5px}
 .mb-gazette-edition span:nth-child(2){text-align:center}
 .mb-gazette-headline{padding:22px 0 17px}
 .mb-gazette-headline p{font-size:9px;letter-spacing:.06em}
 .mb-gazette-columns{grid-template-columns:1fr;gap:20px;padding:18px 0}
 .mb-gazette-portrait{max-width:420px;margin:0 auto;width:100%}
 .mb-gazette-story{padding:15px 0 0;border-left:0;border-top:1px solid #a99876}
 .mb-gazette-footer{font-size:7px;letter-spacing:.08em}
 .mb-deckled-photo .mb-cinematic-caption{padding:8px 18px 36px}
 .sg-finale-pin{height:clamp(480px,80svh,710px)}
 .sg-finale-photo{bottom:170px}
 .sg-finale-copy{padding-bottom:30px}
}
@media(max-height:650px) and (max-width:760px){.mb-hero-photo>img{height:65%}}
@media(prefers-reduced-motion:reduce){
 .mb-flow-item{translate:none!important;rotate:none!important;scale:none!important;opacity:1!important}
}
</style>
