<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>上传内容</title>
    <style>
                      body { 
            font-family: Arial, sans-serif; 
            font-size: 100%;
            color: #7f8c97;
            background-image: url("00.png");         
            background-size: cover;  
            background-attachment: fixed; 
        }
/*-------------主页标题导航-------------*/
        .header1 {  
            background-color: #0e100eee;/* 导航栏背景颜色 */  
            color: #e7ede7; /* 导航栏文字颜色 */  
            padding: 15px 0px 10px 0px; /* 导航栏内边距 */  
            text-align: center; /* 文本居中对齐 */  
            z-index: 2;
            width: 100vw;
            max-width: 100%;
            height: 5vh;
            font-size: 2vh;
            position: absolute;
            left: 0;
            top:0;
        }  
        
        .header1 ul {  
            list-style-type: none; /* 移除列表样式 */  
            margin: 0;  
            padding: 0;  
            display: flex; /* 使用flex布局使列表项水平排列 */  
/**/        justify-content: right; /* 水平居中对齐 */  
        }  
        
        .header1 ul li {  
            position: relative; /* 设置为相对定位以便子菜单定位 */  
            display: inline-block;  
            margin: 0 10px;  
        }    
        
        .header1 ul li a {  
            color: rgb(200, 220, 204); /* 链接颜色 */  
            text-decoration: none; /* 移除下划线 */  
            padding: 5px 10px; /* 链接内边距 */  
            border-radius: 5px; /* 链接边框圆角 */  
            display: inline-block;  /*换行*/
        }

        /* 下拉菜单样式 */  
        .header1 ul li ul {  
            display: none; /* 默认隐藏下拉菜单 */  
            position: absolute; /* 绝对定位 */  
            top: 100%; /* 下拉菜单在父元素下方 */  
            left: 0;  
            padding: 0;  
            width: 80%;
            background-color: #353837; /* 菜单背景色 */ 
            z-index: 3; /*将其置顶，不被其他元素遮盖*/ 
            font-size: 14px;
            word-wrap: break-word; 
        } 
        .header1 ul li ul li {  
            display: block; /* 块级元素 */  
            margin: 0;  
            padding: 5px 10px;  
            text-align: left; /* 文本左对齐 */  
            
            
        }       
        /* 当鼠标悬停在产品链接上时显示下拉菜单 */
        .header1 ul li:hover ul {  
            display: block;  
        } 
        /* 链接悬停时的背景颜色 */ 
        .header1 ul li a:hover {  
            background-color: #434744;  
        } 


        .title{
            /*left:80%;*/
            color: #e7ede7;
            font-size:100px;
            font-weight: bold;
            letter-spacing: 4px;
            padding: 40px 80px 20px 63%;
        }

        .subtitle{
            color: #e7ede7;
            font-size:16px;
            font-weight: middle;
            
            padding: 0px 56px 112px 66%;
        }

        .header1 ul li:last-child {
            margin-left: 435px; /* 将最后一个元素推到最右边 */
        }
/*-----------------------------------------------------------------------*/        
        .black-box1{
            z-index: -3;
            position: absolute;
            top: 16%;
            left: 5%;
            width: 48%;
            height: 75%;
            background-color: #0e100e50;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.8);
        }
        .black-box2{
            z-index: -3;
            position: absolute;
            top: 16%;
            left: 58%;
            width: 37%;
            height: 75%;
            background-color: #0e100e50;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.8);
        }

        .title1{
            position: absolute;
            top:14%;
            left:73%;
            font-size: 40px;
            font-weight: bold;
            color: #e7ede7;
        }
        .text2{
            font-size: 18px;
            font-weight: middle;
            color: #e7ede7;

            position: absolute;
            top:30%;
            left: 65%;
        }
        .input2{
            color: #e7ede7;
            position: absolute;
            top:34%;
            left: 65%;
            
        }
        .text1{
            font-size: 18px;
            font-weight: middle;
            color: #e7ede7;

            position: absolute;
            top:40%;
            left:65%;
        }       
        .input1{
            color: #0e100e;
            position: absolute;
            top:44%;
            left: 65%;

            width: 350px;
            height: 180px;
            font-size: 20px;

            text-align: left;
        }       
        .boon{
            background-color: #e7ede7;
            width: 360px;
            height: 40px;

            letter-spacing: 10px;
            font-size: 16px;
            font-weight: bold;
            position: absolute;
            top:74%;
            left: 65%;
        }


        .title2{
            position: absolute;
            top:14%;
            left:24%;
            font-size: 40px;
            font-weight: bold;
            color: #e7ede7;
        }
        .text3{
            font-size: 16px;
            font-weight: middle;
            color: #e7ede7;

            position: absolute;
            top:28%;
            left: 13%;

            width: 500px;
            max-width: 500px;
        }
