<?php 
require_once '../includes/auth_check.php';
require_once '../config/db.php'; 

// Calculations for Stats
$totalItems = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn() ?: 0;
$totalSales = $pdo->query("SELECT SUM(total_price) FROM sales")->fetchColumn() ?: 0;
$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity < 10 AND quantity > 0")->fetchColumn() ?: 0;
$outOfStock = $pdo->query("SELECT COUNT(*) FROM products WHERE quantity = 0")->fetchColumn() ?: 0;

include '../includes/sidebar.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Dashboard | DB Dirt Bound</title>
    <style>
        /* Styling for the Clock */
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        #clock-container {
            text-align: right;
            background: #181818;
            padding: 10px 20px;
            border-radius: 8px;
            border: 1px solid #282828;
            min-width: 250px;
        }

        #live-date {
            color: #888;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        #live-time {
            color: #e63946;
            font-size: 20px;
            font-weight: bold;
            font-family: 'Courier New', Courier, monospace;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="main">
        <!-- HEADER WITH LIVE CLOCK -->
        <div class="header-container">
            <h1 style="color:#e63946; margin:0;">Dashboard Overview</h1>
            
            <div id="clock-container">
                <p id="live-date">Loading date...</p>
                <p id="live-time">00:00:00</p>
            </div>
        </div>
        
        <!-- STATS CARDS -->
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div class="card">
                <p style="color:#888; font-size:12px;">TOTAL PRODUCTS</p>
                <h2 style="font-size:32px; margin:10px 0;"><?= $totalItems ?></h2>
            </div>
            <div class="card">
                <p style="color:#888; font-size:12px;">TOTAL SALES REVENUE</p>
                <h2 style="font-size:32px; margin:10px 0; color:#2d6a4f;">$<?= number_format($totalSales, 2) ?></h2>
            </div>
            <div class="card">
                <p style="color:#888; font-size:12px;">LOW STOCK</p>
                <h2 style="font-size:32px; margin:10px 0; color:#ffca3a;"><?= $lowStock ?></h2>
            </div>
            <div class="card">
                <p style="color:#888; font-size:12px;">OUT OF STOCK</p>
                <h2 style="font-size:32px; margin:10px 0; color:#e63946;"><?= $outOfStock ?></h2>
            </div>
        </div>

        <!-- RECENT SALES MINI-TABLE (Bonus: Added this so the bottom isn't empty) -->
        <div class="card" style="margin-top:30px;">
            <h3 style="margin-top:0; font-size:14px; color:#555;">RECENT ACTIVITY</h3>
            <table style="font-size: 13px;">
                <tr style="border-bottom: 1px solid #222;">
                    <th style="color:#444;">PRODUCT</th>
                    <th style="color:#444;">REVENUE</th>
                    <th style="color:#444; text-align:right;">DATE</th>
                </tr>
                <?php
                $recent = $pdo->query("SELECT * FROM sales ORDER BY sale_date DESC LIMIT 3");
                while($s = $recent->fetch()) {
                    echo "<tr>
                        <td>{$s['product_name']}</td>
                        <td style='color:#2d6a4f;'>$".number_format($s['total_price'], 2)."</td>
                        <td style='text-align:right; color:#555;'>".date('h:i A', strtotime($s['sale_date']))."</td>
                    </tr>";
                }
                ?>
            </table>
        </div>
    </div>

    <!-- JAVASCRIPT FOR THE REAL-TIME CLOCK -->
    <script>
        function updateClock() {
            const now = new Date();
            
            // Format Date: "WEDNESDAY, MAR 19, 2024"
            const options = { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' };
            const dateString = now.toLocaleDateString('en-US', options);
            
            // Format Time: "12:01:05 PM"
            const timeString = now.toLocaleTimeString('en-US', { 
                hour12: true, 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            });

            document.getElementById('live-date').innerText = dateString;
            document.getElementById('live-time').innerText = timeString;
        }

        // Update every 1 second
        setInterval(updateClock, 1000);
        updateClock(); // Run immediately on load
    </script>
</body>
</html>