const formFilterServis = document.getElementById('formFilterServis');
const bodyServis = document.getElementById('bodyServis');
const rowsServis = [...bodyServis.querySelectorAll('tr[data-servis-row]')];
const filterKendaraan = document.getElementById('filterKendaraan');
const filterJenis = document.getElementById('filterJenis');
const filterBengkel = document.getElementById('filterBengkel');
const filterTanggalMulai = document.getElementById('filterTanggalMulai');
const filterTanggalSelesai = document.getElementById('filterTanggalSelesai');
const barisServisTidakDitemukan = document.getElementById('barisServisTidakDitemukan');
const statusFilterServis = document.getElementById('statusFilterServis');

function filterRiwayatServis() {
  const kendaraan = filterKendaraan.value;
  const jenis = filterJenis.value;
  const bengkel = filterBengkel.value.trim().toLocaleLowerCase('id');
  const tanggalMulai = filterTanggalMulai.value;
  const tanggalSelesai = filterTanggalSelesai.value;
  let visibleRows = 0;

  rowsServis.forEach(row => {
    const matches = (!kendaraan || row.dataset.kendaraanId === kendaraan)
      && (!jenis || row.dataset.jenisId === jenis)
      && (!bengkel || row.dataset.bengkel.toLocaleLowerCase('id').includes(bengkel))
      && (!tanggalMulai || row.dataset.tanggal >= tanggalMulai)
      && (!tanggalSelesai || row.dataset.tanggal <= tanggalSelesai);
    row.classList.toggle('d-none', !matches);
    if (matches) visibleRows++;
  });

  barisServisTidakDitemukan.classList.toggle('d-none', visibleRows > 0 || rowsServis.length === 0);
  statusFilterServis.textContent = visibleRows
    ? `${visibleRows} catatan servis ditampilkan.`
    : 'Data servis tidak ditemukan.';
}

formFilterServis.addEventListener('submit', event => {
  event.preventDefault();
  const tanggalTidakValid = filterTanggalMulai.value
    && filterTanggalSelesai.value
    && filterTanggalSelesai.value < filterTanggalMulai.value;
  filterTanggalSelesai.classList.toggle('is-invalid', Boolean(tanggalTidakValid));
  if (tanggalTidakValid) return;
  filterRiwayatServis();
});

document.getElementById('btnResetFilter').addEventListener('click', () => {
  formFilterServis.reset();
  filterTanggalSelesai.classList.remove('is-invalid');
  filterRiwayatServis();
});

function tambahDetail(container, label, value) {
  const term = document.createElement('dt');
  term.className = 'col-sm-4 fw-semibold';
  term.textContent = label;

  const description = document.createElement('dd');
  description.className = 'col-sm-8 mb-0';
  description.textContent = value || '-';

  container.append(term, description);
}

bodyServis.addEventListener('click', event => {
  const button = event.target.closest('[data-servis-action]');
  if (!button) return;
  const row = button.closest('tr[data-servis-row]');
  if (!row) return;

  if (button.dataset.servisAction === 'lihat') {
    const detail = document.getElementById('detailBodyServis');
    detail.replaceChildren();
    const tanggal = new Date(`${row.dataset.tanggal}T00:00:00`);
    const tanggalLabel = new Intl.DateTimeFormat('id-ID').format(tanggal);
    const kilometerLabel = new Intl.NumberFormat('id-ID').format(Number(row.dataset.kilometer));
    const biayaLabel = `Rp ${new Intl.NumberFormat('id-ID').format(Number(row.dataset.biaya))}`;
    [
      ['Tanggal', tanggalLabel],
      ['Kendaraan', row.dataset.kendaraan],
      ['Jenis Servis', row.dataset.jenis],
      ['Bengkel', row.dataset.bengkel],
      ['Kilometer', kilometerLabel],
      ['Biaya', biayaLabel],
      ['Catatan', row.dataset.catatan]
    ].forEach(([label, value]) => tambahDetail(detail, label, value));
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalDetailServis')).show();
  } else if (button.dataset.servisAction === 'hapus') {
    document.getElementById('hapusIdServis').value = button.dataset.id;
    document.getElementById('hapusRingkasServis').textContent =
      `${row.dataset.jenis} — ${row.dataset.kendaraan} — ${row.cells[0].textContent}`;
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalHapusServis')).show();
  }
});

filterRiwayatServis();
