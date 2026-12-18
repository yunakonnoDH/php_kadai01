<?php
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// 問診の答えから「受診のすすめ度」を点数で判定する関数
// ※授業課題用のかんたんな目安で、医学的な診断基準ではありません
function judge($cols) {
    $point = 0;
    if ($cols[5] === 'はい') $point += 2;                          // 歯ぐきから出血
    if ($cols[6] === 'はい') $point += 2;                          // 痛み・しみる
    if ($cols[4] === '1年以上前' || $cols[4] === '覚えていない') $point += 1;
    if ((int)$cols[8] <= 1) $point += 1;                           // 歯みがき1回以下
    if ($cols[9] === 'はい') $point += 1;                          // 喫煙

    if ($point >= 3) return ['要受診', 'red'];
    if ($point >= 1) return ['注意', 'yellow'];
    return ['良好', 'green'];
}

// 1. ファイルを読み込む
$lines = file('data/monshin.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

// 2. 集計
$judgeCount = ['要受診' => 0, '注意' => 0, '良好' => 0];
$worryCount = [];
$rows = [];

foreach ($lines as $line) {
    $cols = explode("\t", $line);
    [$label, $color] = judge($cols);
    $judgeCount[$label]++;

    // 「口臭・歯の色」を分解して1つずつ数える
    if ($cols[7] !== '') {
        foreach (explode('・', $cols[7]) as $w) {
            $worryCount[$w] = ($worryCount[$w] ?? 0) + 1;
        }
    }
    $rows[] = ['cols' => $cols, 'label' => $label, 'color' => $color];
}
arsort($worryCount);   // 多い順に並べかえ
$count = count($lines);
?>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>問診結果 | MENTE 歯科健診</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="app-header"><a href="index.php">←</a> 問診結果一覧</header>

    <main>
        <section class="card">
            <h2>サマリー（回答 <?= $count ?> 件）</h2>
            <div class="summary">
                <div class="badge red">要受診<br><b><?= $judgeCount['要受診'] ?></b></div>
                <div class="badge yellow">注意<br><b><?= $judgeCount['注意'] ?></b></div>
                <div class="badge green">良好<br><b><?= $judgeCount['良好'] ?></b></div>
            </div>

            <h3>気になることランキング</h3>
            <ol>
                <?php foreach ($worryCount as $w => $num): ?>
                    <li><?= h($w) ?>（<?= $num ?>人）</li>
                <?php endforeach; ?>
            </ol>
        </section>

        <section class="card">
            <h2>回答者ごとの結果</h2>
            <?php foreach (array_reverse($rows) as $r): $c = $r['cols']; ?>
                <div class="person">
                    <span class="badge small <?= $r['color'] ?>"><?= $r['label'] ?></span>
                    <strong><?= h($c[1]) ?></strong>（<?= h($c[3]) ?>歳・<?= h($c[2]) ?>）
                    <div class="detail">
                        最終受診：<?= h($c[4]) ?> ／ 出血：<?= h($c[5]) ?> ／ 痛み：<?= h($c[6]) ?>
                        ／ 歯みがき：<?= h($c[8]) ?>回 ／ 喫煙：<?= h($c[9]) ?><br>
                        気になること：<?= h($c[7] !== '' ? $c[7] : 'なし') ?><br>
                        <?php if (($c[10] ?? '') !== ''): ?>メッセージ：<?= h($c[10]) ?><br><?php endif; ?>
                        <small><?= h($c[0]) ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
