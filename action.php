<?php
require_once('./common.php');

if (!in_array($_REQUEST['name'], ACTION_NO_LOG)) {
    writeLog($_REQUEST['name']);
}


if ($_REQUEST['name'] == 'create_game') {
    $data = [];
    $gameData = getGameData();
    if (empty($_REQUEST['password']) || $_REQUEST['password'] != GAME_PW) {
        $data['error'] = 'incorrect password';
        returnJson($data);
    }

    clear_data();
    create_game();

    $data['success'] = 1;
    returnJson($data);
}

if ($_REQUEST['name'] == 'clear_data') {

    clear_data();

    echo "游戏数据清空， 请新建游戏";
    echo '<br><br><a href="./" target="_self">主菜单</a><br><br><a href="./admin.php" target="_self">控制台</a>';
}


if ($_REQUEST['name'] == 'start_game') {
    updateStatus(1);
    echo "游戏开始， 进入黑夜";
    echo '<br><br><a href="./" target="_self">主菜单</a><br><br><a href="./admin.php" target="_self">控制台</a>';
}

if ($_REQUEST['name'] == 'get_status') {
    echo getStatusNumber();
}

if ($_REQUEST['name'] == 'pick_number') {
    $number = $_REQUEST['number'];
    $name = $_REQUEST['player_name'];

    $client_ip = getIP();

    $gameData = getGameData();

    foreach ($gameData['role'] as &$item) {
        if ($item['number'] == $number) {
            if ($item['name'] === '') {
                $role = $item['role'];
                $job = $item['job'];
                $item['name'] = $name;
                $item['ip'] = $client_ip;
                $key = uniqid($number . '_');
                $item['key'] = $key;

                saveGameData($gameData);
                returnJson(['role' => $role, 'gameId' => $gameData['id'], 'key' => $key, 'job' => $job]);
            } else {
                returnJson(['error' => $number . '号已经被人选定']);
            }
            break;
        }
    }
}

if ($_REQUEST['name'] == 'game_data') {
    $data = [];
    $gameData = getGameData();
    checkPlayer($gameData, $data);

    $playerIndex = $_REQUEST['player_number'] - 1;
    //检查第一次进入游戏
    if ($gameData['role'][$playerIndex]['in-game'] != 1) {
        $gameData['role'][$playerIndex]['in-game'] = 1;
        saveGameData($gameData);
    }

    $inGame = array_filter($gameData['role'], function ($role) {
        return ($role['in-game'] == 1);
    });

//    $data['players'] = array_reduce($inGame, function ($carry, $item) {
//        $carry .= $item['number'] . '号:' . $item['name'] . ' ';
//        return $carry;
//    }, '');

    $data['players'] = array_map(function($item){
        return ['number' =>  $item['number'], 'name' => $item['name'], 'job' => $item['job']];
    }, $gameData['role'] );

    //检查所有玩家是否进游戏
    if ($gameData['status-now']['status'] == 0) {
        if (count($inGame) == count($gameData['role'])) {
            $gameData = updateStatus(1);
        }
    }

    $data['status'] = $gameData['status-now']['status'];
    $data['message'] = messageAll($gameData);
    $data['time'] = date('H:i:s');
    returnJson($data);
}

if ($_REQUEST['name'] == 'wolf_message') {
    $data = [];
    $gameData = getGameData();
    checkPlayer($gameData, $data, WOLF_ROLES);

    $playerIndex = $_REQUEST['player_number'] - 1;

    $roleData = getGameData()['role'];

    $wolves = [];
    $message = '本局狼人:';
    foreach ($roleData as $item) {
        if (in_array($item['role'], WOLF_ROLES)) {
            $wolves[] = $item['number'];
            $message .= $item['number'] . '号(' . $item['name'] . ') ';
        }
    }

    $wolfCount = count($wolves);

    // 将字符串转换为哈希值
    $hash = md5($gameData['id']);
    // 取哈希值的一部分作为随机数的种子
    $seed = hexdec(substr($hash, 0, 8));
    // 设置随机数种子
    mt_srand($seed);

    $random = mt_rand(0, $wolfCount - 1);
    $lead = $wolves[$random];

    $status = $gameData['status-now']['status'];

    $response = [
        'status' => $status,
        'team' => ['data' => $wolves, 'lead' => $lead, 'message' => $message . '  领队:' . $lead],
        'chat' => file_get_contents(CHAT_FILE)
    ];

    returnJson($response);
}


