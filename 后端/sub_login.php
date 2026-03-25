<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'tea');
if ($conn->connect_error) {
    echo "<script>alert('连接失败: " . $conn->connect_error . "');</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT id, password FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $username;
            $_SESSION['user_id'] = $row['id'];
            header("Location: upload.php");
            exit();
        } else {
            echo "<script>alert('密码错误');window.location='login.php';</script>";
        }
    } else {
        echo "<script>alert('用户名不存在');window.location='login.php';</script>";
    }
}

$conn->close();
?>
