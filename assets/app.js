document.addEventListener('DOMContentLoaded',()=>{
  if(window.lucide) lucide.createIcons();
  const body=document.body, saved=localStorage.getItem('nexa-theme');
  if(saved==='dark') body.classList.add('dark');
  document.getElementById('themeToggle')?.addEventListener('click',()=>{
    body.classList.toggle('dark'); localStorage.setItem('nexa-theme',body.classList.contains('dark')?'dark':'light');
  });
  document.getElementById('menuToggle')?.addEventListener('click',()=>document.getElementById('sidebar')?.classList.toggle('open'));
  document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',ev=>{
    if(!confirm(el.dataset.confirm||'Are you sure?')) ev.preventDefault();
  }));
  document.querySelectorAll('[data-toast]').forEach(el=>el.addEventListener('click',()=>{
    const t=document.getElementById('toast'); if(t){t.textContent=el.dataset.toast;t.classList.add('show');setTimeout(()=>t.classList.remove('show'),2600);}
  }));
  document.querySelectorAll('[data-filter]').forEach(input=>input.addEventListener('input',()=>{
    const table=document.querySelector(input.dataset.filter); if(!table)return;
    const q=input.value.toLowerCase();table.querySelectorAll('tbody tr').forEach(row=>row.style.display=row.innerText.toLowerCase().includes(q)?'':'none');
  }));
});
