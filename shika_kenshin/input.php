<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>事前問診 | MENTE 歯科健診</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="app-header"><a href="index.php">←</a> 事前問診</header>

    <main>
        <form action="write.php" method="post">

            <section class="card">
                <h2>基本情報</h2>
                <label>お名前<input type="text" name="name" required></label>
                <label>会社名<input type="text" name="company" required></label>
                <label>年齢<input type="number" name="age" min="15" max="100" required></label>
            </section>

            <section class="card">
                <h2>お口の状態</h2>

                <p>Q1. 最後に歯科を受診したのは？</p>
                <label class="inline"><input type="radio" name="last_visit" value="半年以内" checked>半年以内</label>
                <label class="inline"><input type="radio" name="last_visit" value="1年以内">1年以内</label>
                <label class="inline"><input type="radio" name="last_visit" value="1年以上前">1年以上前</label>
                <label class="inline"><input type="radio" name="last_visit" value="覚えていない">覚えていない</label>

                <p>Q2. 歯みがきのとき、歯ぐきから血が出ますか？</p>
                <label class="inline"><input type="radio" name="bleeding" value="はい">はい</label>
                <label class="inline"><input type="radio" name="bleeding" value="いいえ" checked>いいえ</label>

                <p>Q3. 今、痛い・しみる歯はありますか？</p>
                <label class="inline"><input type="radio" name="pain" value="はい">はい</label>
                <label class="inline"><input type="radio" name="pain" value="いいえ" checked>いいえ</label>

                <!-- name="worries[]" と [] をつけると、複数チェックが「配列」で届く -->
                <p>Q4. 気になること（いくつでも）</p>
                <label class="inline"><input type="checkbox" name="worries[]" value="口臭">口臭</label>
                <label class="inline"><input type="checkbox" name="worries[]" value="歯の色">歯の色</label>
                <label class="inline"><input type="checkbox" name="worries[]" value="歯並び">歯並び</label>
                <label class="inline"><input type="checkbox" name="worries[]" value="噛みにくい">噛みにくい</label>
                <label class="inline"><input type="checkbox" name="worries[]" value="口が乾く">口が乾く</label>
            </section>

            <section class="card">
                <h2>生活習慣</h2>

                <p>Q5. 1日の歯みがき回数</p>
                <select name="brushing">
                    <option value="0">0回</option>
                    <option value="1">1回</option>
                    <option value="2" selected>2回</option>
                    <option value="3">3回以上</option>
                </select>

                <p>Q6. タバコを吸いますか？</p>
                <label class="inline"><input type="radio" name="smoking" value="はい">はい</label>
                <label class="inline"><input type="radio" name="smoking" value="いいえ" checked>いいえ</label>

                <p>Q7. 歯科医師・歯科衛生士に伝えたいこと</p>
                <textarea name="message" rows="3"></textarea>
            </section>

            <button type="submit">回答を送信する</button>
        </form>
    </main>
</body>
</html>
