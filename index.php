<?php

$nama_toko = " Warung Digital Unila";

function hitungTotal($hargabarang){
    global $nama_toko;
    static $jumlah_transaksi = 0;
    $jumlah_transaksi++;

echo "<h2>Selamat datang di $nama_toko</h2>"; 
echo "Transaksi ke- : $jumlah_transaksi <br>";
echo "Harga barang : Rp " . number_format($hargabarang, 0, ',', '.') . "<br>";
echo "<hr>";
}


hitungTotal(15000);
hitungTotal(25000);
hitungTotal(50000);
?>