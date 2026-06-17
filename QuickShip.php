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
        $panjang = strlen($nomorHp);
        if ($panjang >= 10 && $panjang <= 13) {
            $this->nomorHp = $nomorHp;
        } else {
            $this->nomorHp = "Nomor Tidak Valid (Harus 10-13 digit)";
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #bfdbfe);
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: #ffffff;
            padding: 30px;
            margin: 0 auto;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            font-size: 1.5rem;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
            color: #1e40af;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            box-sizing: border-box;
            border: 2px solid #cbd5e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.3);
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            border: none;
            background: #1e3a8a;
            color: white;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(30, 58, 138, 0.2);
        }

        button:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(37, 99, 235, 0.3);
        }

        button:active {
            transform: translateY(0);
        }

        .hasil-section {
            margin-top: 30px;
            border-top: 2px dashed #bfdbfe;
            padding-top: 25px;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row span:first-child {
            color: #64748b;
            font-weight: 500;
        }

        .info-row span:last-child {
            color: #0f172a;
            font-weight: 600;
        }

        .status-list {
            margin-top: 15px;
            padding-left: 20px;
            color: #64748b;
        }

        .status-list li {
            margin-bottom: 8px;
        }

        .active-status {
            color: navy;
            font-weight: bold;
            list-style-type: cubic-bezier(0.1, 1, 0.1, 1);
        }
    </style>

<div class="container">

    <h2>✦•┈๑⋅⋯ Sistem Pengiriman Paket ⋯⋅๑┈•✦</h2>
    <form method="POST">

        <div class="form-group">
            <label>Nama Pembeli</label>
            <input type="text" name="nama_pembeli" placeholder="Masukkan nama" required>
        </div>
        
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" placeholder="Masukkan alamat tujuan" required>
        </div>

        <div class="form-group">
            <label>Nomor Resi</label>
            <input type="text" name="nomor_resi" placeholder="Masukkan 10 digit resi" required>
        </div>

        <div class="form-group">
            <label>Berat Paket (Kg)</label>
            <input type="number" name="berat_paket" placeholder="0" required>
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input type="number" name="nomor_hp" placeholder="Contoh: 081234567890" required>
        </div>
        
        <button type="submit" name="cek_pengiriman">Cek Pengiriman ˎˊ˗</button>
    </form>

    <?php if ($tampilkanRiwayat): ?>

        <div class="hasil-section">

            <h2>✦•┈๑⋅⋯ Riwayat Pengiriman Paket ⋯⋅๑┈•✦</h2>

            <div class="info-card">
                <div class="info-row">
                    <span>Nama Pembeli</span>
                    <span><?= htmlspecialchars($pembeli->nama); ?></span>
                </div>

                <div class="info-row">
                    <span>Alamat</span>
                    <span><?= htmlspecialchars($pembeli->getAlamat()); ?></span>
                </div>

                <div class="info-row">
                    <span>Nomor Resi</span>
                    <span><?= htmlspecialchars($paket->getNoResi()); ?></span>
                </div>

                <div class="info-row">
                    <span>Validasi Resi</span>
                    <span><?= htmlspecialchars($statusValidasi); ?></span>
                </div>

                <div class="info-row">
                    <span>Berat Paket</span>
                    <span><?= htmlspecialchars($paket->berat); ?> Kg</span>
                </div>

                <div class="info-row">
                    <span>Nomor HP</span>
                    <span><?= htmlspecialchars($pembeli->getNomorHp()); ?></span>
                </div>

                <div class="info-row">
                    <span>Kurir</span>
                    <span><?= htmlspecialchars($kurir->antarPaket()); ?></span>
                </div>

                <div class="info-row">
                    <span>Gudang</span>
                    <span><?= htmlspecialchars($gudang->lokasi); ?></span>
                </div>
            </div>
            
            <h2>✦•┈๑⋅⋯ Status Paket ⋯⋅๑┈•✦</h2>

            <ul class="status-list">
                <li>Paket sedang dilacak</li>
                <li>Kurir sedang mengantar paket</li>
                <li class="active-status">✓ <?= htmlspecialchars($paket->status); ?></li>
                <li>Paket telah diterima</li>
            </ul>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
