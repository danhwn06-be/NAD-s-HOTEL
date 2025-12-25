<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');

$message = '';
$message_type = '';
if (isset($_SESSION['flash_message'])) {
    $message = $_SESSION['flash_message']['text'];
    $message_type = $_SESSION['flash_message']['type'];
    unset($_SESSION['flash_message']);
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Prevent deleting self
    if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] != $id) {
        mysqli_query($conn, "DELETE FROM users WHERE id=$id");
    }
    header("Location: users.php");
}
?>
<div class="users__container">
    <h1 class="users__header">Quản lý Khách Hàng</h1>

    <?php if ($message) : ?>
        <div class="users__alert users__alert--<?php echo $message_type == 'success' ? 'success' : 'error'; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <table class="users__table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)) {
                $role = ($row['role'] == 1) ? 'Admin' : 'Khách hàng';
                $role_class = ($row['role'] == 1) ? 'users__status--admin' : 'users__status--active';
            ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><span class="users__status <?php echo $role_class; ?>"><?php echo $role; ?></span></td>
                    <td class="users__table-actions">
                        <?php if ($row['role'] != 1): ?>
                        <a href="users.php?delete=<?php echo $row['id']; ?>" class="admin-btn admin-btn--red" onclick="return confirm('Xóa người dùng này?');">Xóa</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>