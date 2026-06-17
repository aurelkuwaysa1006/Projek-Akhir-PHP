<?php

class User {
    public $nama;
    protected $alamat;

    public function __construct($nama, $alamat) {
        $this->nama = $nama;
        $this->alamat = $alamat;
    }

    public function getAlamat() {
        return $this->alamat;
    }
}

class Pembeli extends User {

    private $nomorHp;
    public function __construct($nama, $alamat, $nomorHp) {
        parent::__construct($nama, $alamat);
        $this->setNomorHp($nomorHp);
    }

    public function lacakPaket($paket) {
        return $paket->cekResi();
    }

    public function setNomorHp($nomorHp)
    {
        if(strlen($nomorHp) == 10){
            $this->nomorHp = $nomorHp;
        } 
    }

    public function getNomorHp()
    {
        return $this->nomorHp;
    }
}

class Kurir extends User {
    public function __construct($nama, $alamat) {
        parent::__construct($nama, $alamat);
    }

    public function antarPaket() {
        return "Budi Kurir";
    }
}

class Paket {
    protected $noResi;
    public $berat;
    public $status;

    public function __construct($noResi, $berat) {
        $this->noResi = $noResi;
        $this->berat = $berat;
        $this->status = "Dalam Pengiriman";
    }

    public function cekResi() {
        if (strlen($this->noResi) == 10) {
            return "Valid";
        } else {
            return "Tidak Valid";
        }
    }

    public function getNoResi() {
        return $this->noResi;
    }
}

class Gudang {
    public $lokasi;

    public function __construct($lokasi) {
        $this->lokasi = $lokasi;
    }
}

$tampilkanRiwayat = false;

if (isset($_POST['cek_pengiriman'])) {

    $namaInput   = $_POST['nama_pembeli'];
    $alamatInput = $_POST['alamat'];
    $resiInput   = $_POST['nomor_resi'];
    $beratInput  = $_POST['berat_paket'];
    $nomorInput  = $_POST['nomor_hp'] ?? ' ';

    $pembeli = new Pembeli($namaInput, $alamatInput, $nomorInput);
    $paket   = new Paket($resiInput, $beratInput);
    $kurir   = new Kurir("Budi Kurir", "Kantor Cabang");
    $gudang  = new Gudang("Bogor Timur");

    $statusValidasi = $pembeli->lacakPaket($paket);
    $tampilkanRiwayat = true;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengiriman Paket</title>
</head>
<body>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #FFF0F5;
            margin: 20px;
        }

        .container {
            max-width: 600px;
            background: #c2deff;
            padding: 20px;
            border: 1px solid #ccc;
            margin: 0 auto;
            border-radius: 8px;
        }

        h2{
            text-align: center;
            color: navy;
        }

        .form-group {
            margin-bottom: 15px;
            color: #0f5fd7;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            background: #0a2f5a;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #0f5fd7;
        }

        .hasil-section {
            margin-top: 25px;
            border-top: 2px dashed navy;
            padding-top: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .status-list {
            margin-top: 10px;
            padding-left: 20px;
        }

        .active-status {
            color: navy;
            font-weight: bold;
        }
    </style>

<div class="container">

    <h2>✦•┈๑⋅⋯ Sistem Pengiriman Paket ⋯⋅๑┈•✦</h2>
    <form method="POST">

        <div class="form-group">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" required><br><br>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" required><br><br>
        <div class="form-group">
            <label>Nomor Resi</label>
            <input type="text" name="nomor_resi" required><br><br>
        </div>
        <div class="form-group">
            <label>Berat Paket (Kg)</label>
            <input type="number" name="berat_paket" required><br><br><br>
        </div>
        <div class="form-group">
            <label>Nomor HP</label>
            <input type="number" name="nomor_hp" required><br><br><br>
        </div>
        
        <button type="submit" name="cek_pengiriman">Cek Pengiriman ˎˊ˗</button><br><br>
    </form>

    <?php if ($tampilkanRiwayat): ?>

        <div class="hasil-section">

            <h2>✦•┈๑⋅⋯ Riwayat Pengiriman Paket ⋯⋅๑┈•✦</h2>

            <div class="info-row">
                <span>Nama Pembeli</span>
                <span><?= $pembeli->nama; ?></span>
            </div>

            <div class="info-row">
                <span>Alamat</span>
                <span><?= $pembeli->getAlamat(); ?></span>
            </div>

            <div class="info-row">
                <span>Nomor Resi</span>
                <span><?= $paket->getNoResi(); ?></span>
            </div>

            <div class="info-row">
                <span>Validasi Resi</span>
                <span><?= $statusValidasi; ?></span>
            </div>

            <div class="info-row">
                <span>Berat Paket</span>
                <span><?= $paket->berat; ?> Kg</span>
            </div>

            <div class="info-row">
                <span>Nomor HP</span>
                <span><?= $pembeli->getNomorHp(); ?></span>
            </div>

            <div class="info-row">
                <span>Kurir</span>
                <span><?= $kurir->antarPaket(); ?></span>
            </div>

            <div class="info-row">
                <span>Gudang</span>
                <span><?= $gudang->lokasi; ?></span>
            </div>
            
            <h2>✦•┈๑⋅⋯ Status Paket ⋯⋅๑┈•✦</h2>

            <ul class="status-list">
                <li>Paket sedang dilacak</li>
                <li>Kurir sedang mengantar paket</li>
                <li class="active-status"><?= $paket->status; ?></li>
                <li>Paket telah diterima</li>
            </ul>
        </div>
    <?php endif; ?>
</div>
</body>
</html>