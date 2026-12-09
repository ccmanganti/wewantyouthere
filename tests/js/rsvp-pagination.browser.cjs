const fs=require('node:fs');
const assert=require('node:assert/strict');
const {chromium}=require('playwright');

(async()=>{
    const browser=await chromium.launch({headless:true});
    const origin='https://rsvp-fixture.test';
    const path='/app/invitations/123/rsvps';
    try{
        for(const width of [320,390,1280]){
            const page=await browser.newPage({viewport:{width,height:844},javaScriptEnabled:false});
            await page.route('**/*',async route=>{
                const url=new URL(route.request().url());
                if(url.origin!==origin||url.pathname!==path)return route.abort();
                const number=url.searchParams.get('page')==='2'?2:1;
                await route.fulfill({status:200,contentType:'text/html',body:fs.readFileSync('storage/framework/testing/rsvp-page-'+number+'.html','utf8')});
            });
            await page.goto(origin+path);
            const top=page.getByRole('navigation',{name:'Guest list pagination, top'});
            const bottom=page.getByRole('navigation',{name:'Guest list pagination, bottom'});
            assert.equal(await page.locator('.wwyt-response-table tbody tr').count(),25);
            assert.equal(await top.getByRole('link',{name:'Previous page',exact:true}).count(),0);
            const next=top.getByRole('link',{name:'Next page',exact:true});
            await next.scrollIntoViewIfNeeded();
            const bounds=await next.boundingBox();
            assert.ok(bounds.x>=0&&bounds.x+bounds.width<=width+1&&bounds.height>=44,'Next must fit viewport and touch target at '+width);
            await next.click();
            await page.waitForURL('**?page=2#guest-list');
            assert.equal(await page.locator('.wwyt-response-table tbody tr').count(),10);
            assert.equal(await bottom.getByRole('link',{name:'Next page',exact:true}).count(),0);
            const previous=bottom.getByRole('link',{name:'Previous page',exact:true});
            await previous.scrollIntoViewIfNeeded();
            const previousBounds=await previous.boundingBox();
            assert.ok(previousBounds.x>=0&&previousBounds.x+previousBounds.width<=width+1&&previousBounds.height>=44,'Previous must fit viewport and touch target at '+width);
            await previous.click();
            await page.waitForURL('**?page=1#guest-list');
            assert.equal(await page.locator('.wwyt-response-table tbody tr').count(),25);
            if(width>760)assert.equal(await top.getByRole('link',{name:'Page 2',exact:true}).isVisible(),true);
            await page.close();
            console.log('RSVP pagination passed at '+width+'px with JavaScript disabled');
        }
    }finally{await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
