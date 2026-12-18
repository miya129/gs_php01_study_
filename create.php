<?php
require_once __DIR__ . '/review_data.php';

// POST送信以外で開かれたら一覧に戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// フォームから送られてきた値を受け取る
$nickname      = '';
$lecture_title = '';
$subject       = '';
$comment       = '';

if (isset($_POST['nickname'])) {
    $nickname = trim($_POST['nickname']);
}
if (isset($_POST['lecture_title'])) {
    $lecture_title = trim($_POST['lecture_title']);
}
if (isset($_POST['subject'])) {
    $subject = $_POST['subject'];
}
if (isset($_POST['comment'])) {
    $comment = trim($_POST['comment']);
}

$subjects   = get_subjects();
$scoreItems = get_score_items();

// サーバー側でも入力内容をチェックする
$error = false;

if ($nickname === '' || get_length($nickname) > 20) {
    $error = true;
}
if ($lecture_title === '' || get_length($lecture_title) > 30) {
    $error = true;
}
if (!isset($subjects[$subject])) {
    $error = true;
}
if ($comment === '' || get_length($comment) > 100) {
    $error = true;
}

// 5つの評価値が1〜5の数字かチェックする
$scores = [];
foreach ($scoreItems as $key => $label) {
    if (!isset($_POST[$key])) {
        $error = true;
        break;
    }
    $num = intval($_POST[$key]);
    if ($num < 1 || $num > 5) {
        $error = true;
        break;
    }
    $scores[$key] = $num;
}

// 入力に問題があれば保存せずに一覧へ戻す
if ($error) {
    header('Location: index.php?error=invalid');
    exit;
}

// 保存する1件分のデータにまとめる
$record = [
    'nickname'      => $nickname,
    'lecture_title' => $lecture_title,
    'subject'       => $subject,
    'comment'       => $comment,
    'scores'        => $scores,
    'created_at'    => date('Y-m-d H:i'),
];

// テキストファイルに保存する
$saved = save_review($record);
if (!$saved) {
    header('Location: index.php?error=save');
    exit;
}

// 一覧画面へ戻す（リロードしたときの重複登録を防ぐため）
header('Location: index.php?done=1');
exit;
