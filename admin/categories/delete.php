<?php
// delete.php - Handle additional categories
session_start();
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../authentication-login.php');
    exit();
}
include '../admin_header.php';
include '../../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $conn->prepare('SELECT * FROM categories WHERE id = ?');
$stmt->execute([$id]);
$cat = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cat) {
    echo '<div class="container mt-4"><div class="alert alert-danger">Category not found.</div></div>';
    include '../admin_footer.php';
    exit();
}

if (isset($_POST['confirm'])) {
    $stmt = $conn->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit();
}
?>
<div class="container mt-4">
    <h2>Delete Category</h2>
    <div class="alert alert-warning">Are you sure you want to delete category: <strong><?php echo htmlspecialchars($cat['name']); ?></strong>?</div>
    <form method="post">
        <button type="submit" name="confirm" class="btn btn-danger">Delete</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
