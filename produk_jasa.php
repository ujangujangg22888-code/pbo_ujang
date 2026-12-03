<?php

require('./jasa.php');

use pbo\Marketplace\jasa;

//object
$produk = new jasa();

$produk->setkode('P0001')
        ->setNama('Laptop')
        ->setHarga('100000000')
        ->setStok('5');

// hasil
echo "Produk: ".$produk->getNama();
echo "<br/>";

echo "Harga: ".$produk->getHarga();
echo "<br/>";

echo "Stok: ".$produk->getStok();
echo "<br/>";

echo "Pajak: ". $produk->pajak() ."%";
echo "<br/>";

echo "<br/>";
echo "Total harga Setelah pajak:  Rp.". $produk->total();

echo "<br/>";
echo "metode pembayaran: ".$produk->pyment('qris');-