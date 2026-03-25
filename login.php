<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    try {
        // Look for the user in the database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Check if user exists and password matches
        // (We are using plain text comparison '===' because we added 'admin123' manually via SQL)
        if ($user && $password === $user['password']) { 
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            
            // Go to the dashboard
            header("Location: pages/dashboard.php");
            exit();
        } else {
            $error = "Invalid Email or Password!";
        }
    } catch (PDOException $e) {
        $error = "Database Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | DB Dirt Bound</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            background: #050505; 
            margin: 0;
        }
        .login-card { 
            width: 380px; 
            text-align: center; 
            padding: 50px; 
            border: 1px solid #222;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <h2 style="color:#e63946; margin-bottom:5px;">DB DIRT BOUND</h2>
        <p style="color:#666; font-size:10px; margin-bottom:40px; letter-spacing:3px;">INVENTORY MANAGEMENT</p>
        
        <?php if($error !== ""): ?>
            <p style="color:#e63946; background:rgba(230,57,70,0.1); padding:10px; border-radius:5px; font-size:13px; margin-bottom:20px;">
                <?php echo $error; ?>
            </p>
        <?php endif; ?>
        
        <form method="POST">
            <div style="text-align:left;">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="admin@dirtbound.com" required>
                
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn" style="width:100%; margin-top:10px; padding:15px;">LOGIN</button>
        </form>
        
        <p style="color:#333; font-size:11px; margin-top:30px;">© 2026 Dirt Bound Tire Supply</p>
    </div>
</body>
</html>