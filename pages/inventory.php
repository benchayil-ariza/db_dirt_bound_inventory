<?php 
require_once '../includes/auth_check.php';
require_once '../config/db.php'; 
include '../includes/sidebar.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Inventory | DB Dirt Bound</title>
</head>
<body>
    <div class="main">
        <div style="display:flex; justify-content: space-between; align-items: center;">
            <h1>Stock Inventory</h1>
            <div style="display:flex; gap:10px;">
                <!-- SEARCH BAR -->
                <input type="text" id="searchInput" placeholder="Search products or brands..." style="margin-bottom:0; width:300px;">
                <a href="add_product.php" class="btn">+ Add New Item</a>
            </div>
        </div>

        <div class="card" style="margin-top:20px;">
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Brand</th>
                        <th>Size</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody id="inventoryTable">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                    while ($row = $stmt->fetch()) {
                        $qty = $row['quantity'];
                        $status = ($qty <= 0) ? "<span style='color:#e63946'>Out of Stock</span>" : (($qty < 10) ? "<span style='color:#ffca3a'>Low Stock</span>" : "<span style='color:#2d6a4f'>In Stock</span>");
                        
                        echo "<tr>
                            <td><strong>{$row['name']}</strong></td>
                            <td>{$row['brand']}</td>
                            <td>{$row['size']}</td>
                            <td>{$row['quantity']}</td>
                            <td>$" . number_format($row['price'], 2) . "</td>
                            <td>$status</td>
                            <td style='text-align:right;'>
                                <!-- SELL BUTTON -->
                                <a href='record_sale.php?id={$row['id']}' class='btn btn-sm' style='background:#2d6a4f; margin-right:5px;'>Sell</a>
                                <a href='edit_product.php?id={$row['id']}' class='btn btn-sm' style='background:#222; margin-right:5px;'>Edit</a>
                                <a href='delete_product.php?id={$row['id']}' class='btn btn-sm btn-outline' onclick='return confirm(\"Delete this item?\")'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- JAVASCRIPT FOR REAL-TIME SEARCH -->
    <script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#inventoryTable tr');
        
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(filter) ? '' : 'none';
        });
    });
    </script>
</body>
</html>