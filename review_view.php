<?php
// ジャンルの色とアイコンを取り出す
$subjectKey = 'other';
if (isset($review['subject']) && isset($subjects[$review['subject']])) {
    $subjectKey = $review['subject'];
}
$subjectInfo = $subjects[$subjectKey];

// 5項目の点数を「4,5,3,4,5」のような文字にしてJSに渡す
$scoreValues = [];
foreach ($scoreItems as $key => $label) {
    if (isset($review['scores'][$key])) {
        $scoreValues[] = intval($review['scores'][$key]);
    } else {
        $scoreValues[] = 0;
    }
}
$scoreText = implode(',', $scoreValues);
?>
<article class="review-card">
    <div class="card-band" style="background-color: <?php echo h($subjectInfo['color']); ?>;">
        <span><?php echo h($subjectInfo['icon'] . ' ' . $subjectInfo['label']); ?></span>
        <time><?php echo h($review['created_at'] ?? ''); ?></time>
    </div>

    <div class="card-body">
        <h3 class="lecture-title"><?php echo h($review['lecture_title'] ?? ''); ?></h3>
        <p class="nickname">投稿者：<?php echo h($review['nickname'] ?? ''); ?></p>

        <!-- JavaScriptがこのdata-scoresを読んでレーダーチャートを描く -->
        <div class="radar-box card-radar" data-scores="<?php echo h($scoreText); ?>" data-color="<?php echo h($subjectInfo['color']); ?>"></div>

        <p class="comment"><?php echo nl2br(h($review['comment'] ?? '')); ?></p>
    </div>
</article>
