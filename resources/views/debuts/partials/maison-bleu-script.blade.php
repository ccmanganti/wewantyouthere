<script>
(() => {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const main = document.getElementById('mb-main');
    const intro = document.getElementById('mb-intro');
    const open = document.getElementById('mb-open');
    const replay = document.getElementById('mb-replay');
    const portrait = intro.querySelector('.mb-intro-portrait img');
    let opening = false;
    let oldOverflow = '';
    function showIntro() {
        if (!intro.hidden) return;
        opening = false;
        intro.classList.remove('opening','unsealed','reveal-letter','present-letter','present-portrait','dismiss');
        main.classList.remove('sg-hero-open');
        oldOverflow = document.body.style.overflow;
        document.body.classList.add('mb-intro-active');
        document.body.style.overflow = 'hidden';
        main.inert = true;
        intro.hidden = false;
        open.focus({preventScroll:true});
    }
    function finishIntro() {
        if (intro.classList.contains('dismiss')) return;
        document.body.classList.remove('mb-intro-active');
        if (!reduced) main.classList.add('sg-hero-open');
        intro.classList.add('dismiss');
        setTimeout(() => {
            intro.hidden = true;
            main.inert = false;
            document.body.style.overflow = oldOverflow;
            document.querySelector('.mb-hero .mb-button')?.focus({preventScroll:true});
            document.dispatchEvent(new Event('mb:intro-closed'));
        }, reduced ? 0 : 520);
    }
    open.addEventListener('click', () => {
        if (opening) return;
        opening = true;
        intro.classList.add('opening');
        if (reduced) { finishIntro(); return; }
        setTimeout(() => intro.classList.add('unsealed'), 180);
        setTimeout(() => intro.classList.add('reveal-letter'), 740);
        setTimeout(() => intro.classList.add('present-letter'), 1600);
        // Never hold the guest on the envelope waiting for a photo. The
        // small portrait starts loading with the cover; skip it on a slow or
        // failed request and preserve the original single-letter sequence.
        setTimeout(() => {
            if (portrait && portrait.complete && portrait.naturalWidth) {
                intro.classList.add('present-portrait');
                setTimeout(finishIntro, 1300);
            } else {
                finishIntro();
            }
        }, 2560);
    });
    replay.addEventListener('click', () => {
        window.scrollTo({top:0,behavior:'instant'});
        showIntro();
    });
    intro.addEventListener('keydown', event => {
        if (event.key === 'Tab') { event.preventDefault(); open.focus(); }
        if (event.key === 'Escape' && !opening) { opening = true; finishIntro(); }
    });
    showIntro();

    if (!reduced && window.MaisonBleuMotion) {
        document.addEventListener('mb:intro-closed', () => {
            if (document.documentElement.classList.contains('mb-js')) return;
            document.documentElement.classList.add('mb-js');
            window.MaisonBleuMotion.watch(document.querySelectorAll('.mb-reveal'), el=>el.classList.add('is-visible'));
        },{once:true});
    }

    const countdown = document.getElementById('mb-countdown');
    if (countdown) {
        const target = Date.parse(countdown.dataset.target);
        const note = document.getElementById('mb-countdown-note');
        const units = ['days','hours','minutes','seconds'];
        let timer;
        const tick = () => {
            const remaining = Math.max(0, Math.floor((target - Date.now()) / 1000));
            const values = [Math.floor(remaining / 86400), Math.floor(remaining / 3600) % 24, Math.floor(remaining / 60) % 60, remaining % 60];
            units.forEach((unit,i) => countdown.querySelector('[data-unit="'+unit+'"]').textContent = String(values[i]).padStart(2,'0'));
            if (remaining <= 0) {
                note.textContent = 'The celebration date has arrived.';
                if (timer) clearInterval(timer);
                return false;
            }
            return true;
        };
        if (Number.isFinite(target) && tick()) timer = setInterval(tick,1000);
    }

    const calendar = document.getElementById('mb-calendar-download');
    calendar?.addEventListener('click', () => {
        const info = JSON.parse(calendar.dataset.calendar);
        const escape = value => String(value).replace(/\\/g,'\\\\').replace(/\r?\n/g,'\\n').replace(/,/g,'\\,').replace(/;/g,'\\;');
        const now = new Date().toISOString().replace(/[-:]/g,'').replace(/\.\d{3}/,'');
        const lines = ['BEGIN:VCALENDAR','VERSION:2.0','PRODID:-//We Want You There//Debut//EN','CALSCALE:GREGORIAN','BEGIN:VEVENT','UID:'+info.start+'-'+location.pathname.replace(/[^a-z0-9]/gi,'')+'@wewantyouthere.com','DTSTAMP:'+now,'DTSTART:'+info.start,'SUMMARY:'+escape(info.title),'LOCATION:'+escape(info.venue),'END:VEVENT','END:VCALENDAR'];
        const url = URL.createObjectURL(new Blob([lines.join('\r\n')+'\r\n'],{type:'text/calendar;charset=utf-8'}));
        const a = document.createElement('a');
        a.href=url; a.download='debut-invitation.ics'; document.body.append(a); a.click(); a.remove();
        setTimeout(() => URL.revokeObjectURL(url),1000);
    });

    const gallery = [...document.querySelectorAll('[data-photo-index]')];
    const lightbox = document.getElementById('mb-lightbox');
    if (gallery.length && typeof lightbox.showModal === 'function') {
        let current=0, previousFocus=null, scrollState='', swipeStart=null;
        const img=lightbox.querySelector('img');
        let requestId=0;
        async function display(index, immediate=false) {
            const next=(index+gallery.length)%gallery.length;
            const token=++requestId;
            if (!immediate) {
                const incoming=new Image();
                incoming.src=gallery[next].href;
                try { if(incoming.decode) await incoming.decode(); else await new Promise((resolve,reject)=>{if(incoming.complete) incoming.naturalWidth?resolve():reject();else{incoming.onload=resolve;incoming.onerror=reject;}}); }
                catch { return; }
                if(token!==requestId || !lightbox.open) return;
            }
            current=next;
            img.src=gallery[current].href;
            lightbox.querySelector('.mb-lb-count').textContent=(current+1)+' / '+gallery.length;
            if (!reduced && !immediate && img.animate) img.animate([{opacity:.65},{opacity:1}],{duration:240,easing:'ease-out'});
        }
        gallery.forEach((link,index)=>link.addEventListener('click',e=>{
            e.preventDefault(); previousFocus=link; scrollState=document.body.style.overflow;
            display(index,true); lightbox.showModal(); document.body.style.overflow='hidden';
        }));
        lightbox.querySelector('.mb-lb-close').addEventListener('click',()=>lightbox.close());
        lightbox.querySelector('.mb-lb-prev').addEventListener('click',()=>display(current-1));
        lightbox.querySelector('.mb-lb-next').addEventListener('click',()=>display(current+1));
        lightbox.addEventListener('click',e=>{if(e.target===lightbox)lightbox.close()});
        lightbox.addEventListener('keydown',e=>{
            if(e.key==='ArrowLeft'){e.preventDefault();display(current-1)}
            if(e.key==='ArrowRight'){e.preventDefault();display(current+1)}
        });
        lightbox.addEventListener('touchstart',e=>swipeStart=e.changedTouches[0].clientX,{passive:true});
        lightbox.addEventListener('touchend',e=>{if(swipeStart===null)return;const delta=e.changedTouches[0].clientX-swipeStart;if(Math.abs(delta)>60)display(current+(delta<0?1:-1));swipeStart=null},{passive:true});
        lightbox.addEventListener('close',()=>{requestId++;document.body.style.overflow=scrollState;previousFocus?.focus({preventScroll:true});img.removeAttribute('src')});
    }

    const form = document.getElementById('mb-rsvp-form');
    const compose = document.getElementById('mb-rsvp-compose');
    compose?.addEventListener('click',()=>{
        form.hidden=!form.hidden;
        compose.textContent=form.hidden?'Write a reply':'Close reply';
        compose.setAttribute('aria-expanded',String(!form.hidden));
        // Keep the current scroll position while the stationery unfolds.
        if(!form.hidden)form.elements.guest.focus({preventScroll:true});
    });
    form?.addEventListener('submit',e=>{
        e.preventDefault();
        const info=document.querySelector('.mb-rsvp-actions').dataset;
        const data=new FormData(form);
        const body=['Guest: '+data.get('guest'),'Attendance: '+data.get('attendance'),'Message: '+(data.get('message')||'—')].join('\n');
        location.href='mailto:'+info.rsvpEmail+'?subject='+encodeURIComponent('RSVP — '+info.rsvpName)+'&body='+encodeURIComponent(body);
    });
})();
</script>
