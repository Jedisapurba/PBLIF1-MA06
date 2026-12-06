const bodyKendaraan = document.getElementById('bodyKendaraan');
const cariKendaraan = document.getElementById('cariKendaraan');
const filterJenis = document.getElementById('filterJenis');
const barisTidakDitemukan = document.getElementById('barisTidakDitemukan');
const statusKendaraan = document.getElementById('statusKendaraan');
const rowsKendaraan = [...bodyKendaraan.querySelectorAll('tr[data-search]')];

function filterKendaraan() {
  const query = cariKendaraan.value.trim().toLocaleLowerCase('id');
  const jenis = filterJenis.value;
  let visibleRows = 0;

  rowsKendaraan.forEach(row => {
    const matches = (!query || row.dataset.search.toLocaleLowerCase('id').includes(query))
      && (!jenis || row.dataset.jenis === jenis);
    row.classList.toggle('d-none', !matches);
    if (matches) visibleRows++;
  });

  if (barisTidakDitemukan) {
    barisTidakDitemukan.classList.toggle('d-none', visibleRows > 0);
  }
  statusKendaraan.textContent = visibleRows
    ? `${visibleRows} kendaraan ditampilkan.`
    : 'Data kendaraan tidak ditemukan.';
}

cariKendaraan.addEventListener('input', filterKendaraan);
filterJenis.addEventListener('change', filterKendaraan);
document.getElementById('btnResetFilter').addEventListener('click', () => {
  cariKendaraan.value = '';
  filterJenis.value = '';
  filterKendaraan();
});

bodyKendaraan.addEventListener('click', event => {
  const button = event.target.closest('[data-kendaraan-action]');
  if (!button) return;

  if (button.dataset.kendaraanAction === 'lihat') {
    document.getElementById('detailNama').textContent = button.dataset.nama;
    document.getElementById('detailJenis').textContent = button.dataset.jenis;
    document.getElementById('detailPolisi').textContent = button.dataset.polisi;
    document.getElementById('detailTahun').textContent = button.dataset.tahun;
  } else if (button.dataset.kendaraanAction === 'hapus') {
    document.getElementById('kendaraanHapusId').value = button.dataset.id;
    document.getElementById('hapusRingkas').textContent = `${button.dataset.nama} — ${button.dataset.polisi}`;
  }
});

filterKendaraan();
