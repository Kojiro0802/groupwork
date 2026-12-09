<?php
//セッションの開始、保持
session_start();
//SQLの場所の定義(SQLの場所によって変更してください)
$mysql    = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
//SQLユーザーの定義(SQLユーザーによって変更してください)
$user     = 'root';
//SQLユーザーのパスワードの定義(SQLユーザーによって変更してください)
$password = 'Kojiro0802';

$questionid    = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$errorMessage   = '';
$successMessage = '';

$loginUserId = filter_var($_SESSION['id'] ?? null, FILTER_VALIDATE_INT);

try {
    $pdo = new PDO($mysql, $user, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    exit('DB接続エラー: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

if (!$questionid) {
    exit('不正な質問IDです。');
}

// 2. URLなどから編集対象の質問IDを取得し、DBから質問データを取得
$stmt = $pdo->prepare('SELECT * FROM question WHERE id = :id AND deleteFlg = 0');
$stmt->execute([':id' => $questionid]);
$question = $stmt->fetch();
if (!$question) {
    exit('対象の質問が見つかりません。');
}

if ($loginUserId === false || $loginUserId === null || (int)$question['userId'] !== $loginUserId) {
    exit('不正なユーザーです');
}

// エラー時で入力途中の値がある場合はそれを残し、それ以外はDBの最新値を表示

$currentBody = $question['question'] ?? '';


// フォームの初期値（DBにある現在の質問文を設定。）
$currentBody = $question['question'] ?? '';

// 2. ほかのページやこのフォームからPOSTで質問内容が送られてきた場合の処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedBody = trim($_POST['question'] ?? '');

    if ($postedBody === '') {
        $errorMessage = '質問内容を入力してください。';
        $currentBody = $postedBody; // 入力中の内容を保持
    } else {
// <▼▼▼ UPDATE文に id と deleteFlg の条件を追加 ▼▼▼>
        // DBの質問内容を更新する
        $updateStmt = $pdo->prepare('UPDATE question SET question = :body WHERE id = :id AND userId = :userId AND deleteFlg = 0');
        $updateStmt->execute([
            ':body'   => $postedBody,
            ':id'     => $questionid,
            ':userId' => $loginUserId,
        ]);
        // <▲▲▲ ここまで ▲▲▲>

        $currentBody    = $postedBody;
        $successMessage = '質問内容を更新しました。';
    }
}


?>


<!DOCTYPE html>
<html lang="ja">
<?php $page_title = '質問編集';?><!--ここにページのタイトルを入れてください-->
<?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
<link rel="stylesheet" href="../../css/questionEdit.css">

<body>
    <?php include __DIR__ . '/../parts/parts_header.php'; ?><!--ヘッダーを参照しています-->

    <main>
        <h1>質問編集画面</h1>
<div class = "message-area">
<?php if ($errorMessage !== ''): ?>
            <p style="color: red;"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <?php if ($successMessage !== ''): ?>
            <p style="color: green;"><?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        </div>

        <div class = "formaction">
        <form action="questionEdit.php?id=<?= htmlspecialchars((string)$questionid, ENT_QUOTES, 'UTF-8') ?>" method="post">
            <div>
                <label for="body">質問内容</label><br>
                <textarea id="body" name="question"maxlength="512"rows="5" ><?= htmlspecialchars($currentBody, ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <button type="submit">更新する</button>
            <button><a href="test.php?id=<?= htmlspecialchars((string)$questionid, ENT_QUOTES, 'UTF-8') ?>" class="back-btn">戻る</a></button>
        </form>
        </div>
    </main>


    <?php include __DIR__ . '/../parts/parts_footer.php'; ?><!--フッターを参照しています-->
</body>

</html>