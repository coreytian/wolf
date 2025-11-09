<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>黑狼王</title>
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
<div id='blackwolf_main' style="display:none">

    <button id="blackwolf_check" onclick="blackwolfCheck()">查看黑狼王开枪状态</button>
    <br><br>
    <div id="blackwolf_check_result"></div>
    <br><br>
    <button id="submit_button" onclick="blackwolfEnd()" style="display:none">确认</button>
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
                if (data == 6) {
                    document.getElementById('blackwolf_main').style.display = 'block';
                } else {
                    if(data > 6){
                        clearInterval(boardTimer);
                    }
                    document.getElementById('blackwolf_main').style.display = 'none';
                }
            });
    }

    const boardTimer = setInterval(refreshBoard, 1000); // call the function every second

    function blackwolfCheck() {
        fetch(`action.php?name=blackwolf_check&game_id=${gameId}&player_number=${number}&key=${key}`)
            .then(response => response.text())
            .then(data => {
                document.getElementById('submit_button').style.display = 'block';
                document.getElementById("blackwolf_check_result").innerText = "你的开枪状态是: " + data;
            });
    }

    function blackwolfEnd() {
        document.getElementById('response').innerHTML = '你的回合将在3秒内结束 请尽快回到闭眼状态';

        const xhr = new XMLHttpRequest();
        xhr.open("POST", "action.php");
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xhr.send("name=blackwolf_end");
    }


</script>
</body>

</html>