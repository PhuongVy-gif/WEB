<?php
// add.php - Handle additional categories
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

if (isset($_POST['name'])) {
    $name = trim($_POST['name']);
    if ($name !== '') {
        $stmt = $conn->prepare('INSERT INTO categories (name) VALUES (?)');
        $stmt->execute([$name]);
        header('Location: index.php');
        exit();
    }
}
?>
<div class="container mt-4">
    <h2>Add Category</h2>
    <form method="post">
        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Category name" required>
        </div>
        <button type="submit" class="btn btn-primary">Add</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
