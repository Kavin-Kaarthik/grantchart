(function(){
  const btn = document.getElementById('themeBtn');
  if(btn){
    btn.addEventListener('click',()=>{
      const cur=document.documentElement.getAttribute('data-bs-theme')||'light';
      const nxt=cur==='light'?'dark':'light';
      document.documentElement.setAttribute('data-bs-theme',nxt);
      document.cookie='gm_theme='+nxt+';path=/;max-age=31536000';
    });
  }
  document.querySelectorAll('[data-confirm]').forEach(el=>{
    el.addEventListener('click',e=>{ if(!confirm(el.dataset.confirm)) e.preventDefault(); });
  });
  document.querySelectorAll('[data-countdown]').forEach(el=>{
    const t=new Date(el.dataset.countdown).getTime();
    const tick=()=>{ const d=t-Date.now(); if(d<0){el.textContent='Deadline passed';return;}
      const dd=Math.floor(d/86400000), hh=Math.floor(d%86400000/3600000);
      el.textContent=dd+'d '+hh+'h left'; };
    tick(); setInterval(tick,60000);
  });
  // Simple form validation
  document.querySelectorAll('form[data-validate]').forEach(f=>{
    f.addEventListener('submit',e=>{
      let ok=true;
      f.querySelectorAll('[required]').forEach(i=>{ if(!i.value.trim()){ok=false;i.classList.add('is-invalid');} else i.classList.remove('is-invalid');});
      const p=f.querySelector('[name=password]'), c=f.querySelector('[name=confirm]');
      if(p&&c&&p.value!==c.value){ok=false;c.classList.add('is-invalid');}
      if(p&&p.value.length<8){ok=false;p.classList.add('is-invalid');}
      const em=f.querySelector('[type=email]');
      if(em&&!/^\S+@\S+\.\S+$/.test(em.value)){ok=false;em.classList.add('is-invalid');}
      if(!ok){e.preventDefault();}
    });
  });
})();
