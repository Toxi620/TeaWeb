<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'tea');
if ($conn->connect_error) {
    echo "<script>alert('连接失败: " . $conn->connect_error . "');</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('注册成功');window.location='login.php';</script>";
    } else {
        echo "<script>alert('注册失败: " . $conn->error . "');window.location='register.php';</script>";
    }
}

$conn->close();
?>
