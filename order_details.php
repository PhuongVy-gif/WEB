<?php
// order_details.php - Xem chi tiết đơn hàng cho user
session_start();
include 'header.php';
include 'config/database.php';

if (!isset($_GET['id']) || !isset($_SESSION['user_id'])) {
    header('Location: orders.php');
    exit();
}
$order_id = intval($_GET['id']);
// Lấy thông tin đơn hàng, chỉ cho phép user xem đơn của mình
$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$order_id, $_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Order not found.</div></div>';
    include 'footer.php';
    exit();
}
// Lấy chi tiết sản phẩm trong đơn hàng
$stmt = $conn->prepare('SELECT od.*, p.name as product_name FROM order_details od LEFT JOIN products p ON od.product_id = p.id WHERE od.order_id = ?');
$stmt->execute([$order_id]);
$order_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Order Details - <?php echo htmlspecialchars($order['order_code']); ?></h2>
    <div class="mb-3"><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></div>
    <div class="mb-3"><strong>Created At:</strong> <?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></div>
    <div class="mb-3"><strong>Total:</strong> $<?php echo number_format($order['total'],2); ?></div>
    <h4 class="mt-4 mb-3">Products</h4>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($order_details as $item): ?>
                <tr>
                    <td><?php echo $item['product_id']; ?></td>
                    <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                    <td>$<?php echo number_format($item['price'],2); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td>$<?php echo number_format($item['subtotal'],2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="orders.php" class="btn btn-secondary">Back to Orders</a>
</div>
<?php include 'footer.php'; ?>
