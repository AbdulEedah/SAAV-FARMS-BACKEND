<?php require_once '../includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="admin-body">
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-logo">SAAV ADMIN</div>
            <nav>
                <a href="dashboard.php">📊 Overview</a>
                <a href="orders.php" class="active">📦 Orders</a>
                <a href="inventory.php">🥚 Inventory</a>
            </nav>
        </aside>

        <main class="main-content">
            <h2>Order Management</h2>
            <div class="admin-card">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
                        while($row = $stmt->fetch()) {
                            echo "<tr>
                                    <td>{$row['order_date']}</td>
                                    <td>{$row['customer_name']}</td>
                                    <td>₦" . number_format($row['total_amount']) . "</td>
                                    <td><span class='badge paid'>{$row['payment_status']}</span></td>
                                    <td><button class='btn-sm'>Mark Delivered</button></td>
                                  </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>