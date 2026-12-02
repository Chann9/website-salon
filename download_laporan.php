<?php
require_once __DIR__ . '/FPDF-1.9.0/fpdf.php';
include 'koneksi.php';

$jenis = $_GET['jenis'];

// Tangkap parameter tanggal dari URL (bisa kosong kalau habis di-reset)
$tgl_awal = isset($_GET['tgl_awal']) ? mysqli_real_escape_string($koneksi, $_GET['tgl_awal']) : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? mysqli_real_escape_string($koneksi, $_GET['tgl_akhir']) : '';

$keyword = isset($_GET['keyword'])
    ? mysqli_real_escape_string($koneksi,$_GET['keyword'])
    : '';

$pdf = new FPDF();
$pdf->AddPage();

// Header PDF
$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Salon Beauty',0,1,'C');
$pdf->SetFont('Arial','',10);

// Atur teks keterangan periode di PDF
if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $pdf->Cell(190,6,'Periode Laporan: ' . date('d/m/Y', strtotime($tgl_awal)) . ' s/d ' . date('d/m/Y', strtotime($tgl_akhir)),0,1,'C');
} else {
    $pdf->Cell(190,6,'Periode Laporan: Semua Data (Tanpa Filter)',0,1,'C');
}
$pdf->Cell(190,6,'Dicetak pada: ' . date('d-m-Y H:i'),0,1,'C');
$pdf->Ln(8);

if($jenis=="transaksi")
{
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(190,10,'Laporan Transaksi',0,1);
    $pdf->Ln(2);

    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(40,8,'ID',1);
    $pdf->Cell(35,8,'Tanggal',1);
    $pdf->Cell(35,8,'Pelanggan',1);
    $pdf->Cell(35,8,'Kasir',1);
    $pdf->Cell(45,8,'Total',1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',10);

    // SQL Dinamis: Jika tanggal diisi, gunakan BETWEEN. Jika kosong, ambil semua data.
    $sql = "SELECT t.*, p.nama_pertama, pg.nama_pegawai
            FROM transaksi t
            JOIN pelanggan p ON t.id_pelanggan=p.id
            JOIN pegawai pg ON t.id_pegawai=pg.id_pegawai";
            
    if (!empty($tgl_awal) && !empty($tgl_akhir)) {
        $sql .= " WHERE t.tanggal_transaksi BETWEEN '$tgl_awal 00:00:00' AND '$tgl_akhir 23:59:59'";
    }
    
    $sql .= " ORDER BY t.tanggal_transaksi DESC";
    $query = mysqli_query($koneksi, $sql);

    while($r=mysqli_fetch_assoc($query))
    {
        $pdf->Cell(40,8,$r['id_transaksi'],1);
        $pdf->Cell(35,8,date('d/m/Y',strtotime($r['tanggal_transaksi'])),1);
        $pdf->Cell(35,8,$r['nama_pertama'],1);
        $pdf->Cell(35,8,$r['nama_pegawai'],1);
        $pdf->Cell(45,8,"Rp ".number_format($r['total_bayar'],0,",","."),1);
        $pdf->Ln();
    }

    $pdf->Output("D","Laporan_Transaksi.pdf");
}

elseif($jenis=="produk")
{
    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(190,10,'Laporan Produk & Layanan',0,1);
    $pdf->Ln(2);

    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(20,8,'ID',1);
    $pdf->Cell(70,8,'Nama Item',1);
    $pdf->Cell(35,8,'Harga',1);
    $pdf->Cell(30,8,'Stok',1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',10);

    $sql = "
SELECT *
FROM produk_layanan
WHERE 1=1
";

if($keyword!=""){
    $sql .= "
    AND nama_item LIKE '%$keyword%'
    ";
}

$sql .= " ORDER BY nama_item";

    $query = mysqli_query($koneksi,$sql);

    while($r=mysqli_fetch_assoc($query)){

        $stok = ($r['stok'] == null) ? "-" : $r['stok'];

        $pdf->Cell(20,8,$r['id_produk'],1);
        $pdf->Cell(70,8,$r['nama_item'],1);
        $pdf->Cell(35,8,"Rp ".number_format($r['harga'],0,",","."),1);
        $pdf->Cell(30,8,$stok,1);
        $pdf->Ln();
    }

    $pdf->Output("D","Laporan_Produk.pdf");
}

elseif($jenis=="keseluruhan")
{
    // SQL Dinamis Omset
    $sql_omset = "SELECT SUM(total_bayar) total FROM transaksi";
    if (!empty($tgl_awal) && !empty($tgl_akhir)) {
        $sql_omset .= " WHERE tanggal_transaksi BETWEEN '$tgl_awal 00:00:00' AND '$tgl_akhir 23:59:59'";
    }
    $omset = mysqli_fetch_assoc(mysqli_query($koneksi, $sql_omset))['total'];

    // SQL Dinamis Jumlah Transaksi
    $sql_transaksi = "SELECT COUNT(*) total FROM transaksi";
    if (!empty($tgl_awal) && !empty($tgl_akhir)) {
        $sql_transaksi .= " WHERE tanggal_transaksi BETWEEN '$tgl_awal 00:00:00' AND '$tgl_akhir 23:59:59'";
    }
    $jumlah_transaksi = mysqli_fetch_assoc(mysqli_query($koneksi, $sql_transaksi))['total'];

    // SQL SINKRONISASI BAR baris 138: Menghitung total seluruh item layanan salon yang dipesan
    $sql_layanan = "SELECT SUM(dt.jumlah) total FROM detail_transaksi dt 
                    JOIN transaksi t ON dt.id_transaksi = t.id_transaksi";
    if (!empty($tgl_awal) && !empty($tgl_akhir)) {
        $sql_layanan .= " WHERE t.tanggal_transaksi BETWEEN '$tgl_awal 00:00:00' AND '$tgl_akhir 23:59:59'";
    }
    $jumlah_layanan_dipesan = mysqli_fetch_assoc(mysqli_query($koneksi, $sql_layanan))['total'];

    $pdf->SetFont('Arial','B',14);
    $pdf->Cell(190,10,'Laporan Keseluruhan Finansial',0,1);
    $pdf->Ln(5);

    $pdf->SetFont('Arial','',12);

    $pdf->Cell(90,10,'Total Omset Pendapatan');
    $pdf->Cell(90,10,'Rp '.number_format(($omset ?? 0),0,",","."),0,1);

    $pdf->Cell(90,10,'Jumlah Transaksi Selesai');
    $pdf->Cell(90,10,($jumlah_transaksi ?? 0).' Transaksi',0,1);

    $pdf->Cell(90,10,'Total Layanan Dipesan');
    $pdf->Cell(90,10,($jumlah_layanan_dipesan ?? 0).' x Treatment',0,1);

    $pdf->Output("D","Laporan_Keseluruhan.pdf");
}
?>