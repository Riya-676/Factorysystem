<?php
include 'config.php';
include 'header.php';

// Fetch total production units
$prodResult = $conn->query("SELECT SUM(quantity) as total_production FROM production");
$totalProduction = ($prodResult && $prodResult->num_rows > 0) ? $prodResult->fetch_assoc()['total_production'] : 0;

// Fetch total workers
$workerResult = $conn->query("SELECT COUNT(*) as total_workers FROM workers");
$totalWorkers = ($workerResult && $workerResult->num_rows > 0) ? $workerResult->fetch_assoc()['total_workers'] : 0;

// Fetch low stock raw materials
$lowStockResult = $conn->query("SELECT COUNT(*) as low_stock FROM raw_materials WHERE quantity < 100"); // adjust threshold
$lowStock = ($lowStockResult && $lowStockResult->num_rows > 0) ? $lowStockResult->fetch_assoc()['low_stock'] : 0;

// Fetch total departments
$deptResult = $conn->query("SELECT COUNT(*) as total_departments FROM departments");
$totalDepartments = ($deptResult && $deptResult->num_rows > 0) ? $deptResult->fetch_assoc()['total_departments'] : 0;

// Fetch machines running
$machineResult = $conn->query("SELECT COUNT(*) as running_machines FROM machines WHERE status='Active'");
$runningMachines = ($machineResult && $machineResult->num_rows > 0) ? $machineResult->fetch_assoc()['running_machines'] : 0;
?>

<div class="container mt-4">
    <h3 class="mb-4 text-center">🍫 Sweet Treats Chocolate Dashboard</h3>

    <!-- Summary Cards -->
    <div class="row text-center">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white p-3">
                <h4>Total Production</h4>
                <p class="display-5"><?php echo $totalProduction; ?></p>
                <small>Units Produced</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white p-3">
                <h4>Workers</h4>
                <p class="display-5"><?php echo $totalWorkers; ?></p>
                <small>Active Employees</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark p-3">
                <h4>Low Stock</h4>
                <p class="display-5"><?php echo $lowStock; ?></p>
                <small>Raw Materials</small>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white p-3">
                <h4>Machines Running</h4>
                <p class="display-5"><?php echo $runningMachines; ?></p>
                <small>Machines</small>
            </div>
        </div>
    </div>

    <!-- Quick Charts Section (Optional) -->
    <div class="row mt-4">
        <div class="col-md-6 mb-3">
            <div class="card p-3">
                <h5>Raw Material Stock</h5>
                <canvas id="stockChart"></canvas>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card p-3">
                <h5>Production Trend (Last 7 Days)</h5>
                <canvas id="productionChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Fetch stock data dynamically from PHP
const stockLabels = [
    <?php
    $stockData = $conn->query("SELECT material_name, quantity FROM raw_materials");
    if ($stockData->num_rows > 0) {
        while($row = $stockData->fetch_assoc()){
            echo "'".$row['material_name']."',";
        }
    }
    ?>
];
const stockValues = [
    <?php
    $stockData = $conn->query("SELECT material_name, quantity FROM raw_materials");
    if ($stockData->num_rows > 0) {
        while($row = $stockData->fetch_assoc()){
            echo $row['quantity'].",";
        }
    }
    ?>
];

const ctxStock = document.getElementById('stockChart').getContext('2d');
new Chart(ctxStock, {
    type: 'pie',
    data: {
        labels: stockLabels,
        datasets: [{
            label: 'Stock Quantity',
            data: stockValues,
            backgroundColor: ['#b22222','#f7c6c7','#ffdd57','#6c757d','#4caf50','#ff9800','#2196f3']
        }]
    }
});

// Production trend last 7 days (dummy example, you can fetch from DB similarly)
const ctxProd = document.getElementById('productionChart').getContext('2d');
new Chart(ctxProd, {
    type: 'line',
    data: {
        labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
        datasets: [{
            label: 'Units Produced',
            data: [<?php echo "150, 200, 180, 220, 190, 210, 200"; ?>], // replace with DB query for real data
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            fill: true
        }]
    }
});
</script>
