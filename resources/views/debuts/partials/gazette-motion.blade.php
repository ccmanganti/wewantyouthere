<script>
(() => {
    'use strict';
    const engine=window.MaisonBleuMotion;
    if(!engine)return;
    const seen=new Set();
    function reveal(selector,style='',options={}){
        for(const el of document.querySelectorAll(selector)){
            if(seen.has(el))continue;
            seen.add(el);
            engine.add(el,value=>{
                el.classList.add('mb-flow-item');
                if(style)el.classList.add(style);
                el.style.setProperty('--mb-flow',value.toFixed(4));
            },{
                ...options,
                reset:()=>{
                    el.classList.remove('mb-flow-item');
                    if(style)el.classList.remove(style);
                    el.style.removeProperty('--mb-flow');
                }
            });
        }
    }
    // The effects retain their own character without nested, competing
    // reveal transforms. Each is driven directly by scroll distance.
    reveal('.mb-print, .mb-editorial-lead, .mb-editorial-small','mb-flow-print');
    reveal('.mb-gazette-portrait, .mb-gallery-image','mb-flow-photo');
    reveal('.mb-gazette-masthead','mb-flow-masthead');
    reveal('.mb-gazette-story, .mb-editorial-inscription','mb-flow-column');
    reveal('.mb-letter-stamp, .mb-timeline-number, .mb-venue-crest, .mb-map-heading-icon, .mb-ticket-crest, .mb-rsvp-heritage, .mb-footer-crest','mb-flow-medallion');
    reveal('.mb-letter-copy h2, .mb-editorial-heading h2, .mb-gazette-headline, .sg-book-left>p, .sg-book-left>span, .mb-countdown>div, .mb-cinematic-caption>span:nth-child(2), .mb-gallery-index, .mb-rsvp-inner h2, .mb-traditions-grid article .mb-kicker');
    reveal('.mb-swatches>div','mb-flow-swatch');
    for(const el of document.querySelectorAll('.mb-reveal')){
        // Parent sections containing an independently animated element
        // stay still; avoid a second transform on top of the first.
        if(seen.has(el)||[...seen].some(child=>el.contains(child)||child.contains(el)))continue;
        seen.add(el);
        engine.add(el,value=>{
            el.classList.add('mb-flow-item');
            el.style.setProperty('--mb-flow',value.toFixed(4));
        },{reset:()=>{el.classList.remove('mb-flow-item');el.style.removeProperty('--mb-flow');}});
    }
    const calendar=document.querySelector('.mb-calendar');
    if(calendar){
        const date=calendar.querySelector('.mb-date-ring');
        if(date)engine.add(calendar,value=>{
            calendar.classList.add('mb-flow-calendar');
            calendar.style.setProperty('--mb-ring-progress',value.toFixed(4));
        },{
            anchor:date.parentElement,start:1.04,end:.55,
            reset:()=>{calendar.classList.remove('mb-flow-calendar');calendar.style.removeProperty('--mb-ring-progress');}
        });
    }
    const finale=document.querySelector('.sg-finale');
    if(finale)engine.add(finale,value=>{
        finale.classList.add('mb-flow-curtain');
        finale.style.setProperty('--mb-curtain-progress',value.toFixed(4));
    },{
        start:1.04,end:.32,
        reset:()=>{finale.classList.remove('mb-flow-curtain');finale.style.removeProperty('--mb-curtain-progress');}
    });
})();
</script>
