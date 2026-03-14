<?php
require_once "connect.php";

$lop = mysqli_query($conn, "SELECT * FROM lop_hoc");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $lop_hoc_id = $_POST["lop_hoc_id"];

    mysqli_query($conn, "INSERT INTO sinh_vien(name,email,phone,lop_hoc_id)         
        VALUES('$name','$email','$phone','$lop_hoc_id')
    ");

    header("Location: sinh_vien.php");
    exit;
}
?>

<h2>Thêm sinh viên</h2>

<form method="POST">

    Tên:
    <input type="text" name="name" required>
    <br><br>

    Email:
    <input type="email" name="email" required>
    <br><br>

    Phone:
    <input type="text" name="phone" required>
    <br><br>

    Lớp:

    <select name="lop_hoc_id">

        <?php while ($row = mysqli_fetch_assoc($lop)) : ?>

            <option value="<?= $row["id"] ?>">
                <?= $row["name"] ?>
            </option>

        <?php endwhile; ?>

    </select>

    <br><br>

    <button type="submit">Thêm</button>

</form>