<?php
require_once __DIR__ . '/review_data.php';

// 保存されているアンケートを読み込む
$reviews    = load_reviews();
$subjects   = get_subjects();
$scoreItems = get_score_items();
$totalCount = count($reviews);

// 5項目の平均点を計算する
$averages = [];
foreach ($scoreItems as $key => $label) {
    $sum = 0;
    foreach ($reviews as $item) {
        if (isset($item['scores'][$key])) {
            $sum += intval($item['scores'][$key]);
        }
    }

    if ($totalCount > 0) {
        $averages[$key] = round($sum / $totalCount, 1);
    } else {
        $averages[$key] = 0;
    }
}

// お知らせメッセージを決める
$messageType = '';
$messageText = '';

if (isset($_GET['done']) && $_GET['done'] === '1') {
    $messageType = 'success';
    $messageText = 'ふりかえりアンケートを登録しました！お疲れさまでした！';
} elseif (isset($_GET['error']) && $_GET['error'] === 'invalid') {
    $messageType = 'error';
    $messageText = '入力に不備があります。必須項目や文字数を確認してください。';
} elseif (isset($_GET['error']) && $_GET['error'] === 'save') {
    $messageType = 'error';
    $messageText = '保存に失敗しました。dataフォルダの書き込み権限を確認してください。';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>講義・勉強法ふりかえりアンケート</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <div>
                <h1>📝 講義・勉強法ふりかえりアンケート</h1>
                <p class="subtitle">今日の講義や自習の感触を5段階評価で記録・シェアしよう</p>
            </div>
            <button type="button" class="btn-primary" id="openModalBtn">＋ ふりかえりを記録</button>
        </div>
    </header>

    <main class="container">
        <?php if ($messageText !== ''): ?>
            <div class="notice notice-<?php echo h($messageType); ?>">
                <?php echo h($messageText); ?>
            </div>
        <?php endif; ?>

        <!-- クラスの平均集計エリア -->
        <section class="summary-card">
            <div class="summary-info">
                <h2>📊 みんなのふりかえり平均</h2>
                <p class="total-count">回答数：<strong><?php echo h($totalCount); ?></strong> 件</p>
                <ul class="average-list">
                    <?php foreach ($scoreItems as $key => $label): ?>
                        <li>
                            <span><?php echo h($label); ?></span>
                            <strong><?php echo h(number_format($averages[$key], 1)); ?> / 5.0</strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="summary-chart">
                <?php if ($totalCount > 0): ?>
                    <div id="summaryRadar" class="radar-box"></div>
                <?php else: ?>
                    <p class="empty-chart">回答が登録されると平均チャートが表示されます</p>
                <?php endif; ?>
            </div>
        </section>

        <!-- みんなの回答カード一覧 -->
        <section class="cards-section">
            <h2>💬 みんなのふりかえり一覧</h2>
            <?php if ($totalCount === 0): ?>
                <div class="empty-state">
                    まだ記録がありません。「＋ ふりかえりを記録」ボタンから1件目を登録してみましょう！
                </div>
            <?php else: ?>
                <div class="card-grid">
                    <?php foreach ($reviews as $review): ?>
                        <?php require __DIR__ . '/review_view.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <!-- 入力フォームのモーダルを読み込む -->
    <?php require __DIR__ . '/review_form.php'; ?>

    <!-- PHPのデータをJSONにしてJavaScriptへ渡す -->
    <script>
        const SUMMARY_SCORES = <?php echo json_encode(array_values($averages)); ?>;
        const SCORE_LABELS = <?php echo json_encode(array_values($scoreItems), JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="js/form.js"></script>
    <script src="js/radar.js"></script>
</body>
</html>
