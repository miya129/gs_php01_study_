const modal = document.getElementById('reviewModal');
const openBtn = document.getElementById('openModalBtn');
const closeBtn = document.getElementById('closeModalBtn');

const nicknameInput = document.getElementById('nickname');
const titleInput = document.getElementById('lecture_title');
const commentInput = document.getElementById('comment');

const nicknameCount = document.getElementById('nicknameCount');
const titleCount = document.getElementById('titleCount');
const commentCount = document.getElementById('commentCount');
const submitBtn = document.getElementById('submitBtn');

// モーダルを開く
openBtn.addEventListener('click', function () {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
});

// モーダルを閉じる
function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
}

closeBtn.addEventListener('click', closeModal);
modal.addEventListener('click', function (e) {
    if (e.target === modal) {
        closeModal();
    }
});

// スライダーを動かしたら右側の数字を変える
const sliders = document.querySelectorAll('.score-slider');
sliders.forEach(function (slider) {
    slider.addEventListener('input', function () {
        const targetId = slider.dataset.target;
        const targetEl = document.getElementById(targetId);
        if (targetEl) {
            targetEl.textContent = slider.value;
        }
    });
});

// 文字数を数えて、全部入力されたら登録ボタンを押せるようにする
function checkForm() {
    const nLen = nicknameInput.value.trim().length;
    const tLen = titleInput.value.trim().length;
    const cLen = commentInput.value.trim().length;

    nicknameCount.textContent = nicknameInput.value.length;
    titleCount.textContent = titleInput.value.length;
    commentCount.textContent = commentInput.value.length;

    if (nLen >= 1 && nLen <= 20 && tLen >= 1 && tLen <= 30 && cLen >= 1 && cLen <= 100) {
        submitBtn.disabled = false;
    } else {
        submitBtn.disabled = true;
    }
}

nicknameInput.addEventListener('input', checkForm);
titleInput.addEventListener('input', checkForm);
commentInput.addEventListener('input', checkForm);
checkForm();
