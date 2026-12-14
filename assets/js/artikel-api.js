// Praktikum 12: Fetch API untuk artikel
const API_URL = '/lab10_php_oop/api/artikel.php';
const app = document.getElementById('api-app');
const CSRF_TOKEN = app ? app.dataset.csrf : '';
let editId = null; // null = mode tambah, angka = mode ubah (PUT)

function tampilPesan(teks) {
  document.getElementById('pesan-api').textContent = teks;
}

// Helper untuk request tulis (POST/PUT/DELETE): selalu periksa response.ok
async function kirimRequest(url, options) {
  const response = await fetch(url, options);
  let result = null;
  try {
    result = await response.json();
  } catch (e) {
    throw new Error(`Respons bukan JSON (HTTP ${response.status})`);
  }
  if (!response.ok || !result.success) {
    throw new Error(result.message || `HTTP ${response.status}`);
  }
  return result;
}

// ---------- GET: ambil dan tampilkan data ----------
async function loadArtikel() {
  const container = document.getElementById('daftar-artikel');
  container.textContent = 'Memuat data...';

  try {
    const response = await fetch(API_URL);
    if (!response.ok) {
      throw new Error(`HTTP ${response.status}`);
    }
    const result = await response.json();
    if (!result.success) {
      throw new Error(result.message || 'Gagal mengambil data');
    }

    container.replaceChildren();

    if (result.data.length === 0) {
      container.textContent = 'Belum ada artikel.';
      return;
    }

    result.data.forEach((artikel) => {
      const item = document.createElement('article');
      const judul = document.createElement('h3');
      const isi = document.createElement('p');
      const aksi = document.createElement('div');
      const tombolUbah = document.createElement('button');
      const tombolHapus = document.createElement('button');

      // textContent: karakter HTML tampil sebagai teks, tidak dieksekusi
      judul.textContent = artikel.judul;
      isi.textContent = artikel.isi;

      tombolUbah.type = 'button';
      tombolUbah.textContent = 'Ubah';
      tombolUbah.addEventListener('click', () => mulaiUbah(artikel));

      tombolHapus.type = 'button';
      tombolHapus.textContent = 'Hapus';
      tombolHapus.addEventListener('click', () => hapusArtikel(artikel.id));

      aksi.append(tombolUbah, ' ', tombolHapus);
      item.append(judul, isi, aksi);
      container.appendChild(item);
    });
  } catch (error) {
    container.textContent = 'Gagal memuat data: ' + error.message;
    console.error(error);
  }
}

// ---------- POST dan PUT: kirim form tanpa reload ----------
const form = document.getElementById('form-artikel');
const tombolSimpan = document.getElementById('tombol-simpan');
const tombolBatal = document.getElementById('tombol-batal');

form.addEventListener('submit', async (event) => {
  event.preventDefault();

  const payload = {
    judul: document.getElementById('judul').value.trim(),
    isi: document.getElementById('isi').value.trim()
  };

  const url = editId === null ? API_URL : `${API_URL}?id=${editId}`;
  const method = editId === null ? 'POST' : 'PUT';

  tampilPesan('Mengirim data...');
  try {
    const result = await kirimRequest(url, {
      method: method,
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-Token': CSRF_TOKEN
      },
      body: JSON.stringify(payload)
    });
    tampilPesan(result.message);
    keModeTambah();
    await loadArtikel();
  } catch (error) {
    tampilPesan('Gagal: ' + error.message);
  }
});

// ---------- Pengayaan: ubah (PUT) dan hapus (DELETE) ----------
function mulaiUbah(artikel) {
  editId = artikel.id;
  document.getElementById('judul').value = artikel.judul;
  document.getElementById('isi').value = artikel.isi;
  tombolSimpan.textContent = 'Update Artikel';
  tombolBatal.hidden = false;
  tampilPesan('Mengubah artikel #' + artikel.id);
  form.scrollIntoView({ behavior: 'smooth' });
}

function keModeTambah() {
  editId = null;
  form.reset();
  tombolSimpan.textContent = 'Simpan Artikel';
  tombolBatal.hidden = true;
}

tombolBatal.addEventListener('click', () => {
  keModeTambah();
  tampilPesan('');
});

async function hapusArtikel(id) {
  if (!confirm('Hapus artikel ini?')) return;
  tampilPesan('Menghapus data...');
  try {
    const result = await kirimRequest(`${API_URL}?id=${id}`, {
      method: 'DELETE',
      headers: { 'X-CSRF-Token': CSRF_TOKEN }
    });
    tampilPesan(result.message);
    await loadArtikel();
  } catch (error) {
    tampilPesan('Gagal: ' + error.message);
  }
}

document.addEventListener('DOMContentLoaded', loadArtikel);
