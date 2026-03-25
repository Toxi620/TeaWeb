<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $content = trim($_POST["content"]);

    if (!empty($username) && !empty($content)) {
        $conn = new mysqli('localhost', 'root', '', 'tea');

        if ($conn->connect_error) {
            die("连接失败: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO messages (username, content) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $username, $content);

            if ($stmt->execute()) {
                echo "留言成功";
            } else {
                echo "留言失败: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "预处理语句失败: " . $conn->error;
        }

        $conn->close();
    } else {
        echo "用户名和留言内容不能为空";
    }
}
header("Location: redtea.php");
exit();
?>