/*--------------------------php--------------------------------------*/
        #uploads {  
            max-height: 500px; /* 设置最大高度 */  
            overflow-y: auto; /* 当内容超出容器时显示垂直滚动条 */  
          /*  border: 1px solid #ccc; /* 可选：添加一个边框以清楚地看到容器 */  
            padding: 0px; /* 可选：添加一些内边距 */  
        }  
        .userid{
            font-weight: middle;
            font-size: 20px;
            margin-right: 20px;
            
        }
        .date{
            font-weight: normal;
            font-size: 14px;
            color: #7f8c97;
        }
        
        .text4{
            font-size: 18px;
            margin: 10px 0;
            width: 50px;
        }
        .iimg{
            width: 400px;
            margin: 20px 0;
        }
/*--------------------------*/
        /* 滚动条宽度*/
        div::-webkit-scrollbar {
        width: 6px;
        }
        /* 滚动条轨道*/
        div::-webkit-scrollbar-track {
        background: #5e885950;
        border-radius: 2px;
        }
        /* 小滑块*/
        div::-webkit-scrollbar-thumb {
        background: #5e8859;
        border-radius: 10px;
        }
        div::-webkit-scrollbar-thumb:hover {
        background: #40a0ff;
        }

    </style>
</head>
<body>

    <header class="header1">
        <ul>  
            <li><a href="../main/Tmian.html">首页</a></li>  
            <li><a href="../history/history.html">茶的历史</a></li>
            <li>  
              <a href="../type/mainType.html">茶的种类</a>  
              <ul>  
                <li><a href="../type/redtea.html">红茶</a></li>  
                <li><a href="../type/greentea.html">绿茶</a></li>  
                <li><a href="../type/qingtea.html">青茶</a></li>  
                <li><a href="../type/yellowtea.html">黄茶</a></li> 
                <li><a href="../type/blacktea.html">黑茶</a></li> 
                <li><a href="../type/whitetea.html">白茶</a></li> 
              </ul>  
            </li>              
            <li><a href="../maketea/maketea.html">如何沏茶</a></li>  
            <li><a href="upload.html">分享心得</a></li>
           <!-- <li><a href="login.html">登录</a></li>-->
            <?php           
                if (isset($_SESSION['username'])) {
                    echo "<li><a href='#'>{$_SESSION['username']}</a></li>";
                } else {
                    echo "<li><a href='login.php'>登入</a></li>";
                }
                ?>  
          </ul> 
    </header>

    <div class="black-box1"></div>
    <div class="black-box2"></div>

    <div class="container">
        <p class="title1">我的分享</p>
        <form action="sub_upload.php" method="post" enctype="multipart/form-data">
            <label class="text1" for="signature"> 请输入您想分享的内容:</label><br>
            <input class="input1" type="text" id="signature" name="signature" required><br><br>
            <label class="text2"  for="file">请选择您想分享的图片:</label><br>
            <input class="input2" type="file" id="file" name="file" required><br><br>
            <button class="boon" type="submit">上传</button>
        </form>
        <p class="title2">网友分享</p>
        <div class="text3" id="uploads">
            <?php
            
            /*if (!isset($_SESSION['username'])) {
                header("Location: login.php");
                exit();
            }*/

            $conn = new mysqli('localhost', 'root', '', 'tea');
            if ($conn->connect_error) {
                die("连接失败: " . $conn->connect_error);
            }
            $sql = "SELECT u.username, ul.signature, ul.filename, ul.uploaded_at FROM uploads ul JOIN users u ON ul.user_id = u.id ORDER BY ul.uploaded_at DESC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='user-info'>
                    <strong class='userid'>" . htmlspecialchars($row["username"]) . "</strong> 
                    <span class='date'> (" . 
                    $row["uploaded_at"] . ")</span><br><br><div class='T_text4'><span class='text4'>" . 
                    htmlspecialchars($row["signature"]) . "</span></div><br><img class='iimg' src='uploads/" . htmlspecialchars($row["filename"]) . 
                    "' width='300px'><hr></div>";
                }
            } else {
                echo "暂无上传内容";
            }
            $conn->close();
            ?>   
        </div>
    </div>
</body>
</html>
