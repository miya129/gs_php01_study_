<?php
// 日本の時間を使う設定
date_default_timezone_set('Asia/Tokyo');

// アンケートを保存するテキストファイルの場所
define('DATA_FILE', __DIR__ . '/data/review.txt');

// XSS対策：タグなどを安全な文字に変える関数
function h($text)
{
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// 日本語の文字数を数える関数
function get_length($text)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($text, 'UTF-8');
    }
    return strlen($text);
}

// 勉強ジャンルの一覧（色とアイコンもここで決める）
function get_subjects()
{
    return [
        'html'  => ['label' => 'HTML / CSS', 'color' => '#ea580c', 'icon' => '🎨'],
        'js'    => ['label' => 'JavaScript', 'color' => '#ca8a04', 'icon' => '⚡'],
        'php'   => ['label' => 'PHP',        'color' => '#4f46e5', 'icon' => '🐘'],
        'api'   => ['label' => 'API・ツール', 'color' => '#0891b2', 'icon' => '🔌'],
        'other' => ['label' => 'その他・自習', 'color' => '#16a34a', 'icon' => '📚'],
    ];
}

// 5段階評価の項目
function get_score_items()
{
    return [
        'understand' => '理解度',
        'fun'        => '楽しさ',
        'difficulty' => '難易度',
        'review'     => '復習度',
        'motivation' => 'モチベ',
    ];
}

// 1件分のアンケートをテキストファイルに書き込む関数
function save_review($record)
{
    // dataフォルダがなければ作る
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) {
        @mkdir($dir, 0775, true);
    }

    // 1行のJSON文字にする（改行が入っても崩れないようにするため）
    $json = json_encode($record, JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return false;
    }

    // ファイルを追記モード(a)で開く
    $file = @fopen(DATA_FILE, 'a');
    if ($file === false) {
        return false;
    }

    // ロック → 書き込み → ロック解除 → 閉じる
    flock($file, LOCK_EX);
    $ok = fwrite($file, $json . "\n");
    flock($file, LOCK_UN);
    fclose($file);

    return $ok !== false;
}

// テキストファイルから全データを読み込む関数
function load_reviews()
{
    // まだファイルがなければ空の配列を返す
    if (!file_exists(DATA_FILE)) {
        return [];
    }

    // ファイルを読み取りモード(r)で開く
    $file = @fopen(DATA_FILE, 'r');
    if ($file === false) {
        return [];
    }

    $list = [];
    flock($file, LOCK_SH);

    // 1行ずつ読み込んで配列に入れる
    while (($line = fgets($file)) !== false) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $data = json_decode($line, true);
        if (is_array($data)) {
            $list[] = $data;
        }
    }

    flock($file, LOCK_UN);
    fclose($file);

    // 新しい投稿が上に表示されるように逆順にする
    return array_reverse($list);
}
