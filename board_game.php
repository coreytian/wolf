<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
          integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
          crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <title>狼人杀游戏页面</title>
    <style>

        @media screen and (min-width: 992px) {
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
            font-size: 30px;
            color: #555;

        }

        .container {
            max-width: 1000px;
            min-height: 1600px;
            margin: 0 auto;
            padding: 0;
            background-color: #FFFFFF;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
            border-radius: 10px;

            /*background-repeat: no-repeat;*/
            /*background-size: contain;*/
            /*background-color: rgba(255, 255, 255, 0.5);*/
            /*background-image: url("./p1.jpg");*/
        }


        #top-bar {
            padding: 40px 30px 0;
            /*border-bottom: #00688b3d;*/
            /*border-bottom-style: solid;*/
            height: 100px;
            background: #ddd;
        }

        #quit {
            float: right;
            /*margin: 10px 30px 10px 10px;*/
        }

        #menu-modal {
            float: left;
        }

        #game-roles {
            font-size: 25px;
            color: #008CBA;
            padding-top: 10px;
        }

        #player-bar {
            padding: 5px 30px 30px;
            background: #ddd;
        }


        #player-info {
            clear: both;
            font-size: 45px;
            margin: 0 0 10px;
        }

        #show-role {
            font-size: 40px;
            margin: 0 30px;
        }

        #player-info-role {
            /*opacity: 100;*/

        }

        .animate-load {
            animation: flash 1s 1s ease-in-out;
        }

        .animate {
            animation: fadeIn 4s, flash 1s 0.5s ease-in-out, flash 1s 2s ease-in-out;
        }

        @keyframes fadeIn {
            0% {
                opacity: 1;
            }
            70% {
                opacity: 1;
            }
            100% {
                opacity: 0;
            }
        }

        @keyframes flash {
            0% {
                opacity: 1;
            }
            50% {
                opacity: 0.3;
            }
            100% {
                opacity: 1;
            }
        }

        #jobs {
            font-size: 23px;
            font-weight: bold;
            color: #4CAF50;
            padding-left: 10px;
            padding-bottom: 5px;
        }


        #in-game-players {
            display: flex;
            flex-wrap: wrap;
            font-size: 23px;
        }

        .player-box {
            color: #555;
            flex: 1 0 18%;
            max-width: 20%;
            min-width: 140px;
            height:46px;
            /*margin-bottom: 10px;*/
            /* background-color: #00000026; */
            border: 2px solid #ddd;
            border-radius: 50px;
            padding: 3px 8px 3px 6px;
            /*margin-right: 18px;*/
            box-sizing: border-box;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            /* text-align: center; */
        }

        .player-box .fa-stack {
            width: 1em;
            height: 2em;
            line-height: 2em;
        }

        .player-box i {
            font-size: 1em;
        }

        .player-box-number {
            margin-right: 3px;
        }

        .player-box-name {
            left: 58px;
        }

        .player-box span:first-child {
        }

        #message-bar {
            padding: 60px 30px 30px;
        }

        #time {
            /*text-align: center;*/
            /* margin-right: 50px; */
            font-size: 40px;
        }

        #message {
            padding: 15px 30px 10px;
            text-align: center;
            font-size: 90px;
            font-weight: bold;
        }

        #board {
            text-align: center;
            padding-left: 40px;
        }

        #board-2 {
            display: none;
            min-height: 160px;
            font-size: 25pt;
            font-weight: bold;
            text-align: center;
            color: #fff;
            background: #008CBA;
            align-items: center;    /* 垂直居中 */
            justify-content: center;/* 水平居中（可选） */
        }

        #board-host {
            display: none;
            min-height: 160px;
            font-size: 25pt;
            font-weight: bold;
            text-align: center;
            color: #fff;
            background: #008CBA;
            align-items: center;    /* 垂直居中 */
            justify-content: center;/* 水平居中（可选） */
        }

        #musicSelector{
            font-size: 25pt;
            font-weight: bold;
        }

        .breathing-text {
            background: linear-gradient(to right, #00f910, #004cff);
            /*background-clip: text;*/
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation-name: breathing;
            animation-duration: 3s;
            animation-timing-function: ease-in-out;
            animation-iteration-count: infinite;
        }

        @keyframes breathing {
            0% {
                opacity: 0.3;
            }
            50% {
                opacity: 1;
            }
            100% {
                opacity: 0.3;
            }
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 5px;
            border: transparent;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            text-decoration: none;
            font-size: 24px;
            margin-right: 20px;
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




        #open-modal {
            float:left;
        }
        /* 隐藏 modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.4);
        }

        /* modal 内容框 */
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border-radius: 20px;
            border: 10px solid #888;
            width: 100%;
            max-width: 700px;
            min-height: 500px;
            position: relative;
            z-index: 999;
        }

        .modal-content button{
            font-size: 50px;
            width: 350px;
            margin-right: 80px;
            margin-bottom: 30px;
            border: transparent;
        }
        .modal-button-list {
            margin-top: 60px;
            display: flex;
            flex-wrap: wrap;              /* 多行按钮自动换行 */
            justify-content: center;      /* 水平居中 */
            align-items: center;          /* 垂直居中 */
            gap: 30px 80px;               /* 按钮之间的间距（上下30px，左右80px） */
        }

        /* 关闭按钮 */
        .close {
            position: absolute;
            top: 10px;
            right: 35px;
            font-size: 98px;
            font-weight: bold;
            color: #666;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .close:hover {
            color: #ff4d4f;
            transform: scale(1.2);
        }

        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .blink-animation {
            animation: blink 1s infinite;
        }

        /* 菜单按钮 ≡ */
        #open-modal::before {
            content: "\2630"; /* Unicode 三条横线（汉堡菜单） */
        }

    </style>
