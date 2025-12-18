<?php
// Panggil library FPDF yang tadi didownload
require('../libs/fpdf.php');
include '../koneksi.php';

// Ambil ID Magang dari URL
if (!isset($_GET['id'])) {
    die("ID Magang tidak ditemukan");
}
$id_magang = $_GET['id'];

// Ambil Data Lengkap (Join 3 Tabel: Magang, User, Perusahaan)
$query = mysqli_query($koneksi, "SELECT magang.*, users.nama_lengkap, users.username, perusahaan.* FROM magang 
                                 JOIN users ON magang.id_mahasiswa = users.id_user 
                                 JOIN perusahaan ON magang.id_perusahaan = perusahaan.id_perusahaan
                                 WHERE magang.id_magang='$id_magang'");
$data = mysqli_fetch_array($query);

// Mulai Membuat PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// --- KOP SURAT ---
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(190, 7, 'PROGRAM STUDI TEKNIK KOMPUTER', 0, 1, 'C');
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 7, 'FAKULTAS TEKNIK KOMPUTER DAN INFORMATIKA - POLITEKNIK NEGERI MEDAN', 0, 1, 'C');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(190, 5, 'Jl. Almamater No. 1 Kampus USU, Medan  20155 - Indonesia', 0, 1, 'C');
$pdf->Cell(190, 1, '', 'B', 1, 'C'); // Garis bawah
$pdf->Cell(190, 1, '', 'B', 1, 'C'); // Garis bawah double

$pdf->Ln(10); // Spasi ke bawah

// --- NOMOR & TUJUAN ---
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(30, 6, 'Nomor', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(100, 6, '001/KP/TEKKOM/' . date('Y'), 0, 1);
$pdf->Cell(30, 6, 'Lampiran', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(100, 6, '-', 0, 1);
$pdf->Cell(30, 6, 'Perihal', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(100, 6, 'Permohonan Kerja Praktik (Magang)', 0, 1);

$pdf->Ln(10);

$pdf->Cell(190, 6, 'Kepada Yth,', 0, 1);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(190, 6, $data['tujuan_surat'], 0, 1); // HRD Manager
$pdf->Cell(190, 6, $data['nama_perusahaan'], 0, 1); // Nama PT
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(190, 6, 'di Tempat', 0, 1);

$pdf->Ln(10);

// --- ISI SURAT ---
$pdf->MultiCell(190, 6, "Dengan hormat, Sehubungan dengan Program Praktik Kerja Lapangan yang diwajibkan bagi mahasiswa tingkat akhir (Semester VI ) Tahun Akademik 2024-2025,  kami mengajukan permohonan agar mahasiswa tersebut di bawah ini::", 0, 'J');

$pdf->Ln(5);

// Tabel Data Mahasiswa
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(40, 6, 'Nama Lengkap', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(100, 6, $data['nama_lengkap'], 0, 1);
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(40, 6, 'NIM', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(100, 6, $data['username'], 0, 1);
$pdf->Cell(10, 6, '', 0, 0);
$pdf->Cell(40, 6, 'Program Studi', 0, 0);
$pdf->Cell(5, 6, ':', 0, 0);
$pdf->Cell(100, 6, 'Teknik Komputer', 0, 1);

$pdf->Ln(5);

$pdf->MultiCell(190, 6, "Besar harapan kami agar Bapak/Ibu bersedia menerima mahasiswa tersebut untuk melaksanakan kerja praktik di perusahaan yang Bapak/Ibu pimpin selama 1-3 bulan.\n\nDemikian surat permohonan ini kami sampaikan. Atas perhatian dan kerjasamanya kami ucapkan terima kasih.", 0, 'J');

$pdf->Ln(20);

// --- TANDA TANGAN ---
$pdf->Cell(120); // Geser ke kanan
$pdf->Cell(70, 6, 'Medan, ' . date('d F Y'), 0, 1, 'C');
$pdf->Cell(120);
$pdf->Cell(70, 6, 'Ketua Jurusan,', 0, 1, 'C');
$pdf->Ln(25); // Spasi Tanda Tangan
$pdf->Cell(120);
$pdf->Cell(70, 6, 'Dodi Sinaga, S.Kom., M.Kom', 0, 1, 'C');
$pdf->Cell(120);
$pdf->Cell(70, 6, 'NIP. 19800101 202001 1 001', 0, 1, 'C');

// Output PDF ke Browser
$pdf->Output();
