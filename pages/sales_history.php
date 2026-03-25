<?php 
require_once '../includes/auth_check.php';
require_once '../config/db.php'; 
include '../includes/sidebar.php'; 
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <div class="main">
        <h1>Sales History</h1>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product Name</th>
                        <th>Qty Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM sales ORDER BY sale_date DESC");
                    while ($row = $stmt->fetch()) {
                        echo "<tr>
                            <td>" . date('M d, Y - h:i A', strtotime($row['sale_date'])) . "</td>
                            <td>{$row['product_name']}</td>
                            <td>{$row['quantity_sold']}</td>
                            <td style='color:#2d6a4f; font-weight:bold;'>$" . number_format($row['total_price'], 2) . "</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>