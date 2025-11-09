<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>预言家</title>
    <style>
        body {
            font-size: 30px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 50px;
            margin-right: 10px;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #3e8e41;
        }

        /* 首选项按钮样式 */
        .primary-btn {
            font-size: 44px;
            background-color: #008CBA;
        }

        .primary-btn:hover {
            background-color: #00688B;
        }
    </style>

</head>

<body>
<?php
require_once('./common.php');
$gameData = getGameData();
$players = count($gameData['role']);
?>
<div id='yyj_main' style="display:none">
    <h3>请选择要验的号码：</h3>
    <?php for ($i = 1; $i <= $players; $i++) { ?>
        <button id="number_<?php echo $i; ?>" onclick="allocateRole(<?php echo $i; ?>)" class="btn"><?php echo $i; ?>号
        </button>
    <?php } ?>
    <br><br>
    <div id="role"></div>
    <br><br>
    <button class="btn primary-btn" id="submit_button" onclick="yyjEnd()" style="display:none">确认</button>
    <p id="response" style="color:red;font-weight: bold"></p>
    <br><br>
</div>
<script>
    const players = <?php echo $players; ?>;
    const number = localStorage.getItem('playerNumber');
    const key = localStorage.getItem('playerKey');
    const gameId = localStorage.getItem('gameId');

    function refreshBoard() {
        fetch('action.php?name=get_status')
            .then(response => response.text())
            .then(data => {
                if (data == 3) {
                    document.getElementById('yyj_main').style.display = 'block';
                }  else {
                    if(data > 3){
                        clearInterval(boardTimer);
                    }
                    document.getElementById('yyj_main').style.display = 'none';
                }
            });
    }

    const boardTimer = setInterval(refreshBoard, 1000); // call the function every second

    function allocateRole(numberCheck) {

        fetch(`action.php?name=yyj_check&game_id=${gameId}&player_number=${number}&key=${key}&number=${numberCheck}`)
            .then(response => response.json())
            .then(data => {
                showRole(data.role, numberCheck);
                hideNumberButtons();
            });

    }

    function yyjEnd() {
        document.getElementById('response').innerHTML = '你的回合将在3秒内结束 请尽快回到闭眼状态';
        document.getElementById("submit_button").disabled = true

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "action.php");
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.send("name=yyj_end");
    }

    function showRole(role, number) {
        document.getElementById("role").innerText = number + "号玩家的身份是：" + role;
        document.getElementById("submit_button").style.display = "inline-block";
    }

    function hideNumberButtons() {
        for (var i = 1; i <= players; i++) {
            var button = document.getElementById("number_" + i);
            button.style.display = "none";
        }
    }
</script>
</body>

</html>