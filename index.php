<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>狼人杀AI上帝2.1</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #F5F5F5;
            margin: 0;
            padding: 0;

        }

        .container {
            max-width: 600px;
            min-height: 600px;
            margin: 0 auto;
            padding:  10px 0 50px;;
            background-color: #FFFFFF;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
            background-repeat: no-repeat;
            background-size: contain;
            background-color: rgba(255, 255, 255, 0.5);
            background-image: url("./p1-3.jpg");
            background-position-x: center;
            animation: zoomInOut 6s ease-in-out infinite ;

        }

        @keyframes zoomInOut {
            0% {
                background-size: 100%;
            }
            50% {
                background-size: 103%;
            }
            100% {
                background-size: 100%;
            }
            0% {
                background-position-x: 40%;
            }
            50% {
                background-position-x: 60%;
            }
            100% {
                background-position-x: 40%;

            }
        }

        /* 按钮样式 */
        .btn {
            display: inline-block;
            padding: 20px 40px;
            border-radius: 10px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 35px;
            margin-right: 10px;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .border-btn{
            box-shadow: 0 0 5px rgba(255, 255, 255, 1);
        }

        .btn:hover {
            background-color: #3e8e41;
        }

        /* 首选项按钮样式 */
        .primary-btn {
            font-size: 35px;
            background-color: #008CBA;
        }

        .primary-btn:hover {
            background-color: #00688B;
        }

        /* 已开游戏框样式 */
        fieldset {
            border: none;
            margin: 0;
            padding: 0;
        }

        legend {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        #title {
            margin-bottom: 100px;
            margin-top: 60px;
            font-size: 35px;
            font-weight: bold;
            color: #555;
            animation: floating 6s ease-in-out infinite;
        }
        #title-1{
            font-style: italic;
            color: #008CBA;
            font-size: 45px;
            text-shadow: -2px -2px 2px #fff,
            2px -2px 2px #fff,
            -2px  2px 2px #fff,
            2px  2px 2px #fff;
         }
        #title-2{
           display: inline;
            color: #fff;
         }
        #version{
            text-align: right;
            padding-right: 20px;
            /*color: #555;*/
            color: #fff;
            font-style: italic;
        }

        @keyframes floating {
            0% {
                transform: translate(0%, 10%) ;
            }
            50% {
                transform: translate(0%, -10%) ;
            }
            100% {
                transform: translate(0%, 10%) ;

            }
        }

    </style>
</head>
<body>
<div class="container">
    <div id="version">2.1</div>
    <div id="title"><span  id="title-1">狼人杀</span> <br><div id="title-2">上帝AI</div></div>
    <a href="board_pick_number.php" class="btn primary-btn border-btn">进入游戏</a>
    <br>
    <br>
    <br>
    <a href="new_game.html" class="btn border-btn">新建游戏</a><br>
    <br>
    <br>
<!--    <a href="./1/" class="btn">1.0版本</a><br>-->
<!--    <div id="version">version: 2.0</div>-->
</div>
<script>
    function confirmCheckDeath() {
        var isDead = confirm("只有警长竞选结束后才能看死者, 请问你是否确认?");
        if (isDead) {
            location.href = "action.php?name=check_death";
        }
    }

    function confirmTakeOver() {
        var isDead = confirm("为了游戏公平, 只有死者才能进行此操作, 请问你是否确认?");
        if (isDead) {
            location.href = "action.php?name=god";
        }
    }
</script>
</body>
</html>
