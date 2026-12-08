'use strict';
(async()=>{
 const R=LaunchData,E=R.esc,main=document.getElementById('caseArticle');
 const id=R.slug(document.body.dataset.case||location.pathname.split('/').filter(Boolean).at(-1));
 const data=await R.load(), project=data.projects.find(p=>(p.slug||p.id)===id&&p.category==='labels'), cover=R.gallery(project)[0];
 if(!project||!cover){
  main.innerHTML='<h1>دراسة الحالة مو متاحة.</h1><a class="btn primary" href="/work/?filter=packaging">رجوع للأعمال</a>';
  if(!document.querySelector('meta[name="robots"]')){const robots=document.createElement('meta');robots.name='robots';robots.content='noindex,follow';document.head.append(robots);}
 }else{
  const c=project.caseStudy||{}, customer=data.clients.find(x=>x.id===c.clientId), notes=[c.services,c.year&&String(c.year)].filter(R.present);
  const title=project.title, challenge=R.present(c.challenge)?c.challenge:R.present(project.summary)?project.summary:'';
  const work=R.gallery(project).filter(m=>m!==cover);
  const compare=R.beforeAfter(c.before,c.after||cover.src);
  const next=data.projects.filter(p=>p.category==='labels'&&p!==project&&R.gallery(p).length)[0];
  const sections=(Array.isArray(c.sections)?c.sections:[]).filter(x=>R.present(x?.title)).map(x=>({...x,images:(Array.isArray(x.images)?x.images:[]).filter(v=>R.imageSrc(v)&&v!==cover.src)}));
  document.title=title+' | Kiwi4art';
  main.innerHTML='<header class="case-intro"><p class="tag">لصاقات وتغليف</p><h1>'+E(title)+'</h1>'+
   (R.present(customer?.name)?'<p>'+E(customer.name)+'</p>':'')+(notes.length?'<p class="case-meta">'+notes.map(E).join(' | ')+'</p>':'')+
   '</header><figure class="case-cover" data-feed="0">'+R.img(cover,title,{eager:true,sizes:'(max-width: 900px) 90vw, 900px',attributes:'width="1450" height="967"'})+'</figure>'+
   (work.length?'<section class="case-chapter case-work"><h2>من الشغل</h2><p class="case-hint">اكبس على أي مثال لتشوفه بكامل الشاشة.</p><div class="case-gallery">'+work.map((m,k)=>'<button type="button" class="case-tile'+(R.videoSrc(m.video)?' is-video':'')+(m.cutout===true?' is-cutout':'')+'" data-feed="'+(k+1)+'">'+R.img(m,m.label||title,{sizes:'(max-width: 767px) 46vw, 300px'})+(R.videoSrc(m.video)?'<span class="play-badge" aria-hidden="true">▶</span>':'')+(R.present(m.label)?'<span class="tile-label">'+E(m.label)+'</span>':'')+'</button>').join('')+'</div></section>':'')+
   (challenge||compare?'<section class="case-chapter"><h2>'+(challenge?'التحدّي':'العبوة قبل وبعد')+'</h2>'+(challenge?'<p>'+E(challenge)+'</p>':'')+compare+'</section>':'')+
   sections.filter(x=>R.present(x.text)||x.images.length).map(x=>'<section class="case-chapter"><h2>'+E(x.title)+'</h2>'+(R.present(x.text)?'<p>'+E(x.text).replace(/\n/g,'<br>')+'</p>':'')+(x.images.length?'<div class="case-photo-list">'+x.images.map(v=>R.img({src:v},x.title)).join('')+'</div>':'')+'</section>').join('')+
   (R.present(c.result)?'<section class="case-chapter"><h2>النتيجة</h2><p>'+E(c.result)+'</p></section>':'')+
   '<section class="case-next"><div><h2>بدك عبوة تبرز على الرف؟</h2><a class="btn primary" href="/contact/?service=packaging">اطلب تصميم مشابه</a></div>'+(next?'<a class="btn ghost" href="'+E(R.caseHref(next))+'">دراسة الحالة التالية</a>':'')+'</section>';
  main.addEventListener('click',e=>{const t=e.target.closest('[data-feed]');if(t)R.feed([cover,...work],Number(t.dataset.feed)||0,{title,href:'/contact/?service=packaging'});});
 }
 main.removeAttribute('aria-busy');
})();
