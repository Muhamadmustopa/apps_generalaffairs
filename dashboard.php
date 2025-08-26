<?php 
require_once 'auth.php'; 
require_once 'config/db.php'; 
include 'layout/header.php'; 

// Fungsi hitung total record
function count_table($conn, $table){
  $res = $conn->query("SELECT COUNT(*) AS jml FROM `$table`");
  return (int)($res->fetch_assoc()['jml'] ?? 0);
}

// Data KPI (ditambah Mobil & Ruangan)
$kpi = [
  'Perawatan AC'         => count_table($conn, 'perawatan_ac'),
  'Perawatan Kendaraan'  => count_table($conn, 'perawatan_kendaraan'),
  'Permintaan Barang'    => count_table($conn, 'permintaan_barang'),
  'Kebersihan Area'      => count_table($conn, 'kebersihan_area'),
  'Furniture/Elektronik' => count_table($conn, 'perawatan_furniture'),
  'Peminjaman mobil'     => count_table($conn, 'mobil'),
  'Ruangan'              => count_table($conn, 'ruangan'),
];

// Data chart
$labels = json_encode(array_keys($kpi));
$values = json_encode(array_values($kpi));
?>

<!-- KPI Cards -->
<div class="row g-3">
  <?php foreach($kpi as $label=>$val): ?>
  <div class="col-12 col-md-6 col-lg-4">
    <div class="card card-kpi shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small"><?= $label ?></div>
            <div class="h3 m-0"><?= $val ?></div>
          </div>
          <div class="display-6">📊</div>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Chart Section -->
<div class="row mt-4 align-items-start">
  <!-- Pie Chart -->
  <div class="col-12 col-md-5 d-flex justify-content-center">
    <div class="card p-3 w-100">
      <div class="card-header text-center">Pie Chart KPI</div>
      <div class="card-body d-flex justify-content-center">
        <canvas id="kpiPieChart" style="max-width:400px; max-height:400px;"></canvas>
      </div>
    </div>
  </div>

  <!-- Bar Chart -->
  <div class="col-12 col-md-7">
    <div class="card">
      <div class="card-header">Bar Chart KPI</div>
      <div class="card-body">
        <canvas id="kpiBarChart"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?= $labels ?>;
const data = <?= $values ?>;

// Warna variatif (7 kategori)
const colors = [
  '#FF6384','#36A2EB','#FFCE56',
  '#4BC0C0','#9966FF','#FF9F40',
  '#00A36C'
];

// Pie Chart
new Chart(document.getElementById('kpiPieChart'), {
  type: 'pie',
  data: {
    labels: labels,
    datasets: [{
      label: 'Jumlah Data',
      data: data,
      backgroundColor: colors
    }]
  },
  options: {
    responsive: true,
    plugins: {
      tooltip: {
        callbacks: {
          label: function(context) {
            let total = context.dataset.data.reduce((a,b) => a+b, 0);
            let value = context.raw;
            let percentage = ((value / total) * 100).toFixed(1);
            return `${context.label}: ${value} (${percentage}%)`;
          }
        }
      }
    }
  }
});

// Bar Chart
new Chart(document.getElementById('kpiBarChart'), {
  type: 'bar',
  data: {
    labels: labels,
    datasets: [{
      label: 'Jumlah Data',
      data: data,
      backgroundColor: colors
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: { beginAtZero: true, precision:0 }
    }
  }
});
</script>

<?php include 'layout/footer.php'; ?>
