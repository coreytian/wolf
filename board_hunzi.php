
<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<title>女巫</title>
    <style>
        body{
            font-size: 30px;
        }
        button, input, select {
            font-size: 35px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 35px;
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
$roleData = $gameData['role'];
$players = count($roleData);
?>
	<div id='witch_main' style="display:none">
        <label for="select_model">你是混子, 请选择一名榜样：</label>
        <select id="select_model">
            <?php
            foreach ($roleData as $player) {
                $number = $player["number"];
                echo "<option value=\"$number\">{$player["number"]}号</option>";
            }
            ?>
        </select>
        <br><br>
        <button id="submit_button" class="btn primary-btn">提交</button>
        <br><br>
        <p id="response" style="color:red;font-weight: bold"></p>
        <br><br>



    <script>
        const number = localStorage.getItem('playerNumber');
        const key = localStorage.getItem('playerKey');
        const gameId = localStorage.getItem('gameId');
        function refreshBoard() {
            fetch('action.php?name=get_status')
                .then(response => response.text())
                .then(data => {
                    if (data == 7) {
                        document.getElementById('witch_main').style.display = 'block';
                    } else {
                        if(data > 7){
                            clearInterval(boardTimer);
                        }
                        document.getElementById('witch_main').style.display = 'none';
                    }
                });

        }
        const boardTimer = setInterval(refreshBoard, 1000); // call the function every second
        
        const selectModel = document.getElementById('select_model');
        const submitButton = document.getElementById('submit_button');
        const responseText = document.getElementById('response');

        submitButton.addEventListener('click', function() {
            // 获取两个下拉框的值
            const modelValue = selectModel.value;

            if (modelValue === '') {
                responseText.innerHTML = '请选择榜样!';
            } else {
                localStorage.setItem("playerInfo",  ' 榜样: ' + modelValue);

                responseText.innerHTML = '你的回合将在3秒内结束 请尽快回到闭眼状态';
                submitButton.disabled = true;

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'action.php');
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.send(`model=${modelValue}&name=hunzi_end`);
            }
        });
    </script>
</body>

</html>