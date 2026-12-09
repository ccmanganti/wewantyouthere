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
            let deleteRequests=0;
            await page.route('**/*',async route=>{
                const url=new URL(route.request().url());
                if(url.origin!==origin)return route.abort();
                if(url.pathname===path+'/35/delete'){
                    return route.fulfill({status:200,contentType:'text/html',body:fs.readFileSync('storage/framework/testing/rsvp-confirm-delete.html','utf8')});
                }
                if(url.pathname===path+'/35'&&route.request().method()==='POST'){
                    const body=new URLSearchParams(route.request().postData());
                    assert.equal(body.get('_method'),'DELETE');
                    assert.equal(body.get('page'),'1');
                    deleteRequests++;
                    return route.fulfill({status:303,headers:{location:origin+path+'?page=1#guest-list'}});
                }
                if(url.pathname!==path)return route.abort();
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
            assert.equal(await next.getAttribute('href'),path+'?page=2#guest-list');
            await next.click();
            await page.waitForURL(url=>url.pathname===path&&url.searchParams.get('page')==='2');
            assert.equal(await page.locator('.wwyt-response-table tbody tr').count(),10);
            assert.equal(await bottom.getByRole('link',{name:'Next page',exact:true}).count(),0);
            const previous=bottom.getByRole('link',{name:'Previous page',exact:true});
            await previous.scrollIntoViewIfNeeded();
            const previousBounds=await previous.boundingBox();
            assert.ok(previousBounds.x>=0&&previousBounds.x+previousBounds.width<=width+1&&previousBounds.height>=44,'Previous must fit viewport and touch target at '+width);
            assert.equal(await previous.getAttribute('href'),path+'?page=1#guest-list');
            await previous.click();
            await page.waitForURL(url=>url.pathname===path&&url.searchParams.get('page')==='1');
            assert.equal(await page.locator('.wwyt-response-table tbody tr').count(),25);
            if(width>760)assert.equal(await top.getByRole('link',{name:'Page 2',exact:true}).isVisible(),true);
            const remove=page.getByRole('link',{name:'Delete RSVP for Pagination Guest 35',exact:true});
            await remove.scrollIntoViewIfNeeded();
            const deleteBounds=await remove.boundingBox();
            assert.ok(deleteBounds.x>=0&&deleteBounds.x+deleteBounds.width<=width+1&&deleteBounds.height>=44,'Delete must be available in the first column');
            await remove.click();
            await page.waitForURL(url=>url.pathname===path+'/35/delete');
            assert.equal(await page.getByRole('heading',{name:'Delete this RSVP?'}).isVisible(),true);
            await page.getByRole('link',{name:'Cancel',exact:true}).click();
            await page.waitForURL(url=>url.pathname===path);
            assert.equal(deleteRequests,0,'Cancel must not send a delete request');
            await page.getByRole('link',{name:'Delete RSVP for Pagination Guest 35',exact:true}).click();
            await page.getByRole('button',{name:'Delete RSVP',exact:true}).click();
            await page.waitForURL(url=>url.pathname===path);
            assert.equal(deleteRequests,1,'Confirm sends exactly one delete request');
            await page.close();
            console.log('RSVP pagination passed at '+width+'px with JavaScript disabled');
        }
    }finally{await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
