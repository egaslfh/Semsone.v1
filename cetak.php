<?php
include "library/fpdf.php";

// 'L' nya untuk landscap biar laporannya miring krna tabelnya banyak
$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();

$pdf->SetFont('Times','B',14);
$pdf->Cell(277,10,'LAPORAN RINCIAN LABA RUGI SEMSONE',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Times','B',8);
// Header untuk tabel, lebarnya 277mm
$pdf->Cell(20,7,'Admin',1,0,'C');
$pdf->Cell(18,7,'Tanggal',1,0,'C');
$pdf->Cell(10,7,'Dms',1,0,'C');
$pdf->Cell(10,7,'Mnt',1,0,'C');
$pdf->Cell(10,7,'Wnt',1,0,'C');
$pdf->Cell(10,7,'Crg',1,0,'C');
$pdf->Cell(10,7,'Kopi',1,0,'C');
$pdf->Cell(10,7,'Mrk',1,0,'C');
// Kolom hitung keuangan
$pdf->Cell(30,7,'Omset Kotor',1,0,'C');
$pdf->Cell(30,7,'Total Modal',1,0,'C');
$pdf->Cell(30,7,'Pajak (20%)',1,0,'C');
$pdf->Cell(30,7,'Operasional',1,0,'C');
$pdf->Cell(39,7,'Keuntungan Bersih',1,1,'C');

$pdf->SetFont('Times','',8);

include "service/database.php";

$result = $db->query("SELECT * FROM selling ORDER BY id_selling DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        // 1. Hitung omset (Harga Jual)
        $omset = ($row['dimsum'] * 15000) + 
                 ($row['dimsum_mentai'] * 18000) + 
                 ($row['wonton'] * 15000) + 
                 ($row['cireng_isi'] * 3000) + 
                 ($row['gula_aren'] * 12000) + 
                 ($row['markisa_sp'] * 12000);

        // 2. Hitung modal berdasarkan data
        $total_modal = ($row['dimsum'] * 9000) + 
                       ($row['dimsum_mentai'] * 10500) + 
                       ($row['wonton'] * 5500) + 
                       ($row['cireng_isi'] * 1600) + 
                       ($row['gula_aren'] * 6500) + 
                       ($row['markisa_sp'] * 5500);

        // 3. Hitung pajak dan operasional
        $pajak = $omset * 0.20;
        $operasional = $pajak * 0.5; // Setengah dari pajak

        // 4. Hitung keuntungan bersih
        $keuntungan = $omset - ($total_modal + $pajak + $operasional);

        // Tampilkan data produk
        $pdf->Cell(20,6, $row['username'], 1, 0, 'C');
        $pdf->Cell(18,6, $row['tanggal'], 1, 0, 'C');
        $pdf->Cell(10,6, $row['dimsum'], 1, 0, 'C');
        $pdf->Cell(10,6, $row['dimsum_mentai'], 1, 0, 'C');
        $pdf->Cell(10,6, $row['wonton'], 1, 0, 'C');
        $pdf->Cell(10,6, $row['cireng_isi'], 1, 0, 'C');
        $pdf->Cell(10,6, $row['gula_aren'], 1, 0, 'C');
        $pdf->Cell(10,6, $row['markisa_sp'], 1, 0, 'C');
        
        // Tampilkan data keuangan 
        $pdf->Cell(30,6, 'Rp '.number_format($omset,0,',','.'), 1, 0, 'R');
        $pdf->Cell(30,6, 'Rp '.number_format($total_modal,0,',','.'), 1, 0, 'R');
        $pdf->Cell(30,6, 'Rp '.number_format($pajak,0,',','.'), 1, 0, 'R');
        $pdf->Cell(30,6, 'Rp '.number_format($operasional,0,',','.'), 1, 0, 'R');
        
        $pdf->SetTextColor(0, 100, 0); 
        $pdf->Cell(39,6, 'Rp '.number_format($keuntungan,0,',','.'), 1, 1, 'R');
        $pdf->SetTextColor(0, 0, 0); 
    }
}

$pdf->Output();
?>