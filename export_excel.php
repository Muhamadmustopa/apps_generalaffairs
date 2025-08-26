<?php
require_once 'auth.php';
require_once 'config/db.php';

// Set header Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_monitoring.xls");

echo "<table border='1' cellpadding='5'>";

// ================= PERAWATAN AC =================
echo "<tr><th colspan='7' style='background:#ddd;'>Laporan Perawatan AC</th></tr>";
$res = $conn->query("SELECT * FROM perawatan_ac ORDER BY tanggal DESC");
echo "<tr><th>No</th><th>Nama AC</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Petugas</th><th>Keterangan</th></tr>";
$no=1;
while($r=$res->fetch_assoc()){
  echo "<tr>
    <td>$no</td>
    <td>{$r['nama_ac']}</td>
    <td>{$r['tanggal']}</td>
    <td>{$r['lokasi']}</td>
    <td>{$r['status']}</td>
    <td>{$r['petugas']}</td>
    <td>{$r['keterangan']}</td>
  </tr>";
  $no++;
}

// ================= PERAWATAN KENDARAAN =================
echo "<tr><th colspan='8' style='background:#ddd;'>Laporan Perawatan Kendaraan</th></tr>";
$res = $conn->query("SELECT * FROM perawatan_kendaraan ORDER BY tanggal_service DESC");
echo "<tr><th>No</th><th>Nama Kendaraan</th><th>No. Polisi</th><th>Tgl Service</th><th>Biaya</th><th>Kilometer</th><th>Petugas</th><th>Keterangan</th></tr>";
$no=1;
while($r=$res->fetch_assoc()){
  echo "<tr>
    <td>$no</td>
    <td>{$r['nama_kendaraan']}</td>
    <td>{$r['no_polisi']}</td>
    <td>{$r['tanggal_service']}</td>
    <td>{$r['biaya_service']}</td>
    <td>{$r['kilometer']}</td>
    <td>{$r['petugas']}</td>
    <td>{$r['keterangan']}</td>
  </tr>";
  $no++;
}

// ================= PERMINTAAN BARANG =================
echo "<tr><th colspan='7' style='background:#ddd;'>Laporan Permintaan Barang</th></tr>";
$res = $conn->query("SELECT * FROM permintaan_barang ORDER BY tanggal DESC");
echo "<tr><th>No</th><th>Pemohon</th><th>Permintaan</th><th>Jumlah</th><th>Biaya</th><th>Tanggal</th><th>Keterangan</th></tr>";
$no=1;
while($r=$res->fetch_assoc()){
  echo "<tr>
    <td>$no</td>
    <td>{$r['pemohon']}</td>
    <td>{$r['permintaan_barang']}</td>
    <td>{$r['jumlah']}</td>
    <td>{$r['biaya']}</td>
    <td>{$r['tanggal']}</td>
    <td>{$r['keterangan']}</td>
  </tr>";
  $no++;
}

// ================= KEBERSIHAN AREA =================
echo "<tr><th colspan='5' style='background:#ddd;'>Laporan Kebersihan Area</th></tr>";
$res = $conn->query("SELECT * FROM kebersihan_area ORDER BY tanggal DESC");
echo "<tr><th>No</th><th>Lokasi</th><th>Tanggal</th><th>Petugas</th><th>Keterangan</th></tr>";
$no=1;
while($r=$res->fetch_assoc()){
  echo "<tr>
    <td>$no</td>
    <td>{$r['lokasi']}</td>
    <td>{$r['tanggal']}</td>
    <td>{$r['petugas']}</td>
    <td>{$r['keterangan']}</td>
  </tr>";
  $no++;
}

// ================= FURNITURE / ELEKTRONIK =================
echo "<tr><th colspan='6' style='background:#ddd;'>Laporan Perawatan Furniture / Elektronik</th></tr>";
$res = $conn->query("SELECT * FROM perawatan_furniture ORDER BY tanggal_perbaikan DESC");
echo "<tr><th>No</th><th>Nama Barang</th><th>Tgl Perbaikan</th><th>Biaya</th><th>Petugas</th><th>Keterangan</th></tr>";
$no=1;
while($r=$res->fetch_assoc()){
  echo "<tr>
    <td>$no</td>
    <td>{$r['nama_barang']}</td>
    <td>{$r['tanggal_perbaikan']}</td>
    <td>{$r['biaya_service']}</td>
    <td>{$r['petugas']}</td>
    <td>{$r['keterangan']}</td>
  </tr>";
  $no++;
}

// ================= MOBIL =================
echo "<tr><th colspan='7' style='background:#ddd;'>Laporan Mobil</th></tr>";
$res = $conn->query("SELECT * FROM mobil ORDER BY id DESC");
echo "<tr><th>No</th><th>Tanggal</th><th>Nama</th><th>No.Polisi</th><th>Divisi</th><th>Driver</th><th>Keterangan</th></tr>";
$no=1;
while($r=$res->fetch_assoc()){
  echo "<tr>
    <td>$no</td>
    <td>{$r['tanggal_pinjam']}</td>
    <td>{$r['nama_pemohon']}</td>
    <td>{$r['no_polisi']}</td>
    <td>{$r['divisi']}</td>
    <td>{$r['driver']}</td>
    <td>{$r['keterangan']}</td>
  </tr>";
  $no++;
}

// ================= RUANGAN =================
echo "<tr><th colspan='7' style='background:#ddd;'>Laporan Peminjaman Ruangan</th></tr>";
$res = $conn->query("SELECT * FROM ruangan ORDER BY id DESC");
echo "<tr><th>No</th><th>Nama Peminjam</th><th>Tanggal</th><th>Jam</th><th>jam_selesai</th><th>Divisi</th><th>Ruangan</th><th>Keperluan</th></tr>";
$no=1;
while($r=$res->fetch_assoc()){
  echo "<tr>
    <td>$no</td>
    <td>{$r['nama_peminjam']}</td>
    <td>{$r['tanggal']}</td>
    <td>{$r['jam']}</td>
    <td>{$r['jam_selesai']}</td>
    <td>{$r['divisi']}</td>
    <td>{$r['ruangan']}</td>
    <td>{$r['keperluan']}</td>
  </tr>";
  $no++;
}

echo "</table>";
exit;
