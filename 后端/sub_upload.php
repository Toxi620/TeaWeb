<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "<script>alert('请先登录');window.location='login.php';</script>";

    exit();
}

$targetDir = "uploads/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$targetFile = $targetDir . basename($_FILES["file"]["name"]);
$uploadOk = 1;
$fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

// Check file size (limit to 5MB)
if ($_FILES["file"]["size"] > 5000000) {
    echo "<script>alert('抱歉，您的文件太大。您的文件未上传。');window.location='upload.php';</script>";
    $uploadOk = 0;
}

// Allow certain file formats
$allowedTypes = ["jpg", "png", "jpeg", "gif"];
if (!in_array($fileType, $allowedTypes)) {
    echo "<script>alert('抱歉，仅允许上传JPG, JPEG, PNG, GIF文件。您的文件未上传。');window.location='upload.php';</script>";
    $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {

// If everything is ok, try to upload file
} else {
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
        $conn = new mysqli('localhost', 'root', '', 'tea');
        if ($conn->connect_error) {
            die("连接失败: " . $conn->connect_error);
        }
        $userId = $_SESSION['user_id'];
        $signature = $conn->real_escape_string($_POST['signature']);
        $filename = $conn->real_escape_string(basename($_FILES["file"]["name"]));
        $sql = "INSERT INTO uploads (user_id, signature, filename) VALUES ('$userId', '$signature', '$filename')";
        if ($conn->query($sql) === TRUE) {
            echo "文件已成功上传。";
            header("Location: upload.php");
        } else {
            echo "数据库错误: " . $conn->error;
        }
        $conn->close();
    } else {
        echo "抱歉，上传您的文件时出错。";
    }
}
?>
