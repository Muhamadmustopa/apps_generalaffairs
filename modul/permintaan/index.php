<?php 
require_once '../../auth.php'; 
require_once '../../config/db.php'; 
require_once '../../helpers.php'; 
include '../../layout/header.php'; 
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Permintaan Barang</h4>
    <a class="btn btn-primary" href="tambah.php">
        <i class="bi bi-plus-lg me-1"></i>Tambah Data
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <input id="search" oninput="filterTable('search','tabledata')" class="form-control" placeholder="Cari cepat...">
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabledata" class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Pemohon</th>
                        <th>Permintaan Barang</th>
                        <th>Jumlah</th>
                        <th>Biaya</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $res = $conn->query("SELECT id, pemohon, permintaan_barang, jumlah, biaya, tanggal, keterangan 
                                         FROM permintaan_barang 
                                         ORDER BY id DESC"); 
                    $no = 1;

                    if ($res): 
                        while ($row = $res->fetch_assoc()): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= e($row['pemohon']); ?></td>
                                <td><?= e($row['permintaan_barang']); ?></td>
                                <td><?= e($row['jumlah']); ?></td>
                                <td><?= number_format($row['biaya'], 0, ',', '.'); ?></td>
                                <td><?= e($row['tanggal']); ?></td>
                                <td><?= e($row['keterangan']); ?></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?= $row['id']; ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a class="btn btn-sm btn-outline-danger" href="hapus.php?id=<?= $row['id']; ?>" 
                                       onclick="return confirm('Hapus data ini?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; 
                    else: ?>
                        <tr>
                            <td colspan="8" class="text-center text-danger">
                                Query error: <?= $conn->error; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../../layout/footer.php'; ?>
