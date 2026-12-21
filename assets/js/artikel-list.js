const BASE = '/lab10_php_oop';
const $ = (id) => document.getElementById(id);
const list = $('article-list');
let timer = null;
let urutan = 0; // mencegah respons lama menimpa hasil terbaru

const el = (tag, props = {}, ...anak) => {
  const node = Object.assign(document.createElement(tag), props);
  node.append(...anak);
  return node;
};

async function muat(page = 1) {
  const nomor = ++urutan;
  $('status').textContent = 'Memuat data...';
  const params = new URLSearchParams({
    q: $('keyword').value.trim(), page, per_page: $('per-page').value, sort: $('sort').value
  });
  try {
    const res = await fetch(`${BASE}/api/artikel-list.php?${params}`);
    if (!res.ok) throw new Error(`HTTP ${res.status}`);
    const hasil = await res.json();
    if (nomor !== urutan) return;
    list.replaceChildren(...hasil.data.map(baris));
    if (!hasil.data.length) list.textContent = 'Data tidak ditemukan. Coba kata kunci lain.';
    halaman(hasil.pagination);
    $('status').textContent = `${hasil.pagination.total} data ditemukan.`;
  } catch (error) {
    if (nomor !== urutan) return;
    list.textContent = 'Data gagal dimuat. Periksa server lalu muat ulang halaman.';
    $('pagination').replaceChildren();
    $('status').textContent = '';
    console.error(error);
  }
}

// textContent/append: data dari server tidak pernah dibaca sebagai HTML
function baris(a) {
  const item = el('article', {},
    el('h3', { textContent: a.judul }),
    el('p', { textContent: a.isi }),
    el('small', {}, `${a.kategori || 'Tanpa kategori'}, `, el('span', { className: `label ${a.status}`, textContent: a.status })));
  if (list.dataset.login === '1') {
    const hapus = el('form', { method: 'post', action: `${BASE}/artikel/hapus`, onsubmit: () => confirm('Hapus artikel ini?') },
      el('input', { type: 'hidden', name: 'id', value: a.id }),
      el('input', { type: 'hidden', name: 'csrf', value: list.dataset.csrf }),
      el('button', { className: 'bahaya', textContent: 'Hapus' }));
    item.append(el('div', { className: 'aksi' },
      el('a', { href: `${BASE}/artikel/ubah?id=${Number(a.id)}`, textContent: 'Ubah' }), hapus));
  }
  return item;
}

// Tombol bernomor: halaman pertama, terakhir, dan sekitar halaman aktif
function halaman({ current_page: c, total_pages: t }) {
  const nav = $('pagination');
  nav.replaceChildren();
  if (t <= 1) return;
  const tombol = (teks, tujuan, mati) => el('button', { textContent: teks, disabled: mati, onclick: () => muat(tujuan) });
  nav.append(tombol('Sebelumnya', c - 1, c <= 1));
  let terakhir = 0;
  for (let i = 1; i <= t; i++) {
    if (i !== 1 && i !== t && Math.abs(i - c) > 1) continue;
    if (i - terakhir > 1) nav.append('…');
    const b = tombol(i, i, false);
    if (i === c) b.setAttribute('aria-current', 'page');
    nav.append(b);
    terakhir = i;
  }
  nav.append(tombol('Berikutnya', c + 1, c >= t));
}

$('keyword').addEventListener('input', () => {
  clearTimeout(timer);
  timer = setTimeout(() => muat(1), 350);
});
$('sort').addEventListener('change', () => muat(1));
$('per-page').addEventListener('change', () => muat(1));
muat(1);
