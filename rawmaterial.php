<?php
include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chocolate Factory - Raw Material Report</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #fafafa; }
        header, footer { text-align: center; padding: 15px; background-color: #f2f2f2; border-radius: 8px; }
        h1 { color: #b22222; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background-color: #fff; }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: center; }
        th { background-color: #f7c6c7; color: #000; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .low-stock { color: red; font-weight: bold; }
        .total-row { font-weight: bold; background-color: #f0e68c; }
    </style>
</head>
<body>

<header>
    <h1>SweetTreats Chocolate Factory</h1>
    <h2>Raw Material Report</h2>
    <p>Date: <?php echo date('d-m-Y'); ?></p>
</header>

<?php
// Fetch raw materials safely
$sql = "SELECT * FROM raw_materials ORDER BY material_name ASC";
$result = $conn->query($sql);

if ($result === false) {
    echo "<p style='color:red; text-align:center;'>Error fetching data: " . $conn->error . "</p>";
} else {
?>

<table>
    <tr>
        <th>Sr. No</th>
        <th>Material Name</th>
        <th>Category</th>
        <th>Supplier Name</th>
        <th>Quantity (kg/unit)</th>
        <th>Unit Price (₹)</th>
        <th>Total Value (₹)</th>
        <th>Last Purchase Date</th>
        <th>Stock Status</th>
    </tr>

    <?php
    $sr_no = 1;
    $total_value_sum = 0;

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $total_value = $row['quantity'] * $row['unit_price'];
            $total_value_sum += $total_value;
            $stock_status = ($row['quantity'] < 100) ? "Low" : "Available";
            $stock_class = ($stock_status == "Low") ? "low-stock" : "";

            echo "<tr>
                    <td>{$sr_no}</td>
                    <td>{$row['material_name']}</td>
                    <td>{$row['category']}</td>
                    <td>{$row['supplier_name']}</td>
                    <td>{$row['quantity']}</td>
                    <td>{$row['unit_price']}</td>
                    <td>{$total_value}</td>
                    <td>{$row['last_purchase_date']}</td>
                    <td class='{$stock_class}'>{$stock_status}</td>
                  </tr>";
            $sr_no++;
        }
    } else {
        echo "<tr><td colspan='9'>No raw materials found.</td></tr>";
    }
    ?>

    <tr class="total-row">
        <td colspan="6">Total Value</td>
        <td colspan="3">₹<?php echo number_format($total_value_sum, 2); ?></td>
    </tr>
</table>

<?php
} 
$conn->close();
?>

<footer>
    <p>SweetTreats Chocolate Factory - © <?php echo date('Y'); ?></p>
</footer>

</body>
</html>
