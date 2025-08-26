<?php 
require_once '../../auth.php'; 
require_once '../../config/db.php'; 

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pemohon           = trim($_POST['pemohon'] ?? '');
    $permintaan_barang = trim($_POST['permintaan_barang'] ?? '');
    $jumlah            = (int)($_POST['jumlah'] ?? 0);
    $harga             = (float)($_POST['harga'] ?? 0);
    $biaya             = $jumlah * $harga; // otomatis hitung
    $tanggal           = trim($_POST['tanggal'] ?? '');
    $keterangan        = trim($_POST['keterangan'] ?? '');
    $created_by        = $_SESSION['user']['id'] ?? null;

    $stmt = $conn->prepare("
        INSERT INTO permintaan_barang 
        (pemohon, permintaan_barang, jumlah, biaya, tanggal, keterangan, created_by) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    if (!$stmt) {
        $error = "Prepare gagal: " . $conn->error;
    } else {
        // s = string, i = int, d = double
        $stmt->bind_param(
            "ssidsis", 
            $pemohon, 
            $permintaan_barang, 
            $jumlah, 
            $biaya, 
            $tanggal, 
            $keterangan, 
            $created_by
        );

        if ($stmt->execute()) {
            $success = "Data berhasil ditambahkan.";
        } else {
            $error = "Gagal menyimpan: " . $stmt->error;
        }
    }
}
?>

<?php include '../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Tambah - Permintaan Barang</h4>
    <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>

<?php if ($success): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Pemohon</label>
                <input type="text" class="form-control" name="pemohon" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Permintaan Barang</label>
                <input type="text" class="form-control" name="permintaan_barang" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="jumlah" id="jumlah" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Satuan</label>
                <input type="number" class="form-control" name="harga" id="harga">
            </div>

            <div class="mb-3">
                <label class="form-label">Biaya</label>
                <input type="number" class="form-control" name="biaya" id="biaya" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" class="form-control" name="keterangan" required>
            </div>

            <div class="d-grid">
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>

        <script>
            const jumlah = document.getElementById('jumlah');
            const harga  = document.getElementById('harga');
            const biaya  = document.getElementById('biaya');

            function hitungBiaya() {
                const jml = parseFloat(jumlah.value) || 0;
                const hrg = parseFloat(harga.value) || 0;
                biaya.value = jml * hrg;
            }

            jumlah.addEventListener('input', hitungBiaya);
            harga.addEventListener('input', hitungBiaya);
        </script>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>
