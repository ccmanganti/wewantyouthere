<script>
(() => {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const root = document.documentElement;
    const book = document.getElementById('sg-book');
    if (book) {
        const urls = JSON.parse(document.getElementById('sg-book-sources').dataset.images);
        const controls = document.querySelector('.sg-book-controls');
        let current = document.getElementById('sg-book-current');
        let incoming = document.getElementById('sg-book-next');
        const status = document.getElementById('sg-book-status');
        const page = document.getElementById('sg-page-number');
        const buttons = [...controls.querySelectorAll('[data-book-step]')];
        let index = 0, busy = false, x = null, y = null;
        controls.hidden = false;
        function update() {
            const label = String(index + 1).padStart(2,'0');
            page.textContent = label;
            status.textContent = label + ' / ' + String(urls.length).padStart(2,'0');
            current.alt = 'Featured portrait ' + (index+1) + ' of ' + urls.length;
        }
        function loadImage(img, url) {
            img.src = url;
            if (img.decode) return img.decode();
            return new Promise((resolve,reject) => {
                if (img.complete) return img.naturalWidth ? resolve() : reject(new Error('Image unavailable'));
                img.onload=resolve; img.onerror=reject;
            });
        }
        function commitPage(next) {
            // Exchange the two decoded layers in the same frame. Do not assign
            // the URL again: private image responses need not be cacheable.
            const previous = current;
            current = incoming;
            incoming = previous;
            incoming.id = 'sg-book-next';
            current.id = 'sg-book-current';
            incoming.setAttribute('aria-hidden','true');
            incoming.alt = '';
            current.removeAttribute('aria-hidden');
            index = next;
            update();
        }
        async function step(delta) {
            if (busy || urls.length < 2) return;
            busy = true;
            controls.setAttribute('aria-busy','true');
            const next = (index + delta + urls.length) % urls.length;
            try {
                // Keep the old photograph visible until the next has decoded.
                await loadImage(incoming,urls[next]);
                if (!reduced && incoming.animate && current.animate) {
                    const direction = delta > 0 ? -1 : 1;
                    const origin = delta > 0 ? 'left center' : 'right center';
                    const timing = {duration:640,easing:'cubic-bezier(.22,.72,.18,1)',fill:'both'};
                    incoming.style.transformOrigin=origin;
                    current.style.transformOrigin=origin;
                    // A shallow leaf turn: the next page is already present under
                    // the outgoing page, so no black frame, reversal or mid-turn swap.
                    const arrival=incoming.animate([
                        {opacity:1,transform:'perspective(1000px) rotateY('+(direction * -14)+'deg) scale(.985)'},
                        {opacity:1,transform:'perspective(1000px) rotateY(0deg) scale(1)'}
                    ],timing);
                    const departure=current.animate([
                        {opacity:1,transform:'perspective(1000px) rotateY(0deg)'},
                        {opacity:.9,transform:'perspective(1000px) rotateY('+(direction*35)+'deg)',offset:.42},
                        {opacity:0,transform:'perspective(1000px) rotateY('+(direction*88)+'deg)'}
                    ],timing);
                    try {
                        await Promise.all([arrival.finished,departure.finished]);
                        // Commit the decoded picture before dropping animation layers.
                        commitPage(next);
                    } finally { arrival.cancel(); departure.cancel(); }
                } else {
                    commitPage(next);
                }
            } catch {
                // Do not advance the page counter or remove the existing photo on error.
                status.textContent='Photo unavailable. Try again.';
            } finally {
                incoming.removeAttribute('src');
                controls.removeAttribute('aria-busy');
                busy=false;
            }
        }
        buttons.forEach(button=>button.addEventListener('click',()=>step(Number(button.dataset.bookStep))));
        book.addEventListener('touchstart',e=>{x=e.changedTouches[0].clientX;y=e.changedTouches[0].clientY;},{passive:true});
        book.addEventListener('touchend',e=>{
            if(x===null)return;
            const dx=e.changedTouches[0].clientX-x,dy=e.changedTouches[0].clientY-y;
            x=null;y=null;
            if(Math.abs(dx)>50 && Math.abs(dx)>Math.abs(dy)*1.4) step(dx<0?1:-1);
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
