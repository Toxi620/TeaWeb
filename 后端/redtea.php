<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
    <title>红茶</title>
    
    <script trpe=""></script>
    <style>
        
        * {
            padding: 0;
            margin: 0;
        }
        body {
            font-size: 100%;
            color: #7f8c97;
            background-image: url("../img/6.png");         
            background-size: cover;  
            background-attachment: fixed; 
        }
/*-------------主页背景图-------------*/
        .homepageimg{
            position: relative;
            overflow:hidden; /*确保图片不被裁剪*/
            z-index: -1;
        }
        .homepageimg img{
            background-position: relative;
            display:inline-block;
            max-width: 100%;
            height: auto; 
            filter: blur(2px); /* 模糊半径 */     
        }
        .homepageimg::after{
            content: "";  
            position: absolute;  
            bottom: 0%;  
            left: 0;  
            width: 100%;  
            height: 100%;  
            background: linear-gradient(to top, rgba(241, 247, 242,1), rgba(241, 247, 242,0) 30%); /* 从下到上，从完全不透明到完全透明 */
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
        }  
        
        .header1 ul {  
            list-style-type: none; /* 移除列表样式 */  
            margin: 0;  
            padding: 0;  
            display: flex; /* 使用flex布局使列表项水平排列 */  
            justify-content: center; /* 水平居中对齐 */  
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

        .black-box{
            z-index: -3;
            position: absolute;
            top: 0%;
            left: 0;
            width: 100%;
            height: 200%;
            background-color: #0e100ea0;
            
        } 


/* --------------为底部导航栏设置样式 --------------------*/  
        .fixed-bottom-left-nav {  
            position: fixed; /* 固定在窗口上 */  
            bottom: 20px; /* 距离窗口底部的距离 */  
            left: 30px; /* 距离窗口左侧的距离 */  
            background-color: #f8f9fa00; /* 背景颜色 */  
            padding: 10px; /* 内边距 */  
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.8); /* 可选：添加阴影，使导航栏与页面内容区分开 */  
            z-index: 999; /* 提高z-index，确保它不会被其他元素遮挡 */  
            
        }  
        
        .fixed-bottom-left-nav ul {  
            list-style-type: none; /* 移除列表标记 */  
            padding: 0; /* 移除内边距 */  
            margin: 0; /* 移除外边距 */  
        }  
        
        .fixed-bottom-left-nav li {  
            display: inline-block; /* 列表项并排显示 */  
            margin-right: 20px; /* 列表项之间的间距 */  
        }  
        
        .fixed-bottom-left-nav a {  
            text-decoration: none; /* 移除链接下划线 */               
            color: #e7ede7;/* 链接颜色 */ 
            font-weight: bold;
        }
/*--------------------------------------------------------*/
        .name{
            font-family: STXinwei; 
            font-size: 240px;
            font-weight: bolder;
            color: #e7ede7;
            position: absolute;
            top: 30%;
            left: 4%;
        }
        .engname{
            font-family: STXinwei; 
            font-size: 180px;
            font-weight: bolder;
            color: #e7ede7;
            position: absolute;
            top: 78%;
            left: 40%;
        }
        .text{
            font-size: 14px;
            font-weight: middle;
            color: #e7ede7;
            position: absolute;
            padding: 0px 80px 0px 0px;
            top: 24%;
            left: 72%;
        }
        .sub1{
            font-size: 20px;
            font-weight: middle;
            color: #e7ede7;
            position: absolute;
            top:58%;
            left: 6%;
        }
        .sub2{
            font-size: 20px;
            font-weight: middle;
            color: #e7ede7;
            position: absolute;
            top: 72%;
            left: 83%;
        }
        .img1{
            z-index: -2;
            position: absolute;
            top:18%;
            left: 30%;
            object-fit: cover;
            height: 68%;
            width: auto;
            margin: 0;  
            padding: 0; 
            border-radius: 5px;  
        }
        .img2{
            position: absolute;
            top:110%;
            left: 3%;
            object-fit: cover;
            height: 50%;
            width: auto;
            margin: 0;  
            padding: 0; 
            border-radius: 20px; 
        }