if ($_REQUEST['name'] == 'wolf_kill') {
    $gameData = getGameData();

    $gameData['action']['kill'] = $_REQUEST['number'];
    saveGameData($gameData);

    foreach ($gameData['role'] as $role) {
        if ($role['number'] == $_REQUEST['number']) {
            $name = $role['name'];
        }
    }

    $message = '<b>* 🗡️ 领队选择杀 ' . $_REQUEST['number'] . '号 ' . $name  . '。</b>';
    writeChat($message);
}

if ($_REQUEST['name'] == 'send_wolf_chat') {
    $message = $_REQUEST['number'] . '号 :   ' . $_REQUEST['message'];
    writeChat($message);
}


if ($_REQUEST['name'] == 'wolf_end') {
    $message = '<b style="color:red;">* 领队结束狼人回合，请尽快进入闭眼状态</b>';
    writeChat($message);
    sleep(8);
    updateStatus(nextStep(2));
}

if ($_REQUEST['name'] == 'yyj_check') {
    $data = [];
    $gameData = getGameData();
    checkPlayer($gameData, $data, ['预言家']);

    if (!empty($gameData['action']['yyj_number'])) {
        errorLog('预言家验人信息已存在');
        $data['role'] = '出错了';
        returnJson($data);
    }

    foreach ($gameData['role'] as $role) {
        if ($role['number'] == $_REQUEST['number']) {
            if (in_array($role['role'], WOLF_ROLES)) {
                $data['role'] = '狼人';
            } else {
                $data['role'] = '好人';
            }
            $gameData['action']['yyj_number'] = $_REQUEST['number'];
            $gameData['action']['yyj_role'] = $data['role'];
            saveGameData($gameData);
            returnJson($data);
        }
    }
}

if ($_REQUEST['name'] == 'yyj_end') {
    sleep(3);
    updateStatus(nextStep(3));
}

if ($_REQUEST['name'] == 'witch_check') {
    $data = [];
    $gameData = getGameData();
    checkPlayer($gameData, $data, ['女巫']);

    echo $gameData['action']['kill'];
}

if ($_REQUEST['name'] == 'witch_end') {
    $gameData = getGameData();
    $gameData['action']['witch_cure'] = $_REQUEST['cure'];
    $gameData['action']['witch_poison'] = $_REQUEST['poison'];
    saveGameData($gameData);
    //sortActionFile();

    sleep(3);
    updateStatus(nextStep(4));
}

if ($_REQUEST['name'] == 'hunter_check') {
    $data = [];
    $gameData = getGameData();
    checkPlayer($gameData, $data, ['猎人']);

    $actionData = $gameData['action'];

    foreach ($gameData['role'] as $item) {
        if ($item['role'] == '猎人') {
            $number = $item['number'];
            break;
        }
    }

    if (!isset($number)) {
        echo "本局没有猎人";
        exit();
    }

    if (!empty($actionData['witch_poison']) && $number == $actionData['witch_poison']) {
        echo "不能开枪";
        exit();
    }

    echo "可以开枪";
}

if ($_REQUEST['name'] == 'hunter_end') {
    sleep(3);
    updateStatus(nextStep(5));
}

if ($_REQUEST['name'] == 'blackwolf_check') {
    $data = [];
    $gameData = getGameData();
    checkPlayer($gameData, $data, ['黑狼王']);

    $actionData = $gameData['action'];

    foreach ($gameData['role'] as $item) {
        if ($item['role'] == '黑狼王') {
            $number = $item['number'];
            break;
        }
    }

    if (!isset($number)) {
        echo "本局没有黑狼王";
        exit();
    }

    if (!empty($actionData['witch_poison']) && $number == $actionData['witch_poison']) {
        echo "不能开枪带人";
        exit();
    }

    echo "可以开枪带人";
}

if ($_REQUEST['name'] == 'blackwolf_end') {
    sleep(3);
    updateStatus(nextStep(6));
}

if ($_REQUEST['name'] == 'hunzi_end') {
    $gameData = getGameData();
    $gameData['action']['hunzi_model'] = $_REQUEST['model'];
    saveGameData($gameData);

    sleep(3);
    updateStatus(nextStep(7));
}

