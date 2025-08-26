<?php 
require_once '../../../auth.php'; 
require_once '../../../config/db.php'; 
require_once '../../../helpers.php'; 
?>
<?php include '../../../layout/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Peminjaman Ruangan</h4>
  <a class="btn btn-primary" href="tambah.php">
    <i class="bi bi-plus-lg me-1"></i>Tambah Data
  </a>
</div>

<div class="card">
  <div class="card-body">
    <div class="row g-2 mb-3">
      <div class="col-md-6">
        <input id="search" oninput="filterTable('search','tabledata')" 
               class="form-control" placeholder="Cari cepat...">
      </div>
    </div>
    <div class="table-responsive">
    <table id="tabledata" class="table table-bordered table-striped table-hover align-middle">
    <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Tanggal Pemakaian</th>
            <th>Jam Pemakaian</th>
            <th>Jam Selesai</th>
            <th>Divisi</th>
            <th>Ruangan</th>
            <th>Keperluan</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $sql = "SELECT id, nama_peminjam, tanggal, jam, jam_selesai, divisi, ruangan, keperluan 
                  FROM ruangan ORDER BY id DESC";
          $res = $conn->query($sql);

          if(!$res){
              echo "<tr><td colspan='9' class='text-danger'>
                      Query error: " . e($conn->error) . "
                    </td></tr>";
          } else {
              $no=1; 
              while($row = $res->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= e($row['nama_peminjam']); ?></td>
                  <td><?= e($row['tanggal']); ?></td>
                  <td><?= e($row['jam']); ?></td>
                  <td><?= e($row['jam_selesai']); ?></td>
                  <td><?= e($row['divisi']); ?></td>
                  <td><?= e($row['ruangan']); ?></td>
                  <td><?= e($row['keperluan']); ?></td>
                  <td class="text-end">
                    <a class="btn btn-sm btn-outline-secondary" 
                       href="edit.php?id=<?= $row['id']; ?>">
                       <i class="bi bi-pencil-square"></i>
                    </a>
                    <a class="btn btn-sm btn-outline-danger" 
                       href="hapus.php?id=<?= $row['id']; ?>" 
                       onclick="return confirm('Hapus data ini?');">
                       <i class="bi bi-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endwhile; 
          } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include '../../../layout/footer.php'; ?>
