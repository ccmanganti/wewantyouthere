<script>
(() => {
    'use strict';
    const preference=matchMedia('(prefers-reduced-motion: reduce)');
    if(!('IntersectionObserver' in window))return;
    const intro=document.getElementById('mb-intro');
    let observer=null,initialized=false;
    function start(){
        if(initialized||preference.matches||!intro.hidden)return;
        initialized=true;
        observer=new IntersectionObserver(entries=>{
            for(const entry of entries){
                if(!entry.isIntersecting||!intro.hidden)continue;
                // No pre-hidden state. Each scene gets a single entrance and
                // remains completely readable even during a fast scroll.
                entry.target.classList.add('mb-scene-enter');
                observer.unobserve(entry.target);
            }
        },{threshold:.07,rootMargin:'0px 0px -4% 0px'});
        document.querySelectorAll('[data-mb-scene]').forEach(el=>observer.observe(el));
    }
    document.addEventListener('mb:intro-closed',start);
    if(intro.hidden)start();
    preference.addEventListener?.('change',event=>{
        if(event.matches){
            observer?.disconnect();
            observer=null;
            initialized=false;
            document.querySelectorAll('.mb-scene-enter').forEach(el=>el.classList.remove('mb-scene-enter'));
        }else start();
    });
})();
</script>