if ($_REQUEST['name'] == 'check_death') {
    $data = [];
    $gameData = getGameData();
    if (empty($_REQUEST['password']) || $_REQUEST['password'] != GAME_PW) {
        $data['error'] = 'incorrect password';
        returnJson($data);
    }

    $status = getStatusNumber();

    if ($status >= 99) {
        $data['message'] = deathMessage($gameData);

        //已经公布过了就不再更新status
        if (getStatusNumber() == 99) {
            updateStatus(101);
        }
    }
    returnJson($data);
}

if ($_REQUEST['name'] == 'god') {
    $data = [];
    $gameData = getGameData();
    if (empty($_REQUEST['password']) || $_REQUEST['password'] != SUPER_PW) {
        $data['error'] = 'incorrect password';
        returnJson($data);
    }

    $roleData = [];
    foreach ($gameData['role'] as $item) {
        if (isset($roleData[$item['role']])) {
            $roleData[$item['role']][] = $item['number'];
        } else {
            $roleData[$item['role']] = [$item['number']];
        }
    }

    $roleString = '';
    foreach ($roleData as $role => $numbers) {
        $roleString .= $role . ': ' . implode(', ', $numbers) . '<br>';
    }

    echo '<h3>身份信息</h3>';
    echo $roleString;

    $actionData = getGameData()['action'];
    echo '<br>';
    echo '<h3>第一晚信息</h3>';
    if (!empty($actionData['kill'])) {
        echo '狼人杀了: ' . $actionData['kill'] . '<br>';
    }
    if (!empty($actionData['yyj_number'])) {
        echo '预言家验了: ' . $actionData['yyj_number'] . '号 ' . $actionData['yyj_role'] . '<br>';
    }

    if (!empty($actionData['witch_cure'])) {
        echo '女巫是否用解药: ' . $actionData['witch_cure'] . '<br>';
    }

    if (!empty($actionData['witch_poison'])) {
        echo '女巫用了毒药: ' . $actionData['witch_poison'] . '号 ' . '<br>';
    }

    if (!empty($actionData['death'])) {
        echo '最终死亡: ' . implode(', ', $actionData['death']) . '<br>';
    }
    echo '<h3>狼队信息</h3>';
    echo nl2br(file_get_contents(CHAT_FILE));


}


function nextStep($status)
{
    $gameData = getGameData();
    $roleData = [];
    foreach ($gameData['role'] as $item) {
        if (isset($roleData[$item['role']])) {
            $roleData[$item['role']][] = $item['number'];
        } else {
            $roleData[$item['role']] = [$item['number']];
        }
    }


    $nextStep = $status + 1;

    if (isset(STATUS_TEXT[$nextStep])) {

        if ($nextStep == 3) {
            if (isset($roleData['预言家'])) {
                return $nextStep;
            } else {
                return nextStep($nextStep);
            }
        }

        if ($nextStep == 4) {
            if (isset($roleData['女巫'])) {
                return $nextStep;
            } else {
                return nextStep($nextStep);
            }
        }

        if ($nextStep == 5) {
            if (isset($roleData['猎人'], $roleData['女巫'])) {
                return $nextStep;
            } else {
                return nextStep($nextStep);
            }
        }

        if ($nextStep == 6) {
            if (isset($roleData['黑狼王'], $roleData['女巫'])) {
                return $nextStep;
            } else {
                return nextStep($nextStep);
            }
        }

        if ($nextStep == 7) {
            if (isset($roleData['混子'])) {
                return $nextStep;
            } else {
                return nextStep($nextStep);
            }
        }

    } else {
        $nextStep = 99;
    }

    return $nextStep;
}

function writeChat($message)
{
    // 尝试打开文件并获取独占锁
    $file = fopen(CHAT_FILE, 'a');
    if (flock($file, LOCK_EX)) {
        // 写入数据并解锁文件
        fwrite($file, $message . PHP_EOL);
        fflush($file);
        flock($file, LOCK_UN);
    } else {
        // 如果获取锁失败，等待一段时间再重试
        $attempts = 10;
        while ($attempts-- > 0) {
            usleep(50000); // 等待50毫秒
            if (flock($file, LOCK_EX)) {
                // 再次尝试获取锁并写入数据
                fwrite($file, $message . PHP_EOL);
                fflush($file);
                flock($file, LOCK_UN);
                break;
            }
        }
    }

    fclose($file);
}


