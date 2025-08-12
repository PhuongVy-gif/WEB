<?php
// admin/users/edit.php - Edit user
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
$id = intval($_GET['id']);
$stmt = $conn->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo '<div class="container mt-4"><div class="alert alert-danger">User not found.</div></div>';
    include '../admin_footer.php';
    exit();
}
$name = $user['name'];
$email = $user['email'];
$phone = $user['phone'];
$role = $user['role'];
$address = $user['address'];
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = trim($_POST['role']);
    $address = trim($_POST['address']);
    if ($name && $email && $phone && $role) {
        $updateQuery = 'UPDATE users SET name=?, email=?, phone=?, role=?, address=?';
        $params = [$name, $email, $phone, $role, $address];
        if (!empty($_POST['password'])) {
            $updateQuery .= ', password=?';
            $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        $updateQuery .= ' WHERE id=?';
        $params[] = $id;
        $stmt = $conn->prepare($updateQuery);
        if ($stmt->execute($params)) {
            $success = 'User updated successfully!';
        } else {
            $error = 'Error updating user.';
        }
    } else {
        $error = 'Please fill all required fields.';
    }
}
?>
<div class="container mt-4">
    <h2 class="mb-4">Edit User</h2>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($phone); ?>" required>
        </div>
        <div class="mb-3">
            <label>New Password (leave blank to keep current)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="user" <?php if($role=="user") echo 'selected'; ?>>User</option>
                <option value="admin" <?php if($role=="admin") echo 'selected'; ?>>Admin</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($address); ?>">
        </div>
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
<?php include '../admin_footer.php'; ?>