/*------------------------视频--------------------------------*/
.video-container {
            position: absolute;
            top:104%;
            left:52%;
            width: 55%; /* 容器宽度，可以根据需要调整 */
            max-width: 600px; /* 最大宽度 */
            margin: 0 auto; /* 居中 */
            border: 2px solid #e7ede7; /* 边框 */
            border-radius: 10px; /* 圆角 */
            overflow: hidden; /* 确保圆角生效 */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* 添加阴影 */
        }

        .video {
            width: 100%; /* 视频宽度适应容器 */
            height: auto; /* 自动调整高度 */
        }

        /* 其他样式示例 */
        .video:hover {
            filter: brightness(0.8); /* 鼠标悬停时调暗视频 */
        }

        .video-controls {
            position: absolute;
            bottom: 10px;
            left: 10px;
            right: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0, 0, 0, 0.5); /* 半透明背景 */
            padding: 5px 10px;
            border-radius: 5px;
        }

        .play-button, .volume-control, .progress-bar {
            color: white; /* 控件颜色 */
        }
/*--------------------------------------------------------*/

        .liuyan{
            display: flex;
            flex-direction: column;
            align-items: center;
            position: absolute;
            top:144%;
            left:80%;
        }

        .liuyan_title{
            color: #e7ede7;
            text-align: center;
            font-size: 50px;
        }

        .form{
            
            color: #e7ede7;
            text-align: left;
            font-size: 20px;
            width: 180%;
            max-width: 600px;
        }

        #username, #content {
            width: 100%;
            box-sizing: border-box;
        }

        #content {
            min-height: 100px;
            /*margin-bottom: 2%;*/
        }

        .tijiao{
            width: 100%;
            display: inline-block;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            outline: none;
            color:#fff;
            background-color: rgb(81, 123, 92);
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px #3a4c3d;
        }
        .niceButton:hover{
        background-color: #697a6f;
        }
        .niceButton:active{
            background-color: #939c95;
            box-shadow: 0 5px #3a4c3d;
            transform:translateY(4px);
        }

        .form textarea {
            resize: none; 
        }
        .form input[type="text"],
        .form textarea {
            font-weight: middle;
            font-size: 14px; /* 调整字体大小 */
        }

        .liuyan_subtitle{
            position: absolute;
            left:-238%;
            top:2%;
            /*top: 350px;*/
            color: #e7ede7;
            
            font-size: 40px;
            text-align: center;
        }  
        
        .liuyan_subtext{
            background-color: #0e100e80;
            border-radius: 10px;
            position: absolute;
            left:-292%;
            top:15%;
            color: #e6ece6;
            text-align: left;
            font-size: 18px;
            width: 205%;
            height: 290px; /* 设置高度 */
            overflow-y: auto; /* 当内容超出固定高度时显示垂直滚动条 */
            margin-top: 20px;
            border-top: 1px solid #ccc;
            padding: 10px;
            word-wrap: break-word; /* Ensure words break to the next line */
            white-space: normal;
        }
        

        label {
        display: block;
        margin-top: 1em;
        
        }
        *:required {
        background-color: #e7ede7;
        border-radius: 5px;
        }
/*------------------------------------------------------------------------*/

.carousel-container {
            position: absolute;
            top:165%;
            left:3%;
            width: 38%;
            height: 18%;
            max-width: 600px;
            margin: 0 auto;
            overflow: hidden;
            border: 3px solid #0e100e;
            border-radius: 5px;
            background-color: #0e100e90;
            box-shadow: 0 4px 8px rgba(255, 255, 255, 0.2);
            text-align: center;
            padding: 20px;
        }

        .carousel-text {
            position: absolute;
            width: 94%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            font-size: 16px;
            color: #e6ece6;
            text-align: left;
            white-space: pre-wrap;
        }

        .carousel-text.active {
            opacity: 1;
        }

        .carousel-subtext{
            text-align: center;
            font-size:30px;
            font-weight: bold;
        }


    </style>
</head>

