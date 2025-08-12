<?php
// admin/orders/update_status.php - Update order status
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$order_id = intval($_GET['id']);
$stmt = $conn->prepare('SELECT * FROM orders WHERE id = ?');
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Order not found.</div></div>';
    include '../admin_footer.php';
    exit();
}
$status = $order['status'];
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $stmt = $conn->prepare('UPDATE orders SET status = ? WHERE id = ?');
    if ($stmt->execute([$status, $order_id])) {
        $success = 'Order status updated successfully!';
        $order['status'] = $status;
    } else {
        $error = 'Error updating order status.';
    }
}
?>
<div class="container mt-4">
    <h2 class="mb-4">Update Order Status - <?php echo htmlspecialchars($order['order_code']); ?></h2>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="pending" <?php if($order['status']==='pending') echo 'selected'; ?>>Pending</option>
                <option value="processing" <?php if($order['status']==='processing') echo 'selected'; ?>>Processing</option>
                <option value="shipping" <?php if($order['status']==='shipping') echo 'selected'; ?>>Shipping</option>
                <option value="completed" <?php if($order['status']==='completed') echo 'selected'; ?>>Completed</option>
                <option value="cancelled" <?php if($order['status']==='cancelled') echo 'selected'; ?>>Cancelled</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Status</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
