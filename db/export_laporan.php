<?php
session_start();
include 'koneksi.php';
include __DIR__ . '/../FPDF-master/fpdf.php';

if (!isset($_SESSION['id_pengguna'])) {
    header("Location: ../index.php");
    exit;
}

$id_pengguna = (int) $_SESSION['id_pengguna'];

function pdf_h($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function pdf_text($teks)
{
    $teks = (string) $teks;
    if (function_exists('mb_convert_encoding')) {
        return mb_convert_encoding($teks, 'Windows-1252', 'UTF-8');
    }
    if (function_exists('iconv')) {
        return iconv('UTF-8', 'Windows-1252//IGNORE', $teks);
    }
    return $teks;
}

function pdf_rupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function pdf_tanggal_valid($tgl)
{
    $d = DateTime::createFromFormat('Y-m-d', $tgl);
    return $d && $d->format('Y-m-d') === $tgl;
}

$tanggal = isset($_GET['tanggal']) && pdf_tanggal_valid($_GET['tanggal']) ? $_GET['tanggal'] : '';
$kendaraan = isset($_GET['kendaraan']) ? (int) $_GET['kendaraan'] : 0;
$jenis = isset($_GET['jenis']) ? (int) $_GET['jenis'] : 0;

$where = "k.id_pengguna = $id_pengguna";
if ($tanggal !== '') {
    $tanggal = mysqli_real_escape_string($koneksi, $tanggal);
    $where .= " AND s.tanggal = '$tanggal'";
}
if ($kendaraan > 0) {
    $where .= " AND s.id_kendaraan = $kendaraan";
}
if ($jenis > 0) {
    $where .= " AND s.id_jenis = $jenis";
}
$dari = "FROM servis s
         JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
         JOIN jenis_servis j ON s.id_jenis = j.id_jenis
         WHERE $where";

$ringkasan = mysqli_fetch_assoc(mysqli_query(
    $koneksi,
    "SELECT COUNT(*) AS jml, IFNULL(SUM(s.biaya), 0) AS total $dari"
));
$jml_semua = (int) $ringkasan['jml'];
$total_semua = (float) $ringkasan['total'];

$rekap_kendaraan = [];
$query = mysqli_query(
    $koneksi,
    "SELECT s.tanggal, k.merk, k.no_polisi,
            COUNT(*) AS jml, SUM(s.biaya) AS total
     $dari
     GROUP BY s.tanggal, k.id_kendaraan
     ORDER BY s.tanggal DESC, k.merk"
);
while ($row = mysqli_fetch_assoc($query)) {
    $rekap_kendaraan[] = $row;
}

$rekap_jenis = [];
$query = mysqli_query(
    $koneksi,
    "SELECT j.nama_servis, COUNT(*) AS jml, SUM(s.biaya) AS total
     $dari
     GROUP BY j.id_jenis
     ORDER BY total DESC"
);
while ($row = mysqli_fetch_assoc($query)) {
    $rekap_jenis[] = $row;
}

$filter_teks = $tanggal !== '' ? 'Tanggal: ' . date('d/m/Y', strtotime($tanggal)) : 'Semua tanggal';

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->SetCreator('Servis Kendaraan Pribadi');
$pdf->SetAuthor(isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Pengguna');
$pdf->SetTitle(pdf_text('Laporan Biaya Servis'));
$pdf->SetSubject(pdf_text('Rekap biaya servis kendaraan'));
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 12);
$pdf->AddPage();

$pdf->SetFont('Helvetica', 'B', 16);
$pdf->Cell(190, 10, pdf_text('Laporan Biaya Servis'), 0, 1, 'C');
$pdf->SetFont('Helvetica', '', 9);
$pdf->SetTextColor(90, 90, 90);
$pdf->Cell(190, 6, pdf_text('Servis Kendaraan Pribadi'), 0, 1, 'C');
$pdf->Cell(190, 6, pdf_text($filter_teks), 0, 1, 'C');
$pdf->Ln(3);

$pdf->SetTextColor(0, 0, 0);
$pdf->SetFillColor(240, 244, 248);
$pdf->SetFont('Helvetica', 'B', 11);
$pdf->Cell(95, 9, pdf_text('Total Biaya'), 1, 0, 'L', true);
$pdf->Cell(95, 9, pdf_text('Jumlah Servis'), 1, 1, 'L', true);
$pdf->SetFont('Helvetica', '', 12);
$pdf->Cell(95, 10, pdf_text(pdf_rupiah($total_semua)), 1, 0, 'L');
$pdf->Cell(95, 10, pdf_text($jml_semua . ' kali'), 1, 1, 'L');
$pdf->Ln(5);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->SetTextColor(31, 41, 55);
$pdf->Cell(190, 8, pdf_text('Rekap per Kendaraan'), 0, 1, 'L');
$pdf->SetFillColor(226, 232, 240);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->Cell(32, 8, pdf_text('Tanggal'), 1, 0, 'C', true);
$pdf->Cell(70, 8, pdf_text('Kendaraan'), 1, 0, 'C', true);
$pdf->Cell(28, 8, pdf_text('Jumlah'), 1, 0, 'C', true);
$pdf->Cell(60, 8, pdf_text('Total Biaya'), 1, 1, 'C', true);

$pdf->SetFont('Helvetica', '', 9);
foreach ($rekap_kendaraan as $row) {
    $tanggal_row = date('d/m/Y', strtotime($row['tanggal']));
    $pdf->Cell(32, 7, pdf_text($tanggal_row), 1, 0, 'C');
    $pdf->Cell(70, 7, pdf_text($row['merk'] . ' - ' . $row['no_polisi']), 1, 0, 'L');
    $pdf->Cell(28, 7, (string) $row['jml'], 1, 0, 'C');
    $pdf->Cell(60, 7, pdf_text(pdf_rupiah($row['total'])), 1, 1, 'R');
}
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetFillColor(248, 250, 252);
$pdf->Cell(102, 8, pdf_text('Total'), 1, 0, 'L', true);
$pdf->Cell(28, 8, (string) $jml_semua, 1, 0, 'C', true);
$pdf->Cell(60, 8, pdf_text(pdf_rupiah($total_semua)), 1, 1, 'R', true);
$pdf->Ln(5);

$pdf->SetFont('Helvetica', 'B', 12);
$pdf->SetTextColor(31, 41, 55);
$pdf->Cell(190, 8, pdf_text('Rekap per Jenis Servis'), 0, 1, 'L');
$pdf->SetFillColor(226, 232, 240);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->Cell(102, 8, pdf_text('Jenis Servis'), 1, 0, 'C', true);
$pdf->Cell(28, 8, pdf_text('Jumlah'), 1, 0, 'C', true);
$pdf->Cell(60, 8, pdf_text('Total Biaya'), 1, 1, 'C', true);

$pdf->SetFont('Helvetica', '', 9);
foreach ($rekap_jenis as $row) {
    $pdf->Cell(102, 7, pdf_text($row['nama_servis']), 1, 0, 'L');
    $pdf->Cell(28, 7, (string) $row['jml'], 1, 0, 'C');
    $pdf->Cell(60, 7, pdf_text(pdf_rupiah($row['total'])), 1, 1, 'R');
}
$pdf->SetFont('Helvetica', 'B', 9);
$pdf->SetFillColor(248, 250, 252);
$pdf->Cell(102, 8, pdf_text('Total'), 1, 0, 'L', true);
$pdf->Cell(28, 8, (string) $jml_semua, 1, 0, 'C', true);
$pdf->Cell(60, 8, pdf_text(pdf_rupiah($total_semua)), 1, 1, 'R', true);

$pdf->Output('Laporan_Biaya_Servis.pdf', 'D');
