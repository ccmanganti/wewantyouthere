<script>
(() => {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const root = document.documentElement;
    const book = document.getElementById('sg-book');
    if (book) {
        const urls = JSON.parse(document.getElementById('sg-book-sources').dataset.images);
        const controls = document.querySelector('.sg-book-controls');
        const frame = book.querySelector('.sg-book-image');
        let current = document.getElementById('sg-book-current');
        const status = document.getElementById('sg-book-status');
        const page = document.getElementById('sg-page-number');
        const nodes = new Map([[0,current]]);
        const ready = new Set();
        const pending = new Map();
        let index = 0, desired = 0, direction = 1, busy = false, warming = false, x = null, y = null;
        controls.hidden = false;
        function update() {
            const label = String(index+1).padStart(2,'0');
            page.textContent = label;
            status.textContent = label+' / '+String(urls.length).padStart(2,'0');
            current.alt = 'Featured portrait '+(index+1)+' of '+urls.length;
        }
        function ensure(i, urgent=false) {
            if (ready.has(i)) return Promise.resolve(nodes.get(i));
            if (pending.has(i)) {
                if (urgent) nodes.get(i).fetchPriority='high';
                return pending.get(i);
            }
            let img = nodes.get(i);
            if (!img) {
                img = new Image();
                img.className='sg-book-page';
                img.alt='';
                img.setAttribute('aria-hidden','true');
                img.decoding='async';
                img.fetchPriority=urgent?'high':'low';
                nodes.set(i,img);
                frame.append(img);
            }
            img.loading='eager';
            const job = Promise.resolve().then(async()=>{
                if (!img.getAttribute('src')) img.src=urls[i];
                if (img.decode) await img.decode();
                else if (!img.complete) await new Promise((resolve,reject)=>{
                    img.addEventListener('load',resolve,{once:true});
                    img.addEventListener('error',reject,{once:true});
                });
                if (!img.naturalWidth) throw new Error('Photo unavailable');
                ready.add(i);
                book.dataset.readyPages=String(ready.size);
                return img;
            }).catch(error=>{
                if (i!==index) {
                    img.remove();nodes.delete(i);
                } else {
                    img.removeAttribute('src');
                }
                throw error;
            }).finally(()=>pending.delete(i));
            pending.set(i,job);
            return job;
        }
        function warm() {
            if (warming) return;
            warming=true;
            // Load the visible page, then both neighboring pages. Finish the
            // remaining small album images using two background workers.
            const queue=[0,1,urls.length-1,...Array.from({length:urls.length},(_,i)=>i)].filter((i,n,a)=>i>=0&&i<urls.length&&a.indexOf(i)===n);
            async function worker() {
                while(queue.length) {
                    const i=queue.shift();
                    try {await ensure(i,i===0);} catch {}
                }
            }
            Promise.all([worker(),worker()]);
        }
        // No album decode or background downloading competes with the intro.
        document.addEventListener('mb:intro-closed',warm,{once:true});
        if (document.getElementById('mb-intro').hidden) warm();
        function commit(next,img) {
            current.removeAttribute('id');
            current.setAttribute('aria-hidden','true');
            current.alt='';
            current=img;
            current.id='sg-book-current';
            current.removeAttribute('aria-hidden');
            current.classList.remove('sg-incoming');
            index=next;
            update();
        }
        async function drain() {
            if (busy || desired===index) return;
            busy=true;
            controls.setAttribute('aria-busy','true');
            const next=desired, dir=direction;
            let incoming,animation;
            try {
                incoming=ready.has(next)?nodes.get(next):await ensure(next,true);
                // If another tap came in while a slow photo was loading,
                // prefer the latest requested page rather than replaying taps.
                if(desired!==next)return;
                if (!reduced && incoming.animate) {
                    incoming.classList.add('sg-incoming');
                    animation=incoming.animate([
                        {opacity:0,transform:'translate3d('+(dir*12)+'px,0,0)'},
                        {opacity:1,transform:'translate3d(0,0,0)'}
                    ],{duration:280,easing:'cubic-bezier(.2,.7,.2,1)',fill:'both'});
                    await animation.finished;
                }
                commit(next,incoming);
            } catch {
                if (desired===next) desired=index;
                status.textContent='Photo unavailable. Try again.';
            } finally {
                animation?.cancel();
                incoming?.classList.remove('sg-incoming');
                controls.removeAttribute('aria-busy');
                busy=false;
                if(desired!==index) drain();
            }
        }
        function step(delta) {
            if (urls.length<2) return;
            direction=delta;
            desired=(desired+delta+urls.length)%urls.length;
            drain();
        }
        controls.querySelectorAll('[data-book-step]').forEach(button=>button.addEventListener('click',()=>step(Number(button.dataset.bookStep))));
        book.addEventListener('touchstart',e=>{x=e.changedTouches[0].clientX;y=e.changedTouches[0].clientY;},{passive:true});
        book.addEventListener('touchend',e=>{
            if(x===null)return;
            const dx=e.changedTouches[0].clientX-x,dy=e.changedTouches[0].clientY-y;
            x=null;y=null;
            if(Math.abs(dx)>50&&Math.abs(dx)>Math.abs(dy)*1.4)step(dx<0?1:-1);
        },{passive:true});
        book.addEventListener('touchcancel',()=>{x=null;y=null;},{passive:true});
    }
    if (!reduced && 'IntersectionObserver' in window) {
        // Set initial states only for offscreen scenes. Already-visible content
        // stays visible on back navigation and anchor links.
        const scenes = [...document.querySelectorAll('[data-ticket], .sg-finale')];
        const observer = new IntersectionObserver(entries => {
            for(const entry of entries) {
                if(!entry.isIntersecting)continue;
                entry.target.classList.add('sg-scene-visible');
                observer.unobserve(entry.target);
            }
        },{threshold:.18});
        for(const scene of scenes) {
            const rect=scene.getBoundingClientRect();
            if(rect.top>innerHeight && rect.height>0) {
                scene.classList.add('sg-scene-ready');
                observer.observe(scene);
                scene.addEventListener('focusin',()=>scene.classList.add('sg-scene-visible'),{once:true});
            }
        }
        root.classList.add('sg-polished');
    }
})();
</script>
