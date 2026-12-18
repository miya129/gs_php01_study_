<div class="modal-backdrop" id="reviewModal" aria-hidden="true">
    <div class="modal-content">
        <div class="modal-header">
            <h2>ふりかえりアンケートに回答</h2>
            <button type="button" class="close-btn" id="closeModalBtn" aria-label="閉じる">×</button>
        </div>

        <form action="create.php" method="POST" id="reviewForm">
            <div class="form-group">
                <label for="nickname">ニックネーム（20文字以内）<span class="req">*</span></label>
                <input type="text" id="nickname" name="nickname" maxlength="20" required placeholder="例：たろう">
                <small class="char-count"><span id="nicknameCount">0</span> / 20</small>
            </div>

            <div class="form-group">
                <label for="lecture_title">講義名・勉強したテーマ（30文字以内）<span class="req">*</span></label>
                <input type="text" id="lecture_title" name="lecture_title" maxlength="30" required placeholder="例：PHP基礎第1回（フォーム送受信）">
                <small class="char-count"><span id="titleCount">0</span> / 30</small>
            </div>

            <div class="form-group">
                <label for="subject">ジャンル <span class="req">*</span></label>
                <select id="subject" name="subject" required>
                    <?php foreach ($subjects as $key => $info): ?>
                        <option value="<?php echo h($key); ?>">
                            <?php echo h($info['icon'] . ' ' . $info['label']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>5段階評価（1〜5）</label>
                <div class="sliders">
                    <?php foreach ($scoreItems as $key => $label): ?>
                        <div class="slider-row">
                            <span class="slider-label"><?php echo h($label); ?></span>
                            <input
                                type="range"
                                name="<?php echo h($key); ?>"
                                min="1"
                                max="5"
                                value="3"
                                class="score-slider"
                                data-target="val_<?php echo h($key); ?>"
                            >
                            <strong id="val_<?php echo h($key); ?>" class="slider-value">3</strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="comment">気づき・おすすめの勉強法（100文字以内）<span class="req">*</span></label>
                <textarea id="comment" name="comment" rows="3" maxlength="100" required placeholder="例：var_dumpで中身を見ながら進めたらPOSTの流れが分かりやすかった！"></textarea>
                <small class="char-count"><span id="commentCount">0</span> / 100</small>
            </div>

            <button type="submit" class="btn-submit" id="submitBtn" disabled>この内容で登録する</button>
        </form>
    </div>
</div>
