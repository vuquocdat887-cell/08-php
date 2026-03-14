<?php
require 'connect.php';

$query = "SELECT * FROM sinh_vien";
$result = mysqli_query($conn, $query);
?>

<h2>Danh sách lớp học</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Tên sinh_vien</th>
        <th>Email</th>
        <th>SDT</th>
        <th>lop_hoc_id</th>
        <th>Email</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone '] ?></td>
            <td><?= $row['lop_hoc_id'] ?></td>
            <td><?= $row['status'] ? 'Hoạt động' : 'Không hoạt động' ?></td>
            <td>
                <a href="edit_sv.php?id=<?= $row["id"] ?>">sửa</a>
                <a href="delete_sv.php?id=<?= $row["id"] ?>" onclick="return confirm('xóa sv này ?')">xóa</a>
            </td>
        </tr>
    <?php endwhile; ?>

</table>

<?php
include 'footer.php';
?>