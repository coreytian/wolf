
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

        <button id="witch_check" onclick="witchCheck()" class="btn primary-btn">查看死者号码</button>
        <div id="witch_after_check" style="display:none">
            <br><br>
            <div id="witch_check_result"></div>*如果没有显示死者, 请刷新页面再试.
            <br><br>
            <label for="select_cure">是否使用解药：</label>
            <select id="select_cure">
                <option value="">请选择</option>
                <option value="yes">使用</option>
                <option value="no">不使用</option>
            </select>
            <span id="select_cure_info" style="display:none">* 你死了不能自救</span>
            <br><br>
            <label for="select_poison">是否使用毒药：</label>
            <select id="select_poison">
                <option value="">不使用</option>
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
        </div>

	</div>
    <script>
        const witchSelf = <?php echo ($gameData['setting']['witch_self'] ?? 0); ?>;
        const number = localStorage.getItem('playerNumber');
        const key = localStorage.getItem('playerKey');
        const gameId = localStorage.getItem('gameId');
        function refreshBoard() {
            fetch('action.php?name=get_status')
                .then(response => response.text())
                .then(data => {
                    if (data == 4) {
                        document.getElementById('witch_main').style.display = 'block';
                    } else {
                        if(data > 4){
                            clearInterval(boardTimer);
                        }
                        document.getElementById('witch_main').style.display = 'none';
                    }
                });

        }
        const boardTimer = setInterval(refreshBoard, 1000); // call the function every second

        function witchCheck() {
            fetch(`action.php?name=witch_check&game_id=${gameId}&player_number=${number}&key=${key}`)
                .then(response => response.text())
                .then(data => {
                    if(witchSelf == 0 && data == number){
                        selectCure.value = 'no';
                        selectCure.disabled = true;
                        document.getElementById('select_cure_info').style.display = 'inline';
                    }
                    document.getElementById('witch_after_check').style.display = 'block';
                    document.getElementById("witch_check_result").innerText = "死亡的是：" + data + "号玩家";
                });
        }

        const selectCure = document.getElementById('select_cure');
        const selectPoison = document.getElementById('select_poison');
        const submitButton = document.getElementById('submit_button');
        const responseText = document.getElementById('response');

        submitButton.addEventListener('click', function() {
            // 获取两个下拉框的值
            const cureValue = selectCure.value;
            const poisonValue = selectPoison.value;

            if (cureValue === '') {
                responseText.innerHTML = '请选择是否使用解药!';
            } else if (cureValue === 'yes' && poisonValue !== '') {
                responseText.innerHTML = '不能两种药同时用!';
            } else {
                responseText.innerHTML = '你的回合将在3秒内结束 请尽快回到闭眼状态';
                submitButton.disabled = true;

                const xhr = new XMLHttpRequest();
                xhr.open('POST', 'action.php');
                xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                xhr.send(`cure=${cureValue}&poison=${poisonValue}&name=witch_end`);
            }
        });
    </script>
</body>

</html>