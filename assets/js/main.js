/* Menu ponsel, hero slider, carousel highlight, counter fakta, dan animasi entrance. Tanpa pustaka luar. */
(function(){
  var b=document.getElementById('burger'),d=document.getElementById('drawer'),c=document.getElementById('closeDrawer');
  if(!b||!d||!c)return;
  function open(o){d.hidden=!o;b.setAttribute('aria-expanded',String(o));document.body.style.overflow=o?'hidden':'';(o?c:b).focus()}
  b.addEventListener('click',function(){open(true)});c.addEventListener('click',function(){open(false)});
  d.querySelectorAll('.menu-item-has-children').forEach(function(li){
    var a=li.querySelector('a'),sub=li.querySelector('.sub-menu');
    if(!a||!sub)return;
    var t=document.createElement('button');
    t.type='button';t.className='sub-toggle';t.setAttribute('aria-expanded','false');t.setAttribute('aria-label','Submenu '+a.textContent);
    t.innerHTML='<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>';
    sub.hidden=true;li.insertBefore(t,sub);
    t.addEventListener('click',function(){sub.hidden=!sub.hidden;t.setAttribute('aria-expanded',String(!sub.hidden))});
  });
  d.querySelectorAll('a').forEach(function(a){a.addEventListener('click',function(){open(false)})});
  document.addEventListener('keydown',function(e){if(d.hidden)return;if(e.key==='Escape')return open(false);if(e.key!=='Tab')return;var f=[].filter.call(d.querySelectorAll('a,button,input'),function(e){return e.offsetParent}),x=f[0],y=f[f.length-1];if(e.shiftKey&&document.activeElement===x){e.preventDefault();y.focus()}else if(!e.shiftKey&&document.activeElement===y){e.preventDefault();x.focus()}});
})();

(function(){
  var root=document.querySelector('.hs');if(!root||!document.getElementById('hsPause'))return;
  var slides=[].slice.call(root.querySelectorAll('.hs-slide')),dots=[].slice.call(root.querySelectorAll('.hs-dots button')),pb=document.getElementById('hsPause');
  var i=0,t=null,DUR=6000,reduce=matchMedia('(prefers-reduced-motion: reduce)').matches,paused=reduce,hold=false;
  root.style.setProperty('--hs-dur',DUR+'ms');
  function go(n){
    i=(n+slides.length)%slides.length;
    slides.forEach(function(s,k){var on=k===i;s.classList.toggle('is-on',on);s.setAttribute('aria-hidden',String(!on));s.querySelectorAll('a').forEach(function(a){a.tabIndex=on?0:-1})});
    dots.forEach(function(d,k){d.setAttribute('aria-current',String(k===i))});
    tick();
  }
  function tick(){clearTimeout(t);root.classList.toggle('is-paused',paused||hold);if(!paused&&!hold)t=setTimeout(function(){go(i+1)},DUR)}
  function setPaused(p){paused=p;pb.setAttribute('aria-label',p?'Putar slide':'Jeda slide');pb.innerHTML=p?'<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M8 5.5v13l11-6.5z"/></svg>':'<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>';tick()}
  dots.forEach(function(d,k){d.addEventListener('click',function(){go(k)})});
  root.querySelectorAll('[data-dir]').forEach(function(b){b.addEventListener('click',function(){go(i+ +b.dataset.dir)})});
  pb.addEventListener('click',function(){setPaused(!paused)});
  root.addEventListener('focusin',function(){hold=true;tick()});root.addEventListener('focusout',function(){hold=false;tick()});
  var x0=null;root.addEventListener('touchstart',function(e){x0=e.touches[0].clientX},{passive:true});
  root.addEventListener('touchend',function(e){if(x0===null)return;var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>50)go(i+(dx<0?1:-1));x0=null});
  document.addEventListener('visibilitychange',function(){hold=document.hidden;tick()});
  setPaused(paused);
})();

/* Carousel Highlight: melingkar. Pindah lewat tombol, titik, klik banner samping, usap, atau panah keyboard. */
(function(){
  var root=document.getElementById('highlight');if(!root||!root.querySelector('.hl-ui'))return;
  var stage=root.querySelector('.hl-stage'),cards=[].slice.call(stage.children),dots=[].slice.call(root.querySelectorAll('.hl-dots button')),n=cards.length,i=0,x0=null,swiped=false;
  function go(k){
    i=(k+n)%n;
    cards.forEach(function(c,j){
      var o=(j-i+n)%n;if(o>n/2)o-=n;
      c.dataset.o=o;c.style.setProperty('--o',o);c.inert=o!==0;
      c.setAttribute('aria-label',(j+1)+' dari '+n);
    });
    dots.forEach(function(d,j){d.setAttribute('aria-current',String(j===i))});
  }
  dots.forEach(function(d,j){d.addEventListener('click',function(){go(j)})});
  root.querySelectorAll('[data-d]').forEach(function(b){b.addEventListener('click',function(){go(i+ +b.dataset.d)})});
  stage.addEventListener('click',function(e){
    if(swiped){swiped=false;e.preventDefault();return}
    var r=cards[i].getBoundingClientRect();
    if(e.clientX<r.left)go(i-1);else if(e.clientX>r.right)go(i+1);
  });
  stage.addEventListener('pointerdown',function(e){x0=e.clientX;swiped=false});
  stage.addEventListener('dragstart',function(e){e.preventDefault()});
  addEventListener('pointerup',function(e){if(x0===null)return;var dx=e.clientX-x0;x0=null;if(Math.abs(dx)>50){swiped=true;go(i+(dx<0?1:-1));setTimeout(function(){swiped=false},50)}});
  addEventListener('pointercancel',function(){x0=null});
  root.addEventListener('keydown',function(e){if(e.key==='ArrowLeft')go(i-1);if(e.key==='ArrowRight')go(i+1)});
  go(0);
})();

