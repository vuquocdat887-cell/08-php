<?php
require_once 'connect.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM sinh_vien WHERE id = $id");

header("Location: sinh_vien.php");
?>

<?php
include 'footer.php';
?>