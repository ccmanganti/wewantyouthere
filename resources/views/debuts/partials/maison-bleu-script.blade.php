<script>
(() => {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const main = document.getElementById('mb-main');
    const intro = document.getElementById('mb-intro');
    const open = document.getElementById('mb-open');
    const replay = document.getElementById('mb-replay');
    let opening = false;
    let oldOverflow = '';
    function showIntro() {
        if (!intro.hidden) return;
        opening = false;
        intro.classList.remove('opening','unsealed','reveal-letter','dismiss');
        oldOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        main.inert = true;
        intro.hidden = false;
        open.focus({preventScroll:true});
    }
    function finishIntro() {
        intro.classList.add('dismiss');
        setTimeout(() => {
            intro.hidden = true;
            main.inert = false;
            document.body.style.overflow = oldOverflow;
            document.querySelector('.mb-hero .mb-button')?.focus({preventScroll:true});
        }, reduced ? 0 : 850);
    }
    open.addEventListener('click', () => {
        if (opening) return;
        opening = true;
        intro.classList.add('opening');
        if (reduced) { finishIntro(); return; }
        setTimeout(() => intro.classList.add('unsealed'), 420);
        setTimeout(() => intro.classList.add('reveal-letter'), 1370);
        setTimeout(finishIntro, 3850);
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

    if (!reduced && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('mb-js');
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {threshold: .12, rootMargin:'0px 0px 40px 0px'});
        document.querySelectorAll('.mb-reveal').forEach(el => observer.observe(el));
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
        function display(index) {
            current=(index+gallery.length)%gallery.length;
            img.src=gallery[current].href;
            lightbox.querySelector('.mb-lb-count').textContent=(current+1)+' / '+gallery.length;
        }
        gallery.forEach((link,index)=>link.addEventListener('click',e=>{
            e.preventDefault(); previousFocus=link; scrollState=document.body.style.overflow;
            display(index); lightbox.showModal(); document.body.style.overflow='hidden';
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
        lightbox.addEventListener('close',()=>{document.body.style.overflow=scrollState;previousFocus?.focus({preventScroll:true});img.removeAttribute('src')});
    }

    const form = document.getElementById('mb-rsvp-form');
    const compose = document.getElementById('mb-rsvp-compose');
    compose?.addEventListener('click',()=>{
        form.hidden=!form.hidden;
        compose.textContent=form.hidden?'Write a reply':'Close reply';
        compose.setAttribute('aria-expanded',String(!form.hidden));
        if(!form.hidden)form.elements.guest.focus();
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
