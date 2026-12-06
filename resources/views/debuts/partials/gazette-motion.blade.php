<script>
(() => {
    'use strict';
    const motion=window.MaisonBleuMotion;
    const intro=document.getElementById('mb-intro');
    if(!motion)return;
    let initialized=false;
    const selectors=["[data-mb-scene=\"letter\"] .mb-print","[data-mb-scene=\"letter\"] .mb-letter-copy h2","[data-mb-scene=\"letter\"] .mb-letter-stamp","[data-mb-scene=\"showcase\"] .mb-editorial-heading h2","[data-mb-scene=\"gazette\"] .mb-gazette-masthead","[data-mb-scene=\"gazette\"] .mb-gazette-headline","[data-mb-scene=\"gazette\"] .mb-gazette-portrait","[data-mb-scene=\"gazette\"] .mb-gazette-story","[data-mb-scene=\"album\"] .sg-book-left>span","[data-mb-scene=\"album\"] .sg-book-left>p","[data-mb-scene=\"album\"] .sg-book-left>span:nth-child(2)","[data-mb-scene=\"album\"] .sg-book-left>span:nth-child(n+3)","[data-mb-scene=\"calendar\"] .mb-countdown>div","[data-mb-scene=\"calendar\"] .mb-countdown>div:nth-child(2)","[data-mb-scene=\"calendar\"] .mb-countdown>div:nth-child(3)","[data-mb-scene=\"calendar\"] .mb-countdown>div:nth-child(4)","[data-mb-scene=\"cinema\"] .mb-cinematic-caption>span:nth-child(2)","[data-mb-scene=\"schedule\"] .mb-timeline-number","[data-mb-scene=\"schedule\"] .mb-timeline:nth-of-type(2) .mb-timeline-number","[data-mb-scene=\"schedule\"] .mb-venue-crest","[data-mb-scene=\"map\"] .mb-map-heading-icon","[data-mb-scene=\"ticket\"] .mb-ticket-crest","[data-mb-scene=\"attire\"] .mb-swatch-card .mb-icon-label .mb-icon","[data-mb-scene=\"gallery\"] .mb-gallery-index","[data-mb-scene=\"gallery-print\"] .mb-gallery-image","[data-mb-scene=\"gallery-print\"]:nth-child(even) .mb-gallery-image","[data-mb-scene=\"traditions\"] .mb-traditions-grid article .mb-kicker","[data-mb-scene=\"finale\"] .sg-finale-copy h2","[data-mb-scene=\"reply\"] .mb-rsvp-heritage","[data-mb-scene=\"reply\"] .mb-rsvp-inner h2","[data-mb-scene=\"farewell\"] .mb-footer-crest"];
    document.addEventListener('mb:intro-closed',()=>{
        if(initialized||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
        initialized=true;
        const targets=[...document.querySelectorAll(selectors.join(','))];
        // Pause each effect on its readable first frame until its own content,
        // rather than the top of a long section, is in the viewport.
        targets.forEach(el=>{
            el.classList.add('mb-scene-armed');
            el.style.animationPlayState='paused';
        });
        motion.watch(targets,el=>{
            el.closest('[data-mb-scene]')?.classList.add('mb-scene-enter');
            el.classList.add('mb-scene-target');
            el.style.removeProperty('animation-play-state');
        },{delay:210});
    },{once:true});
})();
</script>
