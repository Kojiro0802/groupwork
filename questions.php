<?php
session_start();

include 'function.php'; //関数ファイルと接続

$err = ''; //エラーメッセージの表示

if (isset($_POST['delete'])) {
    if (!isset($_SESSION['id']) || empty($_POST['questionId'])) {
        $err = '不正な操作です。';
    } else {
        $questionId = $_POST['questionId'];
        if (!deleteQuestion($questionId)) {
            $err = '削除に失敗しました。';
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <?php $page_title = 'アイデア倉庫 | 質問一覧'; ?><!--ここにページのタイトルを入れてください-->
    <?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
</head>

<body>
    <?php include __DIR__ . '/../parts/parts_header.php'; //ヘッダーの参照 
    ?>

    <!-- ここからメイン -->
    <main>
        <?php
        //エラーがある場合メッセージの表示
        if(!empty($err)): ?>
            <p class="error"><?php echo $err; ?></p>
        <?php endif; ?>

        <?php
        // 質問一覧の表示
        $getQuestion = getQuestion(); //DBから質問情報の取得
        $total_question = count($getQuestion); //質問の総件数の取得
        //ページング処理
        $num = 10; //1ページに表示する質問数の制限
        $paging = 1;
        //GETメソッドで2ページ目以降が指定されているとき
        if(isset($_GET['page']) && $_GET['page'] > 1){
            $paging = intval($_GET['page']);
        }
        $start = ($paging - 1) * $num;
        $questions = [];
        for($i = $start; $i < $start + $num; $i++){
            if(isset($getQuestion[$i])){
                $questions[] = $getQuestion[$i];
            }
        }
        ?>
        <!-- 質問内容の表示 -->
        <?php if (empty($questions)): ?>
            <p>質問はまだありません。</p>
        <?php else: ?>
            <?php foreach ($questions as $row): ?>
                <div class="q_card">
                <div class="q_name"><?php echo $row['name'] ?></div>
                <div class="q_question"><?php echo nl2br($row['question']) ?></div>
                <div class="q_date"><?php echo $row['date'] ?></div>
                <div class="q_btn">
                    <form action='detail.php' method='get'>
                        <input type="hidden" name="id" value="<?php echo $row['questionId']; ?>">
                        <input type="submit" value="詳細">
                    </form>
                    <!-- ログインしているユーザーが投稿した質問のみ削除ボタンを表示 -->
                    <?php if (isset($_SESSION['id']) && $_SESSION['id'] == $row['userId']): ?>
                        <form action="questions.php<?php echo isset($_GET['page']) ? '?page=' . $_GET['page']: ''; ?>" method='post'>
                            <input type="hidden" name="id" value="<?php echo $row['questionId']; ?>">
                            <input type="submit" name="delete" value="削除">
                        </form>
                    <?php endif; ?>
                </div>
                <hr>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
<!-- ページングリンク設定 -->
<?php
$max_page = ceil($total_question / $num);
if ($max_page >= 1) {
    echo '<nav><ul class="pagination">';
    for ($i = 1; $i <= $max_page; $i++) {
        echo '<li class="page_item"><a href="questions.php?page=' . $i . '">' . $i . '</a></li>';
    }
    echo '</ul></nav>';
}
?>
    </main>
    <!-- メインここまで -->
    <?php include __DIR__ . '/../parts/parts_footer.php'; ?><!--フッターを参照しています-->
</body>

</html>