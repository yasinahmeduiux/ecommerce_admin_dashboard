<?php
session_start();
require_once '../config/db.php';
if(!isset($_SESSION['admin_logged_in'])) { header("Location: login.php"); exit; }

// 1. Calculate Total Products
$stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
$total_products = $stmt->fetch()['total'];

// 2. Calculate Sales & Profit
// Profit = (Sale Price - Cost Price) * Quantity Sold
$sql = "SELECT 
            SUM(oi.quantity * oi.price) as total_revenue,
            SUM(oi.quantity * (oi.price - p.cost_price)) as total_profit
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        JOIN orders o ON oi.order_id = o.id
        WHERE o.order_status != 'Cancelled'";
$stmt = $pdo->query($sql);
$financials = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h1 class="text-3xl font-bold mb-8">Admin Dashboard</h1>
    
    <div class="grid grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded shadow border-l-4 border-blue-500">
            <h3 class="text-gray-500">Total Products</h3>
            <p class="text-2xl font-bold"><?php echo $total_products; ?></p>
        </div>
        <div class="bg-white p-6 rounded shadow border-l-4 border-green-500">
            <h3 class="text-gray-500">Total Sales Revenue</h3>
            <p class="text-2xl font-bold">TK <?php echo number_format($financials['total_revenue'], 2); ?></p>
        </div>
        <div class="bg-white p-6 rounded shadow border-l-4 border-yellow-500">
            <h3 class="text-gray-500">Total Net Profit</h3>
            <p class="text-2xl font-bold">TK <?php echo number_format($financials['total_profit'], 2); ?></p>
        </div>
    </div>

    <div class="flex gap-4">
        <a href="products.php" class="bg-blue-600 text-white px-6 py-2 rounded">Manage Products</a>
        <a href="orders.php" class="bg-indigo-600 text-white px-6 py-2 rounded">Manage Orders</a>
    </div>
</body>
</html>