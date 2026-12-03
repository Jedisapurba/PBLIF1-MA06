const BULAN = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
const grafikBiaya = document.getElementById("grafikBiaya");

if (grafikBiaya && grafikBiaya.dataset.biayaBulanan) {
  const biayaBulanan = JSON.parse(grafikBiaya.dataset.biayaBulanan);
  const biayaMaksimum = Math.max(...biayaBulanan, 1);
  const rupiah = biaya => "Rp " + biaya.toLocaleString("id-ID");

  grafikBiaya.innerHTML = biayaBulanan.map((biaya, index) => `
    <div class="chart-column">
      <div class="chart-bar-area">
        <div class="chart-bar" title="${BULAN[index]}: ${rupiah(biaya)}"></div>
      </div>
      <span class="chart-month">${BULAN[index]}</span>
    </div>`).join("");

  grafikBiaya.querySelectorAll(".chart-bar").forEach((bar, index) => {
    bar.style.height = `${(biayaBulanan[index] / biayaMaksimum) * 100}%`;
  });
  document.getElementById("grafikBiayaDeskripsi").textContent = BULAN
    .map((bulan, index) => `${bulan}: ${rupiah(biayaBulanan[index])}`)
    .join("; ");
}
