<?php
/**
 * ShopEasy - complete single-file PHP/MySQL shopping platform.
 * Customer shop, admin, seller & delivery panels, REST API and installer in ONE file.
 *   /            customer shop        ?p=admin | ?p=seller | ?p=delivery   panels
 *   ?install     one-time installer   (PHP 8.0+, MySQL/MariaDB, Apache)
 */
// ===================== SETTINGS - EDIT THESE =====================
// ---- EDIT THESE ----
const DB_HOST = 'localhost';
const DB_NAME = 'shop';
const DB_USER = 'root';
const DB_PASS = '';
const SITE_NAME = 'ShopEasy';
const UPI_ID = 'yourname@upi';             // default; admin can change it in Settings
const RAZORPAY_KEY_ID = '';                // leave empty to disable the online gateway
const RAZORPAY_KEY_SECRET = '';
// ---- Business rules ----
const FREE_SHIP_ABOVE = 500;
const SHIP_FEE = 40;
const COMMISSION_PCT = 10;                 // platform commission on seller sales
const RETURN_DAYS = 7;
const UPLOAD_DIR = __DIR__ . '/uploads/';

// ===================== STATIC ASSETS =====================
if (isset($_GET['a'])) {
    $A = [
        'style.css' => ['text/css', <<<'CSS_END'
:root{--bg:#f4f5fb;--card:#fff;--tx:#1f2430;--mut:#6b7280;--pri:#6c3cf0;--pri2:#8b5cf6;--ok:#16a34a;--bad:#dc2626;--bd:#e5e7eb;--sh:0 2px 10px rgba(30,20,80,.08);--r:14px}
[data-theme=dark]{--bg:#0f1117;--card:#1a1d27;--tx:#eceef5;--mut:#9aa1b5;--bd:#2b3042;--sh:0 2px 10px rgba(0,0,0,.4)}
*{box-sizing:border-box;-webkit-tap-highlight-color:transparent}
html,body{margin:0;background:var(--bg);color:var(--tx);font:15px/1.45 system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
a{color:inherit;text-decoration:none}img{max-width:100%}
button,input,select,textarea{font:inherit;color:inherit}
input,select,textarea{width:100%;padding:11px 12px;border:1px solid var(--bd);border-radius:10px;background:var(--card);outline:none;margin:4px 0 10px}
input:focus,select:focus,textarea:focus{border-color:var(--pri)}
input[type=checkbox],input[type=radio]{width:auto;margin:0 8px 0 0}
label{font-size:13px;color:var(--mut);display:block}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;padding:11px 18px;border:0;border-radius:12px;background:linear-gradient(135deg,var(--pri),var(--pri2));color:#fff;font-weight:600;cursor:pointer;transition:transform .12s,opacity .2s}
.btn:active{transform:scale(.96)}.btn.sec{background:var(--card);color:var(--tx);border:1px solid var(--bd)}.btn.bad{background:var(--bad)}.btn.ok{background:var(--ok)}.btn.sm{padding:6px 11px;font-size:13px;border-radius:9px}.btn.full{width:100%}.btn[disabled]{opacity:.5}
.card{background:var(--card);border-radius:var(--r);box-shadow:var(--sh);padding:14px;margin:12px 0}
.muted{color:var(--mut)}.row{display:flex;gap:10px;align-items:center}.sp{justify-content:space-between}.wrap{flex-wrap:wrap}.grow{flex:1}.tr{text-align:right}
.badge{display:inline-block;padding:2px 9px;border-radius:99px;font-size:12px;font-weight:600;background:#ede9fe;color:#5b21b6}
.badge.green{background:#dcfce7;color:#166534}.badge.red{background:#fee2e2;color:#991b1b}.badge.amber{background:#fef3c7;color:#92400e}
[data-theme=dark] .badge{background:#2e2756;color:#c4b5fd}[data-theme=dark] .badge.green{background:#12351f;color:#86efac}[data-theme=dark] .badge.red{background:#411616;color:#fca5a5}[data-theme=dark] .badge.amber{background:#3b2d0b;color:#fcd34d}
#splash{position:fixed;inset:0;z-index:99;background:linear-gradient(135deg,#6c3cf0,#a855f7);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;transition:opacity .5s}
#splash .logo{font-size:64px;animation:pop .8s ease both}#splash b{font-size:28px;letter-spacing:1px;animation:fade .9s .2s both}
@keyframes pop{0%{transform:scale(.3);opacity:0}70%{transform:scale(1.15)}100%{transform:scale(1);opacity:1}}@keyframes fade{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:none}}
#app{padding:0 14px calc(86px + env(safe-area-inset-bottom));max-width:720px;margin:0 auto;animation:fade .25s both}
.top{position:sticky;top:0;z-index:20;background:var(--bg);padding:calc(10px + env(safe-area-inset-top)) 14px 8px;max-width:720px;margin:0 auto}
.top .brand{font-weight:800;font-size:20px;background:linear-gradient(135deg,var(--pri),var(--pri2));-webkit-background-clip:text;background-clip:text;color:transparent}
.ic{position:relative;font-size:22px;background:none;border:0;cursor:pointer;padding:4px 6px}.ic i{position:absolute;top:-2px;right:-2px;background:var(--bad);color:#fff;border-radius:99px;font:700 10px/1 sans-serif;padding:3px 5px;font-style:normal}
.search{display:flex;gap:8px;margin-top:8px}.search input{margin:0;border-radius:99px;padding-left:16px}
.bnav{position:fixed;bottom:0;left:0;right:0;z-index:30;background:var(--card);border-top:1px solid var(--bd);display:flex;justify-content:space-around;padding:6px 0 calc(6px + env(safe-area-inset-bottom));box-shadow:0 -2px 12px rgba(0,0,0,.06)}
.bnav a{flex:1;text-align:center;font-size:11px;color:var(--mut);padding:4px 0;position:relative;transition:color .2s}.bnav a span{display:block;font-size:21px}.bnav a.on{color:var(--pri);font-weight:700}.bnav a i{position:absolute;top:0;left:56%;background:var(--bad);color:#fff;border-radius:99px;font:700 10px/1 sans-serif;padding:3px 5px;font-style:normal}
.hscroll{display:flex;gap:10px;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}.hscroll::-webkit-scrollbar{display:none}.hscroll>*{scroll-snap-align:start;flex:0 0 auto}
.banner{width:86vw;max-width:520px;height:150px;border-radius:var(--r);object-fit:cover}
.chip{padding:8px 15px;border-radius:99px;background:var(--card);box-shadow:var(--sh);font-size:13px;white-space:nowrap}
.grid{display:grid;grid-template-columns:repeat(2,1fr);gap:12px}
.pcard{position:relative;background:var(--card);border-radius:var(--r);box-shadow:var(--sh);overflow:hidden;transition:transform .15s}.pcard:active{transform:scale(.98)}
.pcard img{width:100%;aspect-ratio:1;object-fit:cover;background:#e5e7eb}.pn{padding:8px 10px 2px;font-size:14px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:44px}
.pp{padding:0 10px 10px}.pp s{color:var(--mut);margin:0 6px;font-size:12px}.off{color:var(--ok);font-size:12px;font-weight:600}
.heart{position:absolute;top:8px;right:8px;width:34px;height:34px;border-radius:50%;border:0;background:rgba(255,255,255,.9);color:#bbb;font-size:18px;cursor:pointer;transition:transform .2s}.heart.on{color:#ef4444;transform:scale(1.15)}
.oos{position:absolute;left:0;right:0;top:35%;text-align:center;background:rgba(0,0,0,.55);color:#fff;font-weight:700;padding:4px}
.gallery{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:8px;border-radius:var(--r)}.gallery img{width:100%;flex:0 0 100%;scroll-snap-align:center;aspect-ratio:1;object-fit:contain;background:var(--card)}
.price{font-size:24px;font-weight:800}.qty{display:inline-flex;align-items:center;border:1px solid var(--bd);border-radius:10px;overflow:hidden}.qty button{border:0;background:var(--card);width:34px;height:34px;font-size:18px;cursor:pointer}.qty span{min-width:32px;text-align:center}
.item{display:flex;gap:12px}.item img{width:78px;height:78px;object-fit:cover;border-radius:10px;background:#e5e7eb}
.steps{display:flex;margin:14px 0}.steps div{flex:1;text-align:center;font-size:10px;color:var(--mut);position:relative}.steps div:before{content:"";display:block;width:16px;height:16px;border-radius:50%;background:var(--bd);margin:0 auto 4px;position:relative;z-index:1}.steps div:after{content:"";position:absolute;top:7px;left:-50%;width:100%;height:2px;background:var(--bd)}.steps div:first-child:after{display:none}.steps .done{color:var(--tx)}.steps .done:before,.steps .done:after{background:var(--ok)}
.tabs{display:flex;background:var(--card);border-radius:12px;padding:4px;margin:14px 0}.tabs button{flex:1;border:0;background:none;padding:9px;border-radius:9px;font-weight:600;color:var(--mut)}.tabs .on{background:var(--pri);color:#fff}
.menu a,.menu button{display:flex;justify-content:space-between;width:100%;background:none;border:0;border-bottom:1px solid var(--bd);padding:14px 4px;text-align:left;cursor:pointer}
#toast{position:fixed;left:50%;bottom:calc(90px + env(safe-area-inset-bottom));transform:translateX(-50%) translateY(20px);background:#111827;color:#fff;padding:10px 18px;border-radius:99px;opacity:0;pointer-events:none;transition:.3s;z-index:100;max-width:90vw;text-align:center}#toast.show{opacity:1;transform:translateX(-50%)}#toast.err{background:var(--bad)}
.empty{text-align:center;padding:50px 10px;color:var(--mut)}.empty b{font-size:46px;display:block}
.skel{height:180px;border-radius:var(--r);background:linear-gradient(90deg,var(--card) 25%,var(--bd) 50%,var(--card) 75%);background-size:200% 100%;animation:sh 1.2s infinite;margin:12px 0}@keyframes sh{to{background-position:-200% 0}}
/* panels */
.pwrap{display:flex;min-height:100vh}.side{width:210px;background:var(--card);border-right:1px solid var(--bd);padding:14px 8px;position:sticky;top:0;height:100vh;overflow:auto;flex:0 0 210px}
.side h3{margin:4px 10px 12px}.side button{display:block;width:100%;text-align:left;border:0;background:none;padding:10px 12px;border-radius:10px;cursor:pointer;margin-bottom:2px}.side button.on{background:var(--pri);color:#fff}
.main{flex:1;padding:16px;min-width:0}.mtop{display:none}
.tw{overflow-x:auto}table{border-collapse:collapse;width:100%;font-size:13px}th,td{text-align:left;padding:8px 10px;border-bottom:1px solid var(--bd);vertical-align:top}th{color:var(--mut);font-weight:600;white-space:nowrap}td img{width:42px;height:42px;object-fit:cover;border-radius:6px}
.stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px}.stat{background:var(--card);border-radius:var(--r);padding:14px;box-shadow:var(--sh)}.stat b{font-size:22px;display:block}
.bars{display:flex;align-items:flex-end;gap:8px;height:150px}.bars div{flex:1;text-align:center;font-size:10px;color:var(--mut);display:flex;flex-direction:column;justify-content:flex-end;height:100%}.bars i{display:block;background:linear-gradient(var(--pri2),var(--pri));border-radius:6px 6px 0 0;min-height:2px}
.modal{position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:50;display:flex;align-items:flex-end;justify-content:center}.modal>form,.modal>div{background:var(--card);width:100%;max-width:520px;max-height:92vh;overflow:auto;border-radius:18px 18px 0 0;padding:18px;animation:fade .2s}
.thumbs{display:flex;gap:6px;flex-wrap:wrap}.thumbs span{position:relative}.thumbs img{width:56px;height:56px;object-fit:cover;border-radius:8px}.thumbs b{position:absolute;top:-6px;right:-6px;background:var(--bad);color:#fff;border-radius:50%;width:18px;height:18px;text-align:center;font-size:12px;cursor:pointer}
.login{max-width:380px;margin:8vh auto;padding:0 16px}
@media(max-width:760px){.pwrap{display:block}.side{position:fixed;left:-230px;top:0;z-index:40;transition:left .25s;box-shadow:var(--sh)}.side.open{left:0}.mtop{display:flex;align-items:center;gap:10px;margin-bottom:10px}}
@media(min-width:760px){.modal{align-items:center}.modal>form,.modal>div{border-radius:18px}}
CSS_END],
        'common.js' => ['application/javascript', <<<'JS_COMMON_END'
document.documentElement.dataset.theme = localStorage.theme || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
const BASE = '';
let CSRF = null;
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const money = n => '₹' + Number(n || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });
async function getCsrf() { const r = await fetch(BASE + '?r=csrf', { credentials: 'same-origin' }); CSRF = (await r.json()).token; }
// api(route) = GET, api(route, null, {params}) = GET with query, api(route, {data}) = POST
async function api(route, data, params) {
  let url = BASE + '?r=' + route; if (params) url += '&' + new URLSearchParams(params);
  for (let i = 0; i < 2; i++) {
    const opt = { credentials: 'same-origin' };
    if (data !== undefined && data !== null) {
      if (!CSRF) await getCsrf();
      opt.method = 'POST'; opt.headers = { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF }; opt.body = JSON.stringify(data);
    }
    let res; try { res = await fetch(url, opt); } catch (e) { throw new Error('Network error. Check your connection.'); }
    const j = await res.json().catch(() => ({ error: 'Unexpected server response' }));
    if (res.status === 403 && i === 0 && data) { CSRF = null; continue; }
    if (!res.ok) { const er = new Error(j.error || 'Request failed'); er.status = res.status; throw er; }
    return j;
  }
}
async function upload(file) {
  if (!CSRF) await getCsrf();
  const fd = new FormData(); fd.append('file', file);
  const res = await fetch(BASE + '?r=upload', { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-Token': CSRF }, body: fd });
  const j = await res.json().catch(() => ({ error: 'Upload failed' }));
  if (!res.ok) throw new Error(j.error || 'Upload failed'); return j.path;
}
let _tt; function toast(m, err) {
  let t = document.getElementById('toast'); if (!t) { t = document.createElement('div'); t.id = 'toast'; document.body.appendChild(t); }
  t.textContent = m; t.className = (err ? 'err ' : '') + 'show'; clearTimeout(_tt); _tt = setTimeout(() => t.className = '', 2800);
}
function toggleTheme() { const d = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark'; document.documentElement.dataset.theme = d; localStorage.theme = d; }
function badge(s) { const c = { delivered: 'green', paid: 'green', approved: 'green', closed: 'green', cancelled: 'red', failed: 'red', rejected: 'red', blocked: 'red', returned: 'red', pending: 'amber', verifying: 'amber', open: 'amber', placed: 'amber' }[s] || ''; return `<span class="badge ${c}">${esc(String(s).replace(/_/g, ' '))}</span>`; }
JS_COMMON_END],
        'app.js' => ['application/javascript', <<<'JS_APP_END'
const $ = s => document.querySelector(s), app = $('#app');
const S = { auth: null, cart: 0, unread: 0, cfg: {}, next: null };
const N = Number, img = p => p || '?a=noimg.svg';
const STEPS = ['placed', 'confirmed', 'packed', 'out_for_delivery', 'delivered'];
const ACT = {}, FORM = {};
let CK = null;

/* ---------- core ---------- */
async function refreshMe() {
  try { const r = await api('me'); S.auth = r.auth && r.auth.role === 'user' ? r.auth : null; S.cart = r.cart || 0; S.unread = r.unread || 0; } catch (e) { }
  const cb = $('#cb'), nb = $('#nb');
  cb.hidden = !S.cart; cb.textContent = S.cart; nb.hidden = !S.unread; nb.textContent = S.unread;
}
const loading = () => app.innerHTML = '<div class="skel"></div><div class="skel"></div><div class="skel"></div>';
const needLogin = () => { if (S.auth) return false; S.next = location.hash; location.hash = '#/login'; return true; };
const card = p => `<div class="pcard"><a href="#/p/${p.id}"><img loading="lazy" src="${esc(img(p.image))}" alt=""><div class="pn">${esc(p.name)}</div></a>
<div class="pp"><b>${money(p.price)}</b>${N(p.mrp) > N(p.price) ? `<s>${money(p.mrp)}</s><span class="off">${Math.round((1 - p.price / p.mrp) * 100)}% off</span>` : ''}</div>
<button class="heart ${N(p.wished) ? 'on' : ''}" data-act="wish" data-id="${p.id}" aria-label="Wishlist">♥</button>${N(p.stock) < 1 ? '<div class="oos">Out of stock</div>' : ''}</div>`;
const grid = items => items.length ? `<div class="grid">${items.map(card).join('')}</div>` : '<div class="empty"><b>🔍</b>Nothing found</div>';
const empty = (ic, t, link) => `<div class="empty"><b>${ic}</b>${t}${link ? `<p><a class="btn" href="${link[0]}">${link[1]}</a></p>` : ''}</div>`;
const dt = s => s ? new Date(s.replace(' ', 'T')).toLocaleString('en-IN', { dateStyle: 'medium', timeStyle: 'short' }) : '';

/* ---------- router ---------- */
async function route() {
  const h = location.hash.slice(1) || '/'; const [path, qs] = h.split('?'); const parts = path.split('/').filter(Boolean); const qp = Object.fromEntries(new URLSearchParams(qs || ''));
  document.querySelectorAll('.bnav a').forEach(a => a.classList.toggle('on', a.dataset.n === ({ '': 'home', cats: 'cats', list: 'cats', cart: 'cart', orders: 'orders', order: 'orders', account: 'account' }[parts[0] || ''] || '')));
  window.scrollTo(0, 0); loading();
  try {
    await refreshMe();
    const s = parts[0] || '';
    const pages = { '': () => home(), cats: () => cats(), list: () => list(qp), p: () => product(parts[1]), cart: () => cart(), checkout: () => checkout(parts), orders: () => orders(), order: () => order(parts[1]), account: () => account(), login: () => login(), profile: () => profile(), addresses: () => addresses(), wishlist: () => wishlist(), notifications: () => notifications(), support: () => support() };
    await (pages[s] || pages[''])();
  } catch (e) {
    if (e.status === 401) { S.auth = null; if (!needLogin()) login(); return; }
    app.innerHTML = empty('⚠️', esc(e.message)) + '<p class="tr"><button class="btn" data-act="reload">Retry</button></p>';
  }
}
addEventListener('hashchange', route);
document.addEventListener('click', e => { const el = e.target.closest('[data-act]'); if (el && ACT[el.dataset.act]) { e.preventDefault(); ACT[el.dataset.act](el); } });
document.addEventListener('change', e => { const el = e.target.closest('[data-change]'); if (el && ACT[el.dataset.change]) ACT[el.dataset.change](el); });
document.addEventListener('submit', async e => {
  const f = e.target.closest('form[data-form]'); if (!f) return; e.preventDefault();
  const b = f.querySelector('button:not([type=button])'); if (b) b.disabled = true;
  try { await FORM[f.dataset.form](f, Object.fromEntries(new FormData(f))); } catch (er) { toast(er.message, 1); }
  if (b) b.disabled = false;
});
ACT.reload = () => route(); ACT.theme = () => toggleTheme();
FORM.search = (f, d) => { location.hash = '#/list?q=' + encodeURIComponent(d.q || ''); };

/* ---------- catalogue ---------- */
async function home() {
  const [b, c, p] = await Promise.all([api('banners'), api('categories'), api('products', null, { sort: 'new' })]);
  app.innerHTML = (b.length ? `<div class="hscroll">${b.map(x => `<a href="${esc(x.link && /^#|^\//.test(x.link) ? x.link : '#/')}"><img class="banner" src="${esc(img(x.image))}" alt="${esc(x.title)}"></a>`).join('')}</div>` : `<div class="card" style="background:linear-gradient(135deg,#6c3cf0,#a855f7);color:#fff"><h2 style="margin:0">Welcome to ShopEasy</h2><p style="margin:6px 0 0">Free delivery above ${money(S.cfg.free_ship || 500)} · Use WELCOME10</p></div>`)
    + `<div class="hscroll" style="margin:8px 0">${c.map(x => `<a class="chip" href="#/list?cat=${x.id}">${esc(x.name)}</a>`).join('')}</div><h3>Latest products</h3>` + grid(p.items)
    + (p.pages > 1 ? '<p class="tr"><a class="btn sec" href="#/list">See all</a></p>' : '');
}
async function cats() {
  const c = await api('categories');
  app.innerHTML = '<h3>Categories</h3>' + (c.length ? `<div class="grid">${c.map(x => `<a class="card" style="text-align:center;margin:0" href="#/list?cat=${x.id}">${x.image ? `<img src="${esc(x.image)}" style="width:64px;height:64px;border-radius:50%;object-fit:cover"><br>` : '🛍️<br>'}<b>${esc(x.name)}</b></a>`).join('')}</div>` : empty('🗂️', 'No categories yet'));
}
async function list(qp) {
  const pg = N(qp.page || 1), r = await api('products', null, qp);
  const mk = o => '#/list?' + new URLSearchParams({ ...qp, ...o });
  app.innerHTML = `<div class="row sp"><h3>${qp.q ? 'Results for “' + esc(qp.q) + '”' : 'Products'} <small class="muted">(${r.total})</small></h3>
  <select style="width:auto" data-change="sort">${[['new', 'Newest'], ['low', 'Price: low'], ['high', 'Price: high']].map(([v, l]) => `<option value="${v}" ${qp.sort === v ? 'selected' : ''}>${l}</option>`).join('')}</select></div>` + grid(r.items)
    + (r.pages > 1 ? `<div class="row sp" style="margin-top:14px">${pg > 1 ? `<a class="btn sec" href="${mk({ page: pg - 1 })}">‹ Prev</a>` : '<span></span>'}<span class="muted">${pg}/${r.pages}</span>${pg < r.pages ? `<a class="btn sec" href="${mk({ page: pg + 1 })}">Next ›</a>` : '<span></span>'}</div>` : '');
}
ACT.sort = el => { const u = new URLSearchParams((location.hash.split('?')[1] || '')); u.set('sort', el.value); u.delete('page'); location.hash = '#/list?' + u; };
ACT.wish = async el => {
  if (!S.auth) { needLogin(); return; }
  try { const r = await api('wish_toggle', { product_id: N(el.dataset.id) }); el.classList.toggle('on', !!r.wished); toast(r.wished ? 'Added to wishlist' : 'Removed from wishlist'); } catch (e) { toast(e.message, 1); }
};
async function product(id) {
  const p = await api('product', null, { id }); let q = 1; window._pq = () => q;
  app.innerHTML = `<div class="gallery">${(p.images.length ? p.images : [null]).map(i => `<img src="${esc(img(i))}" alt="">`).join('')}</div>
  <div class="card"><div class="row sp"><h2 style="margin:0;font-size:19px">${esc(p.name)}</h2><button class="heart ${N(p.wished) ? 'on' : ''}" style="position:static" data-act="wish" data-id="${p.id}">♥</button></div>
  <div class="muted">${p.rating ? '⭐ ' + p.rating + ' (' + p.reviews.length + ')' : 'No reviews yet'} ${p.category ? '· ' + esc(p.category) : ''} ${p.seller ? '· Sold by ' + esc(p.seller) : ''}</div>
  <div style="margin:10px 0"><span class="price">${money(p.price)}</span> ${N(p.mrp) > N(p.price) ? `<s class="muted">${money(p.mrp)}</s> <span class="off">${Math.round((1 - p.price / p.mrp) * 100)}% off</span>` : ''}</div>
  <p>${N(p.stock) > 0 ? (N(p.stock) < 6 ? `<span class="badge amber">Only ${p.stock} left</span>` : '<span class="badge green">In stock</span>') : '<span class="badge red">Out of stock</span>'}</p>
  ${N(p.stock) > 0 ? `<div class="row"><span class="muted">Qty</span><div class="qty"><button data-act="pq" data-d="-1">−</button><span id="pq">1</span><button data-act="pq" data-d="1" data-max="${Math.min(20, p.stock)}">+</button></div></div>
  <div class="row" style="margin-top:12px"><button class="btn sec grow" data-act="addcart" data-id="${p.id}">Add to cart</button><button class="btn grow" data-act="buynow" data-id="${p.id}">Buy now</button></div>` : ''}
  </div><div class="card"><h4 style="margin:0 0 6px">Description</h4><div style="white-space:pre-wrap">${esc(p.description || 'No description.')}</div></div>
  <div class="card"><h4 style="margin:0 0 8px">Reviews</h4>${p.reviews.map(r => `<div style="margin-bottom:10px"><b>${esc(r.name)}</b> <span>${'⭐'.repeat(r.rating)}</span><div>${esc(r.comment)}</div></div>`).join('') || '<p class="muted">Be the first to review.</p>'}
  ${S.auth ? `<form data-form="review"><input type="hidden" name="product_id" value="${p.id}"><select name="rating">${[5, 4, 3, 2, 1].map(n => `<option value="${n}">${'⭐'.repeat(n)}</option>`).join('')}</select><input name="comment" placeholder="Write a review (delivered purchases only)"><button class="btn sm">Submit review</button></form>` : ''}</div>`;
}
ACT.pq = el => { const s = $('#pq'); let v = N(s.textContent) + N(el.dataset.d); const max = N($('[data-max]')?.dataset.max || 20); s.textContent = Math.max(1, Math.min(max, v)); };
FORM.review = async (f, d) => { await api('review_add', { product_id: N(d.product_id), rating: N(d.rating), comment: d.comment }); toast('Thanks for your review!'); route(); };
ACT.addcart = async el => { if (needLogin()) return; try { await api('cart_add', { product_id: N(el.dataset.id), qty: N($('#pq').textContent) }); toast('Added to cart'); await refreshMe(); } catch (e) { toast(e.message, 1); } };
ACT.buynow = el => { if (needLogin()) return; location.hash = `#/checkout/buy/${el.dataset.id}/${$('#pq').textContent}`; };

/* ---------- cart ---------- */
async function cart() {
  if (needLogin()) return; const c = await api('cart_get');
  if (!c.items.length) { app.innerHTML = empty('🛒', 'Your cart is empty', ['#/', 'Start shopping']); return; }
  app.innerHTML = '<h3>My cart</h3>' + c.items.map(i => `<div class="card item"><img src="${esc(img(i.image))}" alt=""><div class="grow"><div>${esc(i.name)}</div><b>${money(i.price)}</b>${N(i.stock) < N(i.qty) ? '<div class="badge red">Low stock</div>' : ''}
  <div class="row sp" style="margin-top:6px"><div class="qty"><button data-act="cset" data-id="${i.product_id}" data-q="${i.qty - 1}">−</button><span>${i.qty}</span><button data-act="cset" data-id="${i.product_id}" data-q="${i.qty + 1}">+</button></div><button class="btn sec sm" data-act="cset" data-id="${i.product_id}" data-q="0">Remove</button></div></div></div>`).join('')
    + `<div class="card"><div class="row sp"><span>Subtotal</span><b>${money(c.subtotal)}</b></div><div class="row sp muted"><span>Delivery</span><span>${c.shipping ? money(c.shipping) : 'FREE'}</span></div><hr style="border:0;border-top:1px solid var(--bd)"><div class="row sp"><b>Total</b><b>${money(N(c.subtotal) + N(c.shipping))}</b></div></div><a class="btn full" href="#/checkout">Proceed to checkout</a>`;
}
ACT.cset = async el => { try { await api('cart_set', { product_id: N(el.dataset.id), qty: N(el.dataset.q) }); route(); } catch (e) { toast(e.message, 1); } };

/* ---------- checkout ---------- */
async function checkout(parts) {
  if (needLogin()) return;
  const addrs = await api('addr_list'); let sub, ship, name = '';
  if (parts[1] === 'buy') { const p = await api('product', null, { id: parts[2] }), q = Math.max(1, N(parts[3])); sub = p.price * q; name = `${p.name} × ${q}`; CK = { mode: 'buy', pid: N(parts[2]), qty: q }; }
  else { const c = await api('cart_get'); if (!c.items.length) { location.hash = '#/cart'; return; } sub = N(c.subtotal); name = c.items.length + ' item(s)'; CK = { mode: 'cart' }; }
  Object.assign(CK, { sub, ship: sub >= (S.cfg.free_ship || 500) ? 0 : (S.cfg.ship_fee || 40), disc: 0, code: '', addr: (addrs.find(a => N(a.is_default)) || addrs[0] || {}).id || null, pm: 'cod', addrs, name });
  drawCk();
}
function drawCk() {
  const c = CK, total = Math.max(0, c.sub + c.ship - c.disc);
  app.innerHTML = `<h3>Checkout</h3><div class="card"><b>Delivery address</b>${c.addrs.map(a => `<label style="margin-top:8px;color:var(--tx)"><input type="radio" name="addr" ${N(a.id) === N(c.addr) ? 'checked' : ''} data-change="ckaddr" value="${a.id}"><b>${esc(a.name)}</b>, ${esc(a.phone)}<br><span class="muted" style="margin-left:24px;display:block">${esc(a.line1)}, ${esc(a.city)}, ${esc(a.state)} - ${esc(a.pincode)}</span></label>`).join('') || '<p class="muted">No saved address yet.</p>'}
  <button class="btn sec sm" data-act="ckaddnew" style="margin-top:8px">+ Add new address</button><div id="newaddr"></div></div>
  <div class="card"><b>Payment method</b>${[['cod', '💵 Cash on delivery'], ['upi', '📲 UPI'], ['online', '💳 Card / Netbanking / Wallet (online)']].map(([v, l]) => `<label style="margin-top:8px;color:var(--tx)"><input type="radio" name="pm" value="${v}" ${c.pm === v ? 'checked' : ''} data-change="ckpm">${l}</label>`).join('')}</div>
  <div class="card"><b>Coupon</b><div class="row"><input id="cpn" placeholder="Enter code" value="${esc(c.code)}" style="margin:6px 0"><button class="btn sec sm" data-act="ckcoupon">Apply</button></div></div>
  <div class="card"><div class="muted">${esc(c.name)}</div><div class="row sp"><span>Subtotal</span><span>${money(c.sub)}</span></div><div class="row sp"><span>Delivery</span><span>${c.ship ? money(c.ship) : 'FREE'}</span></div>${c.disc ? `<div class="row sp" style="color:var(--ok)"><span>Discount (${esc(c.code)})</span><span>−${money(c.disc)}</span></div>` : ''}<hr style="border:0;border-top:1px solid var(--bd)"><div class="row sp"><b>Total</b><b>${money(total)}</b></div></div>
  <button class="btn full" data-act="ckplace">Place order · ${money(total)}</button>`;
}
ACT.ckaddr = el => CK.addr = N(el.value); ACT.ckpm = el => CK.pm = el.value;
ACT.ckaddnew = () => { $('#newaddr').innerHTML = `<form data-form="addr" style="margin-top:10px"><input name="name" placeholder="Full name" required><input name="phone" placeholder="Phone" required inputmode="tel"><input name="line1" placeholder="House no, street, area" required><input name="city" placeholder="City" required><input name="state" placeholder="State" required><input name="pincode" placeholder="Pincode" required><label><input type="checkbox" name="is_default" value="1">Make default</label><button class="btn sm" style="margin-top:8px">Save address</button></form>`; };
FORM.addr = async (f, d) => { const r = await api('addr_save', { ...d, is_default: !!d.is_default }); toast('Address saved'); if (CK && location.hash.startsWith('#/checkout')) { const keep = { ...CK }; CK.addrs = await api('addr_list'); CK.addr = r.id; drawCk(); } else route(); };
ACT.ckcoupon = async () => {
  const code = $('#cpn').value.trim(); if (!code) { CK.code = ''; CK.disc = 0; drawCk(); return; }
  try { const r = await api('coupon_check', { code, subtotal: CK.sub }); CK.code = r.code; CK.disc = N(r.discount); drawCk(); toast('Coupon applied'); } catch (e) { CK.code = ''; CK.disc = 0; toast(e.message, 1); }
};
ACT.ckplace = async el => {
  if (!CK.addr) return toast('Please add and select a delivery address', 1);
  el.disabled = true;
  try {
    const r = await api('place_order', { mode: CK.mode, product_id: CK.pid, qty: CK.qty, address_id: CK.addr, payment_method: CK.pm, coupon: CK.code });
    await refreshMe();
    if (r.method === 'upi') payUpi(r.order_id, r.total); else if (r.method === 'online') { location.hash = '#/order/' + r.order_id; payOnline(r.order_id); } else done(r.order_id);
  } catch (e) { toast(e.message, 1); el.disabled = false; }
};
const done = id => { app.innerHTML = `<div class="empty"><b>🎉</b><h2>Order placed!</h2><p>Your order #${id} has been placed successfully.</p><p><a class="btn" href="#/order/${id}">Track order</a> <a class="btn sec" href="#/">Continue shopping</a></p></div>`; };
function payUpi(id, total) {
  const link = `upi://pay?pa=${encodeURIComponent(S.cfg.upi)}&pn=${encodeURIComponent(S.cfg.site)}&am=${total}&cu=INR&tn=${encodeURIComponent('Order ' + id)}`;
  app.innerHTML = `<h3>Pay with UPI</h3><div class="card"><p>Order #${id} · Amount <b>${money(total)}</b></p><p>Pay to UPI ID: <b>${esc(S.cfg.upi)}</b></p><a class="btn full" href="${esc(link)}">Open UPI app & pay</a>
  <p class="muted">After paying, enter the UPI transaction / UTR number so we can verify your payment.</p><form data-form="upiref"><input type="hidden" name="order_id" value="${id}"><input name="txn_ref" placeholder="UPI transaction ID" required><button class="btn full">Submit payment reference</button></form></div><p class="tr"><a href="#/order/${id}">Pay later</a></p>`;
}
FORM.upiref = async (f, d) => { await api('pay_confirm', { order_id: N(d.order_id), txn_ref: d.txn_ref }); toast('Submitted! We will verify your payment.'); done(d.order_id); };
const loadScript = src => new Promise((ok, no) => { const s = document.createElement('script'); s.src = src; s.onload = ok; s.onerror = () => no(new Error('Could not load payment gateway')); document.head.appendChild(s); });
async function payOnline(id) {
  try {
    const g = await api('pay_init', { order_id: id }); await loadScript('https://checkout.razorpay.com/v1/checkout.js');
    new Razorpay({ key: g.key, amount: g.amount, currency: 'INR', name: S.cfg.site, order_id: g.gateway_order_id, prefill: { name: g.user.name, email: g.user.email, contact: g.user.phone },
      handler: async r => { try { await api('pay_verify', { order_id: id, ...r }); toast('Payment successful'); route(); } catch (e) { toast(e.message, 1); } },
      modal: { ondismiss: () => toast('Payment not completed. You can retry from the order page.', 1) } }).open();
  } catch (e) { toast(e.message, 1); }
}
ACT.payagain = el => { const m = el.dataset.m, id = N(el.dataset.id); m === 'upi' ? payUpi(id, el.dataset.t) : payOnline(id); };

/* ---------- orders ---------- */
async function orders() {
  if (needLogin()) return; const o = await api('orders');
  app.innerHTML = '<h3>My orders</h3>' + (o.map(x => `<a class="card item" href="#/order/${x.id}"><img src="${esc(img(x.image))}" alt=""><div class="grow"><div class="row sp"><b>#${x.id}</b>${badge(x.status)}</div><div class="muted" style="font-size:13px">${esc((x.items || '').slice(0, 70))}</div><div class="row sp"><b>${money(x.total)}</b><small class="muted">${dt(x.created_at)}</small></div></div></a>`).join('') || empty('📦', 'No orders yet', ['#/', 'Shop now']));
}
async function order(id) {
  if (needLogin()) return; const o = await api('order', null, { id });
  const idx = STEPS.indexOf(o.status), closed = ['cancelled', 'returned'].includes(o.status);
  app.innerHTML = `<div class="row sp"><h3>Order #${o.id}</h3>${badge(o.status)}</div>
  ${closed ? '' : `<div class="steps">${STEPS.map((s, i) => `<div class="${i <= idx ? 'done' : ''}">${s.replace(/_/g, ' ')}</div>`).join('')}</div>`}
  <div class="card">${o.items.map(i => `<a class="item" href="${i.product_id ? '#/p/' + i.product_id : '#'}" style="margin-bottom:10px"><img src="${esc(img(i.image))}" alt=""><div class="grow">${esc(i.name)}<div class="muted">${i.qty} × ${money(i.price)}</div></div></a>`).join('')}</div>
  <div class="card"><b>Delivery to</b><div>${esc(o.ship_name)}, ${esc(o.ship_phone)}</div><div class="muted">${esc(o.address_text)}</div>${o.agent ? `<p>🚚 Delivery partner: <b>${esc(o.agent.name)}</b> ${o.agent.phone ? `<a href="tel:${esc(o.agent.phone)}">${esc(o.agent.phone)}</a>` : ''}</p>` : ''}</div>
  <div class="card"><div class="row sp"><span>Subtotal</span><span>${money(o.subtotal)}</span></div><div class="row sp"><span>Delivery</span><span>${money(o.shipping)}</span></div>${N(o.discount) ? `<div class="row sp"><span>Discount</span><span>−${money(o.discount)}</span></div>` : ''}<div class="row sp"><b>Total</b><b>${money(o.total)}</b></div><div class="row sp"><span class="muted">${esc(o.payment_method.toUpperCase())}</span>${badge(o.payment_status)}</div></div>
  ${o.refund ? `<div class="card"><b>${esc(o.refund.type)} request</b> ${badge(o.refund.status)}<div class="muted">${esc(o.refund.reason)}</div>${o.refund.admin_note ? `<div>Admin: ${esc(o.refund.admin_note)}</div>` : ''}</div>` : ''}
  <div class="card"><b>Tracking</b>${o.events.map(e => `<div class="row sp" style="margin-top:6px"><span>${esc(e.status.replace(/_/g, ' '))}${e.note ? ' · <span class="muted">' + esc(e.note) + '</span>' : ''}</span><small class="muted">${dt(e.created_at)}</small></div>`).join('')}</div>
  ${o.can_pay ? `<button class="btn full" data-act="payagain" data-id="${o.id}" data-m="${o.payment_method}" data-t="${o.total}">Pay now</button>` : ''}
  ${o.can_cancel ? `<button class="btn bad full" style="margin-top:8px" data-act="cancel" data-id="${o.id}">Cancel order</button>` : ''}
  ${o.can_return ? `<form class="card" data-form="refund"><b>Return / refund</b><input type="hidden" name="order_id" value="${o.id}"><select name="type"><option value="refund">Refund</option><option value="return">Return the items</option></select><textarea name="reason" placeholder="Reason" required rows="2"></textarea><button class="btn sm">Submit request</button><div class="muted" style="font-size:12px">Available for ${S.cfg.return_days || 7} days after delivery</div></form>` : ''}`;
}
ACT.cancel = async el => { if (!confirm('Cancel this order?')) return; try { await api('cancel_order', { id: N(el.dataset.id) }); toast('Order cancelled'); route(); } catch (e) { toast(e.message, 1); } };
FORM.refund = async (f, d) => { await api('refund_request', { order_id: N(d.order_id), type: d.type, reason: d.reason }); toast('Request submitted'); route(); };

/* ---------- account ---------- */
async function account() {
  if (!S.auth) { needLogin(); return; }
  app.innerHTML = `<div class="card row"><div style="font-size:38px">👤</div><div><b>${esc(S.auth.name)}</b><div class="muted">Customer</div></div></div>
  <div class="card menu"><a href="#/profile">My profile <span>›</span></a><a href="#/addresses">Addresses <span>›</span></a><a href="#/wishlist">Wishlist <span>›</span></a><a href="#/notifications">Notifications ${S.unread ? `<span class="badge red">${S.unread}</span>` : '<span>›</span>'}</a><a href="#/support">Customer support <span>›</span></a><button data-act="theme">Dark / light mode <span>🌓</span></button><button data-act="logout">Log out <span>↪</span></button></div>`;
}
ACT.logout = async () => { await api('logout', {}); S.auth = null; location.hash = '#/'; route(); };
function login() {
  app.innerHTML = `<div class="tabs"><button class="on" data-act="tab" data-t="l">Login</button><button data-act="tab" data-t="r">Register</button></div>
  <form data-form="login" id="fl" class="card"><input name="email" type="email" placeholder="Email" required autocomplete="username"><input name="password" type="password" placeholder="Password" required autocomplete="current-password"><button class="btn full">Login</button></form>
  <form data-form="register" id="fr" class="card" hidden><input name="name" placeholder="Full name" required><input name="email" type="email" placeholder="Email" required><input name="phone" placeholder="Phone (optional)" inputmode="tel"><input name="password" type="password" placeholder="Password (min 8 characters)" minlength="8" required autocomplete="new-password"><button class="btn full">Create account</button></form>
  <p class="muted tr" style="font-size:13px">Business? <a href="?p=seller"><u>Seller</u></a> · <a href="?p=delivery"><u>Delivery</u></a> · <a href="?p=admin"><u>Admin</u></a></p>`;
}
ACT.tab = el => { const l = el.dataset.t === 'l'; $('#fl').hidden = !l; $('#fr').hidden = l; document.querySelectorAll('.tabs button').forEach(b => b.classList.toggle('on', b === el)); };
const afterAuth = async () => { await refreshMe(); const n = S.next || '#/', prev = location.hash; S.next = null; location.hash = n; if (prev === n) route(); };
FORM.login = async (f, d) => { await api('login', { role: 'user', ...d }); await afterAuth(); };
FORM.register = async (f, d) => { await api('register', d); await afterAuth(); };
async function profile() {
  if (needLogin()) return; const p = await api('profile_get');
  app.innerHTML = `<h3>My profile</h3><form class="card" data-form="profile"><label>Email</label><input value="${esc(p.email)}" disabled><label>Name</label><input name="name" value="${esc(p.name)}" required><label>Phone</label><input name="phone" value="${esc(p.phone)}"><hr style="border:0;border-top:1px solid var(--bd)"><label>Change password (optional)</label><input name="old_password" type="password" placeholder="Current password" autocomplete="current-password"><input name="new_password" type="password" placeholder="New password (min 8)" autocomplete="new-password"><button class="btn full">Save</button></form>`;
}
FORM.profile = async (f, d) => { await api('profile_save', d); toast('Profile updated'); S.auth.name = d.name; };
async function addresses() {
  if (needLogin()) return; const a = await api('addr_list');
  app.innerHTML = `<h3>My addresses</h3>${a.map(x => `<div class="card"><b>${esc(x.name)}</b> ${N(x.is_default) ? '<span class="badge green">Default</span>' : ''}<div>${esc(x.phone)}</div><div class="muted">${esc(x.line1)}, ${esc(x.city)}, ${esc(x.state)} - ${esc(x.pincode)}</div><button class="btn bad sm" data-act="deladdr" data-id="${x.id}" style="margin-top:6px">Delete</button></div>`).join('') || '<p class="muted">No addresses saved.</p>'}<div class="card"><b>Add address</b><div id="newaddr"></div><button class="btn sec sm" data-act="ckaddnew">+ New address</button></div>`;
  CK = null;
}
ACT.deladdr = async el => { if (!confirm('Delete this address?')) return; await api('addr_delete', { id: N(el.dataset.id) }); route(); };
async function wishlist() { if (needLogin()) return; const w = await api('wish_list'); app.innerHTML = '<h3>My wishlist</h3>' + (w.length ? grid(w) : empty('♥', 'Your wishlist is empty', ['#/', 'Browse products'])); }
async function notifications() {
  if (needLogin()) return; const n = await api('notifs'); api('notifs_read', {}).then(refreshMe);
  app.innerHTML = '<h3>Notifications</h3>' + (n.map(x => `<div class="card" style="${N(x.is_read) ? '' : 'border-left:4px solid var(--pri)'}"><b>${esc(x.title)}</b><div class="muted">${esc(x.body)}</div><small class="muted">${dt(x.created_at)}</small></div>`).join('') || empty('🔔', 'No notifications'));
}
async function support() {
  if (needLogin()) return; const t = await api('support_list');
  app.innerHTML = `<h3>Customer support</h3>${S.cfg.support_email ? `<p class="muted">Email: ${esc(S.cfg.support_email)}</p>` : ''}<form class="card" data-form="ticket"><input name="subject" placeholder="Subject" required><textarea name="message" rows="3" placeholder="How can we help?" required></textarea><button class="btn full">Send</button></form>`
    + t.map(x => `<div class="card"><div class="row sp"><b>${esc(x.subject)}</b>${badge(x.status)}</div><div>${esc(x.message)}</div>${x.reply ? `<div style="margin-top:8px;padding:8px;background:var(--bg);border-radius:8px"><b>Support:</b> ${esc(x.reply)}</div>` : ''}</div>`).join('');
}
FORM.ticket = async (f, d) => { await api('support_create', d); toast('Message sent'); route(); };

/* ---------- boot ---------- */
(async () => {
  try { S.cfg = await api('config'); document.title = S.cfg.site; $('#brand').textContent = S.cfg.site; } catch (e) { }
  await route();
  setTimeout(() => { const s = $('#splash'); s.style.opacity = 0; setTimeout(() => s.remove(), 500); }, 900);
})();
JS_APP_END],
        'panel.js' => ['application/javascript', <<<'JS_PANEL_END'
/* Generic role panel: login + sidebar + dashboards + CRUD tables. Config-driven. */
function Panel(cfg) {
  const root = document.getElementById('root'); const ROLE = cfg.role; let view, TAB = null, ROWS = [], PARAMS = {};
  const imgUrl = p => p || '?a=noimg.svg';
  const cell = (c, r) => {
    const v = r[c.k];
    switch (c.t) {
      case 'money': return money(v); case 'bool': return N(v) ? '✓' : '✗'; case 'badge': return badge(v);
      case 'img': return `<img src="${esc(imgUrl(String(v || '').split(',')[0]))}" alt="">`;
      case 'tel': return v ? `<a href="tel:${esc(v)}">${esc(v)}</a>` : '';
      default: return esc(v == null ? '' : (String(v).length > 90 ? String(v).slice(0, 90) + '…' : v));
    }
  };
  const N = Number;
  const tbl = (cols, rows, actions) => `<div class="card tw"><table><thead><tr>${cols.map(c => `<th>${esc(c.l)}</th>`).join('')}${actions ? '<th></th>' : ''}</tr></thead><tbody>${rows.map((r, i) => `<tr>${cols.map(c => `<td>${cell(c, r)}</td>`).join('')}${actions ? `<td style="white-space:nowrap">${actions(r, i)}</td>` : ''}</tr>`).join('') || `<tr><td colspan="${cols.length + 1}" class="muted">Nothing here yet.</td></tr>`}</tbody></table></div>`;
  const norm = cols => cols.map(c => Array.isArray(c) ? { k: c[0], l: c[1], t: c[2] } : c);

  async function boot() { try { const r = await api('me'); if (r.auth && r.auth.role === ROLE) return shell(r.auth); } catch (e) { } loginView(); }
  function loginView() {
    root.innerHTML = `<div class="login"><div class="card"><h2 style="margin-top:0">${esc(cfg.title)}</h2><form id="lf"><input name="email" type="email" placeholder="Email" required autocomplete="username"><input name="password" type="password" placeholder="Password" required autocomplete="current-password"><button class="btn full">Login</button></form>
    ${cfg.register ? '<p class="tr"><a href="#" id="rg">New seller? Register</a></p>' : ''}</div>
    ${cfg.register ? `<form class="card" id="rf" hidden><h3 style="margin-top:0">Seller registration</h3><input name="name" placeholder="Your name" required><input name="shop_name" placeholder="Shop name" required><input name="email" type="email" placeholder="Email" required><input name="phone" placeholder="Phone" inputmode="tel"><input name="password" type="password" minlength="8" placeholder="Password (min 8)" required><button class="btn full">Register</button><p class="muted" style="font-size:13px">An admin must approve your account before you can log in.</p></form>` : ''}
    <p class="tr"><a href="?">← Back to shop</a> · <a href="#" onclick="toggleTheme();return false">🌓</a></p></div>`;
    document.getElementById('lf').onsubmit = async e => { e.preventDefault(); try { const d = Object.fromEntries(new FormData(e.target)); const r = await api('login', { role: ROLE, ...d }); shell(r.auth); } catch (er) { toast(er.message, 1); } };
    if (cfg.register) {
      document.getElementById('rg').onclick = e => { e.preventDefault(); const f = document.getElementById('rf'); f.hidden = !f.hidden; };
      document.getElementById('rf').onsubmit = async e => { e.preventDefault(); try { const r = await api('seller_register', Object.fromEntries(new FormData(e.target))); toast(r.message); e.target.reset(); e.target.hidden = true; } catch (er) { toast(er.message, 1); } };
    }
  }
  function shell(auth) {
    root.innerHTML = `<div class="pwrap"><aside class="side" id="side"><h3>${esc(cfg.title)}</h3><div class="muted" style="padding:0 10px 10px;font-size:12px">${esc(auth.name)}</div>${cfg.tabs.map(t => `<button data-tab="${t.id}">${t.label}</button>`).join('')}<button id="nt">🔔 Notifications</button><button id="th">🌓 Dark / light</button><button id="lo">Log out</button></aside>
    <section class="main"><div class="mtop"><button class="btn sec sm" id="mn">☰</button><b>${esc(cfg.title)}</b></div><div id="view"></div></section></div>`;
    view = document.getElementById('view'); const side = document.getElementById('side');
    side.onclick = e => { const b = e.target.closest('[data-tab]'); if (b) { side.classList.remove('open'); show(b.dataset.tab); } };
    document.getElementById('mn').onclick = () => side.classList.toggle('open');
    document.getElementById('th').onclick = toggleTheme;
    document.getElementById('nt').onclick = async () => { side.classList.remove('open'); const n = await api('notifs'); api('notifs_read', {}); view.innerHTML = '<h2>Notifications</h2>' + (n.map(x => `<div class="card"><b>${esc(x.title)}</b><div class="muted">${esc(x.body)}</div><small class="muted">${esc(x.created_at)}</small></div>`).join('') || '<p class="muted">No notifications.</p>'); };
    document.getElementById('lo').onclick = async () => { await api('logout', {}); loginView(); };
    show(cfg.tabs[0].id);
  }
  async function show(id) {
    TAB = cfg.tabs.find(t => t.id === id); document.querySelectorAll('[data-tab]').forEach(b => b.classList.toggle('on', b.dataset.tab === id)); PARAMS = {};
    view.innerHTML = '<div class="skel"></div>';
    try { await ({ dash: dash, report: report, table: tableTab, form: formTab }[TAB.type])(TAB); }
    catch (e) { if (e.status === 401) return loginView(); view.innerHTML = `<div class="card">⚠️ ${esc(e.message)} <button class="btn sm" onclick="location.reload()">Retry</button></div>`; }
  }
  const reload = () => show(TAB.id);

  function statsHtml(d) {
    let h = ''; if (d.cards) h += `<div class="stats">${d.cards.map(c => `<div class="stat"><span class="muted">${esc(c[0])}</span><b>${esc(c[1])}</b></div>`).join('')}</div>`;
    if (d.chart) { const mx = Math.max(1, ...d.chart.rows.map(r => r[1])); h += `<div class="card"><b>${esc(d.chart.title)}</b><div class="bars" style="margin-top:12px">${d.chart.rows.map(r => `<div title="${esc(r[0])}: ${money(r[1])}"><i style="height:${Math.round(r[1] / mx * 100)}%"></i>${esc(r[0])}</div>`).join('')}</div></div>`; }
    (d.tables || []).forEach(t => h += `<h3>${esc(t.title)}</h3>` + tbl(norm(t.cols), t.rows)); return h;
  }
  async function dash(t) { const d = await api(t.route); view.innerHTML = `<h2>${t.label}</h2>` + statsHtml(d) + (t.then ? '<div id="more"></div>' : ''); if (t.then) { const x = await api(t.then); document.getElementById('more').innerHTML = '<h3>' + esc(t.thenTitle || '') + '</h3>' + tbl(norm(t.thenCols), x); } }
  async function report(t) {
    const m = new Date(); const from = new Date(m.getFullYear(), m.getMonth(), 1).toLocaleDateString('en-CA'), to = m.toLocaleDateString('en-CA');
    view.innerHTML = `<h2>${t.label}</h2><div class="card row wrap"><label>From<input type="date" id="rf" value="${from}"></label><label>To<input type="date" id="rt" value="${to}"></label><button class="btn" id="rg">Generate</button><button class="btn sec" onclick="window.print()">Print</button></div><div id="rep"></div>`;
    const go = async () => { try { document.getElementById('rep').innerHTML = statsHtml(await api(t.route, null, { from: document.getElementById('rf').value, to: document.getElementById('rt').value })); } catch (e) { toast(e.message, 1); } };
    document.getElementById('rg').onclick = go; go();
  }
  async function tableTab(t) {
    const cols = norm(t.cols); ROWS = await api(t.route, null, PARAMS);
    const hasEdit = !!t.form, acts = t.actions || [];
    view.innerHTML = `<div class="row sp wrap"><h2>${t.label}</h2><div class="row">${t.filter ? `<select id="flt" style="width:auto;margin:0"><option value="">All</option>${t.filter.opts.map(o => `<option>${o}</option>`).join('')}</select>` : ''}${t.add ? `<button class="btn" id="add">+ Add</button>` : ''}</div></div>` +
      tbl(cols, ROWS, (r, i) => (hasEdit ? `<button class="btn sec sm" data-e="${i}">Edit</button> ` : '') + acts.map((a, j) => (!a.show || a.show(r)) ? `<button class="btn ${a.cls || 'sec'} sm" data-a="${j}" data-i="${i}">${a.l}</button> ` : '').join('') + (t.del ? `<button class="btn bad sm" data-d="${i}">Delete</button>` : ''));
    const f = document.getElementById('flt'); if (f) { f.value = PARAMS[t.filter.k] || ''; f.onchange = () => { PARAMS[t.filter.k] = f.value; tableTab(t); }; }
    if (t.add) document.getElementById('add').onclick = () => form(t.form, {}, t.label, () => reload());
    view.querySelector('table').onclick = async e => {
      const b = e.target.closest('button'); if (!b) return;
      if (b.dataset.e != null) return form(t.form, ROWS[b.dataset.e], 'Edit', () => reload());
      if (b.dataset.d != null) { if (!confirm('Delete permanently?')) return; try { await api(t.del, { id: ROWS[b.dataset.d].id }); toast('Deleted'); reload(); } catch (er) { toast(er.message, 1); } return; }
      if (b.dataset.a != null) {
        const a = acts[b.dataset.a], r = ROWS[b.dataset.i];
        const send = async extra => { try { await api(a.route, { id: r.id, ...(a.fixed || {}), ...extra }); toast('Done'); reload(); } catch (er) { toast(er.message, 1); } };
        if (a.fields) form({ route: a.route, fields: a.fields, fixed: { id: r.id, ...(a.fixed || {}) } }, r, a.l, () => reload());
        else if (!a.confirm || confirm(a.confirm)) send({});
      }
    };
  }
  async function formTab(t) {
    const d = await api(t.load); view.innerHTML = `<h2>${t.label}</h2><div id="fh"></div>`;
    await form({ route: t.route, fields: t.fields }, d, null, () => toast('Saved'), document.getElementById('fh'));
  }

  /* generic form (modal, or inline when `host` given) */
  async function form(def, vals, title, done, host) {
    const imgs = {}; const opts = {};
    for (const f of def.fields) if (f.optsRoute) opts[f.k] = (await api(f.optsRoute)).map(o => [o.id, o.name]);
    const body = def.fields.map(f => {
      const v = vals[f.k] ?? f.def ?? '';
      if (f.t === 'images') { imgs[f.k] = String(v || '').split(',').filter(Boolean); return `<label>${esc(f.l)}</label><div class="thumbs" data-th="${f.k}"></div><input type="file" accept="image/*" ${f.multi === false ? '' : 'multiple'} data-up="${f.k}">`; }
      if (f.t === 'check') return `<label style="color:var(--tx)"><input type="checkbox" name="${f.k}" ${(vals[f.k] === undefined ? 1 : N(vals[f.k])) ? 'checked' : ''}>${esc(f.l)}</label>`;
      if (f.t === 'textarea') return `<label>${esc(f.l)}</label><textarea name="${f.k}" rows="4">${esc(v)}</textarea>`;
      if (f.t === 'select') { const o = f.opts || [...(f.blank ? [['', f.blank]] : []), ...(opts[f.k] || [])]; return `<label>${esc(f.l)}</label><select name="${f.k}">${o.map(x => `<option value="${esc(x[0])}" ${String(x[0]) === String(v ?? '') ? 'selected' : ''}>${esc(x[1])}</option>`).join('')}</select>`; }
      return `<label>${esc(f.l)}</label><input name="${f.k}" type="${f.t || 'text'}" ${f.t === 'number' ? 'step="any"' : ''} value="${esc(f.t === 'password' ? '' : v)}" ${f.req ? 'required' : ''} ${f.ph ? `placeholder="${esc(f.ph)}"` : ''}>`;
    }).join('');
    const el = document.createElement('div');
    const mk = host ? `<form class="card" id="gf">${body}<button class="btn">Save</button></form>` : `<div class="modal"><form id="gf"><h3 style="margin-top:0">${esc(title || '')}</h3>${body}<div class="row"><button class="btn grow">Save</button><button type="button" class="btn sec" id="cx">Cancel</button></div></form></div>`;
    el.innerHTML = mk; const node = host ? (host.innerHTML = '', host.appendChild(el.firstChild), host) : document.body.appendChild(el.firstChild);
    const thumbs = k => { node.querySelector(`[data-th="${k}"]`).innerHTML = imgs[k].map((p, i) => `<span><img src="${esc(imgUrl(p))}" alt=""><b data-rm="${k}:${i}">×</b></span>`).join(''); };
    Object.keys(imgs).forEach(thumbs);
    node.addEventListener('click', e => { const r = e.target.closest('[data-rm]'); if (r) { const [k, i] = r.dataset.rm.split(':'); imgs[k].splice(N(i), 1); thumbs(k); } });
    node.addEventListener('change', async e => {
      const k = e.target.dataset.up; if (!k) return;
      for (const file of e.target.files) { try { const p = await upload(file); if (def.fields.find(f => f.k === k).multi === false) imgs[k] = [p]; else imgs[k].push(p); thumbs(k); } catch (er) { toast(er.message, 1); } }
      e.target.value = '';
    });
    const close = () => { if (!host) node.remove(); };
    const cx = node.querySelector('#cx'); if (cx) cx.onclick = close;
    node.querySelector('#gf').onsubmit = async e => {
      e.preventDefault(); const fd = new FormData(e.target), data = { ...(def.fixed || {}) }; if (vals.id && !data.id) data.id = vals.id;
      for (const f of def.fields) { if (f.t === 'images') data[f.k] = imgs[f.k].join(','); else if (f.t === 'check') data[f.k] = fd.has(f.k) ? 1 : 0; else data[f.k] = fd.get(f.k); }
      const btn = e.target.querySelector('button.btn'); btn.disabled = true;
      try { await api(def.route, data); close(); done && done(); } catch (er) { toast(er.message, 1); btn.disabled = false; }
    };
  }
  boot();
}
JS_PANEL_END],
        'noimg.svg' => ['image/svg+xml', <<<'SVG_END'
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><rect width="200" height="200" fill="#e5e7eb"/><path d="M60 140l30-40 20 25 15-18 25 33z" fill="#9ca3af"/><circle cx="75" cy="75" r="14" fill="#9ca3af"/></svg>
SVG_END],
    ];
    $a = $A[$_GET['a']] ?? null; if (!$a) { http_response_code(404); exit; }
    header('Content-Type: ' . $a[0] . '; charset=utf-8'); header('Cache-Control: public, max-age=300'); header('X-Content-Type-Options: nosniff'); echo $a[1]; exit;
}
// ===================== CORE =====================
mb_internal_encoding('UTF-8');
if (isset($_GET['r'])) {
ini_set('session.use_strict_mode', '1');
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
session_name('SHOPSESS');
session_start();
}

function db(): PDO {
    static $p;
    if (!$p) {
        $p = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $p;
}
function q(string $sql, array $a = []): PDOStatement { $s = db()->prepare($sql); $s->execute($a); return $s; }
function rows(string $sql, array $a = []): array { return q($sql, $a)->fetchAll(); }
function row(string $sql, array $a = []) { $r = q($sql, $a)->fetch(); return $r ?: null; }
function one(string $sql, array $a = []) { $r = q($sql, $a)->fetch(PDO::FETCH_NUM); return $r ? $r[0] : null; }
function out($data, int $code = 200): void { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR); exit; }
function fail(string $msg, int $code = 400): void { out(['error' => $msg], $code); }
function input(): array {
    static $in;
    if ($in === null) {
        $raw = file_get_contents('php://input');
        $in = json_decode($raw ?: '', true);
        if (!is_array($in)) $in = $_POST;
    }
    return $in;
}
function inp(string $k, $d = null) { $i = input(); return $i[$k] ?? $d; }
function str(string $k, int $max = 255): string { return mb_substr(trim((string)inp($k, '')), 0, $max); }
function num(string $k): float { return (float)inp($k, 0); }
function intv(string $k): int { return (int)inp($k, 0); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function check_csrf(): void { $t = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ''; if (!hash_equals($_SESSION['csrf'] ?? '', $t)) fail('Session expired, please retry', 403); }
function me() { return $_SESSION['auth'] ?? null; }
function notify(string $type, int $id, string $title, string $body = ''): void { q('INSERT INTO notifications(user_type,user_id,title,body) VALUES(?,?,?,?)', [$type, $id, $title, $body]); }
function setting(string $k, string $d = ''): string { $v = one('SELECT v FROM settings WHERE k=?', [$k]); return $v === null ? $d : $v; }
function valid_email(string $e): bool { return filter_var($e, FILTER_VALIDATE_EMAIL) !== false; }
function ensure_uploads(): void {
    if (!is_dir(UPLOAD_DIR)) @mkdir(UPLOAD_DIR, 0755, true);
    $h = UPLOAD_DIR . '.htaccess';
    if (!file_exists($h)) @file_put_contents($h, "<FilesMatch \"\\.(php|phtml|phar|php[0-9]|cgi|pl|sh)$\">\n  Require all denied\n</FilesMatch>\nOptions -Indexes -ExecCGI\n");
}

$SQL = <<<'SQL_END'
SET FOREIGN_KEY_CHECKS=0;
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, phone VARCHAR(20) NULL, password_hash VARCHAR(255) NOT NULL, is_blocked TINYINT(1) NOT NULL DEFAULT 0, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS admins (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS sellers (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, shop_name VARCHAR(150) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, phone VARCHAR(20) NULL, password_hash VARCHAR(255) NOT NULL, status ENUM('pending','approved','blocked') NOT NULL DEFAULT 'pending', created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS delivery_agents (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, phone VARCHAR(20) NULL, password_hash VARCHAR(255) NOT NULL, is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS categories (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, image VARCHAR(255) NULL, is_active TINYINT(1) NOT NULL DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS products (id INT AUTO_INCREMENT PRIMARY KEY, seller_id INT NULL, category_id INT NULL, name VARCHAR(200) NOT NULL, description TEXT NULL, price DECIMAL(10,2) NOT NULL, mrp DECIMAL(10,2) NOT NULL, stock INT NOT NULL DEFAULT 0, is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, KEY (category_id), KEY (seller_id), FULLTEXT KEY ft_name (name), FOREIGN KEY (seller_id) REFERENCES sellers(id) ON DELETE CASCADE, FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS product_images (id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, path VARCHAR(255) NOT NULL, sort INT NOT NULL DEFAULT 0, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS carts (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL UNIQUE, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cart_items (id INT AUTO_INCREMENT PRIMARY KEY, cart_id INT NOT NULL, product_id INT NOT NULL, qty INT NOT NULL DEFAULT 1, UNIQUE KEY uq (cart_id,product_id), FOREIGN KEY (cart_id) REFERENCES carts(id) ON DELETE CASCADE, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS wishlist (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, product_id INT NOT NULL, UNIQUE KEY uq (user_id,product_id), FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE, FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS addresses (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, name VARCHAR(100) NOT NULL, phone VARCHAR(20) NOT NULL, line1 VARCHAR(255) NOT NULL, city VARCHAR(100) NOT NULL, state VARCHAR(100) NOT NULL, pincode VARCHAR(12) NOT NULL, is_default TINYINT(1) NOT NULL DEFAULT 0, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS coupons (id INT AUTO_INCREMENT PRIMARY KEY, code VARCHAR(30) NOT NULL UNIQUE, type ENUM('percent','flat') NOT NULL DEFAULT 'percent', value DECIMAL(10,2) NOT NULL, min_order DECIMAL(10,2) NOT NULL DEFAULT 0, max_discount DECIMAL(10,2) NOT NULL DEFAULT 0, usage_limit INT NOT NULL DEFAULT 0, used INT NOT NULL DEFAULT 0, expires_at DATE NULL, is_active TINYINT(1) NOT NULL DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS orders (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, ship_name VARCHAR(100) NOT NULL, ship_phone VARCHAR(20) NOT NULL, address_text TEXT NOT NULL, subtotal DECIMAL(10,2) NOT NULL, shipping DECIMAL(10,2) NOT NULL DEFAULT 0, discount DECIMAL(10,2) NOT NULL DEFAULT 0, total DECIMAL(10,2) NOT NULL, coupon_code VARCHAR(30) NULL, payment_method ENUM('cod','upi','online') NOT NULL, payment_status ENUM('pending','verifying','paid','failed','refunded') NOT NULL DEFAULT 'pending', status ENUM('placed','confirmed','packed','out_for_delivery','delivered','cancelled','returned') NOT NULL DEFAULT 'placed', agent_id INT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, delivered_at DATETIME NULL, KEY (user_id), KEY (status), KEY (agent_id), FOREIGN KEY (user_id) REFERENCES users(id), FOREIGN KEY (agent_id) REFERENCES delivery_agents(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS order_items (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, product_id INT NULL, seller_id INT NULL, name VARCHAR(200) NOT NULL, price DECIMAL(10,2) NOT NULL, qty INT NOT NULL, status ENUM('placed','confirmed','packed','delivered','cancelled') NOT NULL DEFAULT 'placed', KEY (seller_id), FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS order_events (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, status VARCHAR(30) NOT NULL, note VARCHAR(255) NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS payments (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, method ENUM('cod','upi','online') NOT NULL, amount DECIMAL(10,2) NOT NULL, status ENUM('pending','verifying','paid','failed','refunded') NOT NULL DEFAULT 'pending', txn_ref VARCHAR(64) NULL, gateway_order_id VARCHAR(64) NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS refunds (id INT AUTO_INCREMENT PRIMARY KEY, order_id INT NOT NULL, user_id INT NOT NULL, type ENUM('refund','return') NOT NULL, reason VARCHAR(500) NOT NULL, amount DECIMAL(10,2) NOT NULL, status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending', admin_note VARCHAR(255) NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS reviews (id INT AUTO_INCREMENT PRIMARY KEY, product_id INT NOT NULL, user_id INT NOT NULL, rating TINYINT NOT NULL, comment VARCHAR(1000) NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY uq (product_id,user_id), FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS notifications (id INT AUTO_INCREMENT PRIMARY KEY, user_type ENUM('user','admin','seller','agent') NOT NULL, user_id INT NOT NULL, title VARCHAR(150) NOT NULL, body VARCHAR(500) NULL, is_read TINYINT(1) NOT NULL DEFAULT 0, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, KEY (user_type,user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS banners (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NULL, image VARCHAR(255) NOT NULL, link VARCHAR(255) NULL, is_active TINYINT(1) NOT NULL DEFAULT 1) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS support_tickets (id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, subject VARCHAR(150) NOT NULL, message VARCHAR(2000) NOT NULL, reply VARCHAR(2000) NULL, status ENUM('open','closed') NOT NULL DEFAULT 'open', created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS settings (k VARCHAR(50) PRIMARY KEY, v VARCHAR(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
SET FOREIGN_KEY_CHECKS=1;
INSERT IGNORE INTO settings(k,v) VALUES ('upi_id','yourname@upi'),('support_email','support@example.com');
INSERT IGNORE INTO categories(id,name) VALUES (1,'Electronics'),(2,'Fashion'),(3,'Home & Kitchen'),(4,'Beauty'),(5,'Grocery');
INSERT IGNORE INTO coupons(code,type,value,min_order,max_discount) VALUES ('WELCOME10','percent',10,299,150);
SQL_END;

function run_install(): void {
    $lock = __DIR__ . '/.shop_installed'; global $SQL;
    $e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); $msg = '';
    if (file_exists($lock)) { http_response_code(403); exit('Already installed. Delete the file .shop_installed to run the installer again.'); }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = strtolower(trim($_POST['email'] ?? '')); $pw = $_POST['password'] ?? ''; $name = trim($_POST['name'] ?? 'Admin');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pw) < 8) $msg = 'Enter a valid email and a password of at least 8 characters.';
        else try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $db = str_replace('`', '', DB_NAME);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4"); $pdo->exec("USE `$db`");
            foreach (preg_split('/;\\s*\\n/', $SQL) as $st) if (trim($st) !== '') $pdo->exec($st);
            $pdo->prepare('INSERT INTO admins(name,email,password_hash) VALUES(?,?,?)')->execute([$name, $email, password_hash($pw, PASSWORD_DEFAULT)]);
            ensure_uploads(); file_put_contents($lock, date('c'));
            exit('<h2>Installed ✔</h2><p>Open <a href="?p=admin">the admin panel</a>. The installer is now locked.</p>');
        } catch (Throwable $ex) { $msg = 'Error: ' . $ex->getMessage(); }
    }
    echo '<!doctype html><meta name="viewport" content="width=device-width,initial-scale=1"><title>Install</title><body style="font-family:sans-serif;max-width:420px;margin:30px auto;padding:0 16px"><h2>Shop installer</h2><p>Database: <b>' . $e(DB_USER) . '@' . $e(DB_HOST) . '/' . $e(DB_NAME) . '</b><br><small>(edit the settings at the top of this file first)</small></p>';
    if ($msg) echo '<p style="color:#c00">' . $e($msg) . '</p>';
    echo '<form method="post"><p>Admin name<br><input name="name" value="Admin" style="width:100%;padding:8px"></p><p>Admin email<br><input name="email" type="email" required style="width:100%;padding:8px"></p><p>Admin password (min 8)<br><input name="password" type="password" required minlength="8" style="width:100%;padding:8px"></p><button style="padding:10px 18px">Install</button></form></body>';
    exit;
}
if (isset($_GET['install'])) run_install();
// ===================== REST API (?r=route) =====================
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

$R = [];
function route(string $n, string $role, callable $fn): void { global $R; $R[$n] = [$role, $fn]; }
function uid(): int { return (int)me()['id']; }
function clean_images($v): array {
    $list = is_array($v) ? $v : explode(',', (string)$v); $o = [];
    foreach ($list as $p) { $p = trim((string)$p); if (preg_match('#^uploads/[a-f0-9]{32}\.(jpg|png|webp|gif)$#', $p)) $o[] = $p; }
    return array_slice($o, 0, 8);
}
function cart_id(int $u): int {
    $c = one('SELECT id FROM carts WHERE user_id=?', [$u]);
    if (!$c) { q('INSERT INTO carts(user_id) VALUES(?)', [$u]); $c = db()->lastInsertId(); }
    return (int)$c;
}
function coupon_calc(string $code, float $sub): array {
    $code = strtoupper(trim($code));
    if ($code === '') return [0.0, null, null];
    $c = row('SELECT * FROM coupons WHERE code=? AND is_active=1 AND (expires_at IS NULL OR expires_at>=CURDATE()) AND (usage_limit=0 OR used<usage_limit)', [$code]);
    if (!$c) return [0.0, 'Invalid or expired coupon', null];
    if ($sub < $c['min_order']) return [0.0, 'Minimum order for this coupon is ₹' . $c['min_order'], null];
    $d = $c['type'] === 'percent' ? $sub * $c['value'] / 100 : (float)$c['value'];
    if ($c['max_discount'] > 0) $d = min($d, (float)$c['max_discount']);
    return [round(min($d, $sub), 2), null, $c['code']];
}
function shipping_for(float $sub): float { return $sub >= FREE_SHIP_ABOVE ? 0.0 : (float)SHIP_FEE; }
function add_event(int $oid, string $status, string $note = ''): void { q('INSERT INTO order_events(order_id,status,note) VALUES(?,?,?)', [$oid, $status, $note]); }
function sync_order_status(int $oid): void {
    $o = row('SELECT status FROM orders WHERE id=?', [$oid]);
    if (!$o || !in_array($o['status'], ['placed', 'confirmed', 'packed'], true)) return;
    $st = array_column(rows("SELECT status FROM order_items WHERE order_id=? AND status<>'cancelled'", [$oid]), 'status');
    if (!$st) return;
    $new = 'placed';
    if (!array_diff($st, ['packed'])) $new = 'packed';
    elseif (!array_diff($st, ['confirmed', 'packed'])) $new = 'confirmed';
    if ($new !== $o['status']) {
        q('UPDATE orders SET status=? WHERE id=?', [$new, $oid]); add_event($oid, $new);
        notify('user', (int)one('SELECT user_id FROM orders WHERE id=?', [$oid]), 'Order #' . $oid . ' ' . $new, 'Your order status was updated to ' . $new . '.');
    }
}
function mark_delivered(int $oid): void {
    q("UPDATE orders SET status='delivered',delivered_at=NOW() WHERE id=?", [$oid]);
    q("UPDATE order_items SET status='delivered' WHERE order_id=? AND status<>'cancelled'", [$oid]);
    $o = row('SELECT * FROM orders WHERE id=?', [$oid]);
    if ($o['payment_method'] === 'cod') {
        q("UPDATE orders SET payment_status='paid' WHERE id=?", [$oid]);
        q("UPDATE payments SET status='paid' WHERE order_id=?", [$oid]);
    }
    add_event($oid, 'delivered');
    notify('user', (int)$o['user_id'], 'Order #' . $oid . ' delivered', 'Your order was delivered. Enjoy!');
}
function restock_order(int $oid): void {
    foreach (rows("SELECT product_id,qty FROM order_items WHERE order_id=? AND product_id IS NOT NULL AND status<>'cancelled'", [$oid]) as $it)
        q('UPDATE products SET stock=stock+? WHERE id=?', [$it['qty'], $it['product_id']]);
}
function cancel_order_core(int $oid, string $note): void {
    $o = row('SELECT * FROM orders WHERE id=? FOR UPDATE', [$oid]);
    restock_order($oid);
    q("UPDATE order_items SET status='cancelled' WHERE order_id=?", [$oid]);
    q("UPDATE orders SET status='cancelled' WHERE id=?", [$oid]);
    add_event($oid, 'cancelled', $note);
    if ($o['payment_status'] === 'paid') {
        q("INSERT INTO refunds(order_id,user_id,type,reason,amount) VALUES(?,?,'refund',?,?)", [$oid, $o['user_id'], 'Order cancelled: ' . $note, $o['total']]);
    } else {
        q("UPDATE orders SET payment_status=IF(payment_status='paid','paid','failed') WHERE id=?", [$oid]);
        q("UPDATE payments SET status='failed' WHERE order_id=? AND status<>'paid'", [$oid]);
    }
    notify('user', (int)$o['user_id'], 'Order #' . $oid . ' cancelled', $note);
}
function rzp_create(int $paise, string $receipt): array {
    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => 1, CURLOPT_POST => 1, CURLOPT_USERPWD => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_TIMEOUT => 20,
        CURLOPT_POSTFIELDS => json_encode(['amount' => $paise, 'currency' => 'INR', 'receipt' => $receipt])]);
    $r = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
    $j = json_decode((string)$r, true);
    if ($code !== 200 || empty($j['id'])) fail('Payment gateway error: ' . ($j['error']['description'] ?? 'unavailable'), 502);
    return $j;
}
function save_product($sellerId): array {
    $id = intv('id'); $name = str('name', 200); $price = num('price'); $mrp = num('mrp'); $stock = max(0, intv('stock'));
    $cat = intv('category_id') ?: null;
    if ($name === '' || $price <= 0) fail('Name and a valid price are required');
    if ($mrp < $price) $mrp = $price;
    $desc = mb_substr(trim((string)inp('description', '')), 0, 5000);
    $active = inp('is_active', 1) ? 1 : 0;
    if ($cat && !one('SELECT id FROM categories WHERE id=?', [$cat])) fail('Invalid category');
    if ($id) {
        $own = row('SELECT seller_id FROM products WHERE id=?', [$id]);
        if (!$own) fail('Product not found', 404);
        if ($sellerId !== null && (int)$own['seller_id'] !== $sellerId) fail('Not allowed', 403);
        q('UPDATE products SET category_id=?,name=?,description=?,price=?,mrp=?,stock=?,is_active=? WHERE id=?', [$cat, $name, $desc, $price, $mrp, $stock, $active, $id]);
    } else {
        q('INSERT INTO products(seller_id,category_id,name,description,price,mrp,stock,is_active) VALUES(?,?,?,?,?,?,?,?)', [$sellerId, $cat, $name, $desc, $price, $mrp, $stock, $active]);
        $id = (int)db()->lastInsertId();
    }
    q('DELETE FROM product_images WHERE product_id=?', [$id]);
    foreach (clean_images(inp('images', '')) as $i => $p) q('INSERT INTO product_images(product_id,path,sort) VALUES(?,?,?)', [$id, $p, $i]);
    return ['ok' => 1, 'id' => $id];
}
function product_select(): string {
    return "SELECT p.*, c.name AS category, s.shop_name AS seller,
      (SELECT GROUP_CONCAT(path ORDER BY sort,id SEPARATOR ',') FROM product_images WHERE product_id=p.id) AS images,
      (SELECT path FROM product_images WHERE product_id=p.id ORDER BY sort,id LIMIT 1) AS image
      FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN sellers s ON s.id=p.seller_id";
}
function valid_date($d): bool { return is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d); }

/* ================= PUBLIC ================= */
route('csrf', 'any', fn() => ['token' => csrf_token()]);
route('config', 'any', fn() => ['site' => SITE_NAME, 'upi' => setting('upi_id', UPI_ID), 'razorpay_key' => RAZORPAY_KEY_ID ?: null,
    'free_ship' => FREE_SHIP_ABOVE, 'ship_fee' => SHIP_FEE, 'return_days' => RETURN_DAYS, 'support_email' => setting('support_email')]);
route('me', 'any', function () {
    $a = me(); if (!$a) return ['auth' => null];
    $r = ['auth' => $a, 'unread' => (int)one('SELECT COUNT(*) FROM notifications WHERE user_type=? AND user_id=? AND is_read=0', [$a['role'], $a['id']])];
    if ($a['role'] === 'user') $r['cart'] = (int)one('SELECT COALESCE(SUM(ci.qty),0) FROM cart_items ci JOIN carts c ON c.id=ci.cart_id WHERE c.user_id=?', [$a['id']]);
    return $r;
});
route('register', 'any', function () {
    $name = str('name', 100); $email = strtolower(str('email', 150)); $phone = str('phone', 20); $pw = (string)inp('password', '');
    if ($name === '' || !valid_email($email)) fail('Enter your name and a valid email');
    if (strlen($pw) < 8) fail('Password must be at least 8 characters');
    if ($phone !== '' && !preg_match('/^[0-9+\- ]{7,20}$/', $phone)) fail('Invalid phone number');
    if (one('SELECT id FROM users WHERE email=?', [$email])) fail('Email already registered');
    q('INSERT INTO users(name,email,phone,password_hash) VALUES(?,?,?,?)', [$name, $email, $phone, password_hash($pw, PASSWORD_DEFAULT)]);
    $id = (int)db()->lastInsertId(); cart_id($id);
    session_regenerate_id(true); $_SESSION['auth'] = ['role' => 'user', 'id' => $id, 'name' => $name];
    notify('user', $id, 'Welcome to ' . SITE_NAME . '!', 'Use code WELCOME10 on your first order.');
    return ['ok' => 1, 'auth' => $_SESSION['auth']];
});
route('seller_register', 'any', function () {
    $name = str('name', 100); $shop = str('shop_name', 150); $email = strtolower(str('email', 150)); $phone = str('phone', 20); $pw = (string)inp('password', '');
    if ($name === '' || $shop === '' || !valid_email($email)) fail('Fill in name, shop name and a valid email');
    if (strlen($pw) < 8) fail('Password must be at least 8 characters');
    if (one('SELECT id FROM sellers WHERE email=?', [$email])) fail('Email already registered');
    q('INSERT INTO sellers(name,shop_name,email,phone,password_hash) VALUES(?,?,?,?,?)', [$name, $shop, $email, $phone, password_hash($pw, PASSWORD_DEFAULT)]);
    foreach (rows('SELECT id FROM admins') as $a) notify('admin', (int)$a['id'], 'New seller request', $shop . ' wants to sell on the platform.');
    return ['ok' => 1, 'message' => 'Registered. You can log in once an admin approves your account.'];
});
route('login', 'any', function () {
    $role = str('role', 10); $email = strtolower(str('email', 150)); $pw = (string)inp('password', '');
    $tables = ['user' => 'users', 'admin' => 'admins', 'seller' => 'sellers', 'agent' => 'delivery_agents'];
    if (!isset($tables[$role])) fail('Invalid role');
    $_SESSION['tries'] = array_values(array_filter($_SESSION['tries'] ?? [], fn($t) => $t > time() - 300));
    if (count($_SESSION['tries']) >= 8) fail('Too many attempts. Try again in a few minutes.', 429);
    $u = row('SELECT * FROM ' . $tables[$role] . ' WHERE email=?', [$email]);
    if (!$u || !password_verify($pw, $u['password_hash'])) { $_SESSION['tries'][] = time(); fail('Wrong email or password', 401); }
    if ($role === 'user' && $u['is_blocked']) fail('Your account is blocked. Please contact support.', 403);
    if ($role === 'seller' && $u['status'] !== 'approved') fail($u['status'] === 'pending' ? 'Your seller account is awaiting admin approval.' : 'Your seller account is blocked.', 403);
    if ($role === 'agent' && !$u['is_active']) fail('This account is disabled', 403);
    session_regenerate_id(true);
    $_SESSION['auth'] = ['role' => $role, 'id' => (int)$u['id'], 'name' => $u['name']];
    return ['ok' => 1, 'auth' => $_SESSION['auth']];
});
route('logout', 'any', function () { unset($_SESSION['auth']); session_regenerate_id(true); return ['ok' => 1]; });
route('categories', 'any', fn() => rows('SELECT id,name,image FROM categories WHERE is_active=1 ORDER BY name'));
route('banners', 'any', fn() => rows('SELECT id,title,image,link FROM banners WHERE is_active=1 ORDER BY id DESC'));
route('products', 'any', function () {
    $w = ['p.is_active=1', "(p.seller_id IS NULL OR s.status='approved')"]; $a = [];
    $qs = trim((string)($_GET['q'] ?? ''));
    if ($qs !== '') { $w[] = 'p.name LIKE ?'; $a[] = '%' . addcslashes(mb_substr($qs, 0, 60), '%_\\') . '%'; }
    if (!empty($_GET['cat'])) { $w[] = 'p.category_id=?'; $a[] = (int)$_GET['cat']; }
    $order = ['new' => 'p.id DESC', 'low' => 'p.price ASC', 'high' => 'p.price DESC'][$_GET['sort'] ?? 'new'] ?? 'p.id DESC';
    $page = max(1, (int)($_GET['page'] ?? 1)); $per = 20; $off = ($page - 1) * $per;
    $wu = me() && me()['role'] === 'user' ? uid() : 0;
    $base = ' FROM products p LEFT JOIN sellers s ON s.id=p.seller_id WHERE ' . implode(' AND ', $w);
    $total = (int)one('SELECT COUNT(*)' . $base, $a);
    $items = rows('SELECT p.id,p.name,p.price,p.mrp,p.stock,
        (SELECT path FROM product_images WHERE product_id=p.id ORDER BY sort,id LIMIT 1) AS image,
        (SELECT COUNT(*) FROM wishlist wl WHERE wl.product_id=p.id AND wl.user_id=' . $wu . ') AS wished' . $base . " ORDER BY $order LIMIT $per OFFSET $off", $a);
    return ['items' => $items, 'total' => $total, 'page' => $page, 'pages' => (int)ceil($total / $per)];
});
route('product', 'any', function () {
    $id = (int)($_GET['id'] ?? 0);
    $p = row(product_select() . " WHERE p.id=? AND p.is_active=1 AND (p.seller_id IS NULL OR s.status='approved')", [$id]);
    if (!$p) fail('Product not found', 404);
    $p['images'] = $p['images'] ? explode(',', $p['images']) : [];
    $p['reviews'] = rows('SELECT r.rating,r.comment,r.created_at,u.name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? ORDER BY r.id DESC LIMIT 30', [$id]);
    $p['rating'] = $p['reviews'] ? round(array_sum(array_column($p['reviews'], 'rating')) / count($p['reviews']), 1) : null;
    $p['wished'] = me() && me()['role'] === 'user' ? (int)one('SELECT COUNT(*) FROM wishlist WHERE user_id=? AND product_id=?', [uid(), $id]) : 0;
    unset($p['seller_id']);
    return $p;
});

/* ================= ANY LOGGED-IN ROLE ================= */
route('notifs', 'any', function () {
    $a = me(); if (!$a) fail('Please log in', 401);
    return rows('SELECT id,title,body,is_read,created_at FROM notifications WHERE user_type=? AND user_id=? ORDER BY id DESC LIMIT 60', [$a['role'], $a['id']]);
});
route('notifs_read', 'any', function () {
    $a = me(); if (!$a) fail('Please log in', 401);
    q('UPDATE notifications SET is_read=1 WHERE user_type=? AND user_id=?', [$a['role'], $a['id']]);
});
route('upload', 'any', function () {
    $a = me(); if (!$a || !in_array($a['role'], ['admin', 'seller'], true)) fail('Please log in', 401);
    $f = $_FILES['file'] ?? null;
    if (!$f || $f['error'] !== UPLOAD_ERR_OK) fail('Upload failed');
    if ($f['size'] > 3 * 1024 * 1024) fail('Image must be under 3 MB');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
    if (!$ext || !@getimagesize($f['tmp_name'])) fail('Only JPG, PNG, WEBP or GIF images are allowed');
    ensure_uploads();
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) fail('Could not save file', 500);
    return ['path' => 'uploads/' . $name];
});

/* ================= CUSTOMER ================= */
route('cart_get', 'user', function () {
    $items = rows('SELECT ci.product_id,ci.qty,p.name,p.price,p.mrp,p.stock,p.is_active,
        (SELECT path FROM product_images WHERE product_id=p.id ORDER BY sort,id LIMIT 1) AS image
        FROM cart_items ci JOIN carts c ON c.id=ci.cart_id JOIN products p ON p.id=ci.product_id WHERE c.user_id=? ORDER BY ci.id DESC', [uid()]);
    $sub = 0; foreach ($items as $i) $sub += $i['price'] * $i['qty'];
    return ['items' => $items, 'subtotal' => round($sub, 2), 'shipping' => $items ? shipping_for($sub) : 0];
});
route('cart_add', 'user', function () {
    $pid = intv('product_id'); $qty = max(1, intv('qty'));
    $p = row('SELECT stock,is_active FROM products WHERE id=?', [$pid]);
    if (!$p || !$p['is_active']) fail('Product unavailable');
    $cid = cart_id(uid()); $cur = (int)one('SELECT qty FROM cart_items WHERE cart_id=? AND product_id=?', [$cid, $pid]);
    $new = min($cur + $qty, 20);
    if ($new > $p['stock']) fail('Only ' . $p['stock'] . ' in stock');
    q('INSERT INTO cart_items(cart_id,product_id,qty) VALUES(?,?,?) ON DUPLICATE KEY UPDATE qty=VALUES(qty)', [$cid, $pid, $new]);
    return ['ok' => 1];
});
route('cart_set', 'user', function () {
    $pid = intv('product_id'); $qty = intv('qty'); $cid = cart_id(uid());
    if ($qty <= 0) { q('DELETE FROM cart_items WHERE cart_id=? AND product_id=?', [$cid, $pid]); return ['ok' => 1]; }
    $stock = (int)one('SELECT stock FROM products WHERE id=?', [$pid]);
    if ($qty > min($stock, 20)) fail('Only ' . min($stock, 20) . ' available');
    q('UPDATE cart_items SET qty=? WHERE cart_id=? AND product_id=?', [$qty, $cid, $pid]);
});
route('wish_toggle', 'user', function () {
    $pid = intv('product_id');
    if (one('SELECT id FROM wishlist WHERE user_id=? AND product_id=?', [uid(), $pid])) { q('DELETE FROM wishlist WHERE user_id=? AND product_id=?', [uid(), $pid]); return ['wished' => 0]; }
    if (!one('SELECT id FROM products WHERE id=?', [$pid])) fail('Product not found', 404);
    q('INSERT INTO wishlist(user_id,product_id) VALUES(?,?)', [uid(), $pid]); return ['wished' => 1];
});
route('wish_list', 'user', fn() => rows('SELECT p.id,p.name,p.price,p.mrp,p.stock,1 AS wished,(SELECT path FROM product_images WHERE product_id=p.id ORDER BY sort,id LIMIT 1) AS image
    FROM wishlist w JOIN products p ON p.id=w.product_id WHERE w.user_id=? AND p.is_active=1 ORDER BY w.id DESC', [uid()]));
route('addr_list', 'user', fn() => rows('SELECT * FROM addresses WHERE user_id=? ORDER BY is_default DESC,id DESC', [uid()]));
route('addr_save', 'user', function () {
    $f = ['name' => str('name', 100), 'phone' => str('phone', 20), 'line1' => str('line1', 255), 'city' => str('city', 100), 'state' => str('state', 100), 'pincode' => str('pincode', 12)];
    foreach ($f as $v) if ($v === '') fail('Please fill in all address fields');
    if (!preg_match('/^[0-9+\- ]{7,20}$/', $f['phone'])) fail('Invalid phone number');
    if (!preg_match('/^[A-Za-z0-9 \-]{4,12}$/', $f['pincode'])) fail('Invalid pincode');
    $def = inp('is_default') ? 1 : 0; $id = intv('id');
    if (!$id && !one('SELECT id FROM addresses WHERE user_id=?', [uid()])) $def = 1;
    if ($def) q('UPDATE addresses SET is_default=0 WHERE user_id=?', [uid()]);
    if ($id) {
        if (!one('SELECT id FROM addresses WHERE id=? AND user_id=?', [$id, uid()])) fail('Not found', 404);
        q('UPDATE addresses SET name=?,phone=?,line1=?,city=?,state=?,pincode=?,is_default=IF(?=1,1,is_default) WHERE id=?', [...array_values($f), $def, $id]);
    } else {
        q('INSERT INTO addresses(user_id,name,phone,line1,city,state,pincode,is_default) VALUES(?,?,?,?,?,?,?,?)', [uid(), ...array_values($f), $def]); $id = (int)db()->lastInsertId();
    }
    return ['ok' => 1, 'id' => $id];
});
route('addr_delete', 'user', function () { q('DELETE FROM addresses WHERE id=? AND user_id=?', [intv('id'), uid()]); });
route('coupon_check', 'user', function () {
    [$d, $err, $code] = coupon_calc(str('code', 30), num('subtotal'));
    if ($err) fail($err);
    return ['discount' => $d, 'code' => $code];
});
route('place_order', 'user', function () {
    $uid = uid(); $mode = str('mode', 5); $pm = str('payment_method', 10);
    if (!in_array($pm, ['cod', 'upi', 'online'], true)) fail('Choose a payment method');
    if ($pm === 'online' && (!RAZORPAY_KEY_ID || !RAZORPAY_KEY_SECRET)) fail('Online payment is not configured yet');
    $addr = row('SELECT * FROM addresses WHERE id=? AND user_id=?', [intv('address_id'), $uid]);
    if (!$addr) fail('Select a delivery address');
    $lines = $mode === 'buy'
        ? [['product_id' => intv('product_id'), 'qty' => min(20, max(1, intv('qty')))]]
        : rows('SELECT ci.product_id,ci.qty FROM cart_items ci JOIN carts c ON c.id=ci.cart_id WHERE c.user_id=?', [$uid]);
    if (!$lines) fail('Your cart is empty');
    $pdo = db(); $pdo->beginTransaction();
    try {
        $sub = 0; $items = [];
        foreach ($lines as $l) {
            $p = row('SELECT p.*,s.status AS sstatus FROM products p LEFT JOIN sellers s ON s.id=p.seller_id WHERE p.id=? FOR UPDATE', [$l['product_id']]);
            if (!$p || !$p['is_active'] || ($p['seller_id'] && $p['sstatus'] !== 'approved')) throw new RuntimeException('A product in your order is no longer available');
            if ($p['stock'] < $l['qty']) throw new RuntimeException($p['name'] . ' has only ' . $p['stock'] . ' left');
            $sub += $p['price'] * $l['qty']; $items[] = [$p, (int)$l['qty']];
        }
        [$disc, $err, $code] = coupon_calc(str('coupon', 30), $sub);
        if ($err) throw new RuntimeException($err);
        $ship = shipping_for($sub); $total = round($sub + $ship - $disc, 2);
        $text = $addr['line1'] . ', ' . $addr['city'] . ', ' . $addr['state'] . ' - ' . $addr['pincode'];
        q('INSERT INTO orders(user_id,ship_name,ship_phone,address_text,subtotal,shipping,discount,total,coupon_code,payment_method) VALUES(?,?,?,?,?,?,?,?,?,?)',
            [$uid, $addr['name'], $addr['phone'], $text, round($sub, 2), $ship, $disc, $total, $code, $pm]);
        $oid = (int)$pdo->lastInsertId();
        foreach ($items as [$p, $qty]) {
            q('INSERT INTO order_items(order_id,product_id,seller_id,name,price,qty) VALUES(?,?,?,?,?,?)', [$oid, $p['id'], $p['seller_id'], $p['name'], $p['price'], $qty]);
            q('UPDATE products SET stock=stock-? WHERE id=?', [$qty, $p['id']]);
            if ($p['seller_id']) notify('seller', (int)$p['seller_id'], 'New order #' . $oid, $p['name'] . ' × ' . $qty);
        }
        q('INSERT INTO payments(order_id,method,amount) VALUES(?,?,?)', [$oid, $pm, $total]);
        if ($code) q('UPDATE coupons SET used=used+1 WHERE code=?', [$code]);
        if ($mode !== 'buy') q('DELETE ci FROM cart_items ci JOIN carts c ON c.id=ci.cart_id WHERE c.user_id=?', [$uid]);
        add_event($oid, 'placed', 'Order placed (' . strtoupper($pm) . ')');
        $pdo->commit();
    } catch (RuntimeException $e) { $pdo->rollBack(); fail($e->getMessage()); }
    catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    notify('user', $uid, 'Order #' . $oid . ' placed', 'Total ₹' . $total . '. We will keep you updated.');
    foreach (rows('SELECT id FROM admins') as $a) notify('admin', (int)$a['id'], 'New order #' . $oid, 'Total ₹' . $total . ' via ' . strtoupper($pm));
    return ['order_id' => $oid, 'total' => $total, 'method' => $pm];
});
route('pay_init', 'user', function () {
    $o = row("SELECT * FROM orders WHERE id=? AND user_id=? AND payment_method='online' AND payment_status IN ('pending','failed') AND status='placed'", [intv('order_id'), uid()]);
    if (!$o) fail('Order not payable');
    $g = rzp_create((int)round($o['total'] * 100), 'order_' . $o['id']);
    q('UPDATE payments SET gateway_order_id=?,status=\'pending\' WHERE order_id=?', [$g['id'], $o['id']]);
    $u = row('SELECT name,email,phone FROM users WHERE id=?', [uid()]);
    return ['key' => RAZORPAY_KEY_ID, 'gateway_order_id' => $g['id'], 'amount' => (int)$g['amount'], 'user' => $u];
});
route('pay_verify', 'user', function () {
    $oid = intv('order_id'); $gid = str('razorpay_order_id', 64); $pid = str('razorpay_payment_id', 64); $sig = str('razorpay_signature', 128);
    $pay = row('SELECT p.* FROM payments p JOIN orders o ON o.id=p.order_id WHERE p.order_id=? AND o.user_id=?', [$oid, uid()]);
    if (!$pay || $pay['gateway_order_id'] !== $gid) fail('Payment mismatch');
    if (!hash_equals(hash_hmac('sha256', $gid . '|' . $pid, RAZORPAY_KEY_SECRET), $sig)) fail('Payment verification failed');
    q("UPDATE payments SET status='paid',txn_ref=? WHERE id=?", [$pid, $pay['id']]);
    q("UPDATE orders SET payment_status='paid' WHERE id=?", [$oid]);
    add_event($oid, 'payment', 'Online payment received');
    return ['ok' => 1];
});
route('pay_confirm', 'user', function () {
    $oid = intv('order_id'); $ref = strtoupper(str('txn_ref', 30));
    if (!preg_match('/^[A-Z0-9]{6,30}$/', $ref)) fail('Enter the UPI transaction / UTR number (6-30 letters or digits)');
    $o = row("SELECT id FROM orders WHERE id=? AND user_id=? AND payment_method='upi' AND payment_status IN ('pending','verifying','failed')", [$oid, uid()]);
    if (!$o) fail('Order not found');
    q("UPDATE payments SET status='verifying',txn_ref=? WHERE order_id=?", [$ref, $oid]);
    q("UPDATE orders SET payment_status='verifying' WHERE id=?", [$oid]);
    add_event($oid, 'payment', 'UPI reference submitted, awaiting verification');
    foreach (rows('SELECT id FROM admins') as $a) notify('admin', (int)$a['id'], 'Verify UPI payment', 'Order #' . $oid . ' ref ' . $ref);
});
route('orders', 'user', fn() => rows("SELECT o.id,o.total,o.status,o.payment_method,o.payment_status,o.created_at,
    (SELECT GROUP_CONCAT(name SEPARATOR ', ') FROM order_items WHERE order_id=o.id) AS items,
    (SELECT pi.path FROM order_items oi JOIN product_images pi ON pi.product_id=oi.product_id WHERE oi.order_id=o.id ORDER BY pi.sort,pi.id LIMIT 1) AS image
    FROM orders o WHERE o.user_id=? ORDER BY o.id DESC LIMIT 100", [uid()]));
route('order', 'user', function () {
    $o = row('SELECT * FROM orders WHERE id=? AND user_id=?', [(int)($_GET['id'] ?? 0), uid()]);
    if (!$o) fail('Order not found', 404);
    $o['items'] = rows('SELECT oi.*,(SELECT path FROM product_images WHERE product_id=oi.product_id ORDER BY sort,id LIMIT 1) AS image FROM order_items oi WHERE order_id=?', [$o['id']]);
    $o['events'] = rows('SELECT status,note,created_at FROM order_events WHERE order_id=? ORDER BY id', [$o['id']]);
    $o['refund'] = row('SELECT type,reason,status,admin_note,amount FROM refunds WHERE order_id=? ORDER BY id DESC LIMIT 1', [$o['id']]);
    $o['agent'] = $o['agent_id'] ? row('SELECT name,phone FROM delivery_agents WHERE id=?', [$o['agent_id']]) : null;
    $o['can_cancel'] = in_array($o['status'], ['placed', 'confirmed'], true);
    $o['can_return'] = $o['status'] === 'delivered' && !$o['refund'] && strtotime($o['delivered_at']) > time() - RETURN_DAYS * 86400;
    $o['can_pay'] = $o['status'] === 'placed' && in_array($o['payment_method'], ['upi', 'online'], true) && in_array($o['payment_status'], ['pending', 'failed'], true);
    return $o;
});
route('cancel_order', 'user', function () {
    $oid = intv('id'); $pdo = db(); $pdo->beginTransaction();
    $o = row('SELECT * FROM orders WHERE id=? AND user_id=? FOR UPDATE', [$oid, uid()]);
    if (!$o || !in_array($o['status'], ['placed', 'confirmed'], true)) { $pdo->rollBack(); fail('This order can no longer be cancelled'); }
    cancel_order_core($oid, str('reason', 200) ?: 'Cancelled by customer'); $pdo->commit();
});
route('refund_request', 'user', function () {
    $o = row("SELECT * FROM orders WHERE id=? AND user_id=? AND status='delivered'", [intv('order_id'), uid()]);
    if (!$o) fail('Only delivered orders can be returned');
    if (strtotime($o['delivered_at']) < time() - RETURN_DAYS * 86400) fail('The ' . RETURN_DAYS . '-day return window has passed');
    if (one('SELECT id FROM refunds WHERE order_id=?', [$o['id']])) fail('A request already exists for this order');
    $type = str('type', 8) === 'return' ? 'return' : 'refund'; $reason = str('reason', 500);
    if (strlen($reason) < 5) fail('Please describe the reason');
    q('INSERT INTO refunds(order_id,user_id,type,reason,amount) VALUES(?,?,?,?,?)', [$o['id'], uid(), $type, $reason, $o['total']]);
    foreach (rows('SELECT id FROM admins') as $a) notify('admin', (int)$a['id'], 'New ' . $type . ' request', 'Order #' . $o['id']);
});
route('review_add', 'user', function () {
    $pid = intv('product_id'); $r = intv('rating');
    if ($r < 1 || $r > 5) fail('Rating must be 1-5');
    if (!one("SELECT oi.id FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE o.user_id=? AND oi.product_id=? AND o.status='delivered' LIMIT 1", [uid(), $pid])) fail('You can review products you have received');
    q('INSERT INTO reviews(product_id,user_id,rating,comment) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE rating=VALUES(rating),comment=VALUES(comment)', [$pid, uid(), $r, str('comment', 1000)]);
});
route('profile_get', 'user', fn() => row('SELECT name,email,phone FROM users WHERE id=?', [uid()]));
route('profile_save', 'user', function () {
    $name = str('name', 100); $phone = str('phone', 20);
    if ($name === '') fail('Name is required');
    q('UPDATE users SET name=?,phone=? WHERE id=?', [$name, $phone, uid()]); $_SESSION['auth']['name'] = $name;
    $new = (string)inp('new_password', '');
    if ($new !== '') {
        if (strlen($new) < 8) fail('New password must be at least 8 characters');
        if (!password_verify((string)inp('old_password', ''), one('SELECT password_hash FROM users WHERE id=?', [uid()]))) fail('Current password is wrong');
        q('UPDATE users SET password_hash=? WHERE id=?', [password_hash($new, PASSWORD_DEFAULT), uid()]);
    }
});
route('support_list', 'user', fn() => rows('SELECT id,subject,message,reply,status,created_at FROM support_tickets WHERE user_id=? ORDER BY id DESC', [uid()]));
route('support_create', 'user', function () {
    $s = str('subject', 150); $m = str('message', 2000);
    if ($s === '' || strlen($m) < 5) fail('Enter a subject and message');
    q('INSERT INTO support_tickets(user_id,subject,message) VALUES(?,?,?)', [uid(), $s, $m]);
    foreach (rows('SELECT id FROM admins') as $a) notify('admin', (int)$a['id'], 'New support ticket', $s);
});

/* ================= ADMIN ================= */
route('a_dash', 'admin', function () {
    $cards = [
        ['Revenue (delivered)', '₹' . number_format((float)one("SELECT COALESCE(SUM(total),0) FROM orders WHERE status='delivered'"), 2)],
        ['Total orders', one('SELECT COUNT(*) FROM orders')], ['Pending orders', one("SELECT COUNT(*) FROM orders WHERE status IN ('placed','confirmed','packed')")],
        ['Customers', one('SELECT COUNT(*) FROM users')], ['Sellers', one("SELECT COUNT(*) FROM sellers WHERE status='approved'")],
        ['Seller requests', one("SELECT COUNT(*) FROM sellers WHERE status='pending'")], ['Products', one('SELECT COUNT(*) FROM products')],
        ['Pending refunds', one("SELECT COUNT(*) FROM refunds WHERE status='pending'")], ['UPI to verify', one("SELECT COUNT(*) FROM payments WHERE status='verifying'")],
        ['Open tickets', one("SELECT COUNT(*) FROM support_tickets WHERE status='open'")],
    ];
    $map = array_column(rows("SELECT DATE(created_at) d,SUM(total) t FROM orders WHERE status NOT IN ('cancelled','returned') AND created_at>=CURDATE()-INTERVAL 6 DAY GROUP BY DATE(created_at)"), 't', 'd');
    $chart = []; for ($i = 6; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i day")); $chart[] = [date('d M', strtotime($d)), (float)($map[$d] ?? 0)]; }
    return ['cards' => $cards, 'chart' => ['title' => 'Sales – last 7 days (₹)', 'rows' => $chart]];
});
route('a_report', 'admin', function () {
    $from = $_GET['from'] ?? date('Y-m-01'); $to = $_GET['to'] ?? date('Y-m-d');
    if (!valid_date($from) || !valid_date($to)) fail('Invalid dates');
    $a = [$from, $to]; $where = "o.created_at>=? AND o.created_at<DATE_ADD(?,INTERVAL 1 DAY)";
    $s = row("SELECT COUNT(*) n, COALESCE(SUM(CASE WHEN status NOT IN ('cancelled','returned') THEN total END),0) rev, COALESCE(SUM(CASE WHEN status='delivered' THEN total END),0) del,
        SUM(status='cancelled') canc, COALESCE(SUM(discount),0) disc FROM orders o WHERE $where", $a);
    $ref = (float)one("SELECT COALESCE(SUM(amount),0) FROM refunds WHERE status='approved' AND created_at>=? AND created_at<DATE_ADD(?,INTERVAL 1 DAY)", $a);
    return ['cards' => [['Orders', $s['n']], ['Revenue', '₹' . number_format((float)$s['rev'], 2)], ['Delivered value', '₹' . number_format((float)$s['del'], 2)], ['Cancelled', (int)$s['canc']], ['Discounts given', '₹' . number_format((float)$s['disc'], 2)], ['Refunds approved', '₹' . number_format($ref, 2)]],
        'tables' => [
            ['title' => 'Daily sales', 'cols' => [['d', 'Date'], ['n', 'Orders'], ['t', 'Sales', 'money']], 'rows' => rows("SELECT DATE(created_at) d,COUNT(*) n,SUM(total) t FROM orders o WHERE status NOT IN ('cancelled','returned') AND $where GROUP BY DATE(created_at) ORDER BY d DESC", $a)],
            ['title' => 'Top products', 'cols' => [['name', 'Product'], ['qty', 'Units'], ['t', 'Sales', 'money']], 'rows' => rows("SELECT oi.name,SUM(oi.qty) qty,SUM(oi.qty*oi.price) t FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.status<>'cancelled' AND $where GROUP BY oi.name ORDER BY t DESC LIMIT 15", $a)],
            ['title' => 'By payment method', 'cols' => [['payment_method', 'Method'], ['n', 'Orders'], ['t', 'Sales', 'money']], 'rows' => rows("SELECT payment_method,COUNT(*) n,SUM(total) t FROM orders o WHERE status NOT IN ('cancelled','returned') AND $where GROUP BY payment_method", $a)],
        ]];
});
route('a_products', 'admin', fn() => rows(product_select() . ' ORDER BY p.id DESC LIMIT 500'));
route('a_product_save', 'admin', fn() => save_product(null));
route('a_product_delete', 'admin', function () { q('DELETE FROM products WHERE id=?', [intv('id')]); });
route('a_categories', 'admin', fn() => rows('SELECT * FROM categories ORDER BY name'));
route('a_category_save', 'admin', function () {
    $n = str('name', 100); if ($n === '') fail('Name required'); $id = intv('id'); $img = clean_images(inp('image', ''))[0] ?? null; $act = inp('is_active', 1) ? 1 : 0;
    if ($id) q('UPDATE categories SET name=?,image=?,is_active=? WHERE id=?', [$n, $img, $act, $id]); else q('INSERT INTO categories(name,image,is_active) VALUES(?,?,?)', [$n, $img, $act]);
});
route('a_category_delete', 'admin', function () { q('DELETE FROM categories WHERE id=?', [intv('id')]); });
route('a_users', 'admin', fn() => rows('SELECT u.id,u.name,u.email,u.phone,u.is_blocked,u.created_at,(SELECT COUNT(*) FROM orders WHERE user_id=u.id) AS orders FROM users u ORDER BY u.id DESC LIMIT 500'));
route('a_user_block', 'admin', function () { q('UPDATE users SET is_blocked=? WHERE id=?', [intv('blocked') ? 1 : 0, intv('id')]); });
route('a_sellers', 'admin', fn() => rows('SELECT id,name,shop_name,email,phone,status,created_at,(SELECT COUNT(*) FROM products WHERE seller_id=sellers.id) AS products FROM sellers ORDER BY id DESC'));
route('a_seller_status', 'admin', function () {
    $s = str('status', 10); if (!in_array($s, ['pending', 'approved', 'blocked'], true)) fail('Invalid status');
    q('UPDATE sellers SET status=? WHERE id=?', [$s, intv('id')]); notify('seller', intv('id'), 'Account ' . $s, 'Your seller account is now ' . $s . '.');
});
route('a_agents', 'admin', fn() => rows('SELECT id,name,email,phone,is_active,created_at FROM delivery_agents ORDER BY id DESC'));
route('a_agent_save', 'admin', function () {
    $id = intv('id'); $n = str('name', 100); $e = strtolower(str('email', 150)); $ph = str('phone', 20); $pw = (string)inp('password', ''); $act = inp('is_active', 1) ? 1 : 0;
    if ($n === '' || !valid_email($e)) fail('Name and valid email required');
    if (one('SELECT id FROM delivery_agents WHERE email=? AND id<>?', [$e, $id])) fail('Email already used');
    if ($id) {
        q('UPDATE delivery_agents SET name=?,email=?,phone=?,is_active=? WHERE id=?', [$n, $e, $ph, $act, $id]);
        if ($pw !== '') { if (strlen($pw) < 8) fail('Password min 8 characters'); q('UPDATE delivery_agents SET password_hash=? WHERE id=?', [password_hash($pw, PASSWORD_DEFAULT), $id]); }
    } else {
        if (strlen($pw) < 8) fail('Password min 8 characters');
        q('INSERT INTO delivery_agents(name,email,phone,password_hash,is_active) VALUES(?,?,?,?,?)', [$n, $e, $ph, password_hash($pw, PASSWORD_DEFAULT), $act]);
    }
});
route('a_agent_delete', 'admin', function () { q('DELETE FROM delivery_agents WHERE id=?', [intv('id')]); });
route('a_orders', 'admin', function () {
    $w = ''; $a = []; $st = $_GET['status'] ?? '';
    if ($st !== '') { $w = 'WHERE o.status=?'; $a[] = $st; }
    return rows("SELECT o.id,o.created_at,o.total,o.status,o.payment_method,o.payment_status,o.agent_id,o.ship_name,o.ship_phone,o.address_text,u.name AS customer,ag.name AS agent,
        (SELECT GROUP_CONCAT(CONCAT(name,' x',qty) SEPARATOR ', ') FROM order_items WHERE order_id=o.id) AS items
        FROM orders o JOIN users u ON u.id=o.user_id LEFT JOIN delivery_agents ag ON ag.id=o.agent_id $w ORDER BY o.id DESC LIMIT 300", $a);
});
route('a_order_update', 'admin', function () {
    $oid = intv('id'); $o = row('SELECT * FROM orders WHERE id=?', [$oid]); if (!$o) fail('Order not found', 404);
    $st = str('status', 20); $agent = intv('agent_id') ?: null; $valid = ['placed', 'confirmed', 'packed', 'out_for_delivery', 'delivered', 'cancelled', 'returned'];
    if ($agent && !one('SELECT id FROM delivery_agents WHERE id=? AND is_active=1', [$agent])) fail('Invalid delivery agent');
    $pdo = db(); $pdo->beginTransaction();
    if ($agent && $agent != $o['agent_id']) { q('UPDATE orders SET agent_id=? WHERE id=?', [$agent, $oid]); add_event($oid, 'assigned', 'Delivery agent assigned'); notify('agent', $agent, 'New delivery #' . $oid, $o['address_text']); }
    if ($st !== '' && $st !== $o['status']) {
        if (!in_array($st, $valid, true)) { $pdo->rollBack(); fail('Invalid status'); }
        if (in_array($o['status'], ['cancelled', 'returned', 'delivered'], true) && $st !== 'returned') { $pdo->rollBack(); fail('This order is already closed'); }
        if ($st === 'cancelled') cancel_order_core($oid, 'Cancelled by admin');
        elseif ($st === 'delivered') mark_delivered($oid);
        else {
            q('UPDATE orders SET status=? WHERE id=?', [$st, $oid]);
            if (in_array($st, ['confirmed', 'packed'], true)) q("UPDATE order_items SET status=? WHERE order_id=? AND status NOT IN ('cancelled','delivered')", [$st, $oid]);
            add_event($oid, $st); notify('user', (int)$o['user_id'], 'Order #' . $oid . ' ' . $st, 'Your order status was updated.');
        }
    }
    $pdo->commit();
});
route('a_refunds', 'admin', fn() => rows('SELECT r.*,u.name AS customer FROM refunds r JOIN users u ON u.id=r.user_id ORDER BY r.status=\'pending\' DESC,r.id DESC LIMIT 300'));
route('a_refund_decide', 'admin', function () {
    $r = row("SELECT * FROM refunds WHERE id=? AND status='pending'", [intv('id')]); if (!$r) fail('Request not found or already decided');
    $dec = str('decision', 10) === 'approve' ? 'approved' : 'rejected'; $note = str('admin_note', 255);
    $pdo = db(); $pdo->beginTransaction();
    q('UPDATE refunds SET status=?,admin_note=? WHERE id=?', [$dec, $note, $r['id']]);
    if ($dec === 'approved') {
        q("UPDATE payments SET status='refunded' WHERE order_id=? AND status='paid'", [$r['order_id']]);
        q("UPDATE orders SET payment_status=IF(payment_status='paid','refunded',payment_status) WHERE id=?", [$r['order_id']]);
        if ($r['type'] === 'return') { restock_order((int)$r['order_id']); q("UPDATE orders SET status='returned' WHERE id=?", [$r['order_id']]); add_event((int)$r['order_id'], 'returned', 'Return approved'); }
    }
    $pdo->commit();
    notify('user', (int)$r['user_id'], ucfirst($r['type']) . ' request ' . $dec, 'Order #' . $r['order_id'] . ($note ? ': ' . $note : ''));
});
route('a_payments', 'admin', fn() => rows('SELECT p.id,p.order_id,p.method,p.amount,p.status,p.txn_ref,p.created_at,u.name AS customer FROM payments p JOIN orders o ON o.id=p.order_id JOIN users u ON u.id=o.user_id ORDER BY p.status=\'verifying\' DESC,p.id DESC LIMIT 300'));
route('a_payment_set', 'admin', function () {
    $s = str('status', 10); if (!in_array($s, ['paid', 'failed'], true)) fail('Invalid status');
    $p = row('SELECT * FROM payments WHERE id=?', [intv('id')]); if (!$p) fail('Not found', 404);
    q('UPDATE payments SET status=? WHERE id=?', [$s, $p['id']]); q('UPDATE orders SET payment_status=? WHERE id=?', [$s, $p['order_id']]);
    add_event((int)$p['order_id'], 'payment', 'Payment marked ' . $s);
    notify('user', (int)one('SELECT user_id FROM orders WHERE id=?', [$p['order_id']]), 'Payment ' . $s, 'Order #' . $p['order_id']);
});
route('a_banners', 'admin', fn() => rows('SELECT * FROM banners ORDER BY id DESC'));
route('a_banner_save', 'admin', function () {
    $img = clean_images(inp('image', ''))[0] ?? null; if (!$img) fail('Upload a banner image'); $id = intv('id'); $act = inp('is_active', 1) ? 1 : 0;
    if ($id) q('UPDATE banners SET title=?,image=?,link=?,is_active=? WHERE id=?', [str('title', 150), $img, str('link', 255), $act, $id]);
    else q('INSERT INTO banners(title,image,link,is_active) VALUES(?,?,?,?)', [str('title', 150), $img, str('link', 255), $act]);
});
route('a_banner_delete', 'admin', function () { q('DELETE FROM banners WHERE id=?', [intv('id')]); });
route('a_coupons', 'admin', fn() => rows('SELECT * FROM coupons ORDER BY id DESC'));
route('a_coupon_save', 'admin', function () {
    $code = strtoupper(str('code', 30)); $type = str('type', 8) === 'flat' ? 'flat' : 'percent'; $val = num('value'); $id = intv('id');
    if (!preg_match('/^[A-Z0-9]{3,30}$/', $code)) fail('Code: 3-30 letters/digits');
    if ($val <= 0 || ($type === 'percent' && $val > 100)) fail('Invalid value');
    $exp = valid_date(inp('expires_at')) ? inp('expires_at') : null; $act = inp('is_active', 1) ? 1 : 0;
    if (one('SELECT id FROM coupons WHERE code=? AND id<>?', [$code, $id])) fail('Code already exists');
    $args = [$code, $type, $val, num('min_order'), num('max_discount'), max(0, intv('usage_limit')), $exp, $act];
    if ($id) q('UPDATE coupons SET code=?,type=?,value=?,min_order=?,max_discount=?,usage_limit=?,expires_at=?,is_active=? WHERE id=?', [...$args, $id]);
    else q('INSERT INTO coupons(code,type,value,min_order,max_discount,usage_limit,expires_at,is_active) VALUES(?,?,?,?,?,?,?,?)', $args);
});
route('a_coupon_delete', 'admin', function () { q('DELETE FROM coupons WHERE id=?', [intv('id')]); });
route('a_tickets', 'admin', fn() => rows('SELECT t.*,u.name AS customer,u.email FROM support_tickets t JOIN users u ON u.id=t.user_id ORDER BY t.status=\'open\' DESC,t.id DESC LIMIT 200'));
route('a_ticket_reply', 'admin', function () {
    $t = row('SELECT * FROM support_tickets WHERE id=?', [intv('id')]); if (!$t) fail('Not found', 404);
    $rep = str('reply', 2000); if ($rep === '') fail('Write a reply');
    q("UPDATE support_tickets SET reply=?,status='closed' WHERE id=?", [$rep, $t['id']]); notify('user', (int)$t['user_id'], 'Support replied', $t['subject']);
});
route('a_settings', 'admin', fn() => ['upi_id' => setting('upi_id', UPI_ID), 'support_email' => setting('support_email')]);
route('a_settings_save', 'admin', function () {
    $upi = str('upi_id', 80); if (!preg_match('/^[\w.\-]{2,}@[\w.\-]{2,}$/', $upi)) fail('Invalid UPI ID');
    q('REPLACE INTO settings(k,v) VALUES(?,?)', ['upi_id', $upi]); q('REPLACE INTO settings(k,v) VALUES(?,?)', ['support_email', str('support_email', 150)]);
});

/* ================= SELLER ================= */
route('s_dash', 'seller', function () {
    $s = uid();
    $cards = [['Products', one('SELECT COUNT(*) FROM products WHERE seller_id=?', [$s])], ['Low stock (<5)', one('SELECT COUNT(*) FROM products WHERE seller_id=? AND stock<5', [$s])],
        ['Orders to process', one("SELECT COUNT(DISTINCT order_id) FROM order_items WHERE seller_id=? AND status IN ('placed','confirmed')", [$s])],
        ['Units sold', one("SELECT COALESCE(SUM(qty),0) FROM order_items WHERE seller_id=? AND status='delivered'", [$s])],
        ['Net earnings', '₹' . number_format(seller_net($s), 2)]];
    $map = array_column(rows("SELECT DATE(o.created_at) d,SUM(oi.price*oi.qty) t FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.seller_id=? AND oi.status<>'cancelled' AND o.created_at>=CURDATE()-INTERVAL 6 DAY GROUP BY DATE(o.created_at)", [$s]), 't', 'd');
    $chart = []; for ($i = 6; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i day")); $chart[] = [date('d M', strtotime($d)), (float)($map[$d] ?? 0)]; }
    return ['cards' => $cards, 'chart' => ['title' => 'Your sales – last 7 days (₹)', 'rows' => $chart]];
});
function seller_net(int $s): float { $g = (float)one("SELECT COALESCE(SUM(price*qty),0) FROM order_items WHERE seller_id=? AND status='delivered'", [$s]); return round($g * (100 - COMMISSION_PCT) / 100, 2); }
route('s_products', 'seller', fn() => rows(product_select() . ' WHERE p.seller_id=? ORDER BY p.id DESC', [uid()]));
route('s_product_save', 'seller', fn() => save_product(uid()));
route('s_product_delete', 'seller', function () { q('DELETE FROM products WHERE id=? AND seller_id=?', [intv('id'), uid()]); });
route('s_stock', 'seller', function () { q('UPDATE products SET stock=? WHERE id=? AND seller_id=?', [max(0, intv('stock')), intv('id'), uid()]); });
route('s_orders', 'seller', fn() => rows("SELECT oi.id,oi.order_id,oi.name,oi.qty,oi.price,oi.status,o.created_at,o.ship_name,o.address_text,o.payment_method,o.status AS order_status
    FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.seller_id=? ORDER BY oi.id DESC LIMIT 300", [uid()]));
route('s_order_status', 'seller', function () {
    $st = str('status', 10); if (!in_array($st, ['confirmed', 'packed'], true)) fail('Invalid status');
    $it = row("SELECT oi.*,o.status AS os FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.id=? AND oi.seller_id=?", [intv('id'), uid()]);
    if (!$it) fail('Not found', 404);
    if (!in_array($it['status'], ['placed', 'confirmed'], true)) fail('This item can no longer be updated');
    if ($st === 'confirmed' && $it['status'] !== 'placed') fail('Already confirmed');
    q('UPDATE order_items SET status=? WHERE id=?', [$st, $it['id']]); sync_order_status((int)$it['order_id']);
});
route('s_earnings', 'seller', function () {
    $s = uid(); $g = (float)one("SELECT COALESCE(SUM(price*qty),0) FROM order_items WHERE seller_id=? AND status='delivered'", [$s]);
    $pend = (float)one("SELECT COALESCE(SUM(price*qty),0) FROM order_items WHERE seller_id=? AND status IN ('placed','confirmed','packed')", [$s]);
    return ['cards' => [['Gross sales', '₹' . number_format($g, 2)], ['Commission (' . COMMISSION_PCT . '%)', '₹' . number_format($g * COMMISSION_PCT / 100, 2)], ['Net earnings', '₹' . number_format(seller_net($s), 2)], ['Pending (not delivered)', '₹' . number_format($pend, 2)]]];
});
route('s_payments', 'seller', fn() => rows("SELECT oi.order_id,oi.name,oi.qty,ROUND(oi.price*oi.qty,2) AS gross,ROUND(oi.price*oi.qty*(100-" . (int)COMMISSION_PCT . ")/100,2) AS net,o.delivered_at
    FROM order_items oi JOIN orders o ON o.id=oi.order_id WHERE oi.seller_id=? AND oi.status='delivered' ORDER BY o.delivered_at DESC LIMIT 300", [uid()]));
route('s_categories', 'seller', fn() => rows('SELECT id,name FROM categories WHERE is_active=1 ORDER BY name'));
route('a_category_opts', 'admin', fn() => rows('SELECT id,name FROM categories ORDER BY name'));
route('a_agent_opts', 'admin', fn() => rows('SELECT id,name FROM delivery_agents WHERE is_active=1 ORDER BY name'));

/* ================= DELIVERY ================= */
route('d_orders', 'agent', fn() => rows("SELECT o.id,o.status,o.ship_name,o.ship_phone,o.address_text,o.payment_method,o.payment_status,o.total,
    IF(o.payment_method='cod' AND o.payment_status<>'paid',o.total,0) AS collect,
    (SELECT GROUP_CONCAT(CONCAT(name,' x',qty) SEPARATOR ', ') FROM order_items WHERE order_id=o.id) AS items
    FROM orders o WHERE o.agent_id=? AND o.status IN ('packed','out_for_delivery') ORDER BY o.id DESC", [uid()]));
route('d_status', 'agent', function () {
    $st = str('status', 20); if (!in_array($st, ['out_for_delivery', 'delivered'], true)) fail('Invalid status');
    $o = row('SELECT * FROM orders WHERE id=? AND agent_id=?', [intv('id'), uid()]); if (!$o) fail('Order not found', 404);
    if (!in_array($o['status'], ['packed', 'out_for_delivery'], true)) fail('Order is not ready for delivery');
    $pdo = db(); $pdo->beginTransaction();
    if ($st === 'delivered') mark_delivered((int)$o['id']);
    else { q("UPDATE orders SET status='out_for_delivery' WHERE id=?", [$o['id']]); add_event((int)$o['id'], 'out_for_delivery'); notify('user', (int)$o['user_id'], 'Out for delivery', 'Order #' . $o['id'] . ' is on its way.'); }
    $pdo->commit();
});
route('d_history', 'agent', fn() => rows("SELECT id,ship_name,address_text,total,payment_method,delivered_at FROM orders WHERE agent_id=? AND status='delivered' ORDER BY delivered_at DESC LIMIT 200", [uid()]));

if (isset($_GET['r'])) {
/* ================= DISPATCH ================= */
$name = $_GET['r'] ?? '';
if (!isset($R[$name])) fail('Unknown route', 404);
[$role, $fn] = $R[$name];
if ($_SERVER['REQUEST_METHOD'] === 'POST') check_csrf();
if ($role !== 'any') { $a = me(); if (!$a || $a['role'] !== $role) fail('Please log in', 401); }
try { out($fn() ?? ['ok' => 1]); }
catch (PDOException $e) { error_log($e->getMessage()); fail('Server database error', 500); }

}

// ===================== PAGES =====================
$p = $_GET['p'] ?? '';
$PAGES = [
    '' => <<<'PAGE_SHOP_END'
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover"><meta name="theme-color" content="#6c3cf0">
<title>ShopEasy</title><link rel="stylesheet" href="?a=style.css"></head>
<body>
<div id="splash"><div class="logo">🛍️</div><b>ShopEasy</b></div>
<div class="top"><div class="row sp"><a href="#/" class="brand" id="brand">ShopEasy</a>
<div class="row"><button class="ic" data-act="theme" aria-label="Toggle dark mode">🌓</button><a class="ic" href="#/notifications" aria-label="Notifications">🔔<i id="nb" hidden></i></a><a class="ic" href="#/cart" aria-label="Cart">🛒<i id="cb" hidden></i></a></div></div>
<form class="search" data-form="search"><input name="q" placeholder="Search products…" aria-label="Search" autocomplete="off"><button class="btn sm">Go</button></form></div>
<main id="app"></main>
<nav class="bnav"><a href="#/" data-n="home"><span>🏠</span>Home</a><a href="#/cats" data-n="cats"><span>🗂️</span>Categories</a><a href="#/cart" data-n="cart"><span>🛒</span>Cart</a><a href="#/orders" data-n="orders"><span>📦</span>Orders</a><a href="#/account" data-n="account"><span>👤</span>Account</a></nav>
<script src="?a=common.js"></script><script src="?a=app.js"></script>
</body></html>
PAGE_SHOP_END,
    'admin' => <<<'PAGE_ADMIN_END'
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin</title><link rel="stylesheet" href="?a=style.css"></head>
<body><div id="root"></div><script src="?a=common.js"></script><script src="?a=panel.js"></script>
<script>
const ST = ['placed','confirmed','packed','out_for_delivery','delivered','cancelled','returned'].map(s => [s, s.replace(/_/g,' ')]);
Panel({ role: 'admin', title: 'Admin Panel', tabs: [
 { id:'dash', label:'📊 Dashboard', type:'dash', route:'a_dash' },
 { id:'orders', label:'📦 Orders', type:'table', route:'a_orders', filter:{k:'status',opts:['placed','confirmed','packed','out_for_delivery','delivered','cancelled','returned']},
   cols:[['id','#'],['created_at','Date'],['customer','Customer'],['ship_phone','Phone',''],['items','Items'],['address_text','Address'],['total','Total','money'],['payment_method','Pay'],['payment_status','Pay status','badge'],['status','Status','badge'],['agent','Agent']],
   actions:[{l:'Update / assign',route:'a_order_update',cls:'',fields:[{k:'status',l:'Status',t:'select',opts:ST},{k:'agent_id',l:'Delivery agent',t:'select',optsRoute:'a_agent_opts',blank:'— none —'}]}] },
 { id:'products', label:'🛍️ Products', type:'table', route:'a_products', add:true, del:'a_product_delete',
   cols:[['images','Image','img'],['name','Name'],['category','Category'],['seller','Seller'],['price','Price','money'],['stock','Stock'],['is_active','Active','bool']],
   form:{route:'a_product_save',fields:[{k:'name',l:'Name',req:1},{k:'category_id',l:'Category',t:'select',optsRoute:'a_category_opts',blank:'— none —'},{k:'price',l:'Selling price',t:'number',req:1},{k:'mrp',l:'MRP',t:'number'},{k:'stock',l:'Stock',t:'number'},{k:'description',l:'Description',t:'textarea'},{k:'images',l:'Product images',t:'images'},{k:'is_active',l:'Active',t:'check'}]} },
 { id:'cats', label:'🗂️ Categories', type:'table', route:'a_categories', add:true, del:'a_category_delete', cols:[['image','Image','img'],['name','Name'],['is_active','Active','bool']],
   form:{route:'a_category_save',fields:[{k:'name',l:'Name',req:1},{k:'image',l:'Image',t:'images',multi:false},{k:'is_active',l:'Active',t:'check'}]} },
 { id:'users', label:'👥 Users', type:'table', route:'a_users', cols:[['id','#'],['name','Name'],['email','Email'],['phone','Phone'],['orders','Orders'],['is_blocked','Blocked','bool'],['created_at','Joined']],
   actions:[{l:'Block',cls:'bad',route:'a_user_block',fixed:{blocked:1},confirm:'Block this user?',show:r=>!+r.is_blocked},{l:'Unblock',cls:'ok',route:'a_user_block',fixed:{blocked:0},show:r=>+r.is_blocked}] },
 { id:'sellers', label:'🏪 Sellers', type:'table', route:'a_sellers', cols:[['id','#'],['shop_name','Shop'],['name','Owner'],['email','Email'],['phone','Phone'],['products','Products'],['status','Status','badge']],
   actions:[{l:'Approve',cls:'ok',route:'a_seller_status',fixed:{status:'approved'},show:r=>r.status!=='approved'},{l:'Block',cls:'bad',route:'a_seller_status',fixed:{status:'blocked'},confirm:'Block this seller?',show:r=>r.status!=='blocked'}] },
 { id:'agents', label:'🚚 Delivery agents', type:'table', route:'a_agents', add:true, del:'a_agent_delete', cols:[['id','#'],['name','Name'],['email','Email'],['phone','Phone','tel'],['is_active','Active','bool']],
   form:{route:'a_agent_save',fields:[{k:'name',l:'Name',req:1},{k:'email',l:'Email',t:'email',req:1},{k:'phone',l:'Phone'},{k:'password',l:'Password (leave blank to keep)',t:'password'},{k:'is_active',l:'Active',t:'check'}]} },
 { id:'refunds', label:'↩️ Refunds & returns', type:'table', route:'a_refunds', cols:[['id','#'],['order_id','Order'],['customer','Customer'],['type','Type'],['reason','Reason'],['amount','Amount','money'],['status','Status','badge'],['admin_note','Note']],
   actions:[{l:'Approve',cls:'ok',route:'a_refund_decide',fixed:{decision:'approve'},fields:[{k:'admin_note',l:'Note to customer (optional)'}],show:r=>r.status==='pending'},{l:'Reject',cls:'bad',route:'a_refund_decide',fixed:{decision:'reject'},fields:[{k:'admin_note',l:'Reason for rejection'}],show:r=>r.status==='pending'}] },
 { id:'payments', label:'💳 Payments', type:'table', route:'a_payments', cols:[['id','#'],['order_id','Order'],['customer','Customer'],['method','Method'],['amount','Amount','money'],['txn_ref','Reference'],['status','Status','badge'],['created_at','Date']],
   actions:[{l:'Mark paid',cls:'ok',route:'a_payment_set',fixed:{status:'paid'},confirm:'Confirm you received this payment?',show:r=>['verifying','pending'].includes(r.status)&&r.method!=='cod'},{l:'Mark failed',cls:'bad',route:'a_payment_set',fixed:{status:'failed'},show:r=>r.status==='verifying'}] },
 { id:'banners', label:'🖼️ Banners', type:'table', route:'a_banners', add:true, del:'a_banner_delete', cols:[['image','Image','img'],['title','Title'],['link','Link'],['is_active','Active','bool']],
   form:{route:'a_banner_save',fields:[{k:'title',l:'Title'},{k:'image',l:'Banner image',t:'images',multi:false},{k:'link',l:'Link (e.g. #/list?cat=1)'},{k:'is_active',l:'Active',t:'check'}]} },
 { id:'coupons', label:'🏷️ Coupons', type:'table', route:'a_coupons', add:true, del:'a_coupon_delete', cols:[['code','Code'],['type','Type'],['value','Value'],['min_order','Min order','money'],['max_discount','Max disc.','money'],['used','Used'],['usage_limit','Limit'],['expires_at','Expires'],['is_active','Active','bool']],
   form:{route:'a_coupon_save',fields:[{k:'code',l:'Code',req:1},{k:'type',l:'Type',t:'select',opts:[['percent','Percent %'],['flat','Flat ₹']]},{k:'value',l:'Value',t:'number',req:1},{k:'min_order',l:'Minimum order ₹',t:'number'},{k:'max_discount',l:'Max discount ₹ (0 = none)',t:'number'},{k:'usage_limit',l:'Usage limit (0 = unlimited)',t:'number'},{k:'expires_at',l:'Expiry date',t:'date'},{k:'is_active',l:'Active',t:'check'}]} },
 { id:'tickets', label:'🎧 Support tickets', type:'table', route:'a_tickets', cols:[['id','#'],['customer','Customer'],['subject','Subject'],['message','Message'],['reply','Reply'],['status','Status','badge']],
   actions:[{l:'Reply',route:'a_ticket_reply',fields:[{k:'reply',l:'Your reply',t:'textarea'}],show:r=>r.status==='open'}] },
 { id:'report', label:'📈 Sales reports', type:'report', route:'a_report' },
 { id:'settings', label:'⚙️ Settings', type:'form', load:'a_settings', route:'a_settings_save', fields:[{k:'upi_id',l:'UPI ID for customer payments',req:1},{k:'support_email',l:'Support email'}] },
]});
</script></body></html>
PAGE_ADMIN_END,
    'seller' => <<<'PAGE_SELLER_END'
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Seller</title><link rel="stylesheet" href="?a=style.css"></head>
<body><div id="root"></div><script src="?a=common.js"></script><script src="?a=panel.js"></script>
<script>
Panel({ role: 'seller', title: 'Seller Panel', register: true, tabs: [
 { id:'dash', label:'📊 Dashboard', type:'dash', route:'s_dash' },
 { id:'products', label:'🛍️ My products', type:'table', route:'s_products', add:true, del:'s_product_delete',
   cols:[['images','Image','img'],['name','Name'],['category','Category'],['price','Price','money'],['stock','Stock'],['is_active','Active','bool']],
   actions:[{l:'Update stock',route:'s_stock',fields:[{k:'stock',l:'New stock quantity',t:'number',req:1}]}],
   form:{route:'s_product_save',fields:[{k:'name',l:'Name',req:1},{k:'category_id',l:'Category',t:'select',optsRoute:'s_categories',blank:'— none —'},{k:'price',l:'Selling price',t:'number',req:1},{k:'mrp',l:'MRP',t:'number'},{k:'stock',l:'Stock',t:'number'},{k:'description',l:'Description',t:'textarea'},{k:'images',l:'Product images',t:'images'},{k:'is_active',l:'Active',t:'check'}]} },
 { id:'orders', label:'📦 Orders', type:'table', route:'s_orders', cols:[['order_id','Order'],['created_at','Date'],['name','Item'],['qty','Qty'],['price','Price','money'],['ship_name','Customer'],['address_text','Address'],['payment_method','Pay'],['status','Item status','badge']],
   actions:[{l:'Confirm',cls:'ok',route:'s_order_status',fixed:{status:'confirmed'},show:r=>r.status==='placed'},{l:'Mark packed',route:'s_order_status',fixed:{status:'packed'},show:r=>['placed','confirmed'].includes(r.status)}] },
 { id:'earn', label:'💰 Earnings', type:'dash', route:'s_earnings' },
 { id:'pay', label:'🧾 Payment history', type:'table', route:'s_payments', cols:[['order_id','Order'],['name','Item'],['qty','Qty'],['gross','Gross','money'],['net','Net payout','money'],['delivered_at','Delivered']] },
]});
</script></body></html>
PAGE_SELLER_END,
    'delivery' => <<<'PAGE_DELIVERY_END'
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Delivery</title><link rel="stylesheet" href="?a=style.css"></head>
<body><div id="root"></div><script src="?a=common.js"></script><script src="?a=panel.js"></script>
<script>
Panel({ role: 'agent', title: 'Delivery Panel', tabs: [
 { id:'orders', label:'🚚 Assigned orders', type:'table', route:'d_orders', cols:[['id','Order'],['ship_name','Customer'],['ship_phone','Phone','tel'],['address_text','Delivery address'],['items','Items'],['collect','Collect (COD)','money'],['status','Status','badge']],
   actions:[{l:'Out for delivery',route:'d_status',fixed:{status:'out_for_delivery'},show:r=>r.status==='packed'},{l:'Mark delivered',cls:'ok',route:'d_status',fixed:{status:'delivered'},confirm:'Confirm delivered (and COD cash collected if any)?'}] },
 { id:'hist', label:'🧾 Delivery history', type:'table', route:'d_history', cols:[['id','Order'],['ship_name','Customer'],['address_text','Address'],['total','Total','money'],['payment_method','Pay'],['delivered_at','Delivered']] },
]});
</script></body></html>
PAGE_DELIVERY_END
];
header('Content-Type: text/html; charset=utf-8'); header('X-Frame-Options: SAMEORIGIN');
echo $PAGES[$p] ?? $PAGES[''];
