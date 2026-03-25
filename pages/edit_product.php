<?php 
require_once '../config/db.php'; 

// 1. Get the current data of the product
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();
}

// 2. Update the data when form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "UPDATE products SET name=?, brand=?, size=?, category=?, quantity=?, price=? WHERE id=?";
    $pdo->prepare($sql)->execute([
        $_POST['name'], $_POST['brand'], $_POST['size'], 
        $_POST['category'], $_POST['quantity'], $_POST['price'], $_POST['id']
    ]);
    header("Location: inventory.php");
    exit();
}

include '../includes/sidebar.php'; 
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
    <div class="main">
        <h1>Edit Product: <?= $product['name'] ?></h1>
        <div class="card" style="max-width: 500px;">
            <form method="POST">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                <label>Product Name</label>
                <input type="text" name="name" value="<?= $product['name'] ?>" required>
                <label>Quantity</label>
                <input type="number" name="quantity" value="<?= $product['quantity'] ?>" required>
                <label>Price (P)</label>
                <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>
                
                <!-- Hidden fields to keep other data -->
                <input type="hidden" name="brand" value="<?= $product['brand'] ?>">
                <input type="hidden" name="size" value="<?= $product['size'] ?>">
                <input type="hidden" name="category" value="<?= $product['category'] ?>">

                <button type="submit" class="btn">Update Stock</button>
                <a href="inventory.php" style="margin-left:15px; color:#888;">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>