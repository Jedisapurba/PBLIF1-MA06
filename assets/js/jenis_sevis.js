const bodyJenis = document.getElementById('bodyJenis');
const cariJenis = document.getElementById('cariJenis');
const rowsJenis = [...bodyJenis.querySelectorAll('tr[data-search]')];
const barisTidakDitemukan = document.getElementById('barisTidakDitemukan');
const statusJenis = document.getElementById('statusJenis');
const formJenisServis = document.getElementById('formJenisServis');
const intervalKm = document.getElementById('interval_km');
const intervalBulan = document.getElementById('interval_bulan');
const intervalError = document.getElementById('intervalError');

function filterJenisServis() {
  const query = cariJenis.value.trim().toLocaleLowerCase('id');
  let visibleRows = 0;

  rowsJenis.forEach(row => {
    const matches = !query || row.textContent.toLocaleLowerCase('id').includes(query);
    row.classList.toggle('d-none', !matches);
    if (matches) visibleRows++;
  });

  barisTidakDitemukan.classList.toggle('d-none', visibleRows > 0 || rowsJenis.length === 0);
  statusJenis.textContent = visibleRows
    ? `${visibleRows} jenis servis ditampilkan.`
    : 'Jenis servis tidak ditemukan.';
}

cariJenis.addEventListener('input', filterJenisServis);

formJenisServis.addEventListener('submit', event => {
  const intervalKosong = !intervalKm.value && !intervalBulan.value;
  intervalError.hidden = !intervalKosong;
  if (intervalKosong) {
    event.preventDefault();
    intervalKm.focus();
  }
});

[intervalKm, intervalBulan].forEach(input => {
  input.addEventListener('input', () => {
    if (intervalKm.value || intervalBulan.value) intervalError.hidden = true;
  });
});

bodyJenis.addEventListener('click', event => {
  const button = event.target.closest('[data-jenis-action]');
  if (!button) return;

  if (button.dataset.jenisAction === 'lihat') {
    document.getElementById('detailNamaJenis').textContent = button.dataset.nama;
    document.getElementById('detailIntervalJenis').textContent = button.dataset.interval;
    document.getElementById('detailKeteranganJenis').textContent = button.dataset.keterangan;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailJenis')).show();
  } else if (button.dataset.jenisAction === 'hapus') {
    document.getElementById('hapusIdJenis').value = button.dataset.id;
    document.getElementById('hapusRingkasJenis').textContent = button.dataset.nama;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalHapusJenis')).show();
  }
});

filterJenisServis();
