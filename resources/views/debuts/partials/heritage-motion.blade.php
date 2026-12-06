<script>
(() => {
    'use strict';
    const engine=window.MaisonBleuMotion;
    if(!engine)return;
    // Do not make motion a requirement on a data-saving connection.
    if(!navigator.connection?.saveData){
        for(const section of document.querySelectorAll('[data-mb-parallax]')){
            const layer=section.querySelector('[data-mb-depth], [data-mb-art]');
            if(!layer)continue;
            const art=layer.dataset.mbArt;
            const property=art?'--mb-art-shift':'--mb-depth-y';
            let amplitude=0;
            engine.add(section,(progress,active)=>{
                section.classList.add('mb-depth-ready');
                section.classList.toggle('mb-depth-active',active);
                layer.style.setProperty(property,(progress*amplitude).toFixed(3)+'px');
            },{
                mode:'depth',
                measure:bounds=>{
                    if(art){
                        amplitude=art==='horizontal'?(innerWidth<=760?130:260):95;
                    }else if(section.hasAttribute('data-mb-safe-frame')){
                        // Limit movement to the inner margin of each uncropped
                        // photograph. Never allow exposed edges or lost faces.
                        const frameHeight=layer.parentElement.clientHeight;
                        const cinemaLimit=section.classList.contains('mb-cinematic')
                            ? Math.min(95,Math.max(45,innerWidth*.07))-3:Infinity;
                        amplitude=Math.min(innerWidth<=760?38:70,bounds.height*.095,frameHeight*.085,cinemaLimit);
                    }else{
                        amplitude=Math.min(innerWidth<=760?48:70,bounds.height*.065);
                    }
                },
                reset:()=>{
                    section.classList.remove('mb-depth-ready','mb-depth-active');
                    layer.style.removeProperty(property);
                }
            });
        }
    }
    const bar=document.querySelector('.mb-reading-progress');
    if(bar)engine.add(bar,value=>bar.style.transform='scaleX('+value.toFixed(4)+')',{
        mode:'progress',anchor:document.getElementById('mb-main'),
        reset:()=>bar.style.removeProperty('transform')
    });
})();
</script>
