'use strict';
(()=>{
 const R=LaunchData,E=R.esc,q=id=>document.getElementById(id);
 const categories={labels:'packaging',web:'websites',apps:'apps',social:'social',identity:'identity',print:'print'};
 const serviceLabels={packaging:'تصميم لصاقات وتغليف',websites:'تصميم وتطوير موقع إلكتروني',apps:'تصميم وتطوير تطبيق موبايل',social:'تصميم فيديوهات وبوستات للسوشال ميديا',identity:'تصميم هوية بصرية',print:'تصميم بوسترات وبروشورات'};
 const toFilter=k=>categories[k]||k;
 const toContact=(k,pack)=>'/contact/?'+new URLSearchParams({service:toFilter(k)||'packaging',...(pack?{package:pack}:{})});
 const count=new Intl.NumberFormat('ar-AE');
 let model=R.empty(), active='all', detailId=null, slide=0, opener=null;
 const emptyWork=q('cards')?.querySelector('.work-empty')?.outerHTML||'<div class="empty"><a class="btn ghost" href="/contact/?service=packaging">احكِ معنا عن مشروعك</a></div>';
 const picture=p=>R.gallery(p)[0];
 const categoryName=k=>model.categories.find(c=>c.id===k)?.name||'';
 const currentId=k=>model.categories.find(c=>c.id===k||toFilter(c.id)===k)?.id||'all';
 const covers=()=>model.projects.filter(p=>picture(p));
 // Titles look like "Sabah | لصاقات خط منتجات بعلامة خاصة": brand big, the rest smaller.
 const splitTitle=t=>{t=String(t||'');const i=t.indexOf(' | ');return i>0?[t.slice(0,i).trim(),t.slice(i+3).trim()]:[t,''];};
 const latinName=s=>/^[A-Za-z0-9][A-Za-z0-9 '’&.-]{0,40}$/.test(s);
 // Client brands named in the published work: the brand part of "Brand | ..." titles, plus the Latin brand names
 // listed after the colon in round-up summaries ("...حدائق نيوم: AL SAWSAN، Orient Gardens، ..."), plus visible clients.
 function brands(){
  const seen=new Map(),add=n=>{n=String(n||'').trim().replace(/[.،]$/,'');if(n&&!seen.has(n.toLowerCase()))seen.set(n.toLowerCase(),n);};
  const projects=covers();
  for(const p of projects){const [b,rest]=splitTitle(p.title);if(rest)add(b);}
  for(const p of projects){
   if(splitTitle(p.title)[1])continue;
   const list=String(p.summary||'').split(':')[1];
   if(list)list.split(/[،,]/).map(x=>x.trim().replace(/\.$/,'')).filter(latinName).forEach(add);
  }
  for(const c of model.clients)if(R.present(c.name))add(c.name);
  return [...seen.values()];
 }
 const pictureTag=(p,opts)=>picture(p)?R.img(picture(p),opts.alt||'',{eager:!!opts.eager,sizes:opts.sizes,attributes:'width="960" height="1200"'}):'';
 // One card style for home and /work/: image fills the box, text sits on a dark gradient.
 // Video projects: the card plays its first reel muted and looping while it is on screen (not on slow links or with reduced motion).
 const cardVideo=p=>{
  if(p.category!=='social')return '';
  const v=R.videoSrc(R.gallery(p).find(m=>m.video)?.video);
  return v?'<video class="kh-vid" muted loop playsinline preload="none" aria-hidden="true" tabindex="-1" data-src="'+E(v)+'"></video>':'';
 };
 let vidWatch;
 function cardVideos(){
  if(R.slowNet()||matchMedia('(prefers-reduced-motion: reduce)').matches||!('IntersectionObserver' in window))return;
  vidWatch??=new IntersectionObserver(es=>{for(const e of es){const v=e.target;
   if(e.isIntersecting){if(!v.src){v.src=v.dataset.src;v.addEventListener('playing',()=>v.classList.add('is-on'),{once:true});}v.play().catch(()=>{});}
   else v.pause();}},{threshold:.35});
  document.querySelectorAll('video.kh-vid:not([data-watched])').forEach(v=>{v.dataset.watched='';vidWatch.observe(v);});
 }
 function tile(p,{cls='kh-card',eager=false,sizes='(max-width: 767px) 270px, (max-width: 1100px) 31vw, 400px',feature=false,hidden=false}={}){
  const caseLink=p.category==='labels',[brand,rest]=splitTitle(p.title);
  const chips=feature?String(p.caseStudy?.services||'').split(/[،,]/).map(x=>x.trim()).filter(R.present).slice(0,3):[];
  const open=caseLink?'<a href="'+E(R.caseHref(p))+'"':'<button type="button" data-detail="'+E(p.id)+'"';
  return open+' class="'+cls+' kw-zoom"'+(hidden?' hidden':'')+'><span class="kh-media'+(eager?'':' kw-ph')+'">'+pictureTag(p,{eager,sizes})+cardVideo(p)+'</span><span class="kh-body">'+
   '<span class="kh-cat">'+E(categoryName(p.category))+'</span><strong class="kh-brand"><bdi>'+E(brand)+'</bdi></strong>'+(rest?'<span class="kh-sub">'+E(rest)+'</span>':'')+
   (chips.length?'<span class="kh-chips">'+chips.map(c=>'<span>'+E(c)+'</span>').join('')+'</span>':'')+
   '<span class="kh-go">'+(caseLink?(feature?'اقرأ القصة':'اقرأ دراسة الحالة'):'شوف التفاصيل')+'</span></span>'+(caseLink?'</a>':'</button>');
 }
 const ordered=list=>{const f=list.find(p=>p.id===model.featuredId);return f?[f,...list.filter(p=>p!==f)]:list;};
 function serviceLinks(projects){
  const totals=new Map();for(const p of projects)totals.set(p.category,(totals.get(p.category)||0)+1);
  for(const a of document.querySelectorAll('#services a[href^="/work/?filter="]'))a.hidden=!totals.get(currentId(new URL(a.href).searchParams.get('filter')));
  return totals;
 }
 // The eager (possible LCP) card skips the .kw-ph fade-in so it paints as soon as it decodes.
 const PAGE=6;let shown=PAGE;
 function renderWork(){
  if(!q('filters'))return;
  const projects=covers(), totals=serviceLinks(projects);
  if(active!=='all'&&!totals.get(active))active='all';
  const prev=document.activeElement?.dataset?.filter;
  q('filters').hidden=!projects.length;
  q('filters').innerHTML=[{id:'all',name:'الكل'},...model.categories.filter(c=>totals.get(c.id))].map(c=>'<button class="pill" data-filter="'+E(c.id)+'" aria-pressed="'+(active===c.id)+'">'+E(c.name)+' <span class="pill-count">'+count.format(c.id==='all'?projects.length:totals.get(c.id))+'</span></button>').join('');
  if(prev)q('filters').querySelector('[data-filter="'+CSS.escape(prev)+'"]')?.focus({preventScroll:true});
  const list=ordered(projects.filter(p=>active==='all'||p.category===active));
  q('cards').innerHTML=list.map((p,i)=>tile(p,{eager:i===0,hidden:i>=shown,sizes:'(max-width: 767px) calc(100vw - 32px), (max-width: 1100px) 46vw, 400px'})).join('');cardVideos();
  const more=q('loadMore');
  if(more){more.hidden=list.length<=shown;more.textContent='حمّل أكتر ('+count.format(Math.max(0,list.length-shown))+')';}
  if(!projects.length)q('cards').innerHTML=emptyWork;
 }
 q('loadMore')?.addEventListener('click',()=>{
  const first=q('cards').querySelector('[hidden]');
  shown=Infinity;q('cards').querySelectorAll('[hidden]').forEach(c=>c.hidden=false);q('loadMore').hidden=true;
  first?.focus({preventScroll:false});
 });
 function renderHome(){
  if(!q('home'))return;
  const projects=ordered(covers()),featured=projects[0],rest=projects.slice(1);
  serviceLinks(projects);
  // Hero stack: back cards get the next two covers, the front card the featured project.
  const cards=q('heroStack').querySelectorAll('.kh-stack-card');
  [rest[0],rest[1],featured].forEach((p,i)=>{
   if(p)cards[i].innerHTML=pictureTag(p,{alt:p.title,eager:i===2,sizes:i===2?'(max-width: 899px) 180px, 320px':'(max-width: 899px) 135px, 240px'});
  });
  if(!featured)cards[2].innerHTML='<img src="/media/shelf-tall-720.webp?v=sleek2" width="1440" height="1080" alt="محاكاة رف: عبوة خضراء في الوسط بين عبوات محايدة" decoding="async">';
  // Hard-coded fact: the Neom Gardens vine-leaves tin has nine flavours, one colour each (stated in its project summary).
  const chip=q('heroChip');
  if(featured?.id==='neom-gardens-packaging'){chip.textContent='9 نكهات بنظام ألوان واحد';chip.hidden=false;}
  const names=brands();
  q('heroFacts').innerHTML=(projects.length?'<li><b>'+count.format(projects.length)+'</b> مشروع منشور</li>':'')+(names.length?'<li><b>'+count.format(names.length)+'</b> علامة اشتغلنا معها</li>':'');
  // Brand strip: client logos first (if the admin adds them), then names; the second copy only exists for the loop.
  const logos=model.clients.filter(c=>R.imageSrc(c.logo)&&R.present(c.name)),hasLogo=n=>logos.some(c=>c.name.toLowerCase()===n.toLowerCase());
  const items=[...logos.map(c=>'<span class="kh-logo">'+R.img({src:c.logo},c.name,{attributes:'width="112" height="40"'})+'</span>'),...names.filter(n=>!hasLogo(n)).map(n=>'<span><bdi>'+E(n)+'</bdi></span>')];
  let line=items;while(line.length&&line.length<10)line=line.concat(items);
  q('brandMarquee').innerHTML=items.length?'<div class="kw-marquee-track"><div class="kh-marquee-set">'+items.join('')+line.slice(items.length).join('').replace(/<span/g,'<span aria-hidden="true"')+'</div><div class="kh-marquee-set" aria-hidden="true">'+line.join('')+'</div></div>':'';
  q('proof').classList.toggle('is-empty',!items.length);
  const quotes=model.clients.filter(c=>R.present(c.quote)&&R.present(c.person)&&R.present(c.name)).slice(0,3);
  const stats=model.stats.filter(s=>R.present(s.label)&&typeof s.value==='number'&&Number.isFinite(s.value));
  q('proofMore').hidden=!quotes.length&&!stats.length;
  q('proofNotes').hidden=!quotes.length;
  q('proofNotes').innerHTML=quotes.map(c=>'<div class="proof-note"><blockquote><p>«'+E(c.quote)+'»</p></blockquote><div class="proof-credit">'+R.img({src:c.portrait},'',{attributes:'width="40" height="40"'})+'<strong>'+E(c.person)+'</strong><span>'+E(c.name)+'</span></div></div>').join('');
  q('proofStats').hidden=!stats.length;
  q('proofStats').innerHTML=stats.map(s=>'<span><b>'+E(s.value)+'</b> '+E(s.label)+'</span>').join('');
  // Work: one featured story, three cards, then a link to everything.
  q('work').hidden=!projects.length;
  q('workFeature').innerHTML=featured?tile(featured,{cls:'kh-feature kw-reveal',feature:true,sizes:'(max-width: 767px) 100vw, 94vw'}):'';
  q('workRow').innerHTML=rest.slice(0,3).map(p=>tile(p)).join('');cardVideos();
  q('workAll').textContent='كل الأعمال ('+count.format(projects.length)+') ←';
  q('packages').hidden=!model.packs.length;
  q('packageCards').innerHTML=model.packs.map(p=>'<article class="pack-card'+(p.recommended?' recommended':'')+'">'+(p.recommended?'<span class="pack-tag">الباقة المقترحة</span>':'')+'<h3>'+E(p.name)+'</h3>'+
   (R.present(p.description)?'<p class="package-description">'+E(p.description)+'</p>':'')+(R.present(p.duration)?'<p class="package-duration">المدة التقريبية: '+E(p.duration)+'</p>':'')+
   '<ul>'+String(p.items||'').split('\n').map(x=>x.trim()).filter(R.present).map(x=>'<li>'+E(x)+'</li>').join('')+'</ul><a class="btn '+(p.recommended?'primary':'ghost')+'" href="'+E(toContact('labels',p.id))+'">اطلب عرض سعر<span class="sr-only"> '+E(p.name)+'</span></a></article>').join('');
  const compare=covers().filter(p=>p.category==='labels'&&R.imageSrc(p.caseStudy?.before)&&R.imageSrc(p.caseStudy?.after||picture(p)?.src));
  const best=compare.find(p=>p.id===model.featuredId)||compare[0];
  q('beforeAfter').hidden=!best;
  q('homeCompare').innerHTML=best?'<p>'+E(best.title)+'</p>'+R.beforeAfter(best.caseStudy.before,best.caseStudy.after||picture(best).src):'';
  const journey=model.projects.find(p=>p.id===model.featuredId&&p.journey?.length)||model.projects.find(p=>p.journey?.length);
  const steps=Array.isArray(journey?.journey)?journey.journey.filter(x=>R.present(x.title)&&R.imageSrc(x.src)):[];
  q('journey').hidden=!steps.length;
  if(steps.length)q('verdaJourney').innerHTML=steps.map(x=>'<a href="'+E(R.caseHref(journey))+'">'+R.img(x,x.title,{attributes:'width="768" height="512"'})+'<strong>'+E(x.title)+'</strong>'+(R.present(x.description)?'<span>'+E(x.description)+'</span>':'')+'</a>').join('');
 }
 function setFilter(){
  const raw=location.hash.match(/^#work\/(.+)$/)?.[1]||new URLSearchParams(location.search).get('filter');
  let val='';try{val=decodeURIComponent(raw||'');}catch{}
  active=currentId(val);shown=PAGE;renderWork();
 }
 const drawer=q('navDrawer'),menu=q('mobileNav');
 function toggleDrawer(open){
  if(open){drawer.showModal();menu.setAttribute('aria-expanded','true');document.body.classList.add('modal-open');q('closeDrawer').focus();}
  else drawer.close();
 }
 if(drawer&&menu){
  menu.addEventListener('click',()=>toggleDrawer(true));q('closeDrawer').onclick=()=>toggleDrawer(false);
  drawer.addEventListener('click',e=>{if(e.target===drawer){const r=drawer.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)drawer.close();}else if(e.target.closest('a'))drawer.close();});
  drawer.addEventListener('close',()=>{menu.setAttribute('aria-expanded','false');document.body.classList.remove('modal-open');menu.focus({preventScroll:true});});
  matchMedia('(min-width:768px)').addEventListener('change',e=>{if(e.matches&&drawer.open)drawer.close();});
 }
 const modal=q('modal');
 function renderDetail(p,trigger){
  const g=R.gallery(p), m=g[slide];
  if(!modal.open)opener=trigger;
  detailId=p.id;
  const nav=g.length>1?'<div class="gallery-controls"><button type="button" class="btn ghost" data-slide="prev">الصورة السابقة</button><span aria-live="polite">'+count.format(slide+1)+' / '+count.format(g.length)+'</span><button type="button" class="btn ghost" data-slide="next">الصورة التالية</button></div>':'';
  const link=(()=>{try{const u=new URL(p.url);return ['http:','https:'].includes(u.protocol)?u.href:'';}catch{return '';}})();
  q('modalBody').innerHTML='<div class="modal-head"><h2 id="dialogTitle" tabindex="-1">'+E(p.title)+'</h2><button type="button" class="btn ghost" data-close>إغلاق</button></div>'+(m?'<figure class="gallery-figure'+(R.videoSrc(m.video)?' is-video':'')+'">'+R.media(m,m.label||p.title)+'<figcaption>'+E(m.label||p.title)+'</figcaption></figure>':'')+nav+
   (R.present(p.summary)?'<p>'+E(p.summary)+'</p>':'')+'<div class="dialog-end"><a class="btn primary" href="'+E(toContact(p.category))+'">اطلب تصميم مشابه</a>'+(link?'<a href="'+E(link)+'" target="_blank" rel="noopener noreferrer">افتح المشروع</a>':'')+'</div>';
  if(!modal.open){modal.showModal();document.body.classList.add('modal-open');q('dialogTitle').focus({preventScroll:true});}
 }
 modal?.addEventListener('close',()=>{modal.querySelectorAll('video').forEach(v=>v.pause());detailId=null;document.body.classList.remove('modal-open');if(opener?.isConnected)opener.focus({preventScroll:true});});
 document.addEventListener('click',e=>{
  const control=e.target.closest('[data-filter],[data-detail],[data-slide],[data-close]');if(!control)return;
  if(control.hasAttribute('data-close')){modal?.close();return;}
  if(control.hasAttribute('data-filter')){
   const next=control.dataset.filter;
   if(location.pathname.replace(/\/$/,'')==='/work'){
    const u=new URL(location.href);if(next==='all')u.searchParams.delete('filter');else u.searchParams.set('filter',toFilter(next));
    history.pushState(null,'',u);setFilter();
   }else{location.hash=next==='all'?'work':'work/'+encodeURIComponent(toFilter(next));}
   return;
  }
  const p=model.projects.find(x=>x.id===(control.dataset.detail||detailId));
  if(!p)return;
  if(control.hasAttribute('data-detail')&&R.feed){R.feed(R.gallery(p),0,{title:p.title,href:toContact(p.category),cta:p.category==='social'?'اطلب محتوى مشابه':undefined});return;}
  const max=R.gallery(p).length;
  slide=control.hasAttribute('data-slide')?(slide+(control.dataset.slide==='next'?1:max-1))%max:0;
  renderDetail(p,control);
  if(control.hasAttribute('data-slide'))modal.querySelector('[data-slide='+control.dataset.slide+']')?.focus({preventScroll:true});
 });
 function legacyHash(){
  if(!q('home'))return;
  const hash=location.hash.slice(1);
  const map={hero:'home',about:'process','faq-2':'faq',team:q('proof')?.hidden?'process':'proof'};
  const alias=Object.hasOwn(map,hash)?map[hash]:'';
  // Old home filter links (#work/labels) now live on /work/?filter=.
  if(hash.startsWith('work/')){const f=hash.slice(5);location.replace('/work/'+(f?'?filter='+encodeURIComponent((()=>{try{return decodeURIComponent(f);}catch{return '';}})()):''));return;}
  const dest=alias||(hash.startsWith('contact?')?'contact':'');
  if(!dest||q(dest)?.hidden)return;
  if(alias) history.replaceState(history.state,'','#'+dest);
  requestAnimationFrame(()=>q(dest)?.scrollIntoView({block:'start',behavior:'instant'}));
 }
 addEventListener('popstate',()=>{setFilter();legacyHash();});
 addEventListener('hashchange',()=>{setFilter();legacyHash();});
 const contact=q('contactForm');
 const keys=['service','package','quantity','variants','deadline','name','email','phone','notes'];
 const params=(()=>{const u=new URLSearchParams(location.search), hash=location.hash.match(/^#contact\?(.*)$/)?.[1];if(hash)for(const [k,v] of new URLSearchParams(hash))u.set(k,v);return u;})();
 function setPackages(){
  if(!contact)return;
  const sel=contact.elements.package, current=sel.value||params.get('package'), services=contact.elements.service;
  if(model.categories.length){
   const selected=services.value;
   services.innerHTML=model.categories.map(c=>'<option value="'+E(toFilter(c.id))+'">'+E(c.name)+'</option>').join('');
   const requested=params.get('service');
   if([...services.options].some(o=>o.value===requested))services.value=requested;
   else if([...services.options].some(o=>o.value===selected))services.value=selected;
  }
  sel.innerHTML='<option value="">بدون باقة، بدي عرض مخصص</option>'+model.packs.map(p=>'<option value="'+E(p.id)+'">'+E(p.name)+'</option>').join('');
  if(model.packs.some(x=>x.id===current))sel.value=current;
 }
 if(contact){
  const f=contact.elements, send=contact.querySelector('[type="submit"]'), feedback=q('contactFeedback');
  const mark=(k,v)=>{if(!q('err-'+k)||!f[k])return;q('err-'+k).textContent=v||'';if(v)f[k].setAttribute('aria-invalid','true');else f[k].removeAttribute('aria-invalid');};
  const tell=(text,error)=>{feedback.textContent=text;feedback.hidden=false;feedback.classList.toggle('has-error',error);feedback.focus({preventScroll:true});feedback.scrollIntoView({block:'nearest'});};
  const update=()=>{
   const pack=f.service.value==='packaging';
   q('variantsField').hidden=!pack;f.variants.disabled=!pack;if(!pack)mark('variants','');
   const message=['مرحبا، بدي استفسر عن '+(serviceLabels[f.service.value]||serviceLabels.packaging)+'.'];
   if(f.package.value)message.push('الباقة: '+(f.package.selectedOptions[0]?.textContent||'')+'.');
   if(f.name.value.trim())message.push('اسمي: '+f.name.value.trim()+'.');
   if(Number(f.quantity.value)>0)message.push('العدد المطلوب: '+f.quantity.value+'.');
   if(pack&&Number(f.variants.value)>0)message.push('عدد الأصناف أو النكهات: '+f.variants.value+'.');
   q('whatsappLink').href=KiwiConfig.whatsapp+'?text='+encodeURIComponent(message.join(' '));
  };
  if([...f.service.options].some(o=>o.value===params.get('service')))f.service.value=params.get('service');
  const date=new Date();f.deadline.min=[date.getFullYear(),String(date.getMonth()+1).padStart(2,'0'),String(date.getDate()).padStart(2,'0')].join('-');
  contact.addEventListener('input',e=>{if(keys.includes(e.target.name))mark(e.target.name,'');feedback.hidden=true;update();});
  f.service.addEventListener('change',()=>{if(f.service.value!=='packaging')f.package.value='';update();});
  f.package.addEventListener('change',()=>{if(f.package.value)f.service.value='packaging';update();});
  let pending=false;
  contact.addEventListener('submit',async e=>{
   e.preventDefault();if(pending)return;
   const err={};
   for(const k of ['name','email','phone','quantity','deadline','service'])if(!f[k].checkValidity()||!f[k].value.trim())err[k]='تأكد من هالحقل.';
   const phone=f.phone.value.trim().replace(/[()\s.-]/g,'').replace(/[٠-٩]/g,c=>'٠١٢٣٤٥٦٧٨٩'.indexOf(c)).replace(/[۰-۹]/g,c=>'۰۱۲۳۴۵۶۷۸۹'.indexOf(c));
   if(!/^\+?[0-9]{7,15}$/.test(phone))err.phone='اكتب رقم صالح من ٧ إلى ١٥ رقم.';
   if(!f.variants.disabled&&!f.variants.checkValidity())err.variants='اكتب عدد صحيح أو اتركه فاضي.';
   keys.forEach(k=>mark(k,err[k]));const first=Object.keys(err)[0];if(first){f[first].focus();return;}
   const data={name:f.name.value.trim(),email:f.email.value.trim(),phone,service:f.service.value,quantity:Number(f.quantity.value),deadline:f.deadline.value,notes:f.notes.value.trim(),package:f.package.value||null,variants:f.variants.disabled||!f.variants.value?null:Number(f.variants.value)};
   pending=true;send.disabled=true;feedback.hidden=true;contact.setAttribute('aria-busy','true');
   try{
    const tokenResp=await fetch('/contact/token',{headers:{Accept:'application/json'},credentials:'same-origin',cache:'no-store'});
    if(!tokenResp.ok)throw Error();
    const {token}=await tokenResp.json();if(typeof token!=='string'||!token)throw Error();
    const response=await fetch('/contact',{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':token},body:JSON.stringify(data)});
    const result=await response.json();
    if(response.status===422&&result?.errors){
     for(const k of keys)if(Array.isArray(result.errors[k]))mark(k,result.errors[k][0]);
     const invalid=keys.find(k=>f[k].hasAttribute('aria-invalid'));if(invalid)f[invalid].focus();
     else tell('ما انرسل الطلب. راجع المعلومات وحاول من جديد.',true);
     return;
    }
    if(response.status!==201)throw Error();
    contact.reset();update();tell('وصل طلبك للفريق. شوف بريدك الإلكتروني لتأكيد الاستلام.',false);
   }catch{tell('ما قدرنا نؤكد إرسال الطلب. جرّب مرة تانية أو استخدم واتساب.',true);}
   finally{pending=false;send.disabled=false;contact.removeAttribute('aria-busy');}
  });
  send.disabled=false;update();
 }
 // Mobile action bar steps aside while the contact form is on screen (CSS also hides it while a dialog is open).
 const contactSection=q('contact');
 if(q('stickyBar')&&contactSection&&'IntersectionObserver' in window)new IntersectionObserver(([e])=>document.body.classList.toggle('kh-at-contact',e.isIntersecting),{rootMargin:'0px 0px -25% 0px'}).observe(contactSection);
 R.load().then(value=>{model=value;setFilter();renderHome();setPackages();legacyHash();if(contact)contact.elements.package.dispatchEvent(new Event('change'));});
})();
