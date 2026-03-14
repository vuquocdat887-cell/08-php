<?php
require_once "connect.php";

$id = $_GET["id"];

$result = mysqli_query($conn, "SELECT * FROM lop_hoc WHERE id=$id");
$lop = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];

    mysqli_query($conn, "UPDATE lop_hoc
        SET name='$name'
        WHERE id=$id
    ");

    header("Location: lop_hoc.php");
}
?>

<form method="POST">

    Tên lớp:
    <input type="text" name="name" value="<?= $lop["name"] ?>">

    <button>Cập nhật</button>

</form>