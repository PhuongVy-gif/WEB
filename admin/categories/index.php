<?php
// admin/categories/index.php - Category management page
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
// Xử lý thêm danh mục
if (isset($_POST['add_category'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        include '../../config/database.php';
        $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->execute([$name]);
        header('Location: index.php');
        exit();
    }
}

// Xử lý xóa danh mục
if (isset($_GET['delete'])) {
    include '../../config/database.php';
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit();
}

// Xử lý sửa danh mục
if (isset($_POST['edit_category'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    if ($name !== '') {
        include '../../config/database.php';
        $stmt = $conn->prepare('UPDATE categories SET name = ? WHERE id = ?');
        $stmt->execute([$name, $id]);
        header('Location: index.php');
        exit();
    }
}

include '../admin_header.php';
include '../../config/database.php';

// Lấy thông tin danh mục cần sửa (nếu có)
$editCat = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare('SELECT * FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $editCat = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fetch categories
$stmt = $conn->query('SELECT * FROM categories ORDER BY id DESC');
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container mt-4">
    <h2 class="mb-4">Category Management</h2>

    <!-- Form thêm/sửa danh mục -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="post" class="row g-3">
                <?php if ($editCat): ?>
                    <input type="hidden" name="id" value="<?php echo $editCat['id']; ?>">
                <?php endif; ?>
                <div class="col-auto">
                    <input type="text" name="name" class="form-control" placeholder="Category name" value="<?php echo $editCat ? htmlspecialchars($editCat['name']) : ''; ?>" required>
                </div>
                <div class="col-auto">
                    <?php if ($editCat): ?>
                        <button type="submit" name="edit_category" class="btn btn-warning">Update</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?php echo $cat['id']; ?></td>
                    <td><?php echo htmlspecialchars($cat['name']); ?></td>
                    <td>
                        <a href="index.php?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="index.php?delete=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../admin_footer.php'; ?>
