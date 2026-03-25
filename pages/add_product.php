<?php 
require_once '../includes/auth_check.php'; // ADD THIS LINE FIRST
require_once '../config/db.php'; 

// This code saves the data when you click the button
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sql = "INSERT INTO products (name, brand, size, category, quantity, price, supplier) VALUES (?,?,?,?,?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['name'], 
        $_POST['brand'], 
        $_POST['size'], 
        $_POST['category'], 
        $_POST['quantity'], 
        $_POST['price'], 
        $_POST['supplier']
    ]);
    // After saving, go back to inventory
    header("Location: inventory.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Add Product | DB Dirt Bound</title>
</head>
<body>

    <?php include '../includes/sidebar.php'; ?>

    <div class="main">
        <h1>Add New Stock Item</h1>
        
        <div class="card" style="max-width: 600px;">
            <form method="POST">
                <label>Product Name</label>
                <input type="text" name="name" placeholder="e.g. Mud-Terrain T/A KM3" required>
                
                <div style="display:flex; gap: 20px;">
                    <div style="flex:1;">
                        <label>Brand</label>
                        <input type="text" name="brand" placeholder="e.g. BFGoodrich">
                    </div>
                    <div style="flex:1;">
                        <label>Size</label>
                        <input type="text" name="size" placeholder="e.g. 35x12.50R17">
                    </div>
                </div>

                <label>Category</label>
                <select name="category">
                    <option value="Tires">Tires</option>
                    <option value="Rims">Rims</option>
                    <option value="Accessories">Accessories</option>
                </select>

                <div style="display:flex; gap: 20px;">
                    <div style="flex:1;">
                        <label>Quantity</label>
                        <input type="number" name="quantity" required>
                    </div>
                    <div style="flex:1;">
                        <label>Price ($)</label>
                        <input type="number" step="0.01" name="price" required>
                    </div>
                </div>

                <label>Supplier</label>
                <input type="text" name="supplier">

                <br><br>
                <button type="submit" class="btn">Save Product to Inventory</button>
                <a href="inventory.php" style="color:#666; margin-left:15px; text-decoration:none;">Cancel</a>
            </form>
        </div>
    </div>

</body>
</html>