<?php
// admin/products/edit.php - Edit product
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
$stmt = $conn->query('SELECT * FROM categories ORDER BY name ASC');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
$stmt = $conn->prepare('SELECT * FROM product_images WHERE product_id = ?');
$stmt->execute([$id]);
$product_images = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $descriptions = trim($_POST['descriptions']);
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    $updated_at = date('Y-m-d H:i:s');
    $thumbnail = $product['thumbnail'];
    // Process new thumbnail upload
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = uniqid('thumb_').'.'.$ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], '../../assets/images/product-images/'.$thumbnail);
    }
    // Update product
    $stmt = $conn->prepare('UPDATE products SET name=?, price=?, descriptions=?, thumbnail=?, stock=?, category_id=?, updated_at=? WHERE id=?');
    $stmt->execute([$name, $price, $descriptions, $thumbnail, $stock, $category_id, $updated_at, $id]);
    // Process new images upload
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $i => $imgName) {
            if ($_FILES['images']['error'][$i] == UPLOAD_ERR_OK) {
                $ext = pathinfo($imgName, PATHINFO_EXTENSION);
                $imgFile = uniqid('img_').'.'.$ext;
                move_uploaded_file($_FILES['images']['tmp_name'][$i], '../../assets/images/product-images/'.$imgFile);
                $stmt = $conn->prepare('INSERT INTO product_images (image_url, product_id) VALUES (?, ?)');
                $stmt->execute([$imgFile, $id]);
            }
        }
    }
    // Handle deletion of existing images
    if (!empty($_POST['delete_images'])) {
        foreach ($_POST['delete_images'] as $imgId) {
            $imgId = intval($imgId);
            $stmt = $conn->prepare('SELECT image_url FROM product_images WHERE id = ? AND product_id = ?');
            $stmt->execute([$imgId, $id]);
            $img = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($img) {
                @unlink('../../assets/images/product-images/'.$img['image_url']);
                $stmt = $conn->prepare('DELETE FROM product_images WHERE id = ?');
                $stmt->execute([$imgId]);
            }
        }
    }
    header('Location: index.php');
    exit();
}

include '../admin_header.php';
?>
<div class="container mt-4">
    <h2>Edit Product</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Descriptions</label>
            <textarea name="descriptions" class="form-control"><?php echo htmlspecialchars($product['descriptions']); ?></textarea>
        </div>
        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php if ($product['category_id'] == $cat['id']) echo 'selected'; ?>><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Thumbnail</label><br>
            <?php if ($product['thumbnail']): ?><img src="../../assets/images/product-images/<?php echo htmlspecialchars($product['thumbnail']); ?>" style="max-width:60px;max-height:60px;"/><br><?php endif; ?>
            <input type="file" name="thumbnail" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label>Product Images (multiple)</label><br>
            <?php foreach ($product_images as $img): ?>
                <div style="display:inline-block;margin:5px;">
                    <img src="../../assets/images/product-images/<?php echo htmlspecialchars($img['image_url']); ?>" style="max-width:60px;max-height:60px;"/>
                    <label><input type="checkbox" name="delete_images[]" value="<?php echo $img['id']; ?>"> Delete</label>
                </div>
            <?php endforeach; ?>
            <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
        </div>
        <button type="submit" class="btn btn-warning">Update Product</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
