<style>
/* Editorial edition v6 — recompose the page, not the opening/album engine. */
html{scroll-behavior:smooth;scroll-padding-top:82px}
#mb-main{overflow:clip}
.mb-nav{position:sticky;top:0;isolation:isolate;gap:16px}
.mb-nav>div{min-width:0;overscroll-behavior-x:contain}
.mb-reading-progress{position:absolute;bottom:0;left:0;right:0;height:2px;background:var(--wwyt-color-b39962,#b39962);transform:scaleX(0);transform-origin:left;pointer-events:none}
.mb-hero-copy{background:radial-gradient(ellipse at 50% 44%,var(--wwyt-color-1c2a40,#1c2a40),var(--wwyt-color-0b1321,#0b1321) 76%)}
.mb-hero-copy .mb-overline{position:relative;z-index:2}
.mb-hero-inner{padding:22px 0 24px}
.mb-hero-photo>img{transform-origin:center center}
.mb-paper-edge{position:absolute;left:-1px;right:-1px;height:clamp(22px,3vw,46px);z-index:4;pointer-events:none;line-height:0}
.mb-paper-edge svg{width:100%;height:100%;display:block}
.mb-paper-edge-top{top:-1px;color:var(--wwyt-color-f9f5ec,#f9f5ec)}
.mb-paper-edge-bottom{bottom:-1px;transform:rotate(180deg);color:var(--wwyt-color-eee6d7,#eee6d7)}
.mb-editorial{position:relative;isolation:isolate;overflow:hidden;background:var(--wwyt-color-14243a,#14243a);color:var(--wwyt-color-f8f0df,#f8f0df);padding:clamp(90px,10vw,150px) max(24px,calc((100vw - 1080px)/2)) clamp(94px,10vw,145px)}
.mb-editorial:before{content:"";position:absolute;inset:38px 0;z-index:-1;background:radial-gradient(ellipse at 18% 30%,var(--wwyt-color-304258,#304258) 0%,var(--wwyt-color-16253a,#16253a) 52%,var(--wwyt-color-101c30,#101c30) 100%)}
.mb-editorial-heading{position:relative;z-index:2;text-align:center;margin:0 auto clamp(40px,6vw,80px);max-width:770px}
.mb-editorial-heading .mb-kicker{color:var(--wwyt-color-d4bb87,#d4bb87)}
.mb-editorial-heading h2{font-size:clamp(45px,7.2vw,92px);line-height:.98;letter-spacing:-.055em;margin:17px auto 15px}
.mb-editorial-heading h2 em{color:var(--wwyt-color-d6bd89,#d6bd89)}
.mb-editorial-heading p{font-size:clamp(16px,2vw,21px);color:var(--wwyt-color-d9d1c3,#d9d1c3);margin:16px 0}
.mb-editorial-art{position:absolute;inset:0;overflow:hidden;z-index:0;pointer-events:none}
.mb-editorial-art>span{position:absolute;top:33%;left:-12%;white-space:nowrap;font:400 clamp(110px,24vw,340px)/.85 var(--serif);letter-spacing:-.09em;color:var(--wwyt-color-d9c29920,#d9c29920)}
.mb-editorial-spread{position:relative;display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,.77fr);align-items:center;gap:clamp(22px,6vw,94px);max-width:990px;margin:auto;padding:0 clamp(0px,2vw,28px)}
.mb-editorial-lead,.mb-editorial-small{position:relative;margin:0;background:linear-gradient(125deg,var(--wwyt-color-fffdf5,#fffdf5),var(--wwyt-color-e9dec6,#e9dec6));padding:clamp(8px,1.5vw,15px);border:1px solid var(--wwyt-color-c5ae7d,#c5ae7d);box-shadow:0 15px 34px var(--wwyt-color-02071255,#02071255);color:var(--wwyt-color-544831,#544831)}
.mb-editorial-lead{transform:rotate(-2.2deg);z-index:2}
.mb-editorial-small{width:100%;max-width:340px;transform:rotate(3deg);justify-self:end;z-index:2}
.mb-editorial-image{aspect-ratio:4/5;position:relative;overflow:hidden;background:var(--wwyt-color-22364b,#22364b)}
.mb-editorial-image img{position:absolute;inset:0;height:100%;width:100%;object-fit:cover;object-position:center 35%}
.mb-editorial-small .mb-editorial-image{aspect-ratio:4/5}
.mb-editorial-lead figcaption,.mb-editorial-small figcaption{display:flex;justify-content:space-between;gap:7px;font:600 9px/1.5 var(--sans);letter-spacing:.13em;padding:12px 1px 3px;white-space:normal}
.mb-editorial-side{display:grid;gap:clamp(18px,3vw,40px);justify-items:center;position:relative;z-index:2}
.mb-editorial-inscription{max-width:300px;width:100%;text-align:center;color:var(--wwyt-color-f2e7cd,#f2e7cd);padding:10px 0 4px}
.mb-editorial-crest{width:clamp(55px,8vw,102px);color:var(--wwyt-color-d3b77d,#d3b77d);margin:0 auto 13px}
.mb-editorial-crest .mb-crest-initials{font-size:clamp(14px,2vw,25px)}
.mb-editorial-inscription .mb-kicker{display:block;color:var(--wwyt-color-d4bb87,#d4bb87);font-size:9px}
.mb-editorial-inscription p{font-size:clamp(25px,4vw,49px);line-height:1;letter-spacing:-.04em;margin:12px 0}
.mb-editorial-inscription em{color:var(--wwyt-color-d7bd87,#d7bd87)}
.mb-editorial-inscription .mb-rule{margin:15px auto 0;max-width:90%}
.mb-editorial-flourish{position:absolute;right:-9%;bottom:-7%;width:clamp(100px,20vw,245px);height:clamp(150px,27vw,330px);z-index:3;color:var(--wwyt-color-d0b77b88,#d0b77b88);pointer-events:none}
.mb-editorial-flourish svg{width:100%;height:100%;overflow:visible}
.mb-editorial-note{text-align:center;position:relative;z-index:1;color:var(--wwyt-color-dbc59c,#dbc59c);font:10px/1.6 var(--sans);letter-spacing:.17em;margin:clamp(32px,5vw,68px) 0 0}
.mb-depth-ready [data-mb-art="horizontal"]{translate:var(--mb-art-shift,0px) 0}
.mb-depth-ready [data-mb-art="vertical"]{translate:0 var(--mb-art-shift,0px)}
.mb-depth-active [data-mb-art]{will-change:translate}
.mb-editorial .mb-ornament-ready[data-mb-reveal="print"]{transition:translate .85s cubic-bezier(.22,.72,.18,1),opacity .7s ease}
.mb-editorial .mb-ornament-ready:not(.mb-ornament-visible)[data-mb-reveal="print"]{translate:0 28px;opacity:.64}
.mb-editorial .mb-ornament-ready[data-mb-reveal="inscription"]{transition:translate .75s cubic-bezier(.22,.72,.18,1),opacity .65s ease}
.mb-editorial .mb-ornament-ready:not(.mb-ornament-visible)[data-mb-reveal="inscription"]{translate:0 -16px;opacity:.7}
.mb-deckled-photo{min-height:0}
.mb-deckled-photo .mb-paper-edge-top{color:var(--wwyt-color-fbf8f1,#fbf8f1)}
.mb-deckled-photo .mb-paper-edge-bottom{color:var(--wwyt-color-101c30,#101c30)}
.mb-deckled-photo .mb-cinematic-edge{inset:clamp(32px,5vw,55px) clamp(12px,2vw,26px)}
.mb-deckled-photo .mb-cinematic-caption{bottom:clamp(42px,7vw,90px)}
.mb-map-section{max-width:1100px;margin:clamp(48px,7vw,88px) auto 0}
.mb-map-heading{display:flex;justify-content:space-between;align-items:end;gap:18px;margin:0 0 22px}
.mb-map-heading h3{font-size:clamp(32px,5vw,57px);letter-spacing:-.045em;line-height:1.05;margin-top:8px}
.mb-map-heading h3 em{color:var(--wwyt-color-d6bd89,#d6bd89)}
.mb-map-heading-icon{width:42px;height:42px;color:var(--wwyt-color-cdb07b,#cdb07b)}
.mb-map-card{background:var(--wwyt-color-f6efe1,#f6efe1);color:var(--wwyt-color-18283f,#18283f);border:1px solid var(--wwyt-color-c0a573,#c0a573);padding:9px;box-shadow:0 14px 30px var(--wwyt-color-030b1740,#030b1740)}
.mb-map-frame{position:relative;aspect-ratio:16/7;min-height:260px;background:var(--wwyt-color-e5dfd2,#e5dfd2);overflow:hidden;border:1px solid var(--wwyt-color-b29a6e88,#b29a6e88)}
.mb-map-frame iframe{position:absolute;inset:0;width:100%;height:100%;border:0;display:block}
.mb-map-preview{height:100%;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:14px;color:var(--wwyt-color-74664f,#74664f);font:13px/1.5 var(--sans);text-align:center;padding:20px}
.mb-map-preview .mb-icon{width:40px;height:40px}
.mb-map-details{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:clamp(18px,3vw,30px)}
.mb-map-address{min-width:0}
.mb-map-address .mb-kicker{color:var(--wwyt-color-80673d,#80673d)}
.mb-map-address h4{font:400 clamp(23px,3vw,35px)/1.15 var(--serif);letter-spacing:-.035em;margin:7px 0}
.mb-schedule-section .mb-map-address p{font-size:15px;line-height:1.5;color:var(--wwyt-color-655d50,#655d50);margin:5px 0}
.mb-map-details .mb-button{flex:none}
.mb-editorial-gallery{position:relative;isolation:isolate;overflow:hidden;background:var(--wwyt-color-eee5d4,#eee5d4)}
.mb-gallery-art{position:absolute;inset:0;overflow:hidden;z-index:-1;pointer-events:none}
.mb-gallery-art>span{position:absolute;top:55px;left:-5%;font:400 clamp(90px,17vw,260px)/.85 var(--serif);letter-spacing:-.085em;white-space:nowrap;color:var(--wwyt-color-b59a6420,#b59a6420)}
.mb-editorial-gallery .mb-section-heading{position:relative;margin-bottom:clamp(25px,4vw,48px)}
.mb-gallery-index{display:flex;justify-content:space-between;gap:12px;align-items:center;border-block:1px solid var(--wwyt-color-a9906166,#a9906166);padding:14px 0;margin:0 0 25px;color:var(--wwyt-color-6e5d3f,#6e5d3f);font:600 10px/1.5 var(--sans);letter-spacing:.15em}
.mb-editorial-gallery .mb-gallery{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:clamp(12px,2.4vw,28px);align-items:start}
.mb-editorial-gallery .mb-gallery-print{grid-column:span 4;border:1px solid var(--wwyt-color-bda77e,#bda77e);background:var(--wwyt-color-fdf9ee,#fdf9ee);padding:clamp(6px,1.1vw,12px);box-shadow:0 7px 20px var(--wwyt-color-31271613,#31271613);position:relative;min-width:0;transition:transform .22s ease,box-shadow .22s ease}
.mb-editorial-gallery .mb-gallery-print:nth-child(1),.mb-editorial-gallery .mb-gallery-print:nth-child(2){grid-column:span 6}
.mb-editorial-gallery .mb-gallery-print:nth-child(3){grid-column:1/-1}
.mb-editorial-gallery .mb-gallery-print:nth-child(3) .mb-gallery-image{aspect-ratio:16/8.5}
.mb-editorial-gallery .mb-gallery-print:nth-child(4),.mb-editorial-gallery .mb-gallery-print:nth-child(5),.mb-editorial-gallery .mb-gallery-print:nth-child(6){grid-column:span 4}
.mb-editorial-gallery .mb-gallery-print:nth-child(n+7){grid-column:span 6}
.mb-editorial-gallery .mb-gallery-image{position:relative;aspect-ratio:4/5;overflow:hidden;background:var(--wwyt-color-dfd3be,#dfd3be)}
.mb-editorial-gallery .mb-gallery-image img{position:absolute;inset:0;width:100%;height:100%;aspect-ratio:auto;object-fit:cover;object-position:center 35%;transition:transform .45s cubic-bezier(.22,.72,.18,1)}
.mb-editorial-gallery .mb-gallery-print:nth-child(3) img{object-position:center 48%}
@media(hover:hover) and (pointer:fine){.mb-editorial-gallery .mb-gallery-print:hover .mb-gallery-image img{transform:scale(1.035)}}
.mb-gallery-view{position:absolute;right:9px;bottom:9px;width:34px;height:34px;display:grid;place-items:center;color:var(--wwyt-color-f6e7c8,#f6e7c8);background:var(--wwyt-color-122138dc,#122138dc);border:1px solid var(--wwyt-color-cfb481,#cfb481);pointer-events:none}
.mb-gallery-view .mb-icon{width:17px;height:17px}
.mb-editorial-gallery .mb-gallery-label{display:flex;justify-content:space-between;gap:6px;font:600 9px/1.5 var(--sans);letter-spacing:.08em;color:var(--wwyt-color-71603e,#71603e);padding:12px 3px 5px}
.mb-gallery-note{display:flex;align-items:center;justify-content:center;gap:8px;color:var(--wwyt-color-6d604d,#6d604d);text-align:center;font:12px/1.6 var(--sans);margin:24px 0 0}
.mb-gallery-note .mb-icon{width:16px;height:16px}
@media(max-width:760px){
 html{scroll-padding-top:64px}
 .mb-nav{gap:12px;padding-inline:12px}
 .mb-nav>div{gap:13px}
 .mb-nav>div>a{font-size:9px;letter-spacing:0}
 .mb-hero-copy{background:none}
 .mb-hero-inner{padding:14px 0 10px}
 .mb-editorial{padding:75px 23px 83px}
 .mb-editorial-heading{margin-bottom:34px}
 .mb-editorial-heading h2{font-size:clamp(42px,10vw,64px)}
 .mb-editorial-spread{grid-template-columns:minmax(0,1.07fr) minmax(0,.85fr);gap:13px}
 .mb-editorial-side{gap:14px}
 .mb-editorial-lead,.mb-editorial-small{padding:6px}
 .mb-editorial-lead figcaption,.mb-editorial-small figcaption{font-size:7px;letter-spacing:.03em;padding:7px 0 2px}
 .mb-editorial-lead figcaption span:last-child{display:none}
 .mb-editorial-inscription{padding:0}
 .mb-editorial-inscription .mb-kicker{font-size:7px;letter-spacing:.07em}
 .mb-editorial-inscription p{font-size:clamp(18px,5vw,29px);margin:7px 0}
 .mb-editorial-crest{width:48px;margin-bottom:6px}
 .mb-editorial-crest .mb-crest-initials{font-size:12px}
 .mb-editorial-inscription .mb-rule{margin-top:7px}
 .mb-editorial-flourish{right:-6%;bottom:-9%;width:100px;height:150px;color:var(--wwyt-color-d0b77b66,#d0b77b66)}
 .mb-editorial-note{font-size:8px;margin-top:30px}
 .mb-map-frame{aspect-ratio:4/3;min-height:230px}
 .mb-map-card{padding:6px}
 .mb-map-details{flex-direction:column;align-items:stretch;padding:17px 13px}
 .mb-map-details .mb-button{align-self:start}
 .mb-gallery-index{font-size:8px;letter-spacing:.05em;margin-bottom:16px}
 .mb-editorial-gallery .mb-gallery{grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}
 .mb-editorial-gallery .mb-gallery-print,.mb-editorial-gallery .mb-gallery-print:nth-child(n){grid-column:span 1;padding:6px}
 .mb-editorial-gallery .mb-gallery-print:nth-child(3){grid-column:1/-1}
 .mb-editorial-gallery .mb-gallery-print:nth-child(n+4):last-child:nth-child(even){grid-column:1/-1}
 .mb-editorial-gallery .mb-gallery-label{font-size:7px;letter-spacing:.03em;padding:8px 1px 3px}
 .mb-gallery-view{width:29px;height:29px;right:6px;bottom:6px}
 .mb-gallery-view .mb-icon{width:15px;height:15px}
 .mb-gallery-note{font-size:11px}
}
@media(max-width:360px){.mb-nav>div{gap:10px}.mb-editorial-spread{gap:10px}.mb-editorial-inscription .mb-heritage-crest{width:40px}.mb-editorial-crest .mb-crest-initials{font-size:10px}}
@media(prefers-reduced-motion:reduce){
 html{scroll-behavior:auto}
 .mb-depth-ready [data-mb-art]{translate:none;will-change:auto}
 .mb-editorial .mb-ornament-ready[data-mb-reveal]{translate:none!important;opacity:1!important;transition:none!important}
 .mb-editorial-gallery .mb-gallery-print,.mb-editorial-gallery .mb-gallery-image img{transition:none!important}
 .mb-editorial-gallery .mb-gallery-print:hover .mb-gallery-image img{transform:none}
}
</style>
