<?php
require_once 'connect.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM sinh_vien WHERE id = $id");
$student = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $lop_hoc_id = $_POST['lop_hoc_id'];

    mysqli_query($conn, "UPDATE sinh_vien 
        SET name='$name', email='$email', phone='$phone', lop_hoc_id='$lop_hoc_id'
        WHERE id=$id");

    header("Location: sinh_vien.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM lop_hoc");
?>

<form method="post">
    <label>
        Tên:
        <input type="text" name="name" value="<?= $student['name'] ?>" required>
    </label>

    <label>
        Email:
        <input type="email" name="email" value="<?= $student['email'] ?>" required>
    </label>

    <label>
        Điện thoại:
        <input type="text" name="phone" value="<?= $student['phone'] ?>" required>
    </label>

    <label>
        Lớp học:
        <select name="lop_hoc_id">
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <option value="<?= $row['id'] ?>"
                    <?= ($row['id'] == $student['lop_hoc_id']) ? 'selected' : '' ?>>
                    <?= $row['name'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </label>

    <button type="submit">Cập nhật</button>
</form>

<?php mysqli_close($conn); ?>