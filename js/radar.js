function drawRadarChart(container, scores, labels, color) {
    const cx = 110;
    const cy = 105;
    const maxR = 62;
    const levels = 5;
    const count = 5;

    // 中心からの位置を計算する
    function getPoint(index, value) {
        const angle = -Math.PI / 2 + (Math.PI * 2 * index) / count;
        const r = (maxR * value) / levels;
        return {
            x: cx + r * Math.cos(angle),
            y: cy + r * Math.sin(angle),
        };
    }

    let svg = '<svg viewBox="0 0 220 205" xmlns="http://www.w3.org/2000/svg">';

    // 背景の五角形を5重に描く
    for (let lv = 1; lv <= levels; lv++) {
        const points = [];
        for (let i = 0; i < count; i++) {
            const p = getPoint(i, lv);
            points.push(p.x.toFixed(1) + ',' + p.y.toFixed(1));
        }
        svg += '<polygon points="' + points.join(' ') + '" fill="none" stroke="#e2e8f0" stroke-width="1" />';
    }

    // 5本の線と項目名を描く
    for (let i = 0; i < count; i++) {
        const end = getPoint(i, levels);
        svg += '<line x1="' + cx + '" y1="' + cy + '" x2="' + end.x.toFixed(1) + '" y2="' + end.y.toFixed(1) + '" stroke="#cbd5e1" stroke-width="1" />';

        const labelPos = getPoint(i, levels + 1.5);
        svg += '<text x="' + labelPos.x.toFixed(1) + '" y="' + (labelPos.y + 4).toFixed(1) + '" text-anchor="middle" font-size="11" fill="#475569">' + labels[i] + '</text>';
    }

    // 評価値の形と点を描く
    const dataPoints = [];
    const circles = [];
    for (let i = 0; i < count; i++) {
        const val = Number(scores[i]) || 0;
        const p = getPoint(i, val);
        dataPoints.push(p.x.toFixed(1) + ',' + p.y.toFixed(1));
        circles.push('<circle cx="' + p.x.toFixed(1) + '" cy="' + p.y.toFixed(1) + '" r="3.5" fill="' + color + '" />');
    }

    svg += '<polygon points="' + dataPoints.join(' ') + '" fill="' + color + '" fill-opacity="0.25" stroke="' + color + '" stroke-width="2" />';
    svg += circles.join('');
    svg += '</svg>';

    container.innerHTML = svg;
}

// 1. 全体平均のレーダーチャートを描く
const summaryBox = document.getElementById('summaryRadar');
if (summaryBox && typeof SUMMARY_SCORES !== 'undefined' && Array.isArray(SUMMARY_SCORES)) {
    drawRadarChart(summaryBox, SUMMARY_SCORES, SCORE_LABELS, '#4f46e5');
}

// 2. 各カードのレーダーチャートを描く
const cardBoxes = document.querySelectorAll('.card-radar');
cardBoxes.forEach(function (box) {
    const raw = box.dataset.scores || '0,0,0,0,0';
    const scores = raw.split(',').map(Number);
    const color = box.dataset.color || '#4f46e5';
    drawRadarChart(box, scores, SCORE_LABELS, color);
});
