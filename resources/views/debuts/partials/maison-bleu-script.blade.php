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
        setTimeout(() => {
            // Choose the stack before the extraction begins. Never insert a
            // second sheet halfway through the opening or wait on the network.
            if (portrait && portrait.complete && portrait.naturalWidth) {
                intro.classList.add('present-portrait');
            }
            intro.classList.add('reveal-letter');
        }, 740);
        setTimeout(() => intro.classList.add('present-letter'), 1600);
        setTimeout(finishIntro, 3000);
    });
    replay.addEventListener('click', () => {
        window.scrollTo({top:0,behavior:'instant'});
        showIntro();
    });
    intro.addEventListener('keydown', event => {
        if (event.key === 'Tab') { event.preventDefault(); open.focus(); }
        if (event.key === 'Escape' && !opening) { opening = true; finishIntro(); }
    });
    if (intro.dataset.rsvpReturn === '1') {
        document.addEventListener('DOMContentLoaded', () => {
            document.dispatchEvent(new Event('mb:intro-closed'));
            document.getElementById('rsvp')?.scrollIntoView({behavior:'instant'});
        }, {once:true});
    } else {
        showIntro();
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
    if(form){
        const guest=form.querySelector('#mb-guest-name');
        const companion=form.querySelector('#mb-plus-one-name');
        const group=form.querySelector('#mb-rsvp-plus-one');
        const details=form.querySelector('#mb-companion-details');
        if(guest&&companion&&group&&details){
            const choices=[...group.querySelectorAll('input[name="companion_choice"]')];
            const normalize=name=>name.normalize('NFC').trim().replace(/[\s\p{Z}]+/gu,' ').toLocaleLowerCase();
            const tokens=name=>normalize(name).split(' ').map(word=>word.replace(/^(\p{L})\.$/u,'$1'));
            const possibleDuplicate=(first,second)=>{
                const normalized=normalize(first);
                if(normalized && normalized===normalize(second))return true;
                let a=tokens(first),b=tokens(second);
                if(a.length<2||b.length<2)return false;
                const equal=(x,y)=>x.length===y.length&&x.every((word,i)=>word===y[i]);
                if(equal(a,b))return true;
                if(b.length>a.length)[a,b]=[b,a];
                if(a.length!==b.length+1||a[0]!==b[0]||a[a.length-1]!==b[b.length-1])return false;
                return a.some((word,i)=>i>0&&i<a.length-1&&/^\p{L}$/u.test(word)&&equal(a.filter((_,j)=>j!==i),b));
            };
            const checkNames=()=>{
                companion.setCustomValidity(!companion.disabled && possibleDuplicate(guest.value,companion.value)
                    ? 'Enter your companion’s own full name, or select Just me.' : '');
            };
            const syncCompanion=()=>{
                const attending=form.querySelector('input[name="attendance"][value="attending"]').checked;
                const bringing=attending && choices.some(radio=>radio.value==='with_companion'&&radio.checked);
                group.hidden=!attending;
                choices.forEach(radio=>radio.disabled=!attending);
                details.hidden=!bringing;
                companion.disabled=!bringing;
                companion.required=bringing;
                checkNames();
            };
            form.querySelectorAll('input[name="attendance"],input[name="companion_choice"]').forEach(radio=>radio.addEventListener('change',syncCompanion));
            for(const input of [guest,companion]){
                input.addEventListener('input',checkNames);
                input.addEventListener('change',checkNames);
            }
            form.addEventListener('submit',event=>{
                syncCompanion();
                if(!form.reportValidity()){
                    event.preventDefault();
                    event.stopImmediatePropagation();
                }
            });
            window.addEventListener('pageshow',syncCompanion);
            syncCompanion();
        }
    }
    if(form && form.dataset.rsvpLive==='1' && typeof fetch==='function'){
        const status=document.getElementById('mb-rsvp-status');
        const submit=form.querySelector('button[type=submit]');
        const label=submit.querySelector('[data-submit-label]');
        let pending=false,completed=false;
        function showStatus(message,kind){
            status.textContent=message;
            status.dataset.kind=kind;
            status.hidden=false;
        }
        form.addEventListener('submit',async e=>{
            if(pending||completed){e.preventDefault();return;}
            if(!form.reportValidity())return;
            e.preventDefault();
            pending=true;submit.disabled=true;label.textContent='Recording your response...';
            form.setAttribute('aria-busy','true');
            status.hidden=true;
            form.querySelectorAll('[aria-invalid]').forEach(el=>el.removeAttribute('aria-invalid'));
            try{
                const response=await fetch(form.action,{
                    method:'POST',body:new FormData(form),credentials:'same-origin',
                    headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}
                });
                let payload={};
                try{payload=await response.json();}catch{}
                if(response.ok&&response.status===201&&typeof payload.message==='string'){
                    completed=true;form.reset();form.hidden=true;
                    showStatus(payload.message,'success');
                    status.focus({preventScroll:true});
                }else if(response.status===422){
                    const errors=Object.entries(payload.errors||{});
                    const messages=errors.flatMap(([,items])=>Array.isArray(items)?items:[items]).filter(x=>typeof x==='string');
                    showStatus(messages.join(' ')||'Please check your response and try again.','error');
                    for(const [name] of errors)form.elements.namedItem(name)?.setAttribute?.('aria-invalid','true');
                }else if(response.status===419){
                    showStatus('Your session expired. Refresh this invitation before sending your response.','error');
                }else if(response.status===429){
                    showStatus('Too many attempts. Please wait a minute before trying again.','error');
                }else{
                    showStatus('We could not confirm whether your response was saved. Please check with the host before submitting again.','error');
                }
            }catch{
                showStatus('The connection was interrupted. Please check with the host before submitting again.','error');
            }finally{
                pending=false;form.removeAttribute('aria-busy');
                if(!completed){submit.disabled=false;label.textContent='Send my RSVP';}
            }
        });
    }
})();
</script>
