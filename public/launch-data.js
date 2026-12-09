'use strict';
const LaunchData=(()=>{
 const esc=(s='')=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const present=v=>typeof v==='string'&&!!v.trim()&&!/^بانتظار(?:\s|$)/.test(v.trim());
 const slug=key=>/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(key||'')?key:'';
 const imageSrc=v=>typeof v==='string'&&/^\/(?:storage\/portfolio\/(?:[a-z0-9_-]+\/)*|media\/(?:proof\/)?)[a-z0-9_-]+\.webp$/i.test(v)?v:'';
 const empty=()=>({projects:[],categories:[],clients:[],packs:[],stats:[],featuredId:null});
 const publicShape=v=>{
  const data=empty();
  if(!v||typeof v!=='object')return data;
  for(const k of ['categories','clients','packs','stats'])data[k]=Array.isArray(v[k])?v[k].filter(x=>x&&typeof x==='object'):[];
  data.categories=data.categories.filter(c=>slug(c.id)&&present(c.name));
  data.projects=Array.isArray(v.projects)?v.projects.filter(p=>p?.published===true&&slug(p.slug||p.id)&&present(p.title)&&data.categories.some(c=>c.id===p.category)):[];
  data.clients=data.clients.filter(c=>c.visible===true);
  data.packs=data.packs.filter(x=>slug(x.id)&&present(x.name));
  data.featuredId=slug(v.featuredId)||null;
  return data;
 };
 let read;
 function load(){
  if(!read)read=fetch('/api/portfolio',{headers:{Accept:'application/json'},credentials:'same-origin'}).then(r=>{if(!r.ok)throw Error('portfolio');return r.json();}).then(publicShape).catch(()=>empty());
  return read;
 }
 const caseHref=p=>'/work/'+encodeURIComponent(slug(p.slug||p.id))+'/';
 const gallery=p=>{
  const g=(Array.isArray(p?.gallery)?p.gallery:[]).filter(x=>imageSrc(x?.src));
  if(g.length)return g;
  const src=imageSrc(p?.cover);
  return src?[{src,label:p.title}]:[];
 };
 function srcset(v){
  const valid=Array.isArray(v)?v.map((x)=>[x?.src,Number(x?.width)]) :
   typeof v==='string'?v.split(',').map(x=>{const a=x.trim().match(/^(\S+)\s+(\d{2,4})w$/);return a?[a[1],Number(a[2])]:[];}):[];
  return valid.filter(([s,w])=>imageSrc(s)&&Number.isInteger(w)&&w>=80&&w<=4000).map(([s,w])=>s+' '+w+'w').join(', ');
 }
 function img(m,alt='',{eager=false,sizes='(max-width: 767px) 92vw, 680px',attributes=''}={}){
  const src=imageSrc(m?.src);if(!src)return '';
  const set=srcset(m.srcset);
  return '<img src="'+esc(src)+'"'+(set?' srcset="'+esc(set)+'" sizes="'+esc(sizes)+'"':'')+' alt="'+esc(alt)+'" '+(eager?'loading="eager" fetchpriority="high"':'loading="lazy"')+' decoding="async" '+attributes+'>';
 }
 const videoSrc=v=>typeof v==='string'&&/^\/storage\/portfolio\/videos\/[a-f0-9-]{36}\.mp4$/i.test(v)?v:'';
 function media(m,alt='',opts={}){
  const video=videoSrc(m?.video), poster=imageSrc(m?.src);
  if(!video)return img(m,alt,opts);
  return '<video class="media-video" controls playsinline preload="none"'+(poster?' poster="'+esc(poster)+'"':'')+' aria-label="'+esc(alt)+'"><source src="'+esc(video)+'" type="video/mp4"></video>';
 }
 function beforeAfter(before,after){
  if(!imageSrc(before)||!imageSrc(after))return '';
  return '<div class="compare-block"><div class="compare-media" style="--split:50%">'+img({src:after},'شكل العبوة بعد التصميم',{attributes:'width="900" height="540"'})+'<div class="compare-before">'+img({src:before},'شكل العبوة قبل التصميم',{attributes:'width="900" height="540"'})+'</div><span class="compare-tag compare-tag-before">قبل</span><span class="compare-tag compare-tag-after">بعد</span><i aria-hidden="true"></i><input type="range" dir="rtl" class="compare-input" min="0" max="100" value="50" aria-label="مساحة ظهور صورة قبل التصميم"></div><p>حرّك المؤشر لتشوف الفرق.</p></div>';
 }
 document.addEventListener('input',e=>{if(e.target.matches('.compare-input')){e.target.parentElement.style.setProperty('--split',e.target.value+'%');e.target.setAttribute('aria-valuetext',e.target.value+'٪ لصورة قبل');}});

 let feedEl,feedObs,muted=false,feedBack=false;
 function feedPlay(){
  if(!feedEl?.open)return;
  const list=feedEl.querySelector('.feed-list'),h=list.clientHeight||1,i=Math.round(list.scrollTop/h);
  list.querySelectorAll('.feed-item').forEach((it,k)=>{
   const v=it.querySelector('video');
   if(v){if(k===i){v.muted=muted;v.preload='auto';v.play().catch(()=>{if(!v.muted){muted=true;v.muted=true;feedSoundLabel();v.play().catch(()=>{});}});}else{v.pause();if(Math.abs(k-i)===1)v.preload='auto';}}
  });
  const n=feedEl.querySelector('.feed-count');if(n)n.textContent=(i+1)+' / '+list.children.length;
  feedEl.querySelector('.feed-sound').hidden=!list.children[i]?.querySelector('video');
 }
 const clock=s=>{s=Math.max(0,Math.floor(s||0));return Math.floor(s/60)+':'+String(s%60).padStart(2,'0');};
 function feedTime(v){const it=v.closest('.feed-item');if(!it)return;const d=v.duration||0,bar=it.querySelector('.feed-progress i'),t=it.querySelector('.feed-time');if(bar)bar.style.width=(d?Math.min(100,v.currentTime/d*100):0)+'%';if(t)t.textContent=d?clock(v.currentTime)+' / '+clock(d):'';}
 function feedSoundLabel(){const b=feedEl?.querySelector('.feed-sound');if(b){b.textContent=muted?'تشغيل الصوت':'كتم الصوت';b.setAttribute('aria-pressed',String(!muted));}}
 function feedClose(){if(!feedEl?.open)return;feedEl.querySelectorAll('video').forEach(v=>v.pause());feedEl.close();}
 function feed(items,start=0,{title='',href='',cta='اطلب تصميم مشابه'}={}){
  items=items.filter(m=>imageSrc(m?.src));if(!items.length)return;
  if(!feedEl){
   feedEl=document.createElement('dialog');feedEl.className='feed';feedEl.setAttribute('aria-label','معرض الأعمال');
   feedEl.innerHTML='<div class="feed-bar"><span class="feed-count" aria-live="polite"></span><button type="button" class="feed-sound" aria-pressed="false">تشغيل الصوت</button><button type="button" class="feed-close" aria-label="إغلاق">✕</button></div><div class="feed-list" tabindex="0"></div>';
   document.body.append(feedEl);
   const list=feedEl.querySelector('.feed-list');
   let t;list.addEventListener('scroll',()=>{clearTimeout(t);t=setTimeout(feedPlay,90);},{passive:true});
   feedEl.querySelector('.feed-close').addEventListener('click',feedClose);
   feedEl.querySelector('.feed-sound').addEventListener('click',()=>{muted=!muted;feedSoundLabel();feedPlay();});
   list.addEventListener('timeupdate',e=>{if(e.target.tagName==='VIDEO')feedTime(e.target);},true);
   list.addEventListener('loadedmetadata',e=>{if(e.target.tagName==='VIDEO')feedTime(e.target);},true);
   list.addEventListener('click',e=>{const bar=e.target.closest('.feed-progress');if(bar){const v=bar.closest('.feed-item').querySelector('video'),r=bar.getBoundingClientRect();if(v?.duration){v.currentTime=Math.min(1,Math.max(0,(e.clientX-r.left)/r.width))*v.duration;feedTime(v);}return;}if(e.target.closest('.feed-next')){list.scrollBy({top:list.clientHeight,behavior:'smooth'});return;}const v=e.target.closest('.feed-media video');if(v){if(v.paused)v.play().catch(()=>{});else v.pause();}});
   feedEl.addEventListener('keydown',e=>{if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();list.scrollBy({top:(e.key==='ArrowDown'?1:-1)*list.clientHeight,behavior:'smooth'});}});
   feedEl.addEventListener('close',()=>{feedEl.querySelectorAll('video').forEach(v=>v.pause());document.body.classList.remove('feed-open');if(feedBack){feedBack=false;history.back();}});
   addEventListener('popstate',()=>{if(feedEl.open){feedBack=false;feedClose();}});
  }
  const list=feedEl.querySelector('.feed-list');
  const arrowSvg='<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
  list.innerHTML=items.map((m,k)=>{
   const video=videoSrc(m.video),label=m.label||title;
   return '<section class="feed-item'+(m.cutout===true?' is-cutout':'')+'"><div class="feed-media">'+(video?'<video muted loop playsinline preload="'+(k===start?'auto':'metadata')+'" poster="'+esc(m.src)+'" aria-label="'+esc(label)+'"><source src="'+esc(video)+'" type="video/mp4"></video><div class="feed-progress" role="slider" aria-label="مدة الفيديو" tabindex="0"><i></i></div><span class="feed-time" dir="ltr"></span>':img(m,label,{eager:Math.abs(k-start)<2,sizes:'(max-width: 767px) 100vw, 480px'}))+'</div>'+
    '<div class="feed-caption">'+(k<items.length-1?'<button type="button" class="feed-next" aria-label="المثال التالي">'+arrowSvg+'</button>':'')+(title?'<b>'+esc(title)+'</b>':'')+(label&&label!==title?'<p>'+esc(label)+'</p>':'')+(href?'<a class="btn primary" href="'+esc(href)+'">'+esc(cta)+'</a>':'')+'</div></section>';
  }).join('');
  document.body.classList.add('feed-open');
  feedEl.showModal();feedSoundLabel();
  if(!feedBack){history.pushState({feed:1},'',location.href);feedBack=true;}
  list.scrollTop=start*list.clientHeight;feedPlay();
  requestAnimationFrame(()=>{if(Math.round(list.scrollTop/(list.clientHeight||1))!==start){list.scrollTop=start*list.clientHeight;feedPlay();}list.focus({preventScroll:true});});
  feedEl.querySelector('.feed-hint')?.remove();
  let seen=false;try{seen=localStorage.getItem('kiwiFeedHint')==='1';}catch{}
  if(!seen&&items.length>1&&items.length-1>start){
   const hint=document.createElement('div');hint.className='feed-hint';hint.setAttribute('aria-hidden','true');
   const ns='http://www.w3.org/2000/svg',svg=document.createElementNS(ns,'svg');
   Object.entries({class:'feed-hint-arrow',viewBox:'0 0 24 24',width:44,height:44,fill:'none',stroke:'currentColor','stroke-width':2.6,'stroke-linecap':'round','stroke-linejoin':'round'}).forEach(([k,v])=>svg.setAttribute(k,v));
   ['M6 3l6 6 6-6','M6 10l6 6 6-6'].forEach((dd,k)=>{const path=document.createElementNS(ns,'path');path.setAttribute('d',dd);if(k)path.setAttribute('opacity','.45');svg.append(path);});
   const text=document.createElement('span');text.textContent='مرّر لتحت لتشوف المثال التالي';hint.append(svg,text);
   feedEl.append(hint);
   const done=()=>{hint.classList.add('is-gone');setTimeout(()=>hint.remove(),400);list.removeEventListener('scroll',done);try{localStorage.setItem('kiwiFeedHint','1');}catch{}};
   list.addEventListener('scroll',done,{passive:true,once:true});setTimeout(done,4500);
  }
 }
 return {esc,present,slug,imageSrc,videoSrc,load,empty,caseHref,gallery,img,media,beforeAfter,feed};
})();
