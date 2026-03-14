<?php
require_once "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];

    mysqli_query($conn, "INSERT INTO
         lop_hoc(name)
        VALUES('$name')
    ");

    header("Location: lop_hoc.php");
}
?>

<form method="POST">

    Tên lớp:
    <input type="text" name="name">

    <button>Thêm</button>

</form>
