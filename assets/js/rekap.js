let DATA = [];

const $ = id => document.getElementById(id);
const rupiah = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const esc = value => String(value).replace(/[&<>"']/g, character => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
}[character]));

function labelPeriode(awalISO, akhirISO) {
  const awal = new Date(awalISO + 'T00:00:00');
  const akhir = new Date(akhirISO + 'T00:00:00');
  const bulanSama = awal.getMonth() === akhir.getMonth() && awal.getFullYear() === akhir.getFullYear();

  if (bulanSama) return `${bulan[awal.getMonth()]} ${awal.getFullYear()}`;
  if (awal.getFullYear() === akhir.getFullYear()) {
    return `${bulan[awal.getMonth()]}-${bulan[akhir.getMonth()]} ${awal.getFullYear()}`;
  }
  return `${bulan[awal.getMonth()]} ${awal.getFullYear()} - ${bulan[akhir.getMonth()]} ${akhir.getFullYear()}`;
}

function groupBy(rows, nameKey, idKey) {
  const groups = new Map();
  rows.forEach(row => {
    const groupKey = row[idKey];
    const nama = nameKey === 'kendaraan'
      ? `${row.kendaraan} - ${row.polisi}`
      : row[nameKey];
    const group = groups.get(groupKey) || { nama, jumlah: 0, total: 0 };
    group.jumlah++;
    group.total += row.biaya;
    groups.set(groupKey, group);
  });
  return Array.from(groups.values()).sort((left, right) => left.nama.localeCompare(right.nama, 'id'));
}

function isiDropdown() {
  [
    ['filterKendaraan', 'kendaraanId', item => `${item.kendaraan} - ${item.polisi}`],
    ['filterJenis', 'jenisId', item => item.jenis]
  ].forEach(([id, key, labelFor]) => {
    const pilihan = new Map();
    DATA.forEach(item => pilihan.set(item[key], labelFor(item)));
    [...pilihan.entries()].sort((left, right) => left[1].localeCompare(right[1], 'id')).forEach(([value, label]) => {
      const option = document.createElement('option');
      option.value = String(value);
      option.textContent = label;
      $(id).appendChild(option);
    });
  });
}

function render() {
  const mulai = $('periodeMulai').value;
  const selesai = $('periodeSelesai').value;
  const kendaraanId = $('filterKendaraan').value;
  const jenisId = $('filterJenis').value;
  const periodeSalah = mulai && selesai && selesai < mulai;
  $('periodeSelesai').classList.toggle('is-invalid', Boolean(periodeSalah));
  if (periodeSalah) {
    $('periodeSelesai').focus();
    return;
  }

  const rows = DATA.filter(item =>
    (!mulai || item.tanggal >= mulai)
    && (!selesai || item.tanggal <= selesai)
    && (!kendaraanId || String(item.kendaraanId) === kendaraanId)
    && (!jenisId || String(item.jenisId) === jenisId)
  );
  const total = rows.reduce((sum, item) => sum + item.biaya, 0);
  $('statTotal').textContent = rupiah(total);
  $('statJumlah').textContent = rows.length + ' kali';
  $('kosong').classList.toggle('d-none', rows.length > 0);
  $('areaTabel').classList.toggle('d-none', rows.length === 0);
  if (!rows.length) return;

  const tanggalUrut = rows.map(item => item.tanggal).sort();
  const periode = labelPeriode(mulai || tanggalUrut[0], selesai || tanggalUrut[tanggalUrut.length - 1]);
  $('bodyKendaraan').innerHTML = groupBy(rows, 'kendaraan', 'kendaraanId').map(group =>
    `<tr><td>${periode}</td><td>${esc(group.nama)}</td><td class="num">${group.jumlah}</td><td class="num">${rupiah(group.total)}</td></tr>`
  ).join('');
  $('footKendaraan').innerHTML =
    `<tr><td colspan="2">Total</td><td class="num">${rows.length}</td><td class="num">${rupiah(total)}</td></tr>`;

  $('bodyJenis').innerHTML = groupBy(rows, 'jenis', 'jenisId').map(group =>
    `<tr><td>${esc(group.nama)}</td><td class="num">${group.jumlah}</td><td class="num">${rupiah(group.total)}</td></tr>`
  ).join('');
  $('footJenis').innerHTML =
    `<tr><td>Total</td><td class="num">${rows.length}</td><td class="num">${rupiah(total)}</td></tr>`;
}

$('formFilter').addEventListener('submit', event => {
  event.preventDefault();
  render();
});
$('btnReset').addEventListener('click', () => {
  $('formFilter').reset();
  $('periodeSelesai').classList.remove('is-invalid');
  render();
});

async function muatData() {
  const response = await fetch('../db/ambil_servis.php', {
    headers: { Accept: 'application/json' },
    credentials: 'same-origin'
  });
  const contentType = response.headers.get('content-type') || '';
  if (!contentType.includes('application/json')) {
    throw new Error('Respons server tidak valid. Muat ulang halaman dan coba lagi.');
  }

  let result;
  try {
    result = await response.json();
  } catch (error) {
    throw new Error('Respons server tidak dapat dibaca. Coba lagi.');
  }

  if (!result || typeof result !== 'object') {
    throw new Error('Respons server tidak valid. Muat ulang halaman dan coba lagi.');
  }
  if (!response.ok) {
    throw new Error(result.message || 'Data rekap tidak dapat dimuat.');
  }
  if (!Array.isArray(result.data)) {
    throw new Error('Data rekap dari server tidak valid.');
  }

  DATA = result.data;
  isiDropdown();
  render();
}

muatData().catch(error => {
  $('statTotal').textContent = '—';
  $('statJumlah').textContent = '—';
  $('bodyKendaraan').replaceChildren();
  $('footKendaraan').replaceChildren();
  $('bodyJenis').replaceChildren();
  $('footJenis').replaceChildren();
  $('kosong').classList.add('d-none');
  $('areaTabel').classList.add('d-none');
  $('errorRekap').textContent = 'Gagal memuat rekap biaya: ' + error.message;
  $('errorRekap').classList.remove('d-none');
});
