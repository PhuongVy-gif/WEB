<?php
// admin/orders/order_detail.php - View order details (for admin)
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

if (!isset($_GET['id'])) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Order ID not specified.</div></div>';
    include '../admin_footer.php';
    exit();
}
$order_id = intval($_GET['id']);
$stmt = $conn->prepare('SELECT o.*, u.name as user_name, u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?');
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Order not found.</div></div>';
    include '../admin_footer.php';
    exit();
}
// Lấy chi tiết sản phẩm trong đơn hàng
$stmt = $conn->prepare('SELECT od.*, p.name as product_name FROM order_details od LEFT JOIN products p ON od.product_id = p.id WHERE od.order_id = ?');
$stmt->execute([$order_id]);
$order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Order Details - <?php echo htmlspecialchars($order['order_code']); ?></h2>
    <div class="mb-3"><strong>User:</strong> <?php echo htmlspecialchars($order['user_name']) . ' (' . htmlspecialchars($order['user_email']) . ')'; ?></div>
    <div class="mb-3"><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></div>
    <div class="mb-3"><strong>Created At:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></div>
    <div class="mb-3"><strong>Total:</strong> $<?php echo number_format($order['total'],2); ?></div>
    <h4 class="mt-4 mb-3">Products</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_details as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td>$<?php echo number_format($item['price'],2); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>$<?php echo number_format($item['subtotal'],2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="index.php" class="btn btn-secondary">Back to Orders</a>
</div>
<?php include '../admin_footer.php'; ?>
