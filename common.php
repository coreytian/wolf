<?php
date_default_timezone_set('Australia/Sydney');

const GAME_PW = '666';
const SUPER_PW = '999';

const GAME_FILE = 'game_data/game.json';
const CHAT_FILE = 'game_data/wolf_chat.txt';
const ERROR_LOG = 'game_data/error_log.log';
const LOG = 'game_data/log.log';
const GAME_LOG = 'game_data/game_history_log.log';


const STATUS_TEXT = [
    0 => '游戏即将开始',
    1 => '游戏开始 天黑请闭眼',
    2 => '狼人回合',
    3 => '预言家回合',
    4 => '女巫回合',
    5 => '猎人回合',
    6 => '黑狼王回合',
    7 => '混子回合',
    99 => '天亮请睁眼',
    101 => '公布死者',
    1000 => '没有游戏',
];

const GAME_INFO = [
    'id' => 0,
    'status-now' => [],
    'status-list' => [],
    'role' => [],
    'action' => [],
    'setting' => ['witch_self' => 0]
];

const WOLF_ROLES = ['狼人', '狼美人', '白狼王', '黑狼王'];

const ACTION_NO_LOG = ['get_status', 'game_data', 'wolf_message', 'send_wolf_chat'];


$gameDataGlobal = getGameData();


function getStatus()
{
    return getGameData()['status-now'];
}

function getStatusNumber()
{
    $status = getStatus();
    return $status['status'];
}

function updateStatus($status, $current_time_str = null)
{
    //天亮结算死亡
    if ($status == 99) {
        sortActionFile();
    }

    $current_time_str = $current_time_str ?? date('Y-m-d H:i:s');
    $text = STATUS_TEXT[$status] ?? '';

    $gameData = getGameData();

    $statusNew = ['status' => $status, 'time' => $current_time_str, 'text' => $text];
    $gameData['status-now'] = $statusNew;
    $gameData['status-list'][] = $statusNew;

    //创建游戏
    if ($status == 0) {
        $gameData['id'] = date('Y-m-d\TH:i:s');
    }

    if ($status == 101) {
        $chat = file_get_contents(CHAT_FILE);
        $copyGame = $gameData;
        $copyGame['chat'] = $chat;
        $data = json_encode($copyGame, JSON_UNESCAPED_UNICODE) . PHP_EOL;
        file_put_contents(GAME_LOG, $data, FILE_APPEND);
    }

    saveGameData($gameData);
    return $gameData;
}

function getGameData()
{
    return json_decode(file_get_contents(GAME_FILE), true);
}

function saveGameData($data)
{
    $data = json_encode($data, JSON_UNESCAPED_UNICODE);
    $file = fopen(GAME_FILE, 'w');
    if (flock($file, LOCK_EX)) {
        // 写入数据并解锁文件
        fwrite($file, $data);
        fflush($file);
        flock($file, LOCK_UN);
    } else {
        // 如果获取锁失败，等待一段时间再重试
        $attempts = 10;
        while ($attempts-- > 0) {
            usleep(50000); // 等待50毫秒
            if (flock($file, LOCK_EX)) {
                // 再次尝试获取锁并写入数据
                fwrite($file, $data);
                fflush($file);
                flock($file, LOCK_UN);
                break;
            }
        }
    }
}

function sortActionFile()
{
    $gameData = getGameData();
    $actionData = $gameData['action'];

    $death = [];
    if (isset($actionData['kill'])) {
        if (isset($actionData['witch_cure']) && $actionData['witch_cure'] == 'yes') {
            // no death
        } else {
            $death[] = $actionData['kill'];
        }
    }

    if (!empty($actionData['witch_poison'])) {
        $death[] = $actionData['witch_poison'];
    }
    $death = array_unique($death);
    sort($death);
    $actionData['death'] = $death;

    $gameData['action'] = $actionData;
    saveGameData($gameData);
}