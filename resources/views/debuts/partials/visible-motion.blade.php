<script>
(() => {
    'use strict';
    const preference=matchMedia('(prefers-reduced-motion: reduce)');
    const intro=document.getElementById('mb-intro');
    // Central viewport band and short dwell. Pending effects cancel if a
    // visitor scrolls past them; no timers or animation loops while idle.
    function watch(elements,reveal,{delay=200}={}){
        const targets=[...new Set(elements)],pending=new Map(),remaining=new Set(targets);
        let observer=null;
        const visible=el=>{
            const r=el.getBoundingClientRect(), h=innerHeight;
            return r.height>0&&r.bottom>h*.08&&r.top<h*.76;
        };
        function cancel(el){
            if(pending.has(el)){clearTimeout(pending.get(el));pending.delete(el);}
        }
        function finish(el){
            if(!remaining.has(el))return;
            cancel(el);remaining.delete(el);observer?.unobserve(el);
            el.removeEventListener('focusin',onFocus);
            reveal(el);
            if(!remaining.size)disconnect();
        }
        function onFocus(event){finish(event.currentTarget);}
        function disconnect(){
            observer?.disconnect();
            for(const el of remaining){cancel(el);el.removeEventListener('focusin',onFocus);}
            preference.removeEventListener?.('change',onPreference);
            document.removeEventListener('mb:intro-closed',resume);
            removeEventListener('resize',onResize);
        }
        function onPreference(event){
            if(event.matches){for(const el of [...remaining])finish(el);disconnect();}
        }
        function queue(el){
            if(!remaining.has(el)||pending.has(el)||!intro.hidden||!visible(el))return;
            pending.set(el,setTimeout(()=>{
                pending.delete(el);
                if(intro.hidden&&visible(el))finish(el);
            },delay));
        }
        function observe(){
            observer?.disconnect();
            const height=innerHeight;
            observer=new IntersectionObserver(entries=>{
                for(const entry of entries){
                    if(entry.isIntersecting)queue(entry.target);
                    else cancel(entry.target);
                }
            },{threshold:0,rootMargin:'-'+Math.round(height*.08)+'px 0px -'+Math.round(height*.24)+'px 0px'});
            for(const el of remaining)observer.observe(el);
        }
        // Replay may temporarily cover an already-scrolled section. Reobserve
        // when it closes rather than consuming effects behind the overlay.
        const resume=()=>{for(const el of remaining)queue(el);};
        const onResize=()=>{if(remaining.size)observe();};
        if(!targets.length||!('IntersectionObserver'in window)||preference.matches){targets.forEach(finish);return {disconnect};}
        document.addEventListener('mb:intro-closed',resume);
        addEventListener('resize',onResize,{passive:true});
        preference.addEventListener?.('change',onPreference);
        targets.forEach(el=>el.addEventListener('focusin',onFocus));
        observe();
        return {disconnect(){
            disconnect();
            document.removeEventListener('mb:intro-closed',resume);
            for(const el of remaining)el.removeEventListener('focusin',onFocus);
        }};
    }
    window.MaisonBleuMotion={watch};
})();
</script>
