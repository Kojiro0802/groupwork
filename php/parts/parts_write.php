<?php
session_start();

// POST送信の確認
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location:../mainpage/loginform.php');
    exit();
}

// データ受け取り
$userId = $_SESSION['id'] ?? null;
$question = trim($_POST['question'] ?? '');

// ログインチェック
if ($userId === null) {
    header('Location:../mainpage/login.php');
    exit();
}

// 質問欄入力チェック
if ($question === '') {
    exit('質問を入力してください。');
}

// 文字数チェック
if (mb_strlen($question, 'UTF-8') > 256) {
    exit('質問は256文字以内で入力してください。');
}

// DB接続情報
$dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8mb4';
$dbUser = 'root';
$dbPassword = 'Kojiro0802';

try {
    // PDOインスタンスの作成
    $db = new PDO($dsn, $dbUser, $dbPassword);

    // エラー処理の設定
    $db->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // エミュレートプリペアドステートメントの無効化
    $db->setAttribute(
        PDO::ATTR_EMULATE_PREPARES,
        false
    );

    // プリペアドステートメントを作成
    $stmt = $db->prepare("
        INSERT INTO question(userId, question, date)
        VALUES(:userId, :question, NOW())
    ");

    // プリペアドステートメントにパラメータを割り当てる
    $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
    $stmt->bindParam(':question', $question, PDO::PARAM_STR);

    // クエリの実行
    $stmt->execute();

    // 質問一覧画面へ移動
    header('Location:../mainpage/questions.php');
    exit();

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('データベース処理でエラーが発生しました。');
}
?>
