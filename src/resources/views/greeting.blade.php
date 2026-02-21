<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>挨拶ページ</title>
</head>
<body>
    <h1>挨拶ページ</h1>

    <section>
        <h2>相手の情報</h2>
        <ul>
            <li>名前: {{ $person['name'] }}</li>
            <li>年齢: {{ $person['age'] }} 歳</li>
            <li>出身: {{ $person['from'] }}</li>
        </ul>
    </section>

    <section>
        <h2>挨拶</h2>
        <p>こんにちは、{{ $person['name'] }} さん！</p>
        <p>はじめまして。どうぞよろしくお願いします。</p>
    </section>
</body>
</html>
