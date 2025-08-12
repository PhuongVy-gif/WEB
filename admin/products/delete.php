<?php
// admin/products/delete.php - Delete product
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
// Only output HTML if product not found
    include '../admin_header.php';
    echo '<div class="container mt-4"><div class="alert alert-danger">Product not found.</div></div>';
    include '../admin_footer.php';
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete thumbnail
    if ($product['thumbnail']) {
        @unlink('../../assets/images/product-images/'.$product['thumbnail']);
    }
    // Delete the sub-images
    $stmt = $conn->prepare('SELECT image_url FROM product_images WHERE product_id = ?');
    $stmt->execute([$id]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($images as $img) {
        @unlink('../../assets/images/product-images/'.$img['image_url']);
    }
    $stmt = $conn->prepare('DELETE FROM product_images WHERE product_id = ?');
    $stmt->execute([$id]);
    $stmt = $conn->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit();
}

include '../admin_header.php';
?>
<div class="container mt-4">
    <h2>Delete Product</h2>
    <div class="alert alert-warning">Are you sure you want to delete product: <strong><?php echo htmlspecialchars($product['name']); ?></strong>?</div>
    <form method="post">
        <button type="submit" class="btn btn-danger">Delete</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