<body>
    
    <header class="header1">
        <ul>  
            <li><a href="../main/Tmian.html">首页</a></li>  
            <li><a href="../history/history.html">茶的历史</a></li>
            <li>  
              <a href="mainType.html">茶的种类</a>  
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
          </ul> 
    </header>

    <div class="black-box"></div>
    
    <div>
        <p class="name">红茶</p>
        <p class="sub1">【英文名】：Blacktea</p>
        <p class="engname">BLACKTEA</p>
        <p class="sub2">【茶类】：全发酵</p>
        <p class="text">红茶因干茶色泽、冲泡后的茶汤和叶底以红色为主调而得名。红茶以适宜制作本品的茶树新芽叶为原料，经萎凋、揉捻、发酵、干燥等典型工艺过程精制而成。红茶在加工过程中发生了以茶多酚酶促氧化为中心的化学反应，鲜叶中的化学成分变化较大，茶多酚减少90%以上，产生了茶黄素、茶红素等新成分。香气物质比鲜叶明显增加。所以红茶具有红茶、红汤、红叶和香甜味醇的特征。我国红茶中主要有：祁门红茶、政和工夫、闽红工夫、坦洋工夫、滇红工夫、九曲红梅、宁红工夫等，以祁门红茶最为著名，为我国第二大茶类。</p>
        <img class="img1" src="../img/红茶茶水.jpg">
    </div>
    
    <nav class="fixed-bottom-left-nav">  
        <ul>  
            <li><a href="../type/redtea.html">红茶</a></li>  
            <li><a href="../type/greentea.html">绿茶</a></li>  
            <li><a href="../type/qingtea.html">青茶</a></li>  
            <li><a href="../type/yellowtea.html">黄茶</a></li> 
            <li><a href="../type/blacktea.html">黑茶</a></li> 
            <li><a href="../type/whitetea.html">白茶</a></li>    
        </ul>  
    </nav>  
   
    <div>
        <img class="img2" src="../img/红茶茶叶.jpg">
    </div>

    <div class="video-container">
        <video class="video" controls>
            <source src="./video/" type="video/mp4">
            您的浏览器不支持 HTML5 视频。
        </video>
        <!-- 自定义控件示例，可以根据需要添加 -->
        <!-- <div class="video-controls">
            <div class="play-button">Play</div>
            <div class="volume-control">Volume</div>
            <div class="progress-bar">Progress</div>
        </div> -->
    </div>


<div class="liuyan"> 
    <h1 class="liuyan_title">留言板</h1>
    <form action="submit.php" method="post" class="form">
        <label for="username">用户名:<span class="req"></label>
        <input type="text" id="username" name="username" required><br><br>
        <label for="content">留言内容:<span class="req"></span></label>
        <textarea id="content" name="content" required></textarea><br><br>
        <input type="submit" value="提交" class="tijiao">
    </form>
    <h2 class="liuyan_subtitle">所有留言</h2>
    <div id="messages" class="liuyan_subtext">
        
       <?php
        $conn = new mysqli('localhost', 'root', '', 'tea');
        if ($conn->connect_error) {
            die("连接失败: " . $conn->connect_error);
        }
        $sql = "SELECT username, content, created_at FROM messages ORDER BY created_at DESC";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<p><strong>" . htmlspecialchars($row["username"]) . "</strong><br>" . $row["created_at"] . "<br>" . htmlspecialchars($row["content"]) . "</p><hr>";
            }
        } else {
            echo "暂无留言";
        }
        $conn->close();
        ?>
    </div>
</div>  

<div class="carousel-container">
    <div class="carousel-text active"><div class="carousel-subtext">红茶对心血管健康的益处</div>
       研究表明，适量喝红茶可以降低心血管疾病风险。其中一个原因是红茶中的单宁酸能够降低胆固醇水平，并防止动脉硬化。此外，在一项长期追踪调查中发现，每天喝2-3杯黑色或者乌龙色（即属于发酵类别）的浓缩型液态提取物与较低冠心病风险相关。</div>
    <div class="carousel-text"><div class="carousel-subtext">红茶对消化系统的益处</div>
       红茶中的单宁酸可以促进胃液分泌，增加胃肠蠕动，从而有助于消化。此外，红茶还具有抗菌作用，可以抑制一些致病菌的生长。这对于预防胃肠道感染和食物中毒非常重要。</div>
    <div class="carousel-text"><div class="carousel-subtext">红茶对免疫系统的影响</div>
       喝红茶可以增强免疫系统功能。其中一个原因是红茶中含有丰富的维生素C和E等抗氧化剂，能够提高机体抵抗力，并减少感染风险。此外，一项实验发现，在饮用黑色或者乌龙色浓缩型液态提取物后24小时内血清白细胞数显著升高。</div>
</div>


<script src="carousel.js"></script>
</body>

</html>