</head>
<?php
require_once('./common.php');
$gameData = getGameData();
if (empty($gameData['role'])) {
    echo "还没有游戏建立";
    exit;
}
$gameId = $gameData['id'];
$roleData = $gameData['role'];

// 统计每个角色的数量
$roleCounts = array();
$inGamePlayer = '';
$index = 1;
$jobs = '';
foreach ($roleData as $player) {
    $role = $player["role"];
    if (isset($roleCounts[$role])) {
        $roleCounts[$role]++;
    } else {
        $roleCounts[$role] = 1;
    }
    $inGamePlayer .= '<div class="player-box"><span class="fa-stack fa-1x">
  <i class="fas fa-user fa-stack-1x "></i>
  <span class="fa-stack-1x" style="color: #000;left:24px">' . $index . '</span><span class="player-box-name fa-stack-1x" id="player-box-' . $index . '"></span></span></div>';

    if($player["job"]){
        $jobs .= $player["job"] . ': ' . $player["number"] . '号 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
    }

//</span><span class="player-box-number">' . $index . '号 </span><span class="player-box-name" id="player-box-' . $index . '"></span></div>';
    $index++;
}
?>

<body>
<div class="container">
    <div id="top-bar">
        <a href="./" target="_self" class="btn primary-btn" id="quit">退出</a>
        <!--        <a href="./" target="_self" class="btn primary-btn" id="quit"><i class="fa-solid fa-arrow-right-from-bracket"></i> 退出</a>-->
<!--        <a href="./" class="btn primary-btn" id="check-death" style="">公布死者</a>-->
        <a id="open-modal" class="btn primary-btn"></a>


        <div id="game-roles">
            <?php
            echo "游戏配置: ";
            foreach ($roleCounts as $role => $count) {
                echo "$role&times;$count ";
            }
            ?>
        </div>
        <div id="menu-modal" class="modal">
            <div class="modal-content">
                <span class="close">×</span>
                <div class="modal-button-list">
                    <button class="btn" id="check-death">公布死者</button>
                    <button class="btn" id="random-pick">随机发言顺序</button>
                    <button class="btn" id="random-direction">随机左右</button>
