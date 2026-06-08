<?php
// TUGAS MANDIRI MODUL 11
// 1. Program Pengolahan Nilai Siswa
// 2. Menghitung Luas & Keliling Bangun Datar

echo "<h2>Laporan Hasil Belajar</h2>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";

$nis = "2026001"; $nama = "GALANG";
$nilai_tugas = 85; $nilai_uts = 80; $nilai_uas = 90;
$total = $nilai_tugas + $nilai_uts + $nilai_uas;
$rata_rata = $total / 3;

echo "<tr><td colspan='2' align='center' style='background:#3498db;color:white;'><b>Laporan Hasil Belajar</b></td></tr>";
echo "<tr><td><b>NIS</b></td><td>: $nis</td></tr>";
echo "<tr><td><b>Nama Siswa</b></td><td>: $nama</td></tr>";
echo "<tr><td><b>Nilai Tugas</b></td><td>: $nilai_tugas</td></tr>";
echo "<tr><td><b>Nilai UTS</b></td><td>: $nilai_uts</td></tr>";
echo "<tr><td><b>Nilai UAS</b></td><td>: $nilai_uas</td></tr>";
echo "<tr style='background:#ecf0f1;'><td><b>Total Nilai</b></td><td>: <b>$total</b></td></tr>";
echo "<tr style='background:#ecf0f1;'><td><b>Rata-rata Nilai</b></td><td>: <b>" . number_format($rata_rata, 2) . "</b></td></tr>";
echo "</table><br><br>";

echo "<h2>Perhitungan Bangun Datar</h2>";

$alas = 6; $tinggi = 8;
$sisi_miring = sqrt($alas*$alas + $tinggi*$tinggi);
$luas_segitiga = 0.5 * $alas * $tinggi;
$keliling_segitiga = $alas + $tinggi + $sisi_miring;

echo "<div style='background:#e8f6f3;padding:15px;border-radius:8px;margin-bottom:15px;'>";
echo "<h3 style='color:#16a085;'>1. Segitiga Siku-Siku</h3>";
echo "Alas = $alas, Tinggi = $tinggi<br>";
echo "Sisi Miring = sqrt($alas^2 + $tinggi^2) = " . round($sisi_miring, 2) . "<br>";
echo "Luas = 1/2 x $alas x $tinggi = <b>$luas_segitiga</b><br>";
echo "Keliling = $alas + $tinggi + " . round($sisi_miring, 2) . " = <b>" . round($keliling_segitiga, 2) . "</b><br>";
echo "</div>";

$sisi = 5;
echo "<div style='background:#fef9e7;padding:15px;border-radius:8px;margin-bottom:15px;'>";
echo "<h3 style='color:#f39c12;'>2. Persegi</h3>";
echo "Sisi = $sisi<br>";
echo "Luas = $sisi x $sisi = <b>" . ($sisi*$sisi) . "</b><br>";
echo "Keliling = 4 x $sisi = <b>" . (4*$sisi) . "</b><br>";
echo "</div>";

$panjang = 10; $lebar = 5;
echo "<div style='background:#ebf5fb;padding:15px;border-radius:8px;margin-bottom:15px;'>";
echo "<h3 style='color:#3498db;'>3. Persegi Panjang</h3>";
echo "Panjang = $panjang, Lebar = $lebar<br>";
echo "Luas = $panjang x $lebar = <b>" . ($panjang*$lebar) . "</b><br>";
echo "Keliling = 2 x ($panjang + $lebar) = <b>" . (2*($panjang+$lebar)) . "</b><br>";
echo "</div>";

$jari = 7; $phi = 3.14;
echo "<div style='background:#f5eef8;padding:15px;border-radius:8px;'>";
echo "<h3 style='color:#8e44ad;'>4. Lingkaran</h3>";
echo "Jari-jari = $jari, phi = $phi<br>";
echo "Luas = phi x r^2 = $phi x $jari x $jari = <b>" . ($phi*$jari*$jari) . "</b><br>";
echo "Keliling = 2 x phi x r = 2 x $phi x $jari = <b>" . (2*$phi*$jari) . "</b><br>";
echo "</div>";
?>
