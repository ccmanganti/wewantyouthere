<script>
(() => {
    'use strict';
    const preference=matchMedia('(prefers-reduced-motion: reduce)');
    const intro=document.getElementById('mb-intro');
    const main=document.getElementById('mb-main');
    const entries=[];
    const supported=!!(window.CSS&&CSS.supports('translate','0 1px'));
    let frame=0, dirty=true, started=false, lastTime=0, viewport=0, maxScroll=0;
    let resizeObserver=null;
    const clamp=(n,a=0,b=1)=>Math.min(b,Math.max(a,n));
    const ease=p=>p*p*(3-2*p);

    // Measure untransformed layout coordinates, never a moving bounding rect.
    // This also prevents a translated parent from feeding back into its child.
    function layoutTop(el){
        let y=0;
        for(let node=el;node;node=node.offsetParent){
            y+=node.offsetTop||0;
            if(node!==el)y+=node.clientTop||0;
        }
        return y;
    }
    function measure(){
        viewport=Math.max(1,document.documentElement.clientHeight);
        maxScroll=Math.max(0,document.documentElement.scrollHeight-viewport);
        const bounds=new Map();
        for(const entry of entries){
            if(!bounds.has(entry.anchor)){
                bounds.set(entry.anchor,{top:layoutTop(entry.anchor),height:Math.max(1,entry.anchor.offsetHeight)});
            }
            entry.bounds=bounds.get(entry.anchor);
            entry.measure?.(entry.bounds);
            entry.needsWrite=true;
        }
        dirty=false;
    }
    function schedule(){
        if(!frame&&started&&!preference.matches&&!document.hidden&&intro.hidden)frame=requestAnimationFrame(draw);
    }
    function invalidate(){
        dirty=true;
        schedule();
    }
    function draw(now){
        frame=0;
        if(!started||preference.matches||document.hidden||!intro.hidden){lastTime=0;return;}
        if(dirty)measure();
        const y=clamp(window.scrollY,0,maxScroll);
        const dt=lastTime?clamp(now-lastTime,1,32):16.67;
        lastTime=now;
        const writes=[];
        let settling=false;
        for(const entry of entries){
            const {top,height}=entry.bounds;
            const relative=top-y;
            if(entry.mode==='depth'){
                const active=relative<viewport+120&&relative+height>-120;
                const target=clamp((viewport/2-relative-height/2)/((viewport+height)/2),-1,1);
                let next=target;
                if(active&&entry.active&&entry.value!==null){
                    next=entry.value+(target-entry.value)*(1-Math.exp(-dt/42));
                    if(Math.abs(next-target)<.00035)next=target;
                    else settling=true;
                }
                if(entry.needsWrite||entry.value===null||Math.abs(next-entry.value)>.00005||active!==entry.active){
                    writes.push([entry,next,active]);
                }
            }else if(entry.mode==='progress'){
                const next=maxScroll?y/maxScroll:0;
                if(entry.value===null||Math.abs(next-entry.value)>.0002)writes.push([entry,next,true]);
            }else if(entry.value!==1){
                // Reach the resting pose while the element is approaching the
                // middle of the screen, not after the visitor has stopped.
                const start=viewport*entry.start,end=viewport*entry.end;
                const raw=clamp((start-relative)/(start-end));
                let next=ease(raw);
                if((entry.value===null&&relative<viewport*.82)||relative+height<=0||
                    (y>=maxScroll-2&&relative<viewport)||entry.el.matches(':focus-within'))next=1;
                next=Math.max(entry.value??0,next);
                if(next>=.9995)next=1;
                if(entry.value===null||next!==entry.value)writes.push([entry,next,true]);
            }
        }
        // All layout reads above; all compositing writes below.
        for(const [entry,value,active] of writes){
            entry.value=value;
            entry.active=active;
            entry.needsWrite=false;
            entry.apply(value,active);
        }
        if(settling)schedule();
        else lastTime=0;
    }
    function add(el,apply,options={}){
        if(!el)return;
        const anchor=options.anchor||(el instanceof HTMLElement?el:el.parentElement);
        if(!anchor)return;
        entries.push({el,anchor,apply,mode:options.mode||'once',
            start:options.start??1.08,end:options.end??.58,measure:options.measure,
            reset:options.reset,value:null,active:false,bounds:null});
        dirty=true;
        schedule();
    }
    function reset(){
        if(frame)cancelAnimationFrame(frame);
        frame=0;lastTime=0;
        for(const entry of entries){
            entry.reset?.();
            entry.value=null;entry.active=false;
        }
        dirty=true;
    }
    function start(){
        if(!supported||preference.matches||started)return;
        started=true;
        addEventListener('scroll',schedule,{passive:true});
        addEventListener('resize',invalidate,{passive:true});
        document.addEventListener('visibilitychange',()=>{lastTime=0;schedule();});
        main.addEventListener('load',invalidate,true);
        main.addEventListener('focusin',schedule);
        if('ResizeObserver'in window){
            resizeObserver=new ResizeObserver(invalidate);
            resizeObserver.observe(main);
        }
        document.fonts?.ready.then(invalidate);
        invalidate();
    }
    document.addEventListener('mb:intro-closed',()=>{
        start();
        lastTime=0;
        invalidate();
    });
    preference.addEventListener?.('change',event=>{
        if(event.matches)reset();
        else if(intro.hidden){start();invalidate();}
    });
    window.MaisonBleuMotion={add};

})();
</script>
