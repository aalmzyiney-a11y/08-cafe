
// منطق الموقع العام: هيرو قوسي، مشروبات قابلة للسحب، بحث، واختياراتك
(function(){
"use strict";
const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
function swipe(el, onNext, onPrev){
  let x=null,y=null;
  el.addEventListener('touchstart',e=>{x=e.touches[0].clientX;y=e.touches[0].clientY;},{passive:true});
  el.addEventListener('touchend',e=>{
    if(x===null) return;
    const dx=e.changedTouches[0].clientX-x, dy=e.changedTouches[0].clientY-y;
    // تجاهل الحركات العمودية حتى يبقى تمرير الصفحة طبيعيًا
    if(Math.abs(dx)>45 && Math.abs(dx)>Math.abs(dy)*1.4){ dx<0?onNext():onPrev(); }
    x=y=null;
  },{passive:true});
}
/* الهيرو القوسي: ثلاث خانات ظاهرة وباقي الطبقات خارج القوس */
const hero=document.querySelector('[data-hero]');
if(hero){
  const items=[...hero.querySelectorAll('[data-hero-item]')];
  const dots=[...hero.querySelectorAll('[data-hero-dot]')];
  const title=hero.querySelector('[data-hero-title]'), price=hero.querySelector('[data-hero-price]');
  const wipe=hero.querySelector('.hero-wipe');
  let idx=0, timer=null, paused=reduced;
  function render(dir){
    const n=items.length;
    items.forEach((el,i)=>{
      el.classList.remove('slot-center','slot-right','slot-left');
      if(i===idx) el.classList.add('slot-center');
      else if(i===(idx+1)%n) el.classList.add('slot-left');
      else if(i===(idx-1+n)%n) el.classList.add('slot-right');
    });
    dots.forEach((d,i)=>d.classList.toggle('active',i===idx));
    const cur=items[idx];
    // عنوان ينزلق عموديًا داخل قناع دون إعادة تدفق
    title.classList.add('out');
    setTimeout(()=>{title.textContent=cur.dataset.title;price.textContent=cur.dataset.price;title.classList.remove('out');},reduced?0:330);
    // مسح دائري بلون الشريحة التالية من أسفل المنتصف
    wipe.style.background=cur.dataset.tone;
    wipe.classList.remove('go'); void wipe.offsetWidth; wipe.classList.add('go');
    setTimeout(()=>{hero.style.background=cur.dataset.tone;},reduced?0:620);
  }
  function go(step){ idx=(idx+step+items.length)%items.length; render(step); restart(); }
  function restart(){ clearInterval(timer); if(!paused) timer=setInterval(()=>go(1),4600); }
  hero.querySelector('[data-hero-next]').addEventListener('click',()=>go(1));
  hero.querySelector('[data-hero-prev]').addEventListener('click',()=>go(-1));
  dots.forEach((d,i)=>d.addEventListener('click',()=>{idx=i;render(1);restart();}));
  const pauseBtn=hero.querySelector('[data-hero-pause]');
  pauseBtn.textContent=paused?'تشغيل':'إيقاف';
  pauseBtn.addEventListener('click',()=>{paused=!paused;pauseBtn.textContent=paused?'تشغيل':'إيقاف';restart();});
  hero.addEventListener('focusin',()=>clearInterval(timer));
  hero.addEventListener('focusout',restart);
  hero.addEventListener('keydown',e=>{ if(e.key==='ArrowLeft')go(1); if(e.key==='ArrowRight')go(-1); });
  swipe(hero,()=>go(1),()=>go(-1));
  title.textContent=items[0].dataset.title; price.textContent=items[0].dataset.price; render(1); restart();
}
/* قسم المشروبات: سحب بالاتجاهين مع مزامنة الاسم والسعر والخلفية */
const drinks=document.querySelector('[data-drinks]');
if(drinks){
  const slides=[...drinks.querySelectorAll('[data-drink]')];
  const sels=[...drinks.querySelectorAll('[data-drink-dot]')];
  let idx=0;
  function render(){
    slides.forEach((s,i)=>s.classList.toggle('active',i===idx));
    sels.forEach((s,i)=>s.classList.toggle('active',i===idx));
    drinks.style.background=slides[idx].dataset.tone;
  }
  function go(step){ idx=(idx+step+slides.length)%slides.length; render(); }
  drinks.querySelector('[data-drink-next]').addEventListener('click',()=>go(1));
  drinks.querySelector('[data-drink-prev]').addEventListener('click',()=>go(-1));
  sels.forEach((s,i)=>s.addEventListener('click',()=>{idx=i;render();}));
  drinks.addEventListener('keydown',e=>{ if(e.key==='ArrowLeft')go(1); if(e.key==='ArrowRight')go(-1); });
  swipe(drinks,()=>go(1),()=>go(-1));
  render();
}
/* ظهور الأقسام المميزة مرة واحدة عند دخولها الشاشة */
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}}),{threshold:.15});
document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
/* بحث المنيو بالعربية داخل الأصناف المعروضة من قاعدة البيانات */
const search=document.getElementById('menuSearch');
if(search){
  search.addEventListener('input',()=>{
    const q=search.value.trim(); let visible=0;
    document.querySelectorAll('.item').forEach(item=>{
      const show=!q||item.dataset.search.includes(q);
      item.style.display=show?'':'none'; if(show)visible++;
    });
    document.querySelectorAll('.cat').forEach(cat=>{
      const any=[...cat.querySelectorAll('.item')].some(i=>i.style.display!=='none');
      cat.style.display=any?'':'none';
    });
    document.getElementById('noResults').hidden=visible!==0;
  });
}
/* اختياراتك: سلة محلية بالكميات والمجموع الفرعي */
const cart=new Map();
const picker=document.getElementById('picker'), pickerItems=document.getElementById('pickerItems');
function renderCart(){
  const count=[...cart.values()].reduce((a,i)=>a+i.qty,0);
  document.getElementById('cartCount').textContent=count;
  if(!cart.size){ pickerItems.innerHTML='<p>لسا ما اخترت شي. أضف من المنيو.</p>'; }
  else{
    pickerItems.innerHTML=[...cart.entries()].map(([key,i])=>`
      <div class="pick-row"><span>${i.name}${i.variant?' — '+i.variant:''}<br><small>${i.price===null?'السعر غير مذكور':i.price}</small></span>
      <span class="qty"><button type="button" data-dec="${key}" aria-label="إنقاص">−</button>${i.qty}<button type="button" data-inc="${key}" aria-label="زيادة">+</button></span></div>`).join('');
  }
  const subtotal=[...cart.values()].reduce((a,i)=>a+(i.price===null?0:i.price*i.qty),0);
  document.getElementById('subtotal').textContent=Number.isInteger(subtotal)?subtotal:subtotal.toFixed(2);
  pickerItems.querySelectorAll('[data-inc]').forEach(b=>b.addEventListener('click',()=>{cart.get(b.dataset.inc).qty++;renderCart();}));
  pickerItems.querySelectorAll('[data-dec]').forEach(b=>b.addEventListener('click',()=>{
    const it=cart.get(b.dataset.dec); it.qty--; if(it.qty<1)cart.delete(b.dataset.dec); renderCart();
  }));
}
document.querySelectorAll('[data-add]').forEach(btn=>btn.addEventListener('click',()=>{
  const sel=document.querySelector(`[data-variant-for="${btn.dataset.id}"]`);
  const variant=sel?sel.value:null;
  const raw=sel?sel.selectedOptions[0].dataset.price:btn.dataset.price;
  const price=(raw===''||raw===undefined)?null:parseFloat(raw);
  const key=btn.dataset.id+'|'+(variant||'');
  if(cart.has(key)) cart.get(key).qty++;
  else cart.set(key,{name:btn.dataset.name,variant,price,qty:1});
  picker.hidden=false; renderCart();
}));
document.getElementById('openPicker').addEventListener('click',()=>{picker.hidden=!picker.hidden;});
document.getElementById('closePicker').addEventListener('click',()=>{picker.hidden=true;});
renderCart();
})();
