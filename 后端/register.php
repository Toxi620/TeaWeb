<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>注册</title>
    <style>
               body { 
            font-family: Arial, sans-serif; 
            font-size: 100%;
            color: #7f8c97;
            background-image: url("../img/4.jpg");         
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
            height: 42px;
            font-size: 2vh;
            position: absolute;
            left: 0;
            top: 0;
        }

        .nav-container {
            display: flex; /* 使用flex布局 */
            justify-content: center; /* 水平居中对齐 */
            align-items: center; /* 垂直居中对齐 */
            width: 100%;
        }

        .header1 ul {
            list-style-type: none; /* 移除列表样式 */
            margin: 0;
            padding: 0;
            display: flex; /* 使用flex布局使列表项水平排列 */
            align-items: center; /* 垂直居中对齐 */
        }

        .header1 ul.main-menu {
            flex-grow: 1; /* 使main-menu占据可用的最大空间 */
            justify-content: center; /* 主导航菜单水平居中对齐 */
        }

        .header1 ul.right-menu {
            margin-left: auto; /* 将right-menu推到最右边 */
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
            display: inline-block; /* 换行 */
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
            z-index: 3; /* 将其置顶，不被其他元素遮盖 */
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

/*-----------------------------------------------------------------------*/        
        .black-box{
            z-index: -3;
            position: absolute;
            top: 0%;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #0e100ea0;
        }

.container { 
           
            margin: 50px auto; 
            padding: 20px; 

            width: 500px;
            height: 300px;
            
            background-color: #0e100ea0;
            border: 2px solid #425242; 
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.8);
            
            position: absolute;
            top:20%;
            left:34%;
        }

        .title{
            color: #e7ede7;
            font-size: 50px;
            padding: 0;
            margin: 0px 0px 30px 0px;
            text-align: center;
        }
        .subtitle{
            color: #e7ede7;
            font-size: 20px;
            padding: 0;
            margin: 0px 0px 0px 130px;
            white-space: pre-wrap;
            letter-spacing: 2px;
        }
        .boon{
            margin-top: 10px;
            margin-left: 130px;
            width: 250px;
            height: 30px;

            background-color: #99c2a2;
            border: 1px solid #425242; 
            border-radius: 5px;

            color: #0e100eee;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 20px;
            text-align: center;
            padding-bottom: 2px;
            padding-left: 28px;
        }
        .text1{
            color: #c2cec2;
            margin-left: 295px;
            margin-top: 25px;
            font-size: 12px;
        }
        .text2{
            color: #a9e7a2;
            
        }

    </style>
</head>
<body>

    <header class="header1">
        <div class="nav-container">
            <ul class="main-menu">  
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
            </ul>
            <ul class="right-menu">
                <li><a href="login.html">登录</a></li>
                <!--<?php
                    session_start();
                    if (isset($_SESSION['username'])) {
                        echo "<li><a href='#'>{$_SESSION['username']}</a></li>";
                    } else {
                        echo "<li><a href='login.php'>登入</a></li>";
                    }
                    ?>-->  
            </ul>
        </div>
    </header>

    <div class="black-box"></div>

    <div class="container">
        <h2 class="title">注册</h2>
        <form action="sub_register.php" method="post">
            <label class="subtitle" for="username">用户名:</label>
            <input type="text" id="username" name="username" value="" required><br><br>
            <label class="subtitle" for="password">密   码:</label>
            <input type="password" id="password" name="password" required><br><br>
            <button class="boon" type="submit">注册</button>
        </form>
        <p class="text1">已有账号？<a class="text2" href="login.php">登录</a></p>
    </div>
</body>
</html>
