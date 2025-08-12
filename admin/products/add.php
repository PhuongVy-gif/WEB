<?php
// admin/products/add.php - Add product
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../../config/database.php';

// Xử lý thêm sản phẩm trước khi include header
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $descriptions = trim($_POST['descriptions']);
    $stock = intval($_POST['stock']);
    $category_id = intval($_POST['category_id']);
    $created_at = date('Y-m-d H:i:s');
    $updated_at = $created_at;
    $thumbnail = '';
    // Xử lý upload thumbnail
    if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] == UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
        $thumbnail = uniqid('thumb_').'.'.$ext;
        move_uploaded_file($_FILES['thumbnail']['tmp_name'], '../../assets/images/product-images/'.$thumbnail);
    }
    // Thêm sản phẩm
    $stmt = $conn->prepare('INSERT INTO products (name, price, descriptions, thumbnail, stock, category_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$name, $price, $descriptions, $thumbnail, $stock, $category_id, $created_at, $updated_at]);
    $product_id = $conn->lastInsertId();
    // Xử lý upload nhiều ảnh
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['name'] as $i => $imgName) {
            if ($_FILES['images']['error'][$i] == UPLOAD_ERR_OK) {
                $ext = pathinfo($imgName, PATHINFO_EXTENSION);
                $imgFile = uniqid('img_').'.'.$ext;
                move_uploaded_file($_FILES['images']['tmp_name'][$i], '../../assets/images/product-images/'.$imgFile);
                $stmt = $conn->prepare('INSERT INTO product_images (image_url, product_id) VALUES (?, ?)');
                $stmt->execute([$imgFile, $product_id]);
            }
        }
    }
    header('Location: index.php');
    exit();
}

// Lấy danh mục
$stmt = $conn->query('SELECT * FROM categories ORDER BY name ASC');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../admin_header.php';
?>
<div class="container mt-4">
    <h2>Add Product</h2>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Descriptions</label>
            <textarea name="descriptions" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" value="0" required>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">--Select--</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Thumbnail</label>
            <input type="file" name="thumbnail" class="form-control" accept="image/*" required>
        </div>
        <div class="mb-3">
            <label>Product Images (multiple)</label>
            <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
