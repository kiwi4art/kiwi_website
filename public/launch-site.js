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
 const art=(p,eager)=>picture(p)?'<div class="art art-photo shot-'+E(['label','jar','web','motion','social','identity','poster','brochure'].includes(p.art)?p.art:'general')+'">'+R.img(picture(p),p.title,{eager,attributes:'class="art-img" width="900" height="540"'})+'</div>':'';
 const categoryName=k=>model.categories.find(c=>c.id===k)?.name||'';
 const clientName=p=>model.clients.find(c=>c.id===p.caseStudy?.clientId)?.name||'';
 const currentId=k=>model.categories.find(c=>c.id===k||toFilter(c.id)===k)?.id||'all';
 const covers=()=>model.projects.filter(p=>picture(p));
 function renderWork(){
  if(!q('filters'))return;
  const projects=covers(), totals=new Map(model.categories.map(c=>[c.id,0]));
  for(const p of projects)totals.set(p.category,(totals.get(p.category)||0)+1);
  if(active!=='all'&&!totals.get(active))active='all';
  for(const a of document.querySelectorAll('#services a[href^="/work/?filter="]'))a.hidden=!totals.get(currentId(new URL(a.href).searchParams.get('filter')));
  const prev=document.activeElement?.dataset?.filter;
  q('filters').hidden=!projects.length;
  q('filters').innerHTML=[{id:'all',name:'الكل'},...model.categories.filter(c=>totals.get(c.id))].map(c=>'<button class="pill" data-filter="'+E(c.id)+'" aria-pressed="'+(active===c.id)+'">'+E(c.name)+' <span class="pill-count">('+count.format(c.id==='all'?projects.length:totals.get(c.id))+')</span></button>').join('');
  if(prev)q('filters').querySelector('[data-filter="'+CSS.escape(prev)+'"]')?.focus({preventScroll:true});
  const match=projects.filter(p=>active==='all'||p.category===active), featured=match.find(p=>p.id===model.featuredId);
  const ordered=featured?[featured,...match.filter(p=>p!==featured)]:match;
  const regular=ordered.length-(featured?1:0), aboveFold=location.pathname.replace(/\/$/,'')==='/work';
  q('cards').innerHTML=ordered.map((p,i)=>{
   const caseLink=p.category==='labels',who=clientName(p),highlight=p===featured,wide=regular%2===1&&i===ordered.length-1;
   const tag=caseLink?'<a href="'+E(R.caseHref(p))+'"':'<button type="button" data-detail="'+E(p.id)+'"';
   return tag+' class="card '+(highlight?'featured-card':wide?'wide-card':'')+'">'+art(p,aboveFold&&i===0)+'<span class="card-info">'+(highlight?'<span class="feature-label">عمل مميّز</span>':'')+'<span class="tag">'+E(categoryName(p.category))+'</span><strong>'+E(p.title)+'</strong>'+(who?'<span class="client">'+E(who)+'</span>':'')+'<span class="card-more">'+(caseLink?'اقرأ دراسة الحالة':'شوف التفاصيل')+'</span></span>'+(caseLink?'</a>':'</button>');
  }).join('');
  if(q('home'))q('work').hidden=!projects.length;
  else if(!projects.length)q('cards').innerHTML=emptyWork;
 }
 function renderHome(){
  if(!q('home'))return;
  const logos=model.clients.filter(c=>R.imageSrc(c.logo)&&R.present(c.name)), quotes=model.clients.filter(c=>R.present(c.quote)&&R.present(c.person)&&R.present(c.name)).slice(0,3);
  const stats=model.stats.filter(s=>R.present(s.label)&&typeof s.value==='number'&&Number.isFinite(s.value));
  q('proof').hidden=!logos.length&&!quotes.length&&!stats.length;
  q('clientLogos').hidden=!logos.length;
  q('clientLogos').innerHTML=logos.map(c=>'<div class="client-logo">'+R.img({src:c.logo},c.name,{attributes:'width="112" height="54"'})+'</div>').join('');
  q('proofNotes').hidden=!quotes.length;
  q('proofNotes').innerHTML=quotes.map(c=>'<div class="proof-note"><blockquote><p>«'+E(c.quote)+'»</p></blockquote><div class="proof-credit">'+R.img({src:c.portrait},'',{attributes:'width="40" height="40"'})+'<strong>'+E(c.person)+'</strong><span>'+E(c.name)+'</span></div></div>').join('');
  q('proofStats').hidden=!stats.length;
  q('proofStats').innerHTML=stats.map(s=>'<span><b>'+E(s.value)+'</b> '+E(s.label)+'</span>').join('');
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
  active=currentId(val);renderWork();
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
  if(control.hasAttribute('data-detail')&&R.feed){R.feed(R.gallery(p),0,{title:p.title,href:toContact(p.category)});return;}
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
  const dest=alias||(hash.startsWith('work/')?'work':hash.startsWith('contact?')?'contact':'');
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
 R.load().then(value=>{model=value;setFilter();renderHome();setPackages();legacyHash();if(contact)contact.elements.package.dispatchEvent(new Event('change'));});
})();
