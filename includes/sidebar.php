<div class="sidebar">
    <h2 style="color:#e63946;">DB DIRT BOUND</h2>
    <p style="font-size: 10px; color: #555; margin-bottom: 30px; letter-spacing: 2px;">4X4 SUPPLY & TIRES</p>
    
    <nav>
        <a href="dashboard.php" class="nav-link">📊 Dashboard Overview</a>
        <a href="inventory.php" class="nav-link">📂 Inventory List</a>
        <a href="sales_history.php" class="nav-link">💰 Sales History</a>
        
        <div style="margin-top: 50px; border-top: 1px solid #222; padding-top: 20px;">
             <!-- SAFETY CHECK: Only show name if logged in -->
             <p style="color:#444; font-size:10px; padding-left:12px;">
                USER: <?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest'; ?>
             </p>
             <a href="../logout.php" class="nav-link" style="color:#e63946;">🚀 Logout</a>
        </div>
    </nav>
</div>