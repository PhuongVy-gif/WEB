<?php
session_start();
include 'header.php';
include 'config/database.php';

// Xử lý đặt hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: authentication-login.php');
        exit();
    }
    $user_id = $_SESSION['user_id'];
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    if ($cart) {
        $ids = implode(',', array_map('intval', array_keys($cart)));
        $stmt = $conn->query("SELECT * FROM products WHERE id IN ($ids)");
        $products = [];
        $subtotal = 0;
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $row['quantity'] = $cart[$row['id']];
            $row['subtotal'] = $row['price'] * $row['quantity'];
            $products[] = $row;
            $subtotal += $row['subtotal'];
        }
        $tax_fee = 0;
        $discount = $subtotal * 0.15;
        $delivery = $subtotal > 0 ? 29 : 0;
        $total = $subtotal - $discount + $delivery;
        $order_code = 'ORD' . time() . rand(100,999);
        $note = '';
        $status = 'Pending';
        $now = date('Y-m-d H:i:s');
        $stmt = $conn->prepare('INSERT INTO orders (user_id, order_code, note, status, subtotal, tax_fee, total, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$user_id, $order_code, $note, $status, $subtotal, $tax_fee, $total, $now, $now]);
        $order_id = $conn->lastInsertId();
        // Lưu chi tiết sản phẩm vào order_details
        $stmt_detail = $conn->prepare('INSERT INTO order_details (order_id, product_id, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?)');
        foreach ($products as $prod) {
            $stmt_detail->execute([$order_id, $prod['id'], $prod['price'], $prod['quantity'], $prod['subtotal']]);
        }
        unset($_SESSION['cart']);
        header('Location: orders.php?success=1');
        exit();
    }
}

// Lấy danh sách đơn hàng của user
$orders = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $conn->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<div class="container-fluid mt-5 pt-4" style="max-width:1400px;">
    <h2 class="mb-4 text-center">My Orders</h2>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Order placed successfully!</div>
    <?php endif; ?>
    <div class="mx-auto mb-4" style="max-width:1280px;">
      <div class="table-responsive" style="overflow-x:auto;">
        <table class="table table-bordered table-striped mb-0">
        <thead>
            <tr>
                <th>Order Code</th>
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
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td>$<?php echo number_format($order['subtotal'],2); ?></td>
                    <td>$<?php echo number_format($order['tax_fee'],2); ?></td>
                    <td>$<?php echo number_format($order['total'],2); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($order['created_at'])); ?></td>
                    <td><a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">View Details</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        </table>
      </div>
    </div>
    </table>
</div>
<?php include 'footer.php'; ?>
