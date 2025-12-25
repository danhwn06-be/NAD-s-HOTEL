<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once('header.php');
require_once('../model/connect.php');

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM contacts WHERE id=$id");
    header("Location: contacts.php");
}
?>
<div class="contacts__container">
    <h1 class="contacts__header">Quản lý Liên Hệ</h1>
    <table class="contacts__table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Tiêu đề</th>
                <th>Nội dung</th>
                <th>Ngày gửi</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Check if table exists first to avoid error if not created
            $check = mysqli_query($conn, "SHOW TABLES LIKE 'contacts'");
            if (mysqli_num_rows($check) > 0) {
                $result = mysqli_query($conn, "SELECT * FROM contacts ORDER BY created DESC");
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($row['contents'])); ?></td>
                    <td><?php echo $row['created']; ?></td>
                    <td class="contacts__table-actions">
                        <a href="contacts.php?delete=<?php echo $row['id']; ?>" class="contacts__action-link" onclick="return confirm('Xóa liên hệ này?');">Xóa</a>
                    </td>
                </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='7'>Bảng contacts chưa được tạo hoặc chưa có dữ liệu.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>