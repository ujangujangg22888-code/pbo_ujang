<?php

namespace pbo\Marketplace;

require_once('./Propertyconstan.php');

use pbo\Marketplace\produk;

class jasa {

use produk;

    public function payment($tipe){

    return  match ($tipe) {
        "virtual" => "virtual Account",
        "qris" => "Qeis",
        default => "hanya bisa va dan qris"
    };
    }
}