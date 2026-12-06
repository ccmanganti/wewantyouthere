<script>
(() => {
    'use strict';
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    if (motion.matches || !('IntersectionObserver' in window)) return;
    const intro = document.getElementById('mb-intro');
    const scenes = [...document.querySelectorAll('[data-mb-parallax]')]
        .map(frame => ({frame,layer:frame.querySelector('[data-mb-depth], [data-mb-art]'),last:null}))
        .filter(scene=>scene.layer);
    const visible = new Set();
    const progressBar=document.querySelector('.mb-reading-progress');
    let lastProgress=-1;
    let frameId=0, started=false, depthObserver=null, ornamentObserver=null;
    const canDepth=!!(window.CSS&&CSS.supports('translate','0 1px'))
        && !(navigator.connection?.saveData);
    function drawDepth(){
        frameId=0;
        if(document.hidden||motion.matches||!intro.hidden)return;
        const height=window.innerHeight;
        const progress=Math.max(0,Math.min(1,window.scrollY/Math.max(1,document.documentElement.scrollHeight-height)));
        // Read all geometry first, then write transforms. The frame itself
        // never moves, so there is no transform/layout feedback loop.
        const updates=[];
        for(const scene of visible){
            const rect=scene.frame.getBoundingClientRect();
            if(rect.height<=0)continue;
            const progress=Math.max(-1,Math.min(1,(height/2-(rect.top+rect.height/2))/((height+rect.height)/2)));
            const art=scene.layer.dataset.mbArt;
            // Image displacement stays inside the 14% overscan. Art can
            // move further because it has its own clipped decorative frame.
            const amplitude=art
                ? (art==='horizontal'?(innerWidth<=760?65:135):42)
                : scene.frame.hasAttribute('data-mb-safe-frame')
                    ? Math.min(innerWidth<=760?14:24,rect.height*.027)
                    : Math.min(innerWidth<=760?30:54,rect.height*.055);
            const y=Math.round(progress*amplitude*10)/10;
            if(scene.last!==y)updates.push([scene,y,art]);
        }
        for(const [scene,y,art] of updates){
            scene.layer.style.setProperty(art?'--mb-art-shift':'--mb-depth-y',y+'px');
            scene.last=y;
        }
        if(progressBar&&Math.abs(progress-lastProgress)>.001){
            progressBar.style.transform='scaleX('+progress.toFixed(4)+')';
            lastProgress=progress;
        }
    }
    function schedule(){
        if(!frameId&&(visible.size||progressBar)&&intro.hidden&&!document.hidden&&!motion.matches)frameId=requestAnimationFrame(drawDepth);
    }
    function stopDepth(){
        if(frameId)cancelAnimationFrame(frameId);
        frameId=0;
        visible.clear();
        for(const scene of scenes){
            scene.frame.classList.remove('mb-depth-ready','mb-depth-active');
            scene.layer.style.removeProperty('--mb-depth-y');
            scene.layer.style.removeProperty('--mb-art-shift');
            scene.last=null;
        }
        progressBar?.style.removeProperty('transform');
        lastProgress=-1;
        depthObserver?.disconnect();
        depthObserver=null;
        removeEventListener('scroll',schedule);
        removeEventListener('resize',schedule);
        document.removeEventListener('visibilitychange',schedule);
    }
    function startDepth(){
        if(!canDepth||motion.matches||depthObserver||!scenes.length)return;
        const byFrame=new Map(scenes.map(scene=>[scene.frame,scene]));
        depthObserver=new IntersectionObserver(entries=>{
            for(const entry of entries){
                const scene=byFrame.get(entry.target);
                if(entry.isIntersecting){
                    scene.frame.classList.add('mb-depth-ready','mb-depth-active');
                    visible.add(scene);
                }else{
                    visible.delete(scene);
                    scene.frame.classList.remove('mb-depth-active');
                }
            }
            schedule();
        },{rootMargin:'80px 0px',threshold:0});
        scenes.forEach(scene=>depthObserver.observe(scene.frame));
        addEventListener('scroll',schedule,{passive:true});
        addEventListener('resize',schedule,{passive:true});
        document.addEventListener('visibilitychange',schedule);
    }
    function startOrnaments(){
        if(started||motion.matches)return;
        started=true;
        ornamentObserver=new IntersectionObserver(entries=>{
            for(const entry of entries){
                if(entry.isIntersecting){
                    entry.target.classList.add('mb-ornament-visible');
                    ornamentObserver.unobserve(entry.target);
                }
            }
        },{threshold:.16});
        document.querySelectorAll('[data-mb-ornament], [data-mb-reveal]').forEach(el=>{
            if(el.getBoundingClientRect().top>innerHeight){
                el.classList.add('mb-ornament-ready');
                ornamentObserver.observe(el);
            }
        });
    }
    function afterIntro(){
        if(motion.matches)return;
        startDepth();
        startOrnaments();
        schedule();
    }
    // The opening and album keep their existing code paths and timing.
    // No scroll calculations or ornament animations run beneath the envelope.
    document.addEventListener('mb:intro-closed',afterIntro);
    if(intro.hidden)afterIntro();
    motion.addEventListener?.('change',event=>{
        if(event.matches){
            stopDepth();
            ornamentObserver?.disconnect();
            document.querySelectorAll('.mb-ornament-ready').forEach(el=>el.classList.add('mb-ornament-visible'));
        }else if(intro.hidden)afterIntro();
    });
})();
</script>
