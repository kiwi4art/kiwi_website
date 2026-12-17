'use strict';
/* Case study page (theme 2026-12): hero, facts, gallery stage + thumbs (opens R.feed), story cards, quote, next case, CTA. */
(async()=>{
 const R=LaunchData,E=R.esc,main=document.getElementById('caseArticle');
 const id=R.slug(document.body.dataset.case||location.pathname.split('/').filter(Boolean).at(-1));
 const data=await R.load();
 const CASE_CATS=['labels','packaging'];// categories the /work/{slug} route serves (routes/web/launch.php)
 const project=data.projects.find(p=>(p.slug||p.id)===id), items=R.gallery(project);
 if(!project||!items.length){
  main.innerHTML='<h1>دراسة الحالة مو متاحة.</h1><a class="btn primary" href="/work/?filter=packaging">رجوع للأعمال</a>';
  if(!document.querySelector('meta[name="robots"]')){const robots=document.createElement('meta');robots.name='robots';robots.content='noindex,follow';document.head.append(robots);}
  main.removeAttribute('aria-busy');return;
 }
 // Local helpers (candidates for launch-data.js).
 const text=v=>R.present(v)?v.trim():typeof v==='number'&&v>0?String(v):'';
 const isVideo=m=>!!(R.videoSrc(m?.video)||/^\/storage\/portfolio\/videos\/[a-z0-9_-]+\.mp4$/i.test(m?.video||''));
 const split=t=>{const a=String(t).split(/\s+\|\s+/);return {brand:a[0].trim(),rest:a.slice(1).join(' | ').trim()};};
 const count=(n,one,two,few,many)=>n===1?one:n===2?two:n<=10?n+' '+few:n+' '+many;
 const multi=s=>E(s).replace(/\n+/g,'<br>');
 const contactService={labels:'packaging',packaging:'packaging',social:'social',web:'websites',apps:'apps',identity:'identity',print:'print'};

 const c=project.caseStudy||{}, title=project.title, {brand,rest}=split(title), hasBrand=!!rest;
 const category=data.categories.find(x=>x.id===project.category), isSocial=project.category==='social';
 const customer=data.clients.find(x=>x.id&&x.id===c.clientId);
 const client=text(customer?.name)||text(project.client)||(hasBrand?brand:'');
 const year=text(c.year), services=text(c.services), summary=text(project.summary);
 const videos=items.filter(isVideo), designs=items.length-videos.length;
 const deliver=[designs&&!isSocial?count(designs,'تصميم واحد','تصميمين','تصاميم','تصميم'):'',
  videos.length?count(videos.length,'فيديو واحد','فيديوين','فيديوهات','فيديو')+(videos.every(m=>/3D/i.test(m.label||''))?' 3D':''):''].filter(Boolean);
 const facts=[['العميل',client],['الخدمة',services],['التسليمات',deliver.length?deliver:''],['السنة',year]].filter(f=>f[1]);
 const testimonial=c.testimonial&&typeof c.testimonial==='object'?c.testimonial:{};
 const quote=text(c.quote)||text(testimonial.quote), quoteBy=text(c.quoteAuthor)||text(testimonial.author), quoteRole=text(c.quoteRole)||text(testimonial.role);
 // Challenge falls back to nothing: the summary already sits in the hero, so it is not repeated in a card.
 const story=[['التحدّي',text(c.challenge),''],['الحل',text(c.solution),''],['النتيجة',text(c.result),' is-result']].filter(s=>s[1]);
 const sections=(Array.isArray(c.sections)?c.sections:[]).filter(x=>R.present(x?.title)).map(x=>({title:x.title,text:text(x.text),images:(Array.isArray(x.images)?x.images:[]).filter(v=>R.imageSrc(v)&&v!==items[0].src)})).filter(x=>x.text||x.images.length);
 const compare=R.beforeAfter(c.before,c.after||items[0].src);
 const service=contactService[project.category]||'packaging', contactHref='/contact/?service='+service;
 const pool=data.projects.filter(p=>CASE_CATS.includes(p.category)&&R.gallery(p).length);
 const at=pool.indexOf(project), next=pool.length>(at<0?0:1)?pool[(at+1)%pool.length]:null, nextCover=next&&R.gallery(next)[0], nextName=next&&split(next.title);
 const waMsg='مرحبا، شفت مشروع '+brand+' على موقعكم وبدي '+(isSocial?'فيديوهات مشابهة.':'تصميم مشابه.');

 document.title=title+' | Kiwi4art';
 const crumb=document.getElementById('caseCrumb');if(crumb)crumb.textContent=hasBrand?brand:title;
 
 const label=(m,k)=>R.present(m.label)&&m.label!==title?m.label:(k?'':title);
 const thumb=(m,k)=>'<button type="button" class="kc-thumb'+(m.cutout===true?' is-cutout':'')+(isVideo(m)?' is-video':'')+'" data-i="'+k+'" aria-pressed="'+(k===0)+'" aria-label="'+E((isVideo(m)?'فيديو: ':'')+(label(m,k)||title)+' ('+(k+1)+' من '+items.length+')')+'">'+
  R.img(m,'',{sizes:'120px',attributes:'width="120" height="120"'})+(isVideo(m)?'<span class="kc-play kc-play-sm" aria-hidden="true"></span>':'')+'</button>';

 main.innerHTML=
  '<header class="kc-hero"><div class="kc-hero-main"><p class="kc-tags">'+(category?'<span class="kc-pill">'+E(category.name)+'</span>':'')+(year?'<span class="kc-year">'+E(year)+'</span>':'')+'</p>'+
   '<h1 class="kc-title">'+(hasBrand?'<span class="kc-brand"><bdi>'+E(brand)+'</bdi></span><span class="kc-sub">'+E(rest)+'</span>':'<span class="kc-brand">'+E(title)+'</span>')+'</h1></div>'+
   (summary?'<p class="kc-summary">'+multi(summary)+'</p>':'')+'</header>'+
  (facts.length?'<dl class="kc-facts kc-facts-'+facts.length+'">'+facts.map(f=>'<div><dt>'+f[0]+'</dt><dd>'+(Array.isArray(f[1])?f[1].map(x=>'<span>'+E(x)+'</span>').join(' · '):E(f[1]))+'</dd></div>').join('')+'</dl>':'')+
  '<section class="kc-gallery" aria-label="صور المشروع">'+
   '<button type="button" class="kc-stage" id="caseStage" data-i="0"><span class="kc-stage-media"></span><span class="kc-chip" hidden></span><span class="kc-count" dir="ltr" aria-hidden="true"></span><span class="kc-play" aria-hidden="true" hidden></span><span class="kc-zoom-hint" aria-hidden="true">اكبس لتكبّر</span></button>'+
   (items.length>1?'<div class="kc-thumbs" role="group" aria-label="اختار صورة">'+items.map(thumb).join('')+'</div>':'')+
  '</section>'+
  (story.length?'<section class="kc-story kc-story-'+story.length+'" aria-label="قصة المشروع">'+story.map(s=>'<article class="kc-card kw-reveal'+s[2]+'"><h2>'+s[0]+'</h2><p>'+multi(s[1])+'</p></article>').join('')+'</section>':'')+
  (quote?'<figure class="kc-quote kw-reveal"><blockquote><p>'+multi(quote)+'</p></blockquote>'+(quoteBy?'<figcaption><b>'+E(quoteBy)+'</b>'+(quoteRole?'<span>'+E(quoteRole)+'</span>':'')+'</figcaption>':'')+'</figure>':'')+
  (compare?'<section class="kc-section kw-reveal"><h2>العبوة قبل وبعد</h2>'+compare+'</section>':'')+
  sections.map(x=>'<section class="kc-section kw-reveal"><h2>'+E(x.title)+'</h2>'+(x.text?'<p>'+multi(x.text)+'</p>':'')+(x.images.length?'<div class="kc-section-pics">'+x.images.map(v=>R.img({src:v},x.title,{sizes:'(max-width: 767px) 92vw, 600px',attributes:'width="600" height="450"'})).join('')+'</div>':'')+'</section>').join('')+
  (next&&nextCover?'<a class="kc-next kw-reveal" href="'+E(R.caseHref(next))+'"><span class="kc-next-text"><span class="kc-eyebrow">دراسة الحالة التالية</span><bdi class="kc-next-title">'+E(nextName.brand)+'</bdi>'+(nextName.rest?'<span class="kc-next-sub">'+E(nextName.rest)+'</span>':'')+'<span class="kc-next-go">كمّل <span aria-hidden="true">←</span></span></span><span class="kc-next-media kw-zoom">'+R.img(nextCover,'',{sizes:'(max-width: 767px) 92vw, 620px',attributes:'width="620" height="420"'})+'</span></a>':'')+
  '<section class="kc-cta kw-reveal"><h2>'+(isSocial?'بدك فيديوهات بتوقّف السكرول هيك؟':'بدك عبوة تبرز هيك على الرف؟')+'</h2><div class="kc-cta-actions"><a class="kc-btn kc-btn-wa" data-whatsapp data-whatsapp-message="'+E(waMsg)+'" target="_blank" rel="noopener noreferrer">واتساب</a><a class="kc-btn kc-btn-dark" href="'+E(contactHref)+'">'+(isSocial?'اطلب محتوى مشابه':'اطلب تصميم مشابه')+'</a></div></section>';

 // WhatsApp links added after config.js ran: wire them the same way config.js does.
 const wa=typeof KiwiConfig!=='undefined'?KiwiConfig.whatsapp:'', bar=document.querySelector('.kw-actionbar');
 if(bar){bar.querySelector('.kw-actionbar-quote')?.setAttribute('href',contactHref);const w=bar.querySelector('[data-whatsapp]');if(w)w.dataset.whatsappMessage=waMsg;}
 document.querySelectorAll('.kc [data-whatsapp], .kw-actionbar [data-whatsapp]').forEach(el=>{if(wa)el.href=wa+'?text='+encodeURIComponent(el.dataset.whatsappMessage||'');});

 // Gallery stage.
 const stage=document.getElementById('caseStage'), media=stage.querySelector('.kc-stage-media'), chip=stage.querySelector('.kc-chip'), num=stage.querySelector('.kc-count'), play=stage.querySelector('.kc-play');
 const thumbs=[...main.querySelectorAll('.kc-thumb')];
 let current=-1;
 const fit=img=>{// cover only when the picture's shape is close to the stage's; otherwise show it whole.
  const go=()=>{if(!img.naturalWidth)return;const r=(img.naturalWidth/img.naturalHeight)/((media.clientWidth||1)/(media.clientHeight||1));img.classList.toggle('is-cover',r>.8&&r<1.25&&!stage.classList.contains('is-cutout')&&!stage.classList.contains('is-video'));};
  if(img.complete)go();else img.addEventListener('load',go,{once:true});
 };
 function show(k,first){
  if(k===current||!items[k])return;current=k;
  const m=items[k],vid=isVideo(m),l=label(m,k);
  stage.dataset.i=k;
  stage.classList.toggle('is-cutout',m.cutout===true);stage.classList.toggle('is-video',vid);
  media.innerHTML=R.img(m,l||title,first?{eager:true,sizes:'(max-width: 900px) 90vw, 900px',attributes:'width="1200" height="600"'}:{sizes:'(max-width: 767px) 92vw, 1240px',attributes:'width="1200" height="600"'});
  const img=media.querySelector('img');if(img){if(!first){img.loading='eager';img.classList.add('kc-fade');}fit(img);}
  chip.hidden=!l||(k===0&&l===title);chip.textContent=l;
  num.textContent=(k+1)+' / '+items.length;play.hidden=!vid;
  stage.setAttribute('aria-label',(vid?'شغّل الفيديو بكامل الشاشة: ':'افتح بكامل الشاشة: ')+(l||title));
  thumbs.forEach((t,i)=>t.setAttribute('aria-pressed',String(i===k)));
 }
 show(0,true);
 stage.addEventListener('click',()=>R.feed(items,current,{title,href:contactHref,cta:isSocial?'اطلب محتوى مشابه':'اطلب تصميم مشابه'}));
 const strip=main.querySelector('.kc-thumbs');
 if(strip){
  strip.addEventListener('click',e=>{const t=e.target.closest('.kc-thumb');if(t)show(Number(t.dataset.i));});
  strip.addEventListener('keydown',e=>{// RTL: left arrow goes forward.
   const k=thumbs.indexOf(document.activeElement);if(k<0)return;
   const to={ArrowLeft:k+1,ArrowRight:k-1,Home:0,End:thumbs.length-1}[e.key];
   if(to===undefined||!thumbs[to])return;e.preventDefault();thumbs[to].focus();show(to);
  });
 }
 main.removeAttribute('aria-busy');
})();
