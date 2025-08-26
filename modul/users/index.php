
<?php require_once '../../auth.php'; require_once '../../config/db.php'; require_once '../../helpers.php'; ?>
<?php if(!is_admin()){ die('Hanya admin.'); } ?>
<?php include '../../layout/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Kelola Users</h4>
  <a class="btn btn-primary" href="tambah.php"><i class="bi bi-plus-lg me-1"></i>Tambah User</a>
   <div class="d-flex justify-content-between mb-3">
  <a class="btn btn-secondary" href="index.php">Kembali</a>
</div>
</div>
<div class="card"><div class="card-body">
  <input id="search" oninput="filterTable('search','tabledata')" class="form-control mb-3" placeholder="Cari...">
  <div class="table-responsive">
  <table id="tabledata" class="table table-bordered table-striped table-hover align-middle">
    <thead class="table-light">
      <thead class="table-light"><tr>
        <th>No</th>
        <th>Username</th>
        <th>Nama</th>
        <th>Role</th>
        <th class="text-end">Aksi</th>
      </tr></thead>
      <tbody>
        <?php $res=$conn->query("SELECT * FROM users ORDER BY id DESC"); $no=1; while($r=$res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $no++; ?></td>
          <td><?php echo e($r['username']); ?></td>
          <td><?php echo e($r['full_name']); ?></td>
          <td><?php echo e($r['role']); ?></td>
          <td class="text-end">
            <a class="btn btn-sm btn-outline-secondary" href="edit.php?id=<?php echo $r['id'];?>"><i class="bi bi-pencil-square"></i></a>
            <a class="btn btn-sm btn-outline-danger" href="hapus.php?id=<?php echo $r['id'];?>" onclick="return confirm('Hapus user?');"><i class="bi bi-trash"></i></a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div></div>
<?php include '../../layout/footer.php'; ?>
