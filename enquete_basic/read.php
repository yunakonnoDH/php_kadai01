<?php
// 画面に出すときの安全対策（次回の授業で詳しく扱う htmlspecialchars を関数にしたもの）
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// 1. ファイルを「1行ずつの配列」として読み込む（空行は読まない）
$lines = file('data/data.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

// 2. 集計用の箱を用意
$total = 0;                                         // 満足度の合計
$ageCount = [];                                     // 年代ごとの人数

foreach ($lines as $line) {
    $cols = explode("\t", $line);                   // タブで分割 → [日時, 名前, メール, 年代, 満足度, コメント]
    $total += (int)$cols[4];
    $age = $cols[3];
    $ageCount[$age] = ($ageCount[$age] ?? 0) + 1;
}
$count = count($lines);
$average = $count > 0 ? round($total / $count, 1) : 0;
?>
<html>
<head>
    <meta charset="utf-8">
    <title>アンケート結果</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>アンケート結果</h1>

    <p>回答数：<?= $count ?> 件 ／ 満足度の平均：<?= $average ?> 点</p>

    <h2>年代別の人数</h2>
    <ul>
        <?php foreach ($ageCount as $age => $num): ?>
            <li><?= h($age) ?>：<?= $num ?>人</li>
        <?php endforeach; ?>
    </ul>

    <h2>回答一覧</h2>
    <table>
        <tr><th>日時</th><th>名前</th><th>年代</th><th>満足度</th><th>ひとこと</th></tr>
        <?php foreach ($lines as $line): ?>
            <?php $cols = explode("\t", $line); ?>
            <tr>
                <td><?= h($cols[0]) ?></td>
                <td><?= h($cols[1]) ?></td>
                <td><?= h($cols[3]) ?></td>
                <td><?= str_repeat('★', (int)$cols[4]) ?></td>
                <td><?= h($cols[5] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <!-- メールアドレスは個人情報なので一覧には出さない -->

    <ul>
        <li><a href="input.php">回答画面へ戻る</a></li>
    </ul>
</body>
</html>
