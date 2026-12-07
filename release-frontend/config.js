'use strict';
/* Default for this private deployment. The dashboard switch is browser-local. */
const KiwiConfig=(()=>{
 const PREVIEW_MODE=false;
 const HERO_VARIANT='shelf';
 const phone='+971 52 525 6140';
 const digits=phone.replace(/\D/g,'');
 function isPreview(){return PREVIEW_MODE;}
 function apply(){
  document.documentElement.dataset.previewMode=String(isPreview());
  document.querySelectorAll('[data-company-phone]').forEach(el=>{el.textContent=phone;el.href='tel:+'+digits;});
 }

 return {isPreview,apply,heroVariant:HERO_VARIANT,whatsapp:'https://wa.me/'+digits};
})();
document.documentElement.dataset.previewMode=String(KiwiConfig.isPreview());
document.documentElement.dataset.heroVariant=KiwiConfig.heroVariant;
document.addEventListener('DOMContentLoaded',()=>{
 KiwiConfig.apply();
 document.querySelectorAll('[data-year]').forEach(el=>{el.textContent=String(new Date().getFullYear());});
 document.querySelectorAll('[data-whatsapp]:not([href])').forEach(el=>{el.href=KiwiConfig.whatsapp+(el.dataset.whatsappMessage?'?text='+encodeURIComponent(el.dataset.whatsappMessage):'');});
});
