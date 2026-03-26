<?php
class Data {
    public $nama;
    public $umur;
    public $alamat;

    public function __construct($nama, $umur, $alamat) {
        $this->nama = $nama;
        $this->umur = $umur;
        $this->alamat = $alamat;
    }

    public function tampilkan() {
        return "Nama: $this->nama <br> Umur: $this->umur <br> Alamat: $this->alamat";
    }
}
?>