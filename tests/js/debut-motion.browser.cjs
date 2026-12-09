const fs=require('node:fs');
const assert=require('node:assert/strict');
const {chromium}=require('playwright');

(async()=>{
  const html=fs.readFileSync('storage/framework/testing/debut-motion.html','utf8');
  const browser=await chromium.launch({headless:true});
  fs.mkdirSync('storage/framework/testing/debut-motion-shots',{recursive:true});
  async function fixture(page) {
    const requests=[];
    const state={offline:false};
    await page.route('https://album-fixture.test/**',async route=>{
      const url=route.request().url();
      requests.push(url);
      if(state.offline)return route.abort();
      const i=Number(url.match(/(\d+)\.svg(?:\?|$)/)?.[1]||0);
      const colors=['#48607d','#a17b50','#857664','#36465c'];
      await new Promise(resolve=>setTimeout(resolve,100));
      await route.fulfill({status:200,contentType:'image/svg+xml',body:'<svg xmlns="http://www.w3.org/2000/svg" width="'+(i===2?900:600)+'" height="'+(i===2?600:900)+'"><rect width="'+(i===2?900:600)+'" height="'+(i===2?600:900)+'" fill="'+colors[i]+'"/><circle cx="300" cy="300" r="130" fill="#e9dfcb"/></svg>'});
    });
    return {requests,state};
  }
  try {
    for(const viewport of [{width:1440,height:900},{width:390,height:844},{width:320,height:568},{width:740,height:390}]){
      const page=await browser.newPage({viewport,deviceScaleFactor:1});
      const errors=[];page.on('pageerror',error=>errors.push(error.message));
      const {state}=await fixture(page);
      await page.setContent(html);
      const intro=page.locator('#mb-intro');
      assert.equal(await intro.isVisible(),true);
      await page.waitForTimeout(350);
      assert.equal(await intro.evaluate(el=>el.classList.contains('opening')),false);
      assert.equal(await page.locator('#sg-book').getAttribute('data-ready-pages'),null,'Album should not warm behind the opening');
      assert.equal(await page.locator('.mb-depth-ready').count(),0,'Parallax must not start under the envelope');
      assert.equal(await page.locator('.mb-flow-item').count(),0,'Scroll choreography must not run under the envelope');
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-sealed.png'});
      const openedAt=Date.now();
      await page.locator('#mb-open').click();
      await page.waitForFunction(()=>document.getElementById('mb-intro').classList.contains('reveal-letter'));
      assert.equal(await intro.evaluate(el=>el.classList.contains('present-portrait')),true,'Both papers start emerging together');
      assert.equal(await page.locator('.mb-insert-stack > .mb-intro-portrait').count(),1);
      await page.waitForFunction(()=>document.getElementById('mb-intro').classList.contains('present-letter'));
      await page.waitForTimeout(350);
      const paper=await page.locator('.mb-intro-portrait').boundingBox();
      const textCard=await page.locator('.mb-intro-letter').boundingBox();
      for(const card of [paper,textCard])assert.ok(card.x>=-1&&card.y>=-1&&card.x+card.width<=viewport.width+1&&card.y+card.height<=viewport.height+1,'Both overlapping papers must remain on screen');
      assert.ok(paper.y<textCard.y,'Photo is above the written invitation');
      assert.ok(paper.y+paper.height>textCard.y,'The sheets must overlap');
      assert.ok(Math.abs(paper.x+paper.width/2-textCard.x-textCard.width/2)<12,'The sheets must be centered on one another');
      assert.equal(await page.locator('.mb-intro-portrait img').evaluate(el=>el.naturalWidth>0),true);
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-portrait-stack.png'});
      await intro.waitFor({state:'hidden'});
      assert.ok(Date.now()-openedAt<4700,'Combined paper opening must finish promptly');
      assert.equal(await page.locator('#mb-main').evaluate(el=>el.inert),false);
      assert.notEqual(await page.evaluate(()=>document.body.style.overflow),'hidden');
      const cover=await page.locator('.mb-hero h1').boundingBox();
      if(viewport.width<=390)assert.ok(cover.y+cover.height<=viewport.height+50,'Mobile cover name should be above the fold');
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-cover.png'});
      const masthead=page.locator('.mb-gazette-masthead');
      await page.waitForFunction(()=>document.querySelector('.mb-gazette-masthead').classList.contains('mb-flow-item'));
      assert.equal(await masthead.evaluate(el=>Number(el.style.getPropertyValue('--mb-flow'))),0,'Offscreen newspaper should start at its initial pose');
      const progress=[];
      for(const ratio of [.98,.81,.65,.52]){
        await page.evaluate(r=>{
          const el=document.querySelector('.mb-gazette-masthead');
          let top=0;
          for(let node=el;node;node=node.offsetParent){top+=node.offsetTop||0;if(node!==el)top+=node.clientTop||0;}
          window.scrollTo({top:top-document.documentElement.clientHeight*r,behavior:'instant'});
        },ratio);
        await page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve))));
        progress.push(await masthead.evaluate(el=>Number(el.style.getPropertyValue('--mb-flow'))));
      }
      assert.ok(progress[0]>0&&progress[0]<progress[1]&&progress[1]<progress[2]&&progress[2]<progress[3],'Reveals progress continuously with scroll distance');
      assert.equal(progress[3],1);
      const atRest=await masthead.evaluate(el=>el.style.getPropertyValue('--mb-flow'));
      await page.waitForTimeout(300);
      assert.equal(await masthead.evaluate(el=>el.style.getPropertyValue('--mb-flow')),atRest,'No delayed animation once scrolling stops');
      assert.equal(await masthead.evaluate(el=>getComputedStyle(el).animationName),'none');
      if(viewport.width<=760){
        const padding=await masthead.locator('.mb-gazette-title-row').evaluate(el=>parseFloat(getComputedStyle(el).paddingTop));
        assert.ok(padding>=18,'Mobile masthead needs spacing above the type');
      }
      const book=page.locator('#sg-book');
      await page.waitForFunction(()=>document.getElementById('sg-book').dataset.readyPages==='4');
      await book.scrollIntoViewIfNeeded();
      const before=await book.boundingBox();
      // All album nodes have decoded before interaction. Prevent further network
      // access: forward/back navigation must still work.
      state.offline=true;
      await page.locator('[data-book-step="1"]').click();
      await page.waitForFunction(()=>document.getElementById('sg-book-status').textContent.startsWith('02 /'),{},{timeout:2000});
      assert.equal(await page.locator('#sg-book-current').evaluate(el=>el.naturalWidth>0),true);
      const after=await book.boundingBox();
      assert.ok(Math.abs(before.height-after.height)<1&&Math.abs(before.width-after.width)<1,'Album frame must not resize');
      await page.locator('[data-book-step="-1"]').click();
      await page.waitForFunction(()=>document.getElementById('sg-book-status').textContent.startsWith('01 /'),{},{timeout:2000});
      await page.locator('[data-book-step="-1"]').click();
      await page.waitForFunction(()=>document.getElementById('sg-book-status').textContent.startsWith('04 /'),{},{timeout:2000});
      state.offline=false;
      // The offline album test can also interrupt unrelated lazy images.
      // Restore only those failed synthetic fixture requests before photo QA.
      await page.evaluate(()=>document.querySelectorAll('img[src]').forEach(img=>{
        if(img.complete&&!img.naturalWidth&&img.src.startsWith('https://album-fixture.test/')){
          const url=new URL(img.src);url.searchParams.set('after-album','1');img.src=url.href;
        }
      }));
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-album.png'});
      const offsets=[];
      for(const ratio of [.14,.55]){
        await page.evaluate(r=>{
          const rect=document.querySelector('.mb-cinematic').getBoundingClientRect();
          window.scrollTo({top:window.scrollY+rect.top-window.innerHeight*r,behavior:'instant'});
        },ratio);
        await page.waitForFunction(()=>{
          const scene=document.querySelector('.mb-cinematic');
          return scene.classList.contains('mb-depth-active')&&scene.querySelector('[data-mb-depth]').style.getPropertyValue('--mb-depth-y')!=='';
        });
        await page.waitForTimeout(100);
        const offset=await page.locator('.mb-cinematic [data-mb-depth]').evaluate(el=>parseFloat(el.style.getPropertyValue('--mb-depth-y')));
        assert.ok(Number.isFinite(offset)&&Math.abs(offset)<=70,'Parallax translation must stay inside overscan');
        offsets.push(offset);
      }
      assert.notEqual(offsets[0],offsets[1],'Portrait depth must respond to scrolling');
      const layer=page.locator('.mb-cinematic [data-mb-depth]');
      assert.equal(await layer.evaluate(el=>getComputedStyle(el).transitionDuration),'0s','CSS transitions must not compete with scroll updates');
      await page.waitForTimeout(450);
      const settled=await layer.evaluate(el=>parseFloat(el.style.getPropertyValue('--mb-depth-y')));
      await page.waitForTimeout(180);
      const resting=await layer.evaluate(el=>parseFloat(el.style.getPropertyValue('--mb-depth-y')));
      assert.ok(Math.abs(settled-resting)<.15,'Parallax must settle when scrolling stops');
      assert.equal(await page.locator('#mb-main').getAttribute('data-maison-edition'),'plus-one-v13');
      assert.ok(await page.locator('.mb-paper-edge').count()>=4,'Torn paper edges are present');
      assert.equal(await page.locator('.mb-editorial-lead img').count(),1);
      await page.locator('#gazette').scrollIntoViewIfNeeded();
      await page.waitForFunction(()=>document.querySelector('.mb-gazette-masthead').classList.contains('mb-flow-item'));
      assert.equal(await page.locator('#mb-gazette-title').textContent(),'The Debut Gazette');
      assert.ok(await page.locator('.mb-gazette-portrait img').evaluate(el=>getComputedStyle(el).objectFit==='contain'));
      const targets=['.mb-print img','.mb-editorial-lead img','.mb-editorial-small img','.mb-gazette-portrait img','.mb-cinematic>img','.sg-finale-photo img','.mb-gallery-image img'];
      for(const selector of targets){
        for(const photo of await page.locator(selector).all()){
          await photo.scrollIntoViewIfNeeded();
          await photo.evaluate(async el=>{
            el.loading='eager';
            try {await el.decode();}
            catch(error){
              // Retry only synthetic images interrupted by the intentional
              // offline window, not genuine image-layout or decoding errors.
              if(!el.src.startsWith('https://album-fixture.test/')||el.src.includes('photo-qa'))throw error;
              const url=new URL(el.src);url.searchParams.set('photo-qa','1');
              el.src=url.href;await el.decode();
            }
          });
          const geometry=await photo.evaluate(el=>{
            const r=el.getBoundingClientRect();
            return {w:r.width,h:r.height,fit:getComputedStyle(el).objectFit,loaded:el.naturalWidth>0};
          });
          assert.ok(geometry.w>0&&geometry.h>0&&geometry.loaded&&geometry.fit==='contain','Whole-photo frame: '+selector);
        }
      }
      assert.equal(await page.locator('.mb-editorial-gallery .mb-gallery-wide').count(),1);
      await page.locator('#gazette').scrollIntoViewIfNeeded();
      await page.waitForTimeout(900);
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-gazette.png'});
      const artOffsets=[];
      for(const ratio of [.15,.65]){
        await page.evaluate(r=>{
          const rect=document.querySelector('.mb-editorial-art').getBoundingClientRect();
          window.scrollTo({top:window.scrollY+rect.top-window.innerHeight*r,behavior:'instant'});
        },ratio);
        await page.waitForFunction(()=>document.querySelector('.mb-editorial-art [data-mb-art]').style.getPropertyValue('--mb-art-shift')!=='');
        await page.waitForTimeout(120);
        artOffsets.push(await page.locator('.mb-editorial-art [data-mb-art]').evaluate(el=>parseFloat(el.style.getPropertyValue('--mb-art-shift'))));
      }
      assert.notEqual(artOffsets[0],artOffsets[1],'Decorative lettering responds to scrolling');
      assert.ok(artOffsets.every(value=>Number.isFinite(value)&&Math.abs(value)<=260));
      await page.locator('.mb-map-section').scrollIntoViewIfNeeded();
      assert.equal(await page.locator('.mb-map-preview').count(),1,'Synthetic preview displays a map placeholder');
      assert.equal(await page.locator('.mb-editorial-gallery [data-photo-index]').count(),4);
      await page.locator('.mb-editorial-gallery [data-photo-index="0"]').scrollIntoViewIfNeeded();
      await page.locator('.mb-editorial-gallery [data-photo-index="0"]').click();
      await page.waitForFunction(()=>document.querySelector('#mb-lightbox').open);
      await page.locator('.mb-lb-close').click();
      await page.waitForFunction(()=>!document.querySelector('#mb-lightbox').open);
      assert.ok(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'No horizontal overflow');
      await page.locator('.mb-calendar').scrollIntoViewIfNeeded();
      await page.waitForFunction(()=>document.querySelector('.mb-calendar').classList.contains('mb-flow-calendar'));
      assert.equal(await page.locator('.mb-cal-selected .mb-date-ring').count(),1);
      const finale=page.locator('.sg-finale');
      await page.evaluate(()=>{
        const scene=document.querySelector('.sg-finale');
        const top=window.scrollY+scene.getBoundingClientRect().top;
        window.scrollTo({top:top-document.documentElement.clientHeight*.2,behavior:'instant'});
      });
      await page.waitForFunction(()=>Number(document.querySelector('.sg-finale').style.getPropertyValue('--mb-curtain-progress'))===1);
      assert.equal(await page.locator('.sg-finale-copy').evaluate(el=>getComputedStyle(el).opacity),'1');
      await page.locator('#mb-rsvp-form').scrollIntoViewIfNeeded();
      assert.equal(await page.locator('#mb-rsvp-form').isVisible(),true);
      assert.equal(await page.locator('#mb-rsvp-form input[name="guest_name"]').count(),1);
      assert.equal(await page.locator('#mb-rsvp-form input[name="attendance"]').count(),2);
      assert.equal(await page.locator('#mb-rsvp-form button').isDisabled(),true,'Template preview cannot send real mail');
      assert.deepEqual(errors,[]);
      await page.close();
      console.log('Maison Bleu passed at '+viewport.width+'px');
    }
    // Exercise the real JS submission path with a same-origin synthetic endpoint.
    const rsvpPage=await browser.newPage({viewport:{width:390,height:844},reducedMotion:'reduce'});
    await fixture(rsvpPage);
    let posted=0;
    const liveHtml=html.replace('data-rsvp-live="0"','data-rsvp-live="1" method="POST" action="/test-rsvp"')
        .replace('type="button" disabled>Send my RSVP','type="submit"><span data-submit-label>Send my RSVP</span>');
    await rsvpPage.route('https://invitation-fixture.test/**',async route=>{
      if(route.request().method()==='POST'){
        posted++;
        const body=route.request().postData();
        assert.ok(body.includes('guest_name')&&body.includes('Sample Invitee')&&body.includes('attending')&&body.includes('plus_one_name')&&body.includes('Sample Companion'));
        await route.fulfill({status:201,contentType:'application/json',body:JSON.stringify({message:'Thank you! Your RSVP for two guests has been recorded.'})});
      }else await route.fulfill({status:200,contentType:'text/html',body:liveHtml});
    });
    await rsvpPage.goto('https://invitation-fixture.test/');
    await rsvpPage.locator('#mb-open').click();
    await rsvpPage.locator('#mb-intro').waitFor({state:'hidden'});
    await rsvpPage.locator('#mb-guest-name').fill('Sample Invitee');
    await rsvpPage.locator('input[name=attendance][value=attending]').check();
    const companion=rsvpPage.locator('#mb-plus-one-name');
    assert.equal(await companion.isVisible(),false,'No companion field until explicitly requested');
    assert.equal(await companion.isDisabled(),true);
    await rsvpPage.locator('input[name=companion_choice][value=with_companion]').check();
    await companion.fill('SAMPLE  INVITEE');
    assert.equal(await companion.evaluate(el=>el.validity.customError),true);
    await rsvpPage.locator('#mb-rsvp-form button[type=submit]').click();
    assert.equal(posted,0,'Duplicate invitee cannot be submitted');
    await rsvpPage.locator('#mb-guest-name').fill('Sample Benedict A Invitee');
    await companion.fill('SAMPLE BENEDICT INVITEE');
    assert.equal(await companion.evaluate(el=>el.validity.customError),true,'Omitted middle initial is still a duplicate');
    await companion.fill('Sample Benedict A. Invitee');
    assert.equal(await companion.evaluate(el=>el.validity.customError),true,'Initial punctuation does not hide a duplicate');
    await companion.fill('Sample Benedict B Invitee');
    assert.equal(await companion.evaluate(el=>el.validity.customError),false,'Different middle initials are preserved');
    await rsvpPage.locator('#mb-guest-name').fill('Sample Invitee');
    await companion.fill('Sample Companion');
    assert.equal(await companion.evaluate(el=>el.validity.customError),false);
    await rsvpPage.locator('input[name=companion_choice][value=alone]').check();
    assert.equal(await companion.isDisabled(),true);
    assert.equal(await companion.evaluate(el=>new FormData(el.form).has('plus_one_name')),false);
    await rsvpPage.locator('input[name=companion_choice][value=with_companion]').check();
    await rsvpPage.locator('input[name=attendance][value=declined]').check();
    assert.equal(await companion.isVisible(),false);
    assert.equal(await companion.isDisabled(),true);
    await rsvpPage.locator('input[name=attendance][value=attending]').check();
    assert.equal(await companion.isVisible(),true);
    assert.equal(await companion.isEnabled(),true);
    assert.equal(await companion.inputValue(),'Sample Companion');
    await rsvpPage.locator('#mb-rsvp-form button[type=submit]').click();
    await rsvpPage.locator('#mb-rsvp-status[data-kind=success]').waitFor({state:'visible'});
    assert.equal(posted,1);
    assert.equal(await rsvpPage.locator('#mb-rsvp-form').isVisible(),false);
    await rsvpPage.close();
    const reduced=await browser.newPage({viewport:{width:390,height:844},reducedMotion:'reduce'});
    await fixture(reduced);
    await reduced.setContent(html);
    await reduced.locator('#mb-open').click();
    await reduced.locator('#mb-intro').waitFor({state:'hidden'});
    assert.equal(await reduced.locator('#mb-main').evaluate(el=>el.inert),false);
    await reduced.waitForFunction(()=>document.getElementById('sg-book').dataset.readyPages==='4');
    await reduced.locator('[data-book-step="1"]').click();
    await reduced.waitForFunction(()=>document.getElementById('sg-book-status').textContent.startsWith('02 /'));
    assert.equal(await reduced.locator('.mb-depth-ready').count(),0,'Reduced motion must disable parallax');
    assert.equal(await reduced.locator('.mb-flow-item').count(),0,'Reduced motion must disable section choreography');
    console.log('Reduced motion passed');
    await reduced.close();
  } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