/* Counter fakta: menghitung sekali saat terlihat. Tanpa JS atau dengan reduced motion, angka akhir langsung tampil. */
(function(){
  var box=document.getElementById('fakta');
  if(!box||!('IntersectionObserver' in window)||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  var nums=[].slice.call(box.querySelectorAll('[data-count]')),ul=box.querySelector('ul'),DUR=1800;
  if(!ul||!nums.length)return;
  nums.forEach(function(n){n.textContent='0'});
  var io=new IntersectionObserver(function(en){
    if(!en.some(function(e){return e.isIntersecting}))return;
    io.disconnect();
    var t0=null;
    requestAnimationFrame(function step(t){
      if(t0===null)t0=t;
      var p=Math.min((t-t0)/DUR,1),k=1-Math.pow(1-p,3);
      nums.forEach(function(n){n.textContent=Math.round(k*(Number(n.dataset.count)||0))});
      if(p<1)requestAnimationFrame(step);
    });
  },{threshold:.4});
  io.observe(ul);
})();

/* Templat Tab: tiap judul H2 menjadi tombol tab. */
(function(){
  document.querySelectorAll('.tabs').forEach(function(box,b){
    var panels=[].slice.call(box.querySelectorAll('.tab')).filter(function(p){return p.querySelector('h2')}),list=document.createElement('div'),tabs;
    if(panels.length<2)return;
    list.className='tab-list';list.setAttribute('role','tablist');
    tabs=panels.map(function(p,i){
      var h=p.querySelector('h2'),t=document.createElement('button');
      t.type='button';t.id='tab-'+b+'-'+i;t.textContent=h.textContent;t.setAttribute('role','tab');
      p.id=p.id||'panel-'+b+'-'+i;t.setAttribute('aria-controls',p.id);
      p.setAttribute('role','tabpanel');p.setAttribute('aria-labelledby',t.id);
      t.addEventListener('click',function(){go(i)});list.appendChild(t);return t;
    });
    function go(i,focus){tabs.forEach(function(t,k){var on=k===i;t.setAttribute('aria-selected',String(on));t.tabIndex=on?0:-1;panels[k].hidden=!on});if(focus)tabs[i].focus()}
    list.addEventListener('keydown',function(e){
      var i=tabs.indexOf(document.activeElement),n={ArrowRight:i+1,ArrowLeft:i-1,Home:0,End:tabs.length-1}[e.key];
      if(i<0||n===undefined)return;e.preventDefault();go((n+tabs.length)%tabs.length,true);
    });
    box.insertBefore(list,panels[0]);go(0);
  });
})();

/* Prospek lulusan: profesi yang dibuka mengganti foto di kiri. Buka-tutupnya sendiri memakai <details> bawaan browser. */
(function(){
  var list=document.querySelector('.careers-list');
  if(!list)return;
  var items=[].slice.call(list.children),pics=[].slice.call(document.querySelectorAll('.careers-stage>div'));
  items.forEach(function(d,i){
    d.addEventListener('toggle',function(){
      if(!d.open)return;
      items.forEach(function(o){if(o!==d)o.open=false});
      if(!pics[i]||!pics[i].firstElementChild)return;
      pics.forEach(function(p,k){p.classList.toggle('is-on',k===i);if(k===i)p.removeAttribute('aria-hidden');else p.setAttribute('aria-hidden','true')});
    });
  });
})();

/* Running text event: tombol jeda. Berhenti juga saat kursor atau fokus keyboard ada di atasnya (lewat CSS). */
(function(){
  var t=document.querySelector('.ticker'),b=t&&t.querySelector('.ticker-pause');
  if(!b)return;
  b.hidden=false;
  b.addEventListener('click',function(){
    var p=t.classList.toggle('is-paused');
    b.setAttribute('aria-pressed',String(p));
  });
})();

/* Unduhan: saring daftar dokumen saat mengetik. Tanpa JS semua dokumen tetap tampil. */
(function(){
  var box=document.querySelector('.docs-find');
  if(!box)return;
  var input=box.querySelector('input'),count=box.querySelector('.docs-count'),none=document.querySelector('.docs-none'),groups=[].slice.call(document.querySelectorAll('.docs-group'));
  if(!input)return;
  box.hidden=false;
  input.addEventListener('input',function(){
    var words=input.value.toLowerCase().split(/\s+/).filter(Boolean),total=0;
    groups.forEach(function(g){
      var h=g.querySelector('h2'),head=h?h.textContent:'',shown=0;
      g.querySelectorAll('li').forEach(function(li){
        var text=(head+' '+li.textContent).toLowerCase(),ok=words.every(function(w){return text.indexOf(w)>-1});
        li.hidden=!ok;if(ok)shown++;
      });
      g.hidden=!shown;total+=shown;
    });
    if(none)none.hidden=total>0;
    if(count)count.textContent=words.length&&total?total+' dokumen ditemukan':'';
  });
})();

/* Entrance saat digulir: fade up sekali, kartu yang masuk bersamaan muncul bergantian.
   Hanya elemen di bawah layar pertama. Tanpa JS atau dengan reduced motion, semua langsung tampil. */
(function(){
  if(!('IntersectionObserver' in window)||!Element.prototype.animate||matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  var SEL='.fade,.center-head,.row-head,.svc>a,.greet>*,.about>.photo,.about-side>*,.careers-stage,.careers-list>details,.side>li,.why-item,.cards>li,.events>li,.pmb-steps>li,.cta .wrap>*';
  var MOVE=16,DUR=800,WAIT=150,STEP=120,wait=new Map();
  var io=new IntersectionObserver(function(en){
    en.filter(function(e){return e.isIntersecting}).forEach(function(e,i){
      var a=wait.get(e.target);
      io.unobserve(e.target);wait.delete(e.target);
      if(!a)return;
      a.effect.updateTiming({delay:WAIT+Math.min(i,5)*STEP});
      a.onfinish=function(){a.cancel()};
      a.play();
    });
    // Yang terlewat karena guliran melompat langsung tampil, jadi tidak ada ruang kosong saat kembali ke atas.
    wait.forEach(function(a,el){if(el.getBoundingClientRect().bottom<0){io.unobserve(el);wait.delete(el);a.cancel()}});
  },{rootMargin:'0px 0px -6% 0px'});
  [].map.call(document.querySelectorAll(SEL),function(el){return [el,el.getBoundingClientRect().top]}).forEach(function(x){
    if(x[1]<innerHeight)return;
    var a=x[0].animate([{opacity:0,transform:'translateY('+MOVE+'px)'},{opacity:1,transform:'none'}],{duration:DUR,easing:'cubic-bezier(.2,.7,.3,1)',fill:'both'});
    a.pause();wait.set(x[0],a);io.observe(x[0]);
  });
  addEventListener('beforeprint',function(){wait.forEach(function(a){a.cancel()});wait.clear();io.disconnect()});
})();

/* Mega menu: dengan mouse terbuka saat kursor di atas menu (permintaan klien), dengan jeda kecil supaya tidak berkedip
   dan sempat turun ke panel. Sentuh dan keyboard: dibuka dengan klik/Enter. Satu panel sekaligus; klik di luar, Esc,
   atau Tab keluar menutupnya. */
(function(){
  var menu=document.querySelector('.nav .menu'),items=menu?[].slice.call(menu.querySelectorAll('li.mega')).filter(function(li){return li.querySelector('.mega-toggle')}):[];
  if(!items.length)return;
  menu.classList.add('mega-js');
  function set(li,open){li.classList.toggle('is-open',open);li.querySelector('.mega-toggle').setAttribute('aria-expanded',String(open))}
  function closeAll(keep){items.forEach(function(li){if(li!==keep&&li.classList.contains('is-open'))set(li,false)})}
  items.forEach(function(li){
    var timer,hover=false;
    li.addEventListener('pointerenter',function(e){
      if(e.pointerType!=='mouse')return;
      hover=true;clearTimeout(timer);
      timer=setTimeout(function(){closeAll(li);set(li,true)},items.some(function(o){return o.classList.contains('is-open')})?0:80);
    });
    li.addEventListener('pointerleave',function(e){
      if(e.pointerType!=='mouse')return;
      hover=false;clearTimeout(timer);
      timer=setTimeout(function(){set(li,false)},220);
    });
    // Klik mouse saat panel sudah terbuka karena hover tidak menutupnya; sentuh dan keyboard tetap buka-tutup.
    li.querySelector('.mega-toggle').addEventListener('click',function(){closeAll(li);set(li,hover?true:!li.classList.contains('is-open'))});
    // Hanya saat fokus pindah ke elemen lain (Tab); klik di bidang kosong panel tidak menutupnya.
    li.addEventListener('focusout',function(e){if(e.relatedTarget&&!li.contains(e.relatedTarget))set(li,false)});
  });
  document.addEventListener('click',function(e){if(!e.target.closest('.nav li.mega'))closeAll()});
  document.addEventListener('keydown',function(e){
    if(e.key!=='Escape')return;
    items.forEach(function(li){if(li.classList.contains('is-open')){set(li,false);li.querySelector('.mega-toggle').focus()}});
  });
  addEventListener('pageshow',function(){closeAll()}); // Tombol Kembali tidak memulihkan panel yang terbuka.
})();
