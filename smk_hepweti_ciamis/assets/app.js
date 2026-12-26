document.addEventListener('DOMContentLoaded',()=>{document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm))e.preventDefault()}));});
document.addEventListener('click',event=>{
  const toggle=event.target.closest('[data-password-toggle]');
  if(!toggle)return;
  const input=document.getElementById(toggle.getAttribute('aria-controls'));
  if(!(input instanceof HTMLInputElement))return;
  const showPassword=input.type==='password';
  input.type=showPassword?'text':'password';
  toggle.setAttribute('aria-pressed',String(showPassword));
  toggle.setAttribute('aria-label',showPassword?'Sembunyikan password':'Tampilkan password');
  const icon=toggle.querySelector('i');
  if(icon){
    icon.classList.toggle('bi-eye',showPassword);
    icon.classList.toggle('bi-eye-slash',!showPassword);
  }
});
document.addEventListener('DOMContentLoaded',function(){
  if(document.querySelector('.login-screen'))return;
  var b=document.createElement('button');
  b.id='btn-sidebar';b.innerHTML='&#9776;';b.title='Sembunyikan / tampilkan menu';
  b.onclick=function(){document.body.classList.toggle('sidebar-hidden')};
  document.body.appendChild(b);
});

(function(){
  if(document.getElementById('btn-sidebar'))return;
  var b=document.createElement('button');
  b.id='btn-sidebar';b.innerHTML='&#9776;';b.title='Sembunyikan / tampilkan menu';
  b.onclick=function(){document.body.classList.toggle('sidebar-hidden')};
  document.body.appendChild(b);
})();

var cekTombol=setInterval(function(){
  if(!document.body)return;
  if(document.getElementById('btn-sidebar')){clearInterval(cekTombol);return;}
  var b=document.createElement('button');
  b.id='btn-sidebar';b.innerHTML='&#9776;';
  b.onclick=function(){document.body.classList.toggle('sidebar-hidden')};
  document.body.appendChild(b);
  clearInterval(cekTombol);
},300);
