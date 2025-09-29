<?php

$nama = "Siti" ;
$belanja = 500000 ;
if ($belanja >= 500000) {
  $diskon = 20;
  $kategori = "Sangat Besar" ;
} elseif ($belanja >=250000 ) {
  $diskon = 10 ;
  $kategori =  "Besar" ;
} elseif ($belanja >= 100000) {
  $diskon = 5 ;
  $kategori = "Sedang" ;
} else {
  $diskon = 0 ;
  $kategori = "Dikit" ;
}
$potongan = $belanja * ($diskon / 100) ;
$totalbayar = $belanja - $potongan ;

echo "Nama Pembeli : $nama  <br>" ;
echo "Total Belanja : Rp $belanja<br>" ;
echo "Diskon :  $diskon%<br>" ;
echo "Potongan Harga : Rp $potongan<br>" ;
echo "Total Bayar : Rp $totalbayar<br>" ;
echo "<br>" ;
echo "Kategori Belanja : $kategori<br>" ;