function clear_data()
{
    file_put_contents(CHAT_FILE, '<b>🐺狼人们, 请在这里商量一个好战术!💪</b>' . PHP_EOL);

    saveGameData(GAME_INFO);

    updateStatus(1000);
}


function create_game()
{
    if (isset($_REQUEST['wolf_num'], $_REQUEST['villager_num'], $_REQUEST['prophet_num'], $_REQUEST['witch_num'], $_REQUEST['hunter_num'], $_REQUEST['fool_num'], $_REQUEST['white_wolf_num'], $_REQUEST['black_wolf_num'], $_REQUEST['knight_num'], $_REQUEST['custom_num'], $_REQUEST['hunzi_num'])) {
        $wolf_num = (int)$_REQUEST['wolf_num'];
        $villager_num = (int)$_REQUEST['villager_num'];
        $prophet_num = (int)$_REQUEST['prophet_num'];
        $witch_num = (int)$_REQUEST['witch_num'];
        $hunter_num = (int)$_REQUEST['hunter_num'];
        $fool_num = (int)$_REQUEST['fool_num'];
        $white_wolf_num = (int)$_REQUEST['white_wolf_num'];
        $black_wolf_num = (int)$_REQUEST['black_wolf_num'];
        $knight_num = (int)$_REQUEST['knight_num'];
        $guard_num = (int)$_REQUEST['guard_num'];
        $custom_num = (int)$_REQUEST['custom_num'];
        $hunzi_num = (int)$_REQUEST['hunzi_num'];

        $total_num = $wolf_num + $villager_num + $prophet_num + $witch_num + $hunter_num + $fool_num + $white_wolf_num + $black_wolf_num + $knight_num + $custom_num + $hunzi_num  + $guard_num;

        $roles = array();
        $index = 0;

        for ($i = 1; $i <= $wolf_num; $i++) {
            $roles[$index++] = "狼人";
        }

        for ($i = 1; $i <= $villager_num; $i++) {
            $roles[$index++] = "村民";
        }

        for ($i = 1; $i <= $prophet_num; $i++) {
            $roles[$index++] = "预言家";
        }

        for ($i = 1; $i <= $witch_num; $i++) {
            $roles[$index++] = "女巫";
        }

        for ($i = 1; $i <= $hunter_num; $i++) {
            $roles[$index++] = "猎人";
        }
        for ($i = 1; $i <= $fool_num; $i++) {
            $roles[$index++] = "白痴";
        }
        for ($i = 1; $i <= $white_wolf_num; $i++) {
            $roles[$index++] = "白狼王";
        }
        for ($i = 1; $i <= $black_wolf_num; $i++) {
            $roles[$index++] = "黑狼王";
        }
        for ($i = 1; $i <= $knight_num; $i++) {
            $roles[$index++] = "骑士";
        }
        for ($i = 1; $i <= $guard_num; $i++) {
            $roles[$index++] = "守卫";
        }
        for ($i = 1; $i <= $custom_num; $i++) {
            $roles[$index++] = "自定义";
        }
        for ($i = 1; $i <= $hunzi_num; $i++) {
            $roles[$index++] = "混子";
        }

        shuffle($roles);


        // assign jobs
        $numbers = range(1, $total_num);
        shuffle($numbers);
        if ($total_num > 1) {
            $selected = array_slice($numbers, 0, 2);
            $jobs = ["主持人","音响师"];

        } else {
            $selected = array_slice($numbers, 0, 1);
            $jobs = ["音响师"];
        }
        $mapping = array_combine($selected, $jobs);

        $jobResult = [];
        for ($i = 1; $i <= $total_num; $i++) {
            $jobResult[$i] = $mapping[$i] ?? "";
        }


        /*        if (isset($_REQUEST['id']) && $roles[($_REQUEST['id'] - 1)] == "狼人") {
                    create_game();
                    exit();
                }*/


        $roleData = array();
        for ($i = 1; $i <= $total_num; $i++) {
            $roleData[] = array("number" => $i, "role" => $roles[$i - 1], "name" => "", "ip" => "", "in-game" => "", "job" => $jobResult[$i]);
        }

        $gameData = GAME_INFO;
        $gameData['role'] = $roleData;

        if (isset($_REQUEST['witch_self'])) {
            $gameData['setting']['witch_self'] = 1;
        }

        saveGameData($gameData);

        updateStatus(0);
    }
}