<!--                    <button class="btn">查看全部信息</button>-->
<!--                    <button class="btn">刷新游戏</button>-->
                </div>

            </div>
        </div>
    </div>
    <div id="player-bar">
        <div id="player-info"></div>
        <div id="jobs"><?php echo $jobs; ?></div>
        <div id="in-game-players"><?php echo $inGamePlayer; ?></div>
    </div>
    <div id="board-2"></div>
    <div id="board-host">
        你是主持人,负责安排上警,投票计票,发言顺序,查看死者等工作
    </div>


    <div id="message-bar">
        <div id="time"></div>
        <div id="message" class="breathing-text"></div>
    </div>

    <div id="board"></div>

    <div id="popup" style="display:none;">
        <div id="overlay" style="
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
  ">
            <div id="popupBox" style="
      background: linear-gradient(135deg, #ffffff, #f5f7fa);
      padding: 25px 35px;
      border-radius: 15px;
      text-align: center;
      max-width: 620px;
    ">
                <h3 style="font-size:35pt;margin-top: 0; color: #333;">🎉你被选为本局主持人<br>现在请调高手机音量, 点击下方按钮来启动游戏语音</h3>
                <button id="unlock-play" style="
        background-color: #007bff;
        color: white;
        border: none;
        padding: 20px 40px;
        border-radius: 18px;
        cursor: pointer;
        font-size: 45px;
      ">▶️ 播放并启动语音</button><br><br>

                <audio id="audio1" src="audio_unlock.mp3"></audio>
                <audio id="audio2" src="audio_wolfend.mp3"></audio>

<!--                <label style="display:block;margin-top:15px;color:#444;font-size:30px;">-->
<!--                    <input type="checkbox" id="confirmCheck" style="margin-right:20px;  transform: scale(2.5);">  是的,我已经播放了语音-->
<!--                </label>-->

                <div style="margin-top:15px;">
                    <button id="okBtn" style="
                    display: none;
          background-color: #4CAF50;
          color: white;
          border: none;
          padding: 18px 24px;
          border-radius: 18px;
          cursor: pointer;
          font-size: 45px;
          margin-bottom: 70px;
        " class="blink-animation">确认已播放语音, 请点此按钮</button>

                    <button id="disableAudioBtn" style="
          background-color: #ccc;
          color: #333;
          border: none;
          padding: 8px 20px;
          border-radius: 8px;
          cursor: pointer;
          margin-left: 10px;
          font-size: 35px;
        ">不使用语音</button>
                </div>
            </div>
        </div>
    </div>
<script>
    // 从localStorage中读取玩家号码和角色信息
    var number = localStorage.getItem('playerNumber');
    var role = localStorage.getItem('playerRole');
    var info = localStorage.getItem('playerInfo') || '';
    var name = localStorage.getItem('playerName');
    var key = localStorage.getItem('playerKey');
    var gameId = localStorage.getItem('gameId');
    var job = localStorage.getItem('playerJob');
    var totalNumber = <?php echo count($gameData['role']) ?>;
    const wolfRoles = ['狼人', '狼美人', '白狼王', '黑狼王'];


    // 语音控制, 只对主持人有效
    const audio = document.getElementById("audio1");
    const audio2 = document.getElementById("audio2");
    let audioHasPlayed = false; // ✅ 控制只播放一次
    let audioUnlocked = false;


    // 将玩家号码和角色信息显示在页面上
    if (number && role && key && gameId) {
        //document.getElementById('player-info').innerHTML = `${number}号 ${name}` + `<span id="player-info-role" class="animate-load">【${role}】</span>`;
         document.getElementById('player-info').innerHTML = `${number}号 ${name}` + `<button  id="show-role"  class="blink-animation btn">查看身份</button> <span id="player-info-role"  style="display: none;"><strong>【${role}】${info}</strong>(3秒后隐藏)</span>`;
    } else {
        document.getElementById('player-info').innerHTML = '你还没有选号码，请退出';
    }


    const showRoleButton = document.getElementById('show-role');
    const playerInfoRole = document.getElementById('player-info-role');


    showRoleButton.addEventListener('click',  (event) => {
        event.preventDefault();

        // 每次点击时都重新读取 localStorage 中的角色信息
        const role = localStorage.getItem('playerRole');
        const info = localStorage.getItem('playerInfo') || '';

        // 显示角色信息
        playerInfoRole.innerHTML = `<strong>【${role}】${info}</strong>(3秒后隐藏)`;
        playerInfoRole.style.display = 'inline'; // 或者 'block', 具体取决于你的布局需求

        // 延迟3秒后隐藏角色信息
        setTimeout(function() {
            playerInfoRole.style.display = 'none';
        }, 3000);
        // 移除闪烁动画类
        showRoleButton.classList.remove('blink-animation');
    });

    // document.querySelector('#show-role').addEventListener('click', (event) => {
    //     event.preventDefault();
    //     const myDiv = document.getElementById("player-info-role");
    //     myDiv.classList.remove("animate");
    //     void myDiv.offsetWidth; // 强制重新渲染
    //     myDiv.classList.add("animate");
    // });

    function getMessage() {
 //       console.log('getMessage called', new Date().toLocaleTimeString());
        fetch(`action.php?name=game_data&game_id=${gameId}&player_number=${number}&key=${key}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    document.getElementById('player-info').innerHTML = data.error;
                    clearInterval(gameDataTimer);
                    const confirmed = window.confirm(data.error);
                    if (confirmed) {
                        window.location.href = "./";
                    }
                    return;
                }

                document.getElementById('message').innerHTML = data.message;
                document.getElementById('time').innerHTML = data.time;


                if (job == '主持人' && data.status > 2 && audioUnlocked && !audioHasPlayed) {
                    audioHasPlayed = true; // ✅ 播放标记
                    audio2.currentTime = 0;
                    audio2.play()
                        .then(() => console.log("🔊 已播放语音"))
                        .catch(err => console.warn("播放失败:", err));
                }

                const playerBar = document.getElementById("player-bar");
             /*   if (wolfRoles.includes(role)) {
                    if (data.status === 2) {
                        if (playerBar.style.display !== 'none') {
                            document.getElementById('message').classList.remove("breathing-text");
                            playerBar.style.display = 'none';
                        }
                    } else {
                        if (playerBar.style.display === 'none') {
                            document.getElementById('message').classList.add("breathing-text");
                            playerBar.style.display = 'block';
                        }
                    }
                }*/


                if (data.status == 6) {
                    const element = document.getElementById("wolf-board-iframe");
                    if (element) {
                        element.remove();
                    }
                }

                if (data.status == 99) {
                    const element = document.getElementById("check-death");
                    if (element.style.display == 'none') {
                        element.style.display = 'block';
                    }
                }

                // document.getElementById('in-game-players').innerHTML = data.players;


                data.players.forEach(item => {
                    document.getElementById('player-box-' + item.number).innerHTML = item.name;
                });




            })
            .catch(error => console.error(error));
    }

    // const
    document.getElementById('check-death').addEventListener('click', (event) => {
        // 取消默认行为
        event.preventDefault();

        // 弹出对话框获取密码
        const password = prompt('警长竞选结束才能公布死者. 确定请输入密码');

        if (password !== null) {
            fetch('./action.php?name=check_death&password=' + password)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert('密码错误');
                        return;
                    }
                    if (data.message) {
                        window.alert(data.message);
                    }
                })
        }

    });

    // const
    document.getElementById('random-pick').addEventListener('click', (event) => {
        // 取消默认行为
        event.preventDefault();

        const button = event.target; // 当前按钮
        var used = localStorage.getItem('randomPick');
        if (used) {
            button.textContent = "已使用";
            return;
        }

        const total =  totalNumber;

        // 弹出确认框
        const confirmed = confirm(`确定要随机选择发言顺序?每人每局限用一次`);
        if (!confirmed) return; // 如果点“取消”，直接退出

        // 生成随机号码（1 ~ total）
        const num = Math.floor(Math.random() * total) + 1;

        // 随机选择“往大”或“往小”
        const direction = Math.random() < 0.5 ? "往大" : "往小";

        // 弹出结果
        alert(`随机号码：${num}\n方向：${direction}`);
        localStorage.setItem("randomPick", '1');
        button.textContent = "已使用";
    });

    document.getElementById('random-direction').addEventListener('click', (event) => {
        // 取消默认行为
        event.preventDefault();

        const button = event.target; // 当前按钮
        var used = localStorage.getItem('randomDirection');
        if (used) {
            button.textContent = "已使用";
            return;
        }

        // 弹出确认框
        const confirmed = confirm(`确定要随机选择左右?每人每局限用一次`);
        if (!confirmed) return; // 如果点“取消”，直接退出

        // 随机选择“往大”或“往小”
        const direction = Math.random() < 0.5 ? "左" : "右";

        // 弹出结果
        alert(`随机方向：${direction}`);
        localStorage.setItem("randomDirection", '1');
        button.textContent = "已使用";
    });


    // 获取 modal 元素和按钮元素
    var modal = document.getElementById("menu-modal");
    var btn = document.getElementById("open-modal");

    // 获取关闭按钮元素
    var closeBtn = document.getElementsByClassName("close")[0];

    //点击按钮时打开 modal
    btn.onclick = function() {
        modal.style.display = "block";
    }

    //点击关闭按钮或在 modal 外点击时关闭 modal
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    //点击关闭按钮时关闭 modal
    closeBtn.onclick = function() {
        modal.style.display = "none";
    }


    // 每隔1秒刷新
    const gameDataTimer = setInterval(getMessage, 1000);

    if (wolfRoles.includes(role)) {
        const iframe = document.createElement('iframe');
        iframe.id = 'wolf-board-iframe';
        iframe.setAttribute('src', 'board_wolf.php');
        iframe.setAttribute('width', '800');
        iframe.setAttribute('height', '1100');
        iframe.style.border = "none";

        // 将 iframe 添加到 board div 下面
        document.getElementById('board').appendChild(iframe);
    }
    if (role == "预言家") {
        const iframe = document.createElement('iframe');
        iframe.setAttribute('src', 'board_yyj.php');
        iframe.setAttribute('width', '800');
        iframe.setAttribute('height', '800');
        iframe.style.border = "none";

        // 将 iframe 添加到 board div 下面
        document.getElementById('board').appendChild(iframe);
    }

    if (role == "女巫") {
        const iframe = document.createElement('iframe');
        iframe.setAttribute('src', 'board_witch.php');
        iframe.setAttribute('width', '800');
        iframe.setAttribute('height', '1000');
        iframe.style.border = "none";

        // 将 iframe 添加到 board div 下面
        document.getElementById('board').appendChild(iframe);
    }

    if (role == "猎人") {
        const iframe = document.createElement('iframe');
        iframe.setAttribute('src', 'board_hunter.php');
        iframe.setAttribute('width', '800');
        iframe.setAttribute('height', '800');
        iframe.style.border = "none";

        // 将 iframe 添加到 board div 下面
        document.getElementById('board').appendChild(iframe);
    }

    if (role == "黑狼王") {
        const iframe = document.createElement('iframe');
        iframe.setAttribute('src', 'board_blackwolf.php');
        iframe.setAttribute('width', '800');
        iframe.setAttribute('height', '800');
        iframe.style.border = "none";

        // 将 iframe 添加到 board div 下面
        document.getElementById('board').appendChild(iframe);
    }

    if (role == "混子") {
        const iframe = document.createElement('iframe');
        iframe.setAttribute('src', 'board_hunzi.php');
        iframe.setAttribute('width', '800');
        iframe.setAttribute('height', '800');
        iframe.style.border = "none";

        // 将 iframe 添加到 board div 下面
        document.getElementById('board').appendChild(iframe);
    }

    if (job == '音响师') {
        const board = document.getElementById("board-2");
        board.style.display = "flex"; // 显示区域

        // 音乐选项与对应 YouTube 视频
        playlist = {
            "👻狼人杀音乐 - 恐怖": "https://www.youtube.com/embed/mUgTC3slTMs?autoplay=1&loop=1&playlist=mUgTC3slTMs",
            "🕵️‍♂️狼人杀音乐 - 悬疑": "https://www.youtube.com/embed/D1PH_Y8Xn4g?autoplay=1&loop=1&playlist=D1PH_Y8Xn4g",
            "👽狼人杀音乐 - 诡异": "https://www.youtube.com/embed/11tafy4pAm0?autoplay=1&loop=1&playlist=11tafy4pAm0",
            "名侦探柯南 主题曲": "https://www.youtube.com/embed/FjFU9QHdx1g?autoplay=1&loop=1&playlist=FjFU9QHdx1g",
            "剧本杀 轻音乐": "https://www.youtube.com/embed/X6Zp1itEBWM?autoplay=1&loop=1&playlist=X6Zp1itEBWM",
            "🍄超级马里奥": "https://www.youtube.com/embed/_9bB7r0M9kg?autoplay=1&loop=1&playlist=_9bB7r0M9kg",
            "三国杀 背景音乐": "https://www.youtube.com/embed/_hBLbqRoQK0?autoplay=1&loop=1&playlist=_hBLbqRoQK0",
            "夜的第七章 周杰伦": "https://www.youtube.com/embed/vWcbCFKcUhs?autoplay=1&loop=1&playlist=vWcbCFKcUhs",
            "K-POP DEMON HUNTERS": "https://www.youtube.com/embed/JaM-fXm3DTA?autoplay=1&loop=1&playlist=JaM-fXm3DTA",
            "凤凰传奇": "https://www.youtube.com/embed/gViZfCKQ1Kw?autoplay=1&loop=1&playlist=gViZfCKQ1Kw",
            "粤语歌": "https://www.youtube.com/embed/yvqOmCmfpYc?autoplay=1&loop=1&playlist=yvqOmCmfpYc",
            "Taylor Swift - Shake It Off": "https://www.youtube.com/embed/nfWlot6h_JM?autoplay=1&loop=1&playlist=nfWlot6h_JM",
            "Baby Shark Doo Doo Doo": "https://www.youtube.com/embed/4bMOTTJqGgM?autoplay=1&loop=1&playlist=4bMOTTJqGgM",
            "抖音神曲2025": "https://www.youtube.com/embed/Q8HIEVVFHx8?autoplay=1&loop=1&playlist=Q8HIEVVFHx8",
            "TikTok Songs 2025": "https://www.youtube.com/embed/Kz2llY-pnbE?autoplay=1&loop=1&playlist=Kz2llY-pnbE",
            "Shakira - Zootopia 2": "https://www.youtube.com/embed/Xry6B0I3pT8?autoplay=1&loop=1&playlist=Xry6B0I3pT8",
            "🎄圣诞歌曲": "https://www.youtube.com/embed/dfTCObc5BuE?autoplay=1&loop=1&playlist=dfTCObc5BuE",
            "😀纯音乐 - Happy": "https://www.youtube.com/embed/I35paFqFOPk?autoplay=1&loop=1&playlist=I35paFqFOPk",
            "纯音乐 - 欢乐": "https://www.youtube.com/embed/mmqS75jUhW8?autoplay=1&loop=1&playlist=mmqS75jUhW8",
            "运动音乐": "https://www.youtube.com/embed/tJYLSNYGM7I?autoplay=1&loop=1&playlist=tJYLSNYGM7I",
            "🧸纯音乐 - 儿童游戏": "https://www.youtube.com/embed/XcnqrAz9YM4?autoplay=1&loop=1&playlist=XcnqrAz9YM4",
            "音乐 重金属": "https://www.youtube.com/embed/eh87FoETejw?autoplay=1&loop=1&playlist=eh87FoETejw",
            "世界古典音乐钢琴": "https://www.youtube.com/embed/YP2Yta2wFIM?autoplay=1&loop=1&playlist=YP2Yta2wFIM",
            "中国古典音乐": "https://www.youtube.com/embed/4JZMqUDZdZw?autoplay=1&loop=1&playlist=4JZMqUDZdZw",
            "90年代经典老歌": "https://www.youtube.com/embed/ZlaoDL_7VNc?autoplay=1&loop=1&playlist=ZlaoDL_7VNc",
            "Chill Music": "https://www.youtube.com/embed/IuzD5J87QFc?autoplay=1&loop=1&playlist=IuzD5J87QFc",
        };

        const keys = Object.keys(playlist);

        // 洗牌打乱顺序（直接写在这里）
        for (let i = keys.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [keys[i], keys[j]] = [keys[j], keys[i]];
        }

        // 按打乱后的顺序生成新的 playlist 对象
        const shuffledPlaylist = {};
        keys.forEach(k => shuffledPlaylist[k] = playlist[k]);

        // 用 shuffledPlaylist 替代 playlist
        playlist = shuffledPlaylist;


        // 获取所有视频地址
        const videoList = Object.values(playlist);

        // 随机选一个视频作为默认播放
        const randomIndex = Math.floor(Math.random() * videoList.length);
        const defaultVideo = videoList[randomIndex];

        // 生成下拉菜单 HTML
        let optionsHTML = '<option value="">🎵 请选择你的音乐 🎶</option>';
        optionsHTML += '<option value="random">🎲 随机播放</option>';
        for (let name in playlist) {
            optionsHTML += `<option value="${playlist[name]}">${name}</option>`;
        }

        // 插入说明文字和播放器
        board.innerHTML = `
  <div style="
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 20px;
  ">
    <!-- 左侧区域 -->
    <div style="
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 120px;
      padding-top: 15px;
    ">
      <p style="margin: 0 0 10px 0;">你是本局音响师 🎧 负责每晚播放音乐 → </p>
      <select id="musicSelector">
        ${optionsHTML}
      </select>
    </div>

    <!-- 右侧播放器 -->
    <div id="videoContainer">
      <iframe width="240" height="160"
        src="${defaultVideo}"
        title="YouTube video player"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen>
      </iframe>
    </div>
  </div>
`;

        // 监听下拉变化
        document.getElementById("musicSelector").addEventListener("change", function() {
            const value = this.value;
            const container = document.getElementById("videoContainer");
            let videoURL = "";

            if (value === "random") {
                const randomVideo = videoList[Math.floor(Math.random() * videoList.length)];
                videoURL = `${randomVideo}`;
            } else if (value) {
                videoURL = `${value}`;
            }

            if (videoURL) {
                container.innerHTML = `
          <iframe width="240" height="160"
            src="${videoURL}"
            title="YouTube video player"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
          </iframe>
        `;
            } else {
                container.innerHTML = "";
            }
        });
    }

    if (job == '主持人') {


        var board = document.getElementById("board-host");
        board.style.display = "flex";
        const popup = document.getElementById('popup');
        const okBtn = document.getElementById('okBtn');
        // const check = document.getElementById('confirmCheck');
        const unlockPlayButton = document.getElementById('unlock-play');
        const disableAudioBtn = document.getElementById('disableAudioBtn');

        // 显示弹窗
        popup.style.display = 'block';
        document.body.style.overflow = 'hidden'; // 禁止滚动或交互

        // 玩家点击后解锁播放权限
        unlockPlayButton.addEventListener('click', () => {
            audio2.play().then(() => {
                setTimeout(() => {
                    audioUnlocked = true;
                    console.log("🎯 已等待 10 秒，音频已解锁，可在 AJAX 回调中自动播放。");
                }, 10000);
                okBtn.style.display='inline';
                // if (check) {
                //     check.checked = true;
                //     // 如果确定按钮是根据勾选状态启用的，也可以自动触发事件
                //     check.dispatchEvent(new Event("change"));
                // }

            }).catch(err => console.warn("音频未能解锁：", err));
        });

        // 监听checkbox状态
        // check.addEventListener('change', () => {
        //     okBtn.disabled = !check.checked;
        // });

        // 点击确定关闭弹窗
        okBtn.addEventListener('click', () => {
            popup.style.display = 'none';
            document.body.style.overflow = ''; // 恢复滚动
        });

        // ✅ 点击 “不使用语音” 按钮
        disableAudioBtn.addEventListener('click', () => {
            audioUnlocked = false;
            console.log("🔇 用户选择不使用语音。");
            popup.style.display = 'none';
            document.body.style.overflow = ''; // 恢复滚动
        });
    }
</script>
</body>

</html>