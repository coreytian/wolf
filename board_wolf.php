<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>狼人页面</title>
    <style>
        #chat-messages {
            height: 400px;
            width: 700px;
            border: solid 1px;
            padding: 10px 0 10px 20px;
            overflow-y: scroll;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        #lead {
            margin-top: 30px;
            margin-bottom: 15px;
        }

        #message-input {
            width: 450px;
            font-size: 40px;
            margin-bottom: 30px;
        }

        button, input, select {
            font-size: 35px;
        }

        body {
            font-size: 30px;
        }
        #chat-container{
            margin-top: 40px;
        }
        #chat-form button{
            font-size: 40px;
            margin-bottom: 6px;
        }

        /* highlight animation for input when quick text is appended */
        @keyframes inputFlash {
            0% { box-shadow: 0 0 0 rgba(255,215,0,0); }
            25% { box-shadow: 0 0 12px 4px rgba(255,215,0,0.95); }
            100% { box-shadow: 0 0 0 rgba(255,215,0,0); }
        }
        .highlight {
            animation: inputFlash 800ms ease-in-out;
            border-radius: 6px;
        }

    </style>
</head>

<body>
<?php
require_once('./common.php');
$gameData = getGameData()['role'];


?>
<div id="wolf-main" style="display: none;">
    <div id="left-panel">
        <b id="team"></b>
        <div id="lead" style="display: none;">
            <span>你是狼人领队</span>
<!--            <span>请选择要杀的号码</span>-->
            <select id="player-select">
                <option value="">请选择杀谁</option>
                <?php
                // Generate options for each player number
                foreach ($gameData as $player) {
                    $number = $player["number"];
                    echo "<option value=\"$number\">{$number}号</option>";
                }
                ?>
            </select>
            <button id="end-turn-btn">结束狼人回合</button>
        </div>

    </div>

    <div id="chat-container">

        <div id="chat-messages" style="white-space: pre-wrap;">狼人们, 请在这里商量一个好战术吧</div>
        <form id="chat-form">
            <input type="text" id="message-input">
            <button type="submit">发送聊天</button>
<!--            <button type="button" id="clear-btn">清除</button>-->
            <div>快捷输入:</div>
            <div id="quick-buttons" style="margin-top:10px; gap:8px; flex-wrap:wrap;">
                <button type="button" class="quick-btn" data-text="大家好">大家好</button>
                <button type="button" class="quick-btn" data-text="怎么玩?">怎么玩?</button>
                <button type="button" class="quick-btn" data-text="谁跳?">谁跳?</button>
                <button type="button" class="quick-btn" data-text="刀谁?">刀谁?</button>
                <br><br>
                <button type="button" class="quick-btn" data-text="我跳吧">我跳吧</button>
                <button type="button" class="quick-btn" data-text="我不跳">我不跳</button>
                <button type="button" class="quick-btn" data-text="我冲锋">我冲锋</button>
                <button type="button" class="quick-btn" data-text="我倒钩">我倒钩</button>
                <button type="button" class="quick-btn" data-text="我见机行事">我见机行事</button>
                <button type="button" class="quick-btn" data-text="我怎么玩?">我怎么玩?</button>

                <br><br>
                <button type="button" class="quick-btn" data-text="好的">好的</button>
                <button type="button" class="quick-btn" data-text="没事的">没事的</button>
                <button type="button" class="quick-btn" data-text="哈哈哈哈😆">哈哈哈</button>
                <button type="button" class="quick-btn" data-text="这把稳了">这把稳了</button>
                <button type="button" class="quick-btn" data-text="来点花板子怎么样">来点花板子</button>
                <button type="button" class="quick-btn" data-text="大家见机行事吧">大家见机行事</button>
                <button type="button" class="quick-btn" data-text="商量好了吗 那我点结束了">那我点结束了</button>
                <button type="button" class="quick-btn" data-text="加油!💪">加油!💪</button>

                <!-- add more buttons as needed -->
            </div>
        </form>
    </div>
</div>

<script>
    // 从localStorage中读取玩家号码和角色信息
    var number = localStorage.getItem('playerNumber');
    var role = localStorage.getItem('playerRole');
    var name = localStorage.getItem('playerName');
    var key = localStorage.getItem('playerKey');
    var gameId = localStorage.getItem('gameId');

    const chatForm = document.querySelector('#chat-form');
    const messageInput = document.querySelector('#message-input');
    const chatMessages = document.querySelector('#chat-messages');

    chatForm.addEventListener('submit', e => {
        e.preventDefault();

        const message = messageInput.value;

        if (message.trim() === '') {
            return;
        }

        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'action.php');
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
        xhr.send('message=' + encodeURIComponent(message) + '&name=send_wolf_chat&number=' + number);

        messageInput.value = '';
    });

    // clear button
    // document.getElementById('clear-btn').addEventListener('click', function () {
    //     messageInput.value = '';
    //     messageInput.focus();
    //     // remove any lingering highlight
    //     messageInput.classList.remove('highlight');
    // });

    let lastHeight = chatMessages.scrollHeight;

    function refreshBoard() {
        fetch(`action.php?name=wolf_message&game_id=${gameId}&player_number=${number}&key=${key}`)
            .then(response => response.json())
            .then(data => {
                if (data.status == 2) {
                    document.getElementById('wolf-main').style.display = 'block';
                    document.getElementById('team').innerHTML = data.team.message;
                    if (number == data.team.lead) {
                        document.getElementById('lead').style.display = 'block';
                    }

                    const chatMessages = document.getElementById('chat-messages');

                    // 记录当前的滚动位置
                    const isScrolledToBottom = chatMessages.scrollHeight - chatMessages.clientHeight <= chatMessages.scrollTop + 50;
                    lastHeight = chatMessages.scrollHeight;

                    chatMessages.innerHTML = data.chat;

                    if (chatMessages.scrollHeight > lastHeight || isScrolledToBottom) {
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    }

                } else if (data.status > 2) {
                    clearInterval(boardTimer);
                    document.getElementById('wolf-main').style.display = 'none';
                } else {
                    document.getElementById('wolf-main').style.display = 'none';
                }
            });
    }


    const boardTimer = setInterval(refreshBoard, 1000); // call the function every second

    document.getElementById("player-select").addEventListener("change", function () {
        // Get the selected player number and name
        var number = this.value;
        var name = "wolf_kill";

        // Send an AJAX request to action.php
        var xhr = new XMLHttpRequest();
        xhr.open("POST", "action.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.send("number=" + encodeURIComponent(number) + "&name=" + encodeURIComponent(name));
    });

    const endTurnBtn = document.getElementById("end-turn-btn");
    let hasEndTurn = false;

    endTurnBtn.addEventListener("click", () => {
        if (!hasEndTurn) {
            hasEndTurn = true;
            endTurnBtn.disabled = true;
            endTurnBtn.innerHTML = '回合即将结束';
            document.getElementById('player-select').disabled = true;

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "action.php");
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.send("name=wolf_end");
        }
    });

    document.getElementById('quick-buttons').addEventListener('click', function (e) {
        const btn = e.target.closest('.quick-btn');
        if (!btn) return;
        const text = btn.getAttribute('data-text') || '';
        const input = document.getElementById('message-input');
        if (!input) return;

        // add a separating space if needed
        if (input.value && !input.value.endsWith(' ')) {
            input.value += ' ';
        }
        input.value += text;

        // focus and put caret at the end
        input.focus();
        const len = input.value.length;
        try {
            input.setSelectionRange(len, len);
        } catch (err) {
            // ignore if not supported
        }

        // trigger highlight animation (restart if already applied)
        input.classList.remove('highlight');
        // force reflow to allow re-adding the animation class
        void input.offsetWidth;
        input.classList.add('highlight');

        // optional: remove class after animation completes (fallback)
        setTimeout(() => input.classList.remove('highlight'), 900);
    });
</script>
</body>

</html>