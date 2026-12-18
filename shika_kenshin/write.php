<?php
// 日時を日本時間にする（サーバーによっては世界標準時になるため）
date_default_timezone_set('Asia/Tokyo');

// 1. POSTデータを受け取る
$name       = $_POST['name'];
$company    = $_POST['company'];
$age        = $_POST['age'];
$last_visit = $_POST['last_visit'];
$bleeding   = $_POST['bleeding'];
$pain       = $_POST['pain'];
$brushing   = $_POST['brushing'];
$smoking    = $_POST['smoking'];
$message    = $_POST['message'];

// 2. チェックボックスは1つも選ばないと送られてこないので、?? で空配列にしておく
$worries = $_POST['worries'] ?? [];
// 配列を「口臭・歯の色」のような1つの文字にまとめる
$worriesText = implode('・', $worries);

// 3. タブや改行は区切り文字とぶつかるので空白に置きかえる
$message = str_replace(["\t", "\r\n", "\r", "\n"], ' ', $message);

// 4. 1件分をタブ区切りで作る
//    [0]日時 [1]名前 [2]会社 [3]年齢 [4]最終受診 [5]出血 [6]痛み [7]気になること [8]歯みがき回数 [9]喫煙 [10]メッセージ
$data = date('Y-m-d H:i:s') . "\t" . $name . "\t" . $company . "\t" . $age . "\t"
      . $last_visit . "\t" . $bleeding . "\t" . $pain . "\t" . $worriesText . "\t"
      . $brushing . "\t" . $smoking . "\t" . $message . PHP_EOL;

// 5. 追記で保存
file_put_contents('data/monshin.txt', $data, FILE_APPEND);
?>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>送信完了 | MENTE 歯科健診</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="app-header">🦷 MENTE 歯科健診</header>
    <main>
        <section class="card center">
            <h2>ご回答ありがとうございました</h2>
            <p>健診当日は、歯科医師・歯科衛生士がこの内容を確認してからお口を拝見します。</p>
        </section>
        <a class="menu-card" href="index.php"><strong>ホームへ戻る</strong></a>
    </main>
</body>
</html>
