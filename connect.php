<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "quan_ly_sinh_vien";

$conn = mysqli_connect($host, $user, $password, $database);
mysqli_set_charset($conn, "utf8");

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
} else {
    echo "--> Kết nối thành công csdl: " . $database;
}

// -- Tạo bảng lop_hoc
// CREATE TABLE IF NOT EXISTS lop_hoc (
//     id INT PRIMARY KEY AUTO_INCREMENT,
//     name VARCHAR(100) NOT NULL UNIQUE,
//     status TINYINT DEFAULT '0'
// ) ENGINE = InnoDB;

// -- Tạo bảng sinh_vien
// CREATE TABLE IF NOT EXISTS sinh_vien (
//     id INT PRIMARY KEY AUTO_INCREMENT,
//     name VARCHAR(100) NOT NULL,
//     email VARCHAR(100) NOT NULL UNIQUE,
//     phone VARCHAR(10) NOT NULL UNIQUE,
//     lop_hoc_id INT NOT NULL,
//     status TINYINT DEFAULT '0',
//     FOREIGN KEY (lop_hoc_id) REFERENCES lop_hoc (id)
// ) ENGINE = InnoDB;

// CREATE TABLE lop_hoc (
//     id INT PRIMARY KEY AUTO_INCREMENT,
//     name VARCHAR(100) NOT NULL UNIQUE,
//     status TINYINT DEFAULT '0'
// ) ENGINE = InnoDB;


// CREATE TABLE sinh_vien (
//     id INT PRIMARY KEY AUTO_INCREMENT,
//     name VARCHAR(100) NOT NULL,
//     email VARCHAR(100) NOT NULL UNIQUE,
//     phone VARCHAR(10) NOT NULL UNIQUE,
//     lop_hoc_id INT NOT NULL,
//     status TINYINT DEFAULT '0',
//     FOREIGN KEY (lop_hoc_id) REFERENCES lop_hoc (id)
// ) ENGINE = InnoDB;

// INSERT INTO lop_hoc (name, status) VALUES
// ('CNTT1', 1),
// ('CNTT2', 1),
// ('KTPM1', 1);

// INSERT INTO sinh_vien (name, email, phone, lop_hoc_id, status) VALUES
// ('Nguyen Van A', 'vana@gmail.com', '0901234567', 1, 1),
// ('Tran Thi B', 'thib@gmail.com', '0912345678', 2, 1),
// ('Le Van C', 'vanc@gmail.com', '0923456789', 3, 1);