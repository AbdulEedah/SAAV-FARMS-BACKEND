<?php 
// Force login check could be added here
require_once '../includes/db.php'; 
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Saav Farms</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">

    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-logo">SAAV <span>ADMIN</span></div>
            <nav>
                <a href="dashboard.php" class="active">📊 Overview</a>
                <a href="orders.php">📦 Orders</a>
                <a href="inventory.php">🥚 Inventory</a>
                <a href="settings.php">⚙️ Settings</a>
                <hr>
                <a href="../index.php">🌐 View Site</a>
                <a href="logout.php" class="logout">🚪 Logout</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="admin-header">
                <h2>Dashboard Overview</h2>
                <div class="admin-user">Welcome, Admin</div>
            </header>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Today's Revenue</h3>
                    <p class="stat-value">₦145,000</p>
                    <span class="stat-label">+12% from yesterday</span>
                </div>
                <div class="stat-card alert-card">
                    <h3>New Orders</h3>
                    <p class="stat-value">8</p>
                    <span class="stat-label">Action required</span>
                </div>
                <div class="stat-card">
                    <h3>Egg Stock</h3>
                    <p class="stat-value">120 Crates</p>
                    <span class="stat-label">Available for booking</span>
                </div>
            </div>

            <section class="recent-orders">
                <div class="section-header">
                    <h3>Recent Paid Bookings</h3>
                    <a href="orders.php" class="view-all">View All</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#SAAV-8821</td>
                            <td>Tunde Azeez</td>
                            <td>10 Crates (Wholesale)</td>
                            <td>₦22,000</td>
                            <td><span class="badge paid">Paid</span></td>
                            <td><button class="btn-sm">Prepare</button></td>
                        </tr>
                        <tr>
                            <td>#SAAV-8819</td>
                            <td>Chioma Okoro</td>
                            <td>2 Trays (Retail)</td>
                            <td>₦5,000</td>
                            <td><span class="badge processing">Processing</span></td>
                            <td><button class="btn-sm">Prepare</button></td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>
</html>