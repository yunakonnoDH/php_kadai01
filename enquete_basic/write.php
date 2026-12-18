<?php
// 日時を日本時間にする（サーバーによっては世界標準時になるため）
date_default_timezone_set('Asia/Tokyo');

// 1. POSTで送られてきたデータを受け取る
$name    = $_POST['name'];
$email   = $_POST['email'];
$age     = $_POST['age'];
$score   = $_POST['score'];
$comment = $_POST['comment'];

// 2. タブや改行が入ると1行1件のルールが崩れるので、空白に置きかえる
$comment = str_replace(["\t", "\r\n", "\r", "\n"], ' ', $comment);

// 3. 1件分の文字を作る（項目と項目の間はタブ "\t" で区切る）
$data = date('Y-m-d H:i:s') . "\t" . $name . "\t" . $email . "\t"
      . $age . "\t" . $score . "\t" . $comment . PHP_EOL;

// 4. ファイルの最後に追記する
file_put_contents('data/data.txt', $data, FILE_APPEND);
?>
<html>
<head>
    <meta charset="utf-8">
    <title>送信完了</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>回答ありがとうございました！</h1>
    <ul>
        <li><a href="read.php">結果を見る</a></li>
        <li><a href="input.php">もう一度回答する</a></li>
    </ul>
</body>
</html>
