<?php
require_once "connect.php";

$id = $_GET["id"];

mysqli_query($conn, "DELETE FROM lop_hoc WHERE id=$id");

header("Location: lop_hoc.php");
