<?php
session_start();

if(!isset ($_SESSION['id'])){
header('Location: index.php'); //ログインしていない場合はログイン画面へ飛ばす
exit;
}
?>

<?php
$questionid = (int)($_GET['id'] ?? 0); //idの番号の質問をdetailからとってくるよ
//DBに接続
$dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
$user = 'root';
$password = 'Kojiro0802';

$errorMessage = '';
$answer = '';

try {
    //DBへの接続（PDOインスタンスの作成）
    $db = new PDO($dsn, $user, $password); //どこのDB,どのユーザー、どのパスワードで
    //DBを操作する上での設定 
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    //質問データを取得
    $stmt = $db->prepare("
    SELECT q.id, q.question, q.date, u.name
    FROM question AS q
    INNER JOIN user AS u ON q.userid =u.id
    WHERE q.id = :id AND q.deleteFlg = 0");

    $stmt->bindParam(':id', $questionid, PDO::PARAM_INT);
    $stmt->execute();
    $question = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    exit('エラー:' . $e->getMessage());
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $questionid = (int)($_POST['questionid']?? $questionid);
    $userid = (int)($_SESSION['id']??($_POST['userid']?? 0));
    $answer = $_POST['answer'] ?? '';

    //前後の半角・全角スペースや開業を除いて空白のみか判定
    $trimmedAnswer = preg_replace('/\A[\p{Z}\s]+|[\p{Z}\s]+\z/u', '', $answer);

    if ($trimmedAnswer === '') {
        $errorMessage = '回答を入力してください。（空白のみの登録はできません）。';
    } elseif (mb_strlen($answer, 'UTF-8') > 256) {
        $errorMessage = '回答は256文字以内で入力してください。';
    } else {
        try {
            $date = date('Y-m-d H:i:s');
            $insertStmt = $db->prepare("
  INSERT INTO answer (questionid, userid, answer, date)
  VALUES (:questionid, :userid, :answer, :date)");

            $insertStmt->bindParam(':questionid', $questionid, PDO::PARAM_INT);
            $insertStmt->bindParam(':userid', $userid, PDO::PARAM_INT);
            $insertStmt->bindParam(':answer', $answer, PDO::PARAM_STR);
            $insertStmt->bindParam(':date', $date, PDO::PARAM_STR);
            $insertStmt->execute();
            //execute でprepareの引数（INSERT　INTOのところ）を実行する

            header('Location: detail.php?id=' . $questionid);
            exit;
        } catch (PDOException $e) {
            $errorMessage = '回答を送信できませんでした。';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">

<?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
<link rel="stylesheet" href="../../css/answer.css">
<body>

<?php include __DIR__ . '/../parts/parts_header.php'; ?><!--ヘッダーを参照しています-->
    <div class="main-container">
        <p>質問</p>

        <div class="question-box">
            <p><?php echo htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p><?php echo nl2br(htmlspecialchars($question['question'], ENT_QUOTES, 'UTF-8')); ?></p>
            <p><?php echo nl2br(htmlspecialchars($question['date'], ENT_QUOTES, 'UTF-8')); ?></p>
        </div>

        <form action="" method="post">
            <input type="hidden" name="questionid" value="<?php echo htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="hidden" name="userid" value="1">

            <p><label for="answer">回答</label></p>

            <?php if ($errorMessage !== '') : ?>
                <p class="error-message"><?php echo htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php endif; ?>

            <textarea id="answer" name="answer" rows="12" cols="64" maxlength="256" placeholder="256文字以内で登録してください。"></textarea>
            <div>
                <button type="submit">回答を登録する</button>
               <a href="detail.php?id=<?php echo htmlspecialchars((string)$questionid, ENT_QUOTES, 'UTF-8'); ?>">質問詳細画面に戻る</a>
            </div>
        </form>
    </div>

<?php include __DIR__ . '/../parts/parts_footer.php'; ?><!--ヘッダーを参照しています-->

</body>
