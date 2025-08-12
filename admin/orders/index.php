<?php
// admin/orders/index.php - Order management page
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

$stmt = $conn->query('SELECT o.*, u.name as user_name, u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC');
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Order Management</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Order Code</th>
                <th>User</th>
                <th>Status</th>
                <th>Subtotal</th>
                <th>Tax Fee</th>
                <th>Total</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?php echo htmlspecialchars($order['order_code']); ?></td>
                    <td><?php echo htmlspecialchars($order['user_name']) . ' (' . htmlspecialchars($order['user_email']) . ')'; ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td>$<?php echo number_format($order['subtotal'],2); ?></td>
                    <td>$<?php echo number_format($order['tax_fee'],2); ?></td>
                    <td>$<?php echo number_format($order['total'],2); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">View Details</a>
                            <a href="update_status.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-warning">Update Status</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>
