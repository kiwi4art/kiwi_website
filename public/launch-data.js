'use strict';
const LaunchData=(()=>{
 const esc=(s='')=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
 const present=v=>typeof v==='string'&&!!v.trim()&&!/^بانتظار(?:\s|$)/.test(v.trim());
 const slug=key=>/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(key||'')?key:'';
 const imageSrc=v=>typeof v==='string'&&/^\/(?:storage\/portfolio\/(?:[a-z0-9_-]+\/)*|media\/(?:proof\/)?)[a-z0-9_-]+\.webp$/i.test(v)?v:'';
 const empty=()=>({projects:[],categories:[],clients:[],packs:[],stats:[],featuredId:null});
 // Placeholder colour (#rrggbb only), shown until an image arrives. PH when the API does not know it.
 const PH='#ece9df';
 const hex=v=>typeof v==='string'&&/^#[0-9a-f]{6}$/i.test(v)?v.toLowerCase():'';
 const color=v=>hex(typeof v==='string'?v:v?.color)||PH;
 const int=(v,max)=>Number.isSafeInteger(v)&&v>0&&v<=max?v:0;
 // Slow link: Data Saver on, or the browser estimates 3G or worse. Then: smaller images, no video autoplay, stricter lazy loading.
 const slowNet=()=>{const c=navigator.connection;return !!c&&(c.saveData===true||/^(?:slow-2g|2g|3g)$/.test(c.effectiveType||''));};
 const cleanMedia=m=>{
  const o={...m};
  for(const[k,ok]of[['color',hex(m.color)],['videoBytes',int(m.videoBytes,2**40)],['width',int(m.width,20000)],['height',int(m.height,20000)]]){if(ok)o[k]=ok;else delete o[k];}
  return o;
 };
 const cleanProject=p=>{
  const o={...p,coverColor:hex(p.coverColor),gallery:Array.isArray(p.gallery)?p.gallery.filter(m=>m&&typeof m==='object').map(cleanMedia):[]};
  if(p.caseStudy&&typeof p.caseStudy==='object'&&Array.isArray(p.caseStudy.sections))o.caseStudy={...p.caseStudy,sections:p.caseStudy.sections.map(x=>x&&typeof x==='object'?{...x,colors:(Array.isArray(x.colors)?x.colors:[]).map(hex)}:x)};
  return o;
 };
 const publicShape=v=>{
  const data=empty();
  if(!v||typeof v!=='object')return data;
  for(const k of ['categories','clients','packs','stats'])data[k]=Array.isArray(v[k])?v[k].filter(x=>x&&typeof x==='object'):[];
  data.categories=data.categories.filter(c=>slug(c.id)&&present(c.name));
  data.projects=Array.isArray(v.projects)?v.projects.filter(p=>p?.published===true&&slug(p.slug||p.id)&&present(p.title)&&data.categories.some(c=>c.id===p.category)).map(cleanProject):[];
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
  // Video projects: the feed is videos only, so it never opens on a still (the cover is already on the card).
  const v=p?.category==='social'?g.filter(x=>x.video):[];
  if(v.length)return v;
  if(g.length)return g;
  const src=imageSrc(p?.cover);
  return src?[{src,label:p.title,...(hex(p.coverColor)?{color:hex(p.coverColor)}:{})}]:[];
 };
 const variants=v=>(Array.isArray(v)?v.map((x)=>[x?.src,Number(x?.width)]) :
   typeof v==='string'?v.split(',').map(x=>{const a=x.trim().match(/^(\S+)\s+(\d{2,4})w$/);return a?[a[1],Number(a[2])]:[];}):[])
  .filter(([s,w])=>imageSrc(s)&&Number.isInteger(w)&&w>=80&&w<=4000);
 // max: drop variants wider than max px (falls back to all when none is small enough).
 function srcset(v,max=0){
  let list=variants(v);
  if(max){const small=list.filter(([,w])=>w<=max);if(small.length)list=small;}
  return list.map(([s,w])=>s+' '+w+'w').join(', ');
 }
 // Largest variant not wider than max, as a plain URL (video posters, src fallback).
 function pick(m,max=960){
  const list=variants(m?.srcset).filter(([,w])=>w<=max).sort((a,b)=>b[1]-a[1]);
  return list[0]?.[0]||imageSrc(m?.src);
 }
 const BLANK='data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
 /* img(m,alt,opts): m = gallery item {src,srcset,color?,width?,height?}.
    opts.color overrides m.color; opts.max caps srcset width (default 960 on a slow link);
    opts.defer=false keeps native lazy loading even on a slow link; opts.dimensions=true adds width/height from m
    (only where CSS sets height:auto or a fixed box, else the height attribute wins over aspect-ratio). The <img> carries its colour as an inline
    background and data-loading until it loads (inside .kw-ph it fades in; see theme-base.css). */
 function img(m,alt='',{eager=false,sizes='(max-width: 767px) 92vw, 680px',attributes='',color:c,max,defer=true,dimensions=false}={}){
  const src=imageSrc(m?.src);if(!src)return '';
  const slow=slowNet(),cap=max??(slow?960:0);
  const set=srcset(m.srcset,cap),first=cap?pick(m,cap):src;
  const bg=hex(c)||hex(m.color)||PH;
  const style=/\bstyle\s*=/i.test(attributes)?'':' style="background-color:'+bg+'"';
  const w=int(m.width,20000),h=int(m.height,20000);
  const dims=dimensions&&w&&h&&!/\b(?:width|height)\s*=/i.test(attributes)?' width="'+w+'" height="'+h+'"':'';
  // On a slow link Chrome's native lazy loading starts 2500-8000px early, so off-screen images wait for an observer instead.
  const late=slow&&!eager&&defer&&'IntersectionObserver' in window;
  return '<img '+(late?'src="'+BLANK+'" data-src="'+esc(first)+'"'+(set?' data-srcset="'+esc(set)+'"':''):'src="'+esc(first)+'"'+(set?' srcset="'+esc(set)+'"':''))+(set?' sizes="'+esc(sizes)+'"':'')+' alt="'+esc(alt)+'" '+(eager?'loading="eager" fetchpriority="high"':'loading="lazy"')+' decoding="async" data-loading'+style+dims+' '+attributes+'>';
 }
 /* coverSet(project, sizes|opts): LCP-friendly cover. Wrapper .kw-ph with --ph set to the cover colour, eager img,
    srcset limited to 480/960. opts: {sizes, alt, eager=true, className, attributes}. Returns '' without a cover. */
 function coverSet(p,o={}){
  if(typeof o==='string')o={sizes:o};
  const g=gallery(p)[0];if(!g)return '';
  const c=hex(g.color)||hex(p?.coverColor)||PH;
  const cls=String(o.className||'').replace(/[^a-z0-9 _-]/gi,'').trim();
  return '<div class="kw-ph'+(cls?' '+cls:'')+'" style="--ph:'+c+'">'+img({...g,color:c},o.alt??p?.title??'',{eager:o.eager!==false,sizes:o.sizes||'(max-width: 767px) 92vw, 600px',attributes:o.attributes||'',max:960})+'</div>';
 }
 // Loading state: one capture listener for every image the site renders.
 let lazyIO=null;
 const reveal=i=>{if(i.dataset.srcset){i.srcset=i.dataset.srcset;delete i.dataset.srcset;}i.src=i.dataset.src;delete i.dataset.src;};
 function settle(i){
  if(i.dataset.src){
   if(!lazyIO)lazyIO=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){lazyIO.unobserve(e.target);reveal(e.target);}}),{rootMargin:'600px 0px'});
   lazyIO.observe(i);return;
  }
  if(!i.hasAttribute('data-loading'))return;
  i.removeAttribute('data-loading');i.style.removeProperty('background-color');
 }
 document.addEventListener('load',e=>{if(e.target?.tagName==='IMG')settle(e.target);},true);
 document.addEventListener('error',e=>{const i=e.target;if(i?.tagName==='IMG'&&!i.dataset.src)i.removeAttribute('data-loading');},true);
 // For images inserted after they already loaded (cache) or rendered before this script ran.
 function settleAll(root=document){root.querySelectorAll?.('img[data-loading]').forEach(i=>{if(i.complete&&i.naturalWidth)settle(i);});}
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',()=>settleAll());else settleAll();
 const videoSrc=v=>typeof v==='string'&&/^\/storage\/portfolio\/videos\/[a-f0-9-]{36}\.mp4$/i.test(v)?v:'';
 function media(m,alt='',opts={}){
  const video=videoSrc(m?.video), poster=imageSrc(m?.src);
  if(!video)return img(m,alt,opts);
  return '<video class="media-video" controls playsinline preload="none"'+(poster?' poster="'+esc(pick(m,slowNet()?480:960))+'"':'')+' aria-label="'+esc(alt)+'"><source src="'+esc(video)+'" type="video/mp4"></video>';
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
  const lite=slowNet();
  list.querySelectorAll('.feed-item').forEach((it,k)=>{
   const v=it.querySelector('video');if(!v)return;
   // Posters only for this slide and its neighbours; video data only for the slide on screen.
   if(Math.abs(k-i)<=1&&v.dataset.poster){v.poster=v.dataset.poster;delete v.dataset.poster;}
   const ask=lite&&!it.dataset.go,btn=it.querySelector('.feed-play');if(btn)btn.hidden=!ask;
   if(k===i&&!ask)feedStart(v);else v.pause();
  });
  const n=feedEl.querySelector('.feed-count');if(n)n.textContent=(i+1)+' / '+list.children.length;
  feedEl.querySelector('.feed-sound').hidden=!list.children[i]?.querySelector('video');
 }
 function feedStart(v){
  v.muted=muted;v.preload='auto';
  v.play().catch(()=>{if(!v.muted){muted=true;v.muted=true;feedSoundLabel();v.play().catch(()=>{});}});
 }
 const size=b=>b>=1048576?(b/1048576).toFixed(1)+' MB':Math.max(1,Math.round(b/1024))+' KB';
 const clock=s=>{s=Math.max(0,Math.floor(s||0));return Math.floor(s/60)+':'+String(s%60).padStart(2,'0');};
 function feedTime(v){const it=v.closest('.feed-item');if(!it)return;const d=v.duration||0,bar=it.querySelector('.feed-progress i'),t=it.querySelector('.feed-time');if(bar)bar.style.width=(d?Math.min(100,v.currentTime/d*100):0)+'%';if(t)t.textContent=d?clock(v.currentTime)+' / '+clock(d):'';}
 function feedSoundLabel(){const b=feedEl?.querySelector('.feed-sound');if(b){b.textContent=muted?'تشغيل الصوت':'كتم الصوت';b.setAttribute('aria-pressed',String(!muted));}}
 function feedClose(){if(!feedEl?.open)return;feedEl.querySelectorAll('video').forEach(v=>v.pause());feedEl.close();}
 function feed(items,start=0,{title='',href='',cta='اطلب تصميم مشابه'}={}){
  items=items.filter(m=>imageSrc(m?.src));if(!items.length)return;
  if(!feedEl){
   feedEl=document.createElement('dialog');feedEl.className='feed';feedEl.setAttribute('aria-label','معرض الأعمال');
   feedEl.innerHTML='<div class="feed-bar"><span class="feed-count" dir="ltr" aria-live="polite"></span><button type="button" class="feed-sound" aria-pressed="false">تشغيل الصوت</button><button type="button" class="feed-close" aria-label="إغلاق">✕</button></div><div class="feed-list" tabindex="0"></div>';
   document.body.append(feedEl);
   const list=feedEl.querySelector('.feed-list');
   let t;list.addEventListener('scroll',()=>{clearTimeout(t);t=setTimeout(feedPlay,90);},{passive:true});
   feedEl.querySelector('.feed-close').addEventListener('click',feedClose);
   feedEl.querySelector('.feed-sound').addEventListener('click',()=>{muted=!muted;feedSoundLabel();feedPlay();});
   list.addEventListener('timeupdate',e=>{if(e.target.tagName==='VIDEO')feedTime(e.target);},true);
   list.addEventListener('loadedmetadata',e=>{if(e.target.tagName==='VIDEO')feedTime(e.target);},true);
   // Playing a video (play button or tap on the poster) marks it chosen, so it is not held back again.
   list.addEventListener('play',e=>{const it=e.target.closest?.('.feed-item');if(it){it.dataset.go='1';const b=it.querySelector('.feed-play');if(b)b.hidden=true;}},true);
   list.addEventListener('click',e=>{const go=e.target.closest('.feed-play');if(go){const it=go.closest('.feed-item'),v=it.querySelector('video');it.dataset.go='1';go.hidden=true;if(v){if(v.dataset.poster){v.poster=v.dataset.poster;delete v.dataset.poster;}feedStart(v);}feedEl.querySelector('.feed-sound').hidden=false;return;}const bar=e.target.closest('.feed-progress');if(bar){const v=bar.closest('.feed-item').querySelector('video'),r=bar.getBoundingClientRect();if(v?.duration){v.currentTime=Math.min(1,Math.max(0,(e.clientX-r.left)/r.width))*v.duration;feedTime(v);}return;}if(e.target.closest('.feed-next')){list.scrollBy({top:list.clientHeight,behavior:'smooth'});return;}const v=e.target.closest('.feed-media video');if(v){if(v.paused)v.play().catch(()=>{});else v.pause();}});
   feedEl.addEventListener('keydown',e=>{if(e.key==='ArrowDown'||e.key==='ArrowUp'){e.preventDefault();list.scrollBy({top:(e.key==='ArrowDown'?1:-1)*list.clientHeight,behavior:'smooth'});}});
   feedEl.addEventListener('close',()=>{feedEl.querySelectorAll('video').forEach(v=>v.pause());document.body.classList.remove('feed-open');if(feedBack){feedBack=false;history.back();}});
   addEventListener('popstate',()=>{if(feedEl.open){feedBack=false;feedClose();}});
  }
  const list=feedEl.querySelector('.feed-list'),lite=slowNet();
  const arrowSvg='<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
  list.innerHTML=items.map((m,k)=>{
   const video=videoSrc(m.video),label=m.label||title,poster=pick(m,lite?480:960),near=Math.abs(k-start)<=1,vb=int(m.videoBytes,2**40);
   return '<section class="feed-item'+(m.cutout===true?' is-cutout':'')+'"><div class="feed-media">'+(video?'<video muted loop playsinline preload="none" '+(near?'':'data-')+'poster="'+esc(poster)+'" aria-label="'+esc(label)+'"><source src="'+esc(video)+'" type="video/mp4"></video><button type="button" class="feed-play"'+(lite?'':' hidden')+'><span aria-hidden="true">▶</span> شغّل الفيديو'+(vb?' <small dir="ltr">'+size(vb)+'</small>':'')+'</button><div class="feed-progress" role="slider" aria-label="مدة الفيديو" tabindex="0"><i></i></div><span class="feed-time" dir="ltr"></span>':img(m,label,{eager:Math.abs(k-start)<2,sizes:'(max-width: 767px) 100vw, 480px',defer:false}))+'</div>'+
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
 return {esc,present,slug,imageSrc,videoSrc,load,empty,caseHref,gallery,img,media,beforeAfter,feed,color,coverSet,srcset,pick,slowNet,settle:settleAll};
})();
