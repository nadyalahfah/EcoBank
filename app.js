const API = new URL('api/', window.location.href).href.replace(/\/$/, '');

function authHeaders() {
  return {
    'Content-Type': 'application/json',
    'Authorization': 'Bearer ' + (localStorage.getItem('token') || '')
  };
}

async function apiFetch(path, opts = {}) {
  try {
    const r = await fetch(API + path, {
      ...opts,
      headers: { ...authHeaders(), ...(opts.headers || {}) }
    });
    
    const ct = r.headers.get('content-type') || '';
    const data = ct.includes('application/json') ? await r.json() : await r.text();
    const renewedToken = r.headers.get('X-Auth-Token');
    if (renewedToken) localStorage.setItem('token', renewedToken);
    if (r.status === 401 && !path.includes('/auth/login.php') && localStorage.getItem('token')) {
      toast(data.error || 'Sesi Anda telah berakhir. Silakan masuk kembali.', 'error');
      setTimeout(logout, 1800);
      return data;
    }
    return data;
  } catch (err) {
    console.error("Fetch Error:", err);
    return { error: 'Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.' };
  }
}

function logout() { 
  localStorage.clear(); 
  window.location.href = 'login.html'; 
}
function getUser() { 
  try { return JSON.parse(localStorage.getItem('user') || 'null'); } 
  catch { return null; } 
}
function checkAuth() {
  if (!localStorage.getItem('token')) window.location.href = 'login.html';
}

function fmtRp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); }
function fmtDate(d) { 
  if(!d) return '-';
  return new Date(d).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }); 
}

function toast(msg, type = 'success') {
  const div = document.createElement('div');
  div.className = `fixed bottom-5 right-5 p-4 rounded-xl shadow-2xl text-white font-bold z-50 transition-all duration-300 transform translate-y-10 opacity-0 flex items-center gap-3 ${type === 'success' ? 'bg-brand-500' : 'bg-red-500'}`;
  div.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} text-xl"></i> ${msg}`;
  document.body.appendChild(div);
  setTimeout(() => div.classList.remove('translate-y-10', 'opacity-0'), 100);
  setTimeout(() => {
    div.classList.add('translate-y-10', 'opacity-0');
    setTimeout(() => div.remove(), 300);
  }, 3000);
}
