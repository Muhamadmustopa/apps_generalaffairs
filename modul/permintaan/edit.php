<?php 
require_once '../../auth.php'; 
require_once '../../config/db.php'; 

$success = $error = "";

// Ambil ID dari URL
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    die("ID tidak valid");
}

// Ambil data lama
$stmt = $conn->prepare("SELECT * FROM permintaan_barang WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan");
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pemohon           = trim($_POST['pemohon'] ?? '');
    $permintaan_barang = trim($_POST['permintaan_barang'] ?? '');
    $jumlah            = (int)($_POST['jumlah'] ?? 0);
    $harga             = (float)($_POST['harga'] ?? 0);
    $biaya             = $jumlah * $harga;
    $tanggal           = trim($_POST['tanggal'] ?? '');
    $keterangan        = trim($_POST['keterangan'] ?? '');
    $updated_by        = $_SESSION['user']['id'] ?? null;

    $stmt = $conn->prepare("
        UPDATE permintaan_barang SET 
        pemohon = ?, 
        permintaan_barang = ?, 
        jumlah = ?, 
        biaya = ?, 
        tanggal = ?, 
        keterangan = ?, 
        created_by = ?
        WHERE id = ?
    ");

    if (!$stmt) {
        $error = "Prepare gagal: " . $conn->error;
    } else {
        $stmt->bind_param(
            "ssidsiii", 
            $pemohon, 
            $permintaan_barang, 
            $jumlah, 
            $biaya, 
            $tanggal, 
            $keterangan, 
            $updated_by,
            $id
        );

        if ($stmt->execute()) {
            $success = "Data berhasil diupdate.";
            // Refresh data lama
            $data['pemohon'] = $pemohon;
            $data['permintaan_barang'] = $permintaan_barang;
            $data['jumlah'] = $jumlah;
            $data['biaya'] = $biaya;
            $data['tanggal'] = $tanggal;
            $data['keterangan'] = $keterangan;
        } else {
            $error = "Gagal update: " . $stmt->error;
        }
    }
}
?>

<?php include '../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit - Permintaan Barang</h4>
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
                <input type="text" class="form-control" name="pemohon" value="<?= htmlspecialchars($data['pemohon']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Permintaan Barang</label>
                <input type="text" class="form-control" name="permintaan_barang" value="<?= htmlspecialchars($data['permintaan_barang']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" class="form-control" name="jumlah" id="jumlah" value="<?= $data['jumlah'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga Satuan</label>
                <input type="number" class="form-control" name="harga" id="harga" value="<?= round($data['biaya'] / max($data['jumlah'],1), 2) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Biaya</label>
                <input type="number" class="form-control" name="biaya" id="biaya" value="<?= $data['biaya'] ?>" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" class="form-control" name="tanggal" value="<?= $data['tanggal'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" class="form-control" name="keterangan" value="<?= htmlspecialchars($data['keterangan']) ?>" required>
            </div>

            <div class="d-grid">
                <button class="btn btn-primary">Update</button>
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
