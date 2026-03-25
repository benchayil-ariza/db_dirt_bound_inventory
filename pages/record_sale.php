<?php 
require_once '../includes/auth_check.php';
require_once '../config/db.php'; 

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $p = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $qty_to_sell = $_POST['sell_qty'];
    $new_qty = $p['quantity'] - $qty_to_sell;

    if ($new_qty >= 0) {
        // 1. Update Product Quantity
        $stmt = $pdo->prepare("UPDATE products SET quantity = ? WHERE id = ?");
        $stmt->execute([$new_qty, $p['id']]);

        // 2. Record in Sales Table
        $total_price = $qty_to_sell * $p['price'];
        $stmt = $pdo->prepare("INSERT INTO sales (product_id, product_name, quantity_sold, total_price) VALUES (?,?,?,?)");
        $stmt->execute([$p['id'], $p['name'], $qty_to_sell, $total_price]);

        header("Location: inventory.php");
        exit();
    } else {
        $error = "Not enough stock!";
    }
}
include '../includes/sidebar.php'; 
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <div class="main">
        <h1>Record Sale: <?= $p['name'] ?></h1>
        <div class="card" style="max-width: 400px;">
            <p>Current Stock: <strong><?= $p['quantity'] ?></strong></p>
            <p>Price per unit: <strong>$<?= number_format($p['price'], 2) ?></strong></p>
            
            <form method="POST">
                <label>Quantity to Sell</label>
                <input type="number" name="sell_qty" min="1" max="<?= $p['quantity'] ?>" required>
                <button type="submit" class="btn" style="background:#2d6a4f; width:100%;">Confirm Sale</button>
                <a href="inventory.php" style="display:block; text-align:center; margin-top:15px; color:#888;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>