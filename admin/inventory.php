<?php 
require_once '../includes/db.php'; 
require_once '../includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management | Saav Farms</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">

    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-logo">SAAV <span>ADMIN</span></div>
            <nav>
                <a href="dashboard.php">📊 Overview</a>
                <a href="orders.php">📦 Orders</a>
                <a href="inventory.php" class="active">🥚 Inventory</a>
                <a href="settings.php">⚙️ Settings</a>
                <hr>
                <a href="../index.php">🌐 View Site</a>
            </nav>
        </aside>

        <main class="main-content">
            <header class="admin-header">
                <h2>Stock & Season Management</h2>
            </header>

            <div class="inventory-grid">
                <section class="admin-card">
                    <h3>Daily Egg Production</h3>
                    <p class="help-text">Set how many crates are available for booking daily.</p>
                    <form action="update_stock.php" method="POST" class="inventory-form">
                        <div class="form-group">
                            <label>Default Daily Limit (Crates)</label>
                            <input type="number" name="daily_limit" value="500">
                        </div>
                        <div class="form-group">
                            <label>Retail Max per Order</label>
                            <input type="number" name="retail_max" value="5">
                        </div>
                        <button type="submit" class="btn btn-primary">Update Egg Logic</button>
                    </form>
                </section>

                <section class="admin-card">
                    <h3>Chicken Sale Season</h3>
                    <p class="help-text">Control when the "Chicken" tab is active on the shop.</p>
                    <form action="update_season.php" method="POST" class="inventory-form">
                        <div class="form-group">
                            <label>Season Start Date</label>
                            <input type="date" name="season_start" value="2025-12-01">
                        </div>
                        <div class="form-group">
                            <label>Season End Date</label>
                            <input type="date" name="season_end" value="2025-12-31">
                        </div>
                        <div class="form-group row">
                            <label>Manual Override:</label>
                            <input type="checkbox" name="manual_disable"> <span>Disable Immediately</span>
                        </div>
                        <button type="submit" class="btn btn-secondary">Save Season Dates</button>
                    </form>
                </section>
            </div>

            <section class="admin-card table-section">
                <h3>Live Stock Status (Next 7 Days)</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Total Capacity</th>
                            <th>Booked</th>
                            <th>Remaining</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Dec 23, 2025</td>
                            <td>500</td>
                            <td>420</td>
                            <td>80</td>
                            <td><span class="badge processing">Selling Fast</span></td>
                        </tr>
                        <tr>
                            <td>Dec 24, 2025</td>
                            <td>500</td>
                            <td>500</td>
                            <td>0</td>
                            <td><span class="badge paid">Sold Out</span></td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>
</html>