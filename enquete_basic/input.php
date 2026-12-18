<html>
<head>
    <meta charset="utf-8">
    <title>アンケート（入力）</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>かんたんアンケート</h1>

    <!-- method="post" で write.php にデータを送る -->
    <form action="write.php" method="post">
        <p>お名前：<input type="text" name="name" required></p>
        <p>メール：<input type="email" name="email" required></p>

        <p>年代：
            <select name="age">
                <option value="10代">10代</option>
                <option value="20代">20代</option>
                <option value="30代">30代</option>
                <option value="40代">40代</option>
                <option value="50代以上">50代以上</option>
            </select>
        </p>

        <p>満足度：
            <label><input type="radio" name="score" value="5" checked>5</label>
            <label><input type="radio" name="score" value="4">4</label>
            <label><input type="radio" name="score" value="3">3</label>
            <label><input type="radio" name="score" value="2">2</label>
            <label><input type="radio" name="score" value="1">1</label>
        </p>

        <p>ひとこと：<br><textarea name="comment" rows="4" cols="40"></textarea></p>

        <button type="submit">送信する</button>
    </form>

    <ul>
        <li><a href="read.php">結果を見る</a></li>
    </ul>
</body>
</html>
