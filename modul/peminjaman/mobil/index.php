<?php 
require_once '../../../auth.php'; 
require_once '../../../config/db.php'; 
require_once '../../../helpers.php'; 
?>
<?php include '../../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Peminjaman Kendaraan</h4>
  <a class="btn btn-primary" href="tambah.php"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a>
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
            <th>Tanggal Pinjam</th>
            <th>Nama Pemohon</th>
            <th>No Polisi</th>
            <th>Divisi</th>
            <th>Driver</th>
            <th>Keterangan</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          // pastikan nama tabel sesuai (kendaraan atau mobil)
          $sql = "SELECT id, tanggal_pinjam, nama_pemohon, no_polisi, divisi, driver, keterangan 
                  FROM mobil ORDER BY id DESC";
          $res = $conn->query($sql);

          if(!$res){
              echo "<tr><td colspan='8' class='text-danger'>Query error: " . $conn->error . "</td></tr>";
          } else {
              $no=1; 
              while($row=$res->fetch_assoc()): ?>
              <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo e($row['tanggal_pinjam']); ?></td>
                <td><?php echo e($row['nama_pemohon']); ?></td>
                <td><?php echo e($row['no_polisi']); ?></td>
                <td><?php echo e($row['divisi']); ?></td>
                <td><?php echo e($row['driver']); ?></td>
                <td><?php echo e($row['keterangan']); ?></td>
                <td class="text-end">
                  <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?php echo $row['id']; ?>"><i class="bi bi-pencil-square"></i></a>
                  <a class="btn btn-sm btn-outline-danger" href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus data ini?');"><i class="bi bi-trash"></i></a>
                </td>
              </tr>
          <?php endwhile; } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../../../layout/footer.php'; ?>
