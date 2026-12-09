<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ja">
<?php $page_title = '質問編集';?><!--ここにページのタイトルを入れてください-->
<?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
<body>
    <?php include __DIR__ . '/../parts/parts_header.php'; ?><!--ヘッダーを参照しています-->
    <h1>これはテスト画面です</h1>
            <form action='questionEdit.php' method='post'>
        <div>
            <label for="body">質問内容</label><br>
            <textarea id="body" name="body" rows="8" cols="60"></textarea>
        </div>
        <button type="submit">更新する</button>
    </form>
    <?php include __DIR__ . '/../parts/parts_footer.php'; ?><!--フッターを参照しています-->
</body>
</html>