<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>猎人</title>
    <style>
        body{
            font-size: 30px;
        }
        button, input, select {
            font-size: 35px;
        }
    </style>
</head>

<body>
<div id='hunter_main' style="display:none">

    <button id="hunter_check" onclick="hunterCheck()">查看开枪状态</button>
    <br><br>
    <div id="hunter_check_result"></div>
    <br><br>
    <button id="submit_button" onclick="hunterEnd()" style="display:none">确认</button>
    <p id="response" style="color:red;font-weight: bold"></p>
</div>
<script>
    const number = localStorage.getItem('playerNumber');
    const key = localStorage.getItem('playerKey');
    const gameId = localStorage.getItem('gameId');

    function refreshBoard() {
        fetch('action.php?name=get_status')
            .then(response => response.text())
            .then(data => {
                if (data == 5) {
                    document.getElementById('hunter_main').style.display = 'block';
                } else {
                    if(data > 5){
                        clearInterval(boardTimer);
                    }
                    document.getElementById('hunter_main').style.display = 'none';
                }
            });
    }

    const boardTimer = setInterval(refreshBoard, 1000); // call the function every second

    function hunterCheck() {
        fetch(`action.php?name=hunter_check&game_id=${gameId}&player_number=${number}&key=${key}`)
            .then(response => response.text())
            .then(data => {
                document.getElementById('submit_button').style.display = 'block';
                document.getElementById("hunter_check_result").innerText = "你的开枪状态是: " + data;
            });
    }

    function hunterEnd() {
        document.getElementById('response').innerHTML = '你的回合将在3秒内结束 请尽快回到闭眼状态';

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "action.php");
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.send("name=hunter_end");
    }


</script>
</body>

</html>