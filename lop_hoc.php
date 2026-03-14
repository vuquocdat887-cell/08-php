<?php
require 'connect.php';

$query = "SELECT * FROM lop_hoc";
$result = mysqli_query($conn, $query);
?>

<h2>Danh sách lớp học</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Tên lớp</th>
        <th>Trạng thái</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['status'] ? 'Hoạt động' : 'Không hoạt động' ?></td>
            
        </tr>
    <?php endwhile; ?>

</table>

<?php
include 'footer.php';
?>