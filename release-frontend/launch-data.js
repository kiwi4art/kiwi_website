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
 return {esc,present,slug,imageSrc,videoSrc,load,empty,caseHref,gallery,img,media,beforeAfter};
})();
