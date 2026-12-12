<?php
// Export Laporan Biaya Servis ke Excel. Filter sama dengan user/laporan.php (GET)
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}
$id_pengguna = (int) $_SESSION['id_pengguna'];

header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Biaya_Servis.xls");

// Filter
$where = "k.id_pengguna = $id_pengguna";
if (!empty($_GET['mulai'])) {
    $mulai = mysqli_real_escape_string($koneksi, $_GET['mulai']);
    $where .= " AND s.tanggal >= '$mulai'";
}
if (!empty($_GET['selesai'])) {
    $selesai = mysqli_real_escape_string($koneksi, $_GET['selesai']);
    $where .= " AND s.tanggal <= '$selesai'";
}
if (!empty($_GET['kendaraan'])) {
    $where .= " AND s.id_kendaraan = " . (int) $_GET['kendaraan'];
}
if (!empty($_GET['jenis'])) {
    $where .= " AND s.id_jenis = " . (int) $_GET['jenis'];
}
$dari = "FROM servis s JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan JOIN jenis_servis j ON s.id_jenis = j.id_jenis WHERE $where";

// Rekap per kendaraan
echo "<table border='1'>";
echo "<thead>
        <tr>
            <th colspan='4'>Rekap per Kendaraan</th>
        </tr>
        <tr>
            <th>Periode</th>
            <th>Kendaraan</th>
            <th>Jumlah Servis</th>
            <th>Total Biaya</th>
        </tr>
      </thead>";
$query = mysqli_query($koneksi, "SELECT DATE_FORMAT(s.tanggal, '%Y-%m') AS periode, k.merk, k.no_polisi, COUNT(*) AS jml, SUM(s.biaya) AS total
    $dari GROUP BY periode, k.id_kendaraan ORDER BY periode DESC, k.merk");
$jml_semua = 0;
$total_semua = 0;
while ($row = mysqli_fetch_assoc($query)) {
    $jml_semua += $row['jml'];
    $total_semua += $row['total'];
    echo "<tr>
            <td>{$row['periode']}</td>
            <td>" . htmlspecialchars($row['merk'] . " - " . $row['no_polisi']) . "</td>
            <td>{$row['jml']}</td>
            <td>{$row['total']}</td>
          </tr>";
}
echo "<tr>
        <th colspan='2'>Total</th>
        <th>$jml_semua</th>
        <th>$total_semua</th>
      </tr>";
echo "</table>";

echo "<br>";

// Rekap per jenis servis
echo "<table border='1'>";
echo "<thead>
        <tr>
            <th colspan='3'>Rekap per Jenis Servis</th>
        </tr>
        <tr>
            <th>Jenis Servis</th>
            <th>Jumlah</th>
            <th>Total Biaya</th>
        </tr>
      </thead>";
$query = mysqli_query($koneksi, "SELECT j.nama_servis, COUNT(*) AS jml, SUM(s.biaya) AS total
    $dari GROUP BY j.id_jenis ORDER BY total DESC");
while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>
            <td>" . htmlspecialchars($row['nama_servis']) . "</td>
            <td>{$row['jml']}</td>
            <td>{$row['total']}</td>
          </tr>";
}
echo "<tr>
        <th>Total</th>
        <th>$jml_semua</th>
        <th>$total_semua</th>
      </tr>";
echo "</table>";
?>
