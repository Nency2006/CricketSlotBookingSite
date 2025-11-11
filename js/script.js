
function filterBoxes() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  document.querySelectorAll('.card-box').forEach(card=>{
    const name = card.dataset.name.toLowerCase();
    const loc = card.dataset.location.toLowerCase();
    const show = name.includes(q) || loc.includes(q);
    card.style.display = show ? '' : 'none';
  });
}
function validateRegister(){
  const fn = document.getElementById('full_name').value.trim();
  const email = document.getElementById('email').value.trim();
  const mobile = document.getElementById('mobile').value.trim();
  const p = document.getElementById('password').value;
  const cp = document.getElementById('confirm_password').value;
  if(fn.length<3){alert('Enter full name');return false;}
  if(!/^\S+@\S+\.\S+$/.test(email)){alert('Enter valid email');return false;}
  if(!/^\d{7,15}$/.test(mobile)){alert('Enter valid mobile');return false;}
  if(p.length<6){alert('Password min 6 chars');return false;}
  if(p!==cp){alert('Passwords do not match');return false;}
  return true;
}
function validateLogin(){
  const email=document.getElementById('login_email').value.trim();
  const p=document.getElementById('login_password').value;
  if(!/^\S+@\S+\.\S+$/.test(email)){alert('Enter valid email');return false;}
  if(!p){alert('Enter password');return false;}
  return true;
}




