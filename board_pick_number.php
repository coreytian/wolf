<?php
require_once('./common.php');
$gameData = getGameData();
if (empty($gameData['role'])) {
    echo "还没有游戏建立";
    echo '<br><br><a href="./" target="_self">退出</a>';
    exit;
}
$players = count($gameData['role']);
$gameId = $gameData['id'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>狼人杀游戏角色分配</title>
    <style>
        @media screen and (min-width: 992px) {
            /* 电脑屏幕宽度大于等于768px时应用以下样式 */
            body {
                transform: scale(0.6); /* 缩小50% */
                transform-origin: top center; /* 缩放的中心点为页面左上角 */
            }
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #F5F5F5;
            margin: 0;
            padding: 0;
            font-size: 40px;
        }

        .container {
            max-width: 1000px;
            min-height: 1200px;
            margin: 0 auto;
            padding: 30px 0px 50px;;
            background-color: #FFFFFF;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            text-align: center;
        }

        #pick_question{
            padding:20px;
            padding-top: 190px;
        }

        /* 按钮样式 */
        .btn {
            display: inline-block;
            padding: 30px 30px;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 50px;
            margin-right: 40px;
            margin-bottom: 40px;
            cursor: pointer;
            width: 180px;
        }

        .btn:hover {
            background-color: #3e8e41;
        }

        /* 首选项按钮样式 */
        .primary-btn {
            font-size: 44px;
            width: auto;
            background-color: #008CBA;
        }

        .primary-btn:hover {
            background-color: #00688B;
        }

        #name-input{
            font-size: 60px;
            width: 350px;
        }

        #name_label{
            display: inline-block;
            font-weight: bold;
            font-size: 60px;
        }
        #player-info{
            text-align: left;
            font-size: 60px;
            margin-left: 300px;
            margin-top: 150px;
        }
        #start{
            margin-top: 150px;
        }
        #number_label{
            font-size: 60px;
            text-align: center;
            font-weight: bold;
            margin:120px auto 60px;
        }


    </style>

</head>
<body>
<div class="container">
    <div id="pick_question">
        <div id="name_label">你的名字:</div>
        <input type="text" id="name-input">
        <br><br>
        <div id="number_label">选择你的号码：</div>
        <?php for ($i = 1; $i <= $players; $i++) { ?>
            <button class="btn" id="number_<?php echo $i; ?>"
                    onclick="allocateRole(<?php echo $i; ?>)"><?php echo $i; ?>
            </button>
        <?php } ?>
    </div>
    <br><br>
    <div id="player-info">
        <span id="name"></span>
        <br>
        <span id="number"></span>
    </div>

    <div id="start" style="display:none;">
        <a href="./board_game.php" target="_self" class="btn primary-btn" style="font-size: 60px;">进入游戏</a>
        <p style="font-size: 40px">*如果信息不对, 请重新创建游戏</p>
    </div>

</div>

<!--<button onclick="clearLocalStorage()" style="font-size: 30px;margin:10px;padding: 10px">重新选号</button>-->
<script>
    const gameId = '<?php echo $gameId; ?>';
    const nameInput = document.getElementById("name-input");

    function allocateRole(number) {
        const name = nameInput.value.trim();
        if (!name) {
            alert("请先输入名字！");
            return;
        }

        fetch(`action.php?name=pick_number&player_name=${encodeURIComponent(name)}&number=${number}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    alert(data.error);
                    return;
                }
                const role = data.role;
                const gameId = data.gameId;
                const key = data.key;
                const job = data.job;

                // 将信息存储到 localStorage 中
                localStorage.setItem("playerNumber", number);
                localStorage.setItem("playerRole", role);
                localStorage.setItem("playerName", name);
                localStorage.setItem("playerKey", key);
                localStorage.setItem("gameId", gameId);
                localStorage.setItem("playerJob", job);


                // 显示号码和角色
                hideNumberButtons();
                showRole(name, number);
            })
            .catch(error => console.error(error));
    }

    function showRole(name, number) {
        document.getElementById("name").innerHTML = `名字：${name}`;
        document.getElementById("number").innerHTML = `号码：${number}`;
        document.getElementById("start").style.display = "inline-block";
    }

    function hideNumberButtons() {
        document.getElementById("pick_question").style.display = "none";
    }

    // function showNumberButtons() {
    //     document.getElementById("pick_question").style.display = "inline-block";
    // }

    // function clearLocalStorage() {
    //     localStorage.removeItem("playerNumber");
    //     localStorage.removeItem("playerRole");
    //     showNumberButtons();
    //     var roleLabel = document.getElementById("role");
    //     roleLabel.innerText = "";
    // }

    window.onload = function () {
        if (gameId === localStorage.getItem("gameId")
            && localStorage.getItem("playerNumber")
            && localStorage.getItem("playerKey")
            && localStorage.getItem("playerName")
        ) {

            window.location.href = './board_game.php';
            // const number = localStorage.getItem("playerNumber");
            // const name = localStorage.getItem("playerName");
            // hideNumberButtons();
            // showRole(name, number);
        } else {
            localStorage.removeItem("playerNumber");
            localStorage.removeItem("playerRole");
            localStorage.removeItem("gameId");
            localStorage.removeItem("playerKey");
            localStorage.removeItem("playerInfo");
            localStorage.removeItem("randomPick");
            localStorage.removeItem("randomDirection");
            localStorage.removeItem("playerJob");
        }
        const playerName = localStorage.getItem("playerName");
        if (playerName) {
            nameInput.value = playerName;
        }
    };
</script>
</body>
</html>