function returnJson($data)
{
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit();
}


function createMessage($message)
{
    return $message;
//    return date('H:i:s') . '<br><h3 style="color:royalblue;font-size:90px;padding-left: 40px;margin-top:20px;margin-bottom:40px">' . $message . '</h3>';
}

function messageAll($gameData)
{
    $statusData = $gameData['status-now'];
    $status = $statusData['status'];
    $time = $statusData['time'];
    $last_status_time = new DateTime($time);
    $current_time = new DateTime();
    $diff_in_seconds = $current_time->getTimestamp() - $last_status_time->getTimestamp();

    if ($status === '' || $status == '1000') {
        return createMessage('data_clear');
    }


    if ($status == '0') {
        return createMessage('准备阶段, 人满自动开');
    }

    if ($status == '1') {
        if ($diff_in_seconds > 8) {
            updateStatus(2);
        }
        return createMessage('游戏开始 天黑请闭眼 <br> <span style="font-size: 65px">请音响师播放音乐</span> <br><span style="font-size: 65px">请每个人假装一直点手机</span>');
    }

    if ($status == '2') {
        return createMessage('狼人 <span style="font-size: 70px">请睁眼杀人</span>');
    }

    if ($status == '3') {
        return createMessage('预言家 请睁眼验人');
    }

    if ($status == '4') {
        return createMessage('女巫 请睁眼用药');
    }

    if ($status == '5') {
        return createMessage('猎人 请睁眼看开枪状态');
    }

    if ($status == '6') {
        return createMessage('黑狼王 请睁眼看狼枪状态');
    }

    if ($status == '7') {
        return createMessage('混子 请睁眼选择榜样');
    }

    if ($status == '99') {
        return createMessage('天亮请睁眼!<br>准备竞选警长');
    }

    if ($status == '101') {
        $message = deathMessage($gameData);
        return createMessage($message);
    }
}

function getIP()
{
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

function writeLog($message)
{
    $message = date('Y-m-d\TH:i:s')
        . ' ' . $message
        . ' REQUEST:' . json_encode($_REQUEST, JSON_UNESCAPED_UNICODE)
        . ' IP:' . getIP()
        . ' GAME_DATA:' . json_encode(getGameData(), JSON_UNESCAPED_UNICODE)
        . PHP_EOL;
    file_put_contents(LOG, $message, FILE_APPEND);

}

function errorLog($message)
{
    $message = date('Y-m-d\TH:i:s')
        . ' ' . $message
        . ' REQUEST:' . json_encode($_REQUEST, JSON_UNESCAPED_UNICODE)
        . ' IP:' . getIP()
        . ' GAME_DATA:' . json_encode(getGameData(), JSON_UNESCAPED_UNICODE)
        . PHP_EOL;
    file_put_contents(ERROR_LOG, $message, FILE_APPEND);

}

function checkPlayer($gameData, $data, $roles = [])
{
    if (empty($_REQUEST['game_id']) || empty($_REQUEST['player_number']) || empty($_REQUEST['key']) || $_REQUEST['game_id'] == 'null' || $_REQUEST['player_number'] == 'null' || $_REQUEST['key'] == 'null') {
        $data['error'] = '你还没有选号码，请退出';
        errorLog('缺少玩家参数');
        returnJson($data);
    }

    if ($_REQUEST['game_id'] !== $gameData['id']) {
        $data['error'] = '游戏已开新局, 请先选择号码再进';
        errorLog('gameID不匹配');
        returnJson($data);
    }

    $playerIndex = $_REQUEST['player_number'] - 1;
    if ($_REQUEST['key'] !== $gameData['role'][$playerIndex]['key']) {
        $data['error'] = '你还没有选号码，请退出';
        errorLog('KEY不匹配');
        returnJson($data);
    }

    if (!empty($roles)) {
        if (!in_array($gameData['role'][$playerIndex]['role'], $roles)) {
            $data['error'] = '身份不匹配';
            errorLog('身份不匹配');
            returnJson($data);
        }
    }


}

function deathMessage($gameData){
    $actionData = $gameData['action'];
    if (empty($actionData['death'])) {
        $message = "公布昨夜信息: 平安夜";
    } else {
        $message = "公布昨夜死者: " . implode(", ", $actionData['death']) . '号';
    }
    return $message;
}