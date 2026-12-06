const fs=require('node:fs');
const assert=require('node:assert/strict');
const {chromium}=require('playwright');

(async()=>{
  const html=fs.readFileSync('storage/framework/testing/debut-motion.html','utf8');
  const browser=await chromium.launch({headless:true});
  fs.mkdirSync('storage/framework/testing/debut-motion-shots',{recursive:true});
  try {
    for(const viewport of [{width:1440,height:900},{width:390,height:844},{width:320,height:568}]){
      const page=await browser.newPage({viewport,deviceScaleFactor:1});
      const errors=[];page.on('pageerror',error=>errors.push(error.message));
      await page.setContent(html);
      const intro=page.locator('#mb-intro');
      assert.equal(await intro.isVisible(),true);
      await page.waitForTimeout(350);
      assert.equal(await intro.evaluate(el=>el.classList.contains('opening')),false);
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-sealed.png'});
      await page.locator('#mb-open').click();
      await page.waitForFunction(()=>document.getElementById('mb-intro').classList.contains('present-letter'));
      await page.waitForTimeout(1100);
      const rect=await page.locator('.mb-intro-letter').boundingBox();
      assert.ok(rect.x>=-1&&rect.y>=-1&&rect.x+rect.width<=viewport.width+1&&rect.y+rect.height<=viewport.height+1,'Presented letter must fit viewport');
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-letter.png'});
      await intro.waitFor({state:'hidden'});
      assert.equal(await page.locator('#mb-main').evaluate(el=>el.inert),false);
      assert.notEqual(await page.evaluate(()=>document.body.style.overflow),'hidden');
      const cover=await page.locator('.mb-hero h1').boundingBox();
      if(viewport.width<=390)assert.ok(cover.y+cover.height<=viewport.height+50,'Mobile cover name should be above the fold');
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-cover.png'});
      const book=page.locator('#sg-book');
      await book.scrollIntoViewIfNeeded();
      const before=await book.boundingBox();
      await page.locator('[data-book-step="1"]').click();
      await page.waitForFunction(()=>document.getElementById('sg-book-status').textContent.startsWith('02 /'));
      await page.waitForFunction(()=>document.getElementById('sg-book-current').naturalWidth>0);
      const after=await book.boundingBox();
      assert.ok(Math.abs(before.height-after.height)<1&&Math.abs(before.width-after.width)<1,'Album frame must not resize');
      await page.locator('[data-book-step="-1"]').click();
      await page.waitForFunction(()=>document.getElementById('sg-book-status').textContent.startsWith('01 /'));
      await page.screenshot({path:'storage/framework/testing/debut-motion-shots/'+viewport.width+'-album.png'});
      const finale=page.locator('.sg-finale');
      await finale.scrollIntoViewIfNeeded();
      await page.waitForFunction(()=>document.querySelector('.sg-finale').classList.contains('sg-scene-visible')||!document.querySelector('.sg-finale').classList.contains('sg-scene-ready'));
      await page.waitForTimeout(1600);
      assert.equal(await page.locator('.sg-finale-copy').evaluate(el=>getComputedStyle(el).opacity),'1');
      await page.locator('#mb-rsvp-compose').click();
      assert.equal(await page.locator('#mb-rsvp-form').isVisible(),true);
      await page.locator('#mb-rsvp-compose').click();
      assert.equal(await page.locator('#mb-rsvp-form').isVisible(),false);
      assert.deepEqual(errors,[]);
      await page.close();
      console.log('Maison Bleu passed at '+viewport.width+'px');
    }
    const reduced=await browser.newPage({viewport:{width:390,height:844},reducedMotion:'reduce'});
    await reduced.setContent(html);
    await reduced.locator('#mb-open').click();
    await reduced.locator('#mb-intro').waitFor({state:'hidden'});
    assert.equal(await reduced.locator('#mb-main').evaluate(el=>el.inert),false);
    await reduced.locator('[data-book-step="1"]').click();
    await reduced.waitForFunction(()=>document.getElementById('sg-book-status').textContent.startsWith('02 /'));
    console.log('Reduced motion passed');
    await reduced.close();
  } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
