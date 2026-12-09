<?php
session_start();

// ページ固有のCSS
$extra_css = [
  '../../css/detail.css'
];
?>

<?php
// DBに接続
$dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
$user = 'root';
$password = 'Kojiro0802';

try {
  // PDOインスタンスの生成
  $db = new PDO($dsn, $user, $password);
  $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
  $id = $_GET['id'] ?? null;

  // 質問内容を取得（プリペアドステートメントを作成）
  $stmt = $db->prepare("
        SELECT
            question.id,
            question.question,
            question.date,
            user.name
        FROM question INNER JOIN user
        ON question.userId = user.id
        WHERE question.id = :id
        AND question.deleteFlg = 0
    ");
  // 質問内容のidを基準に紐づけ
  $stmt->bindParam(':id', $id, PDO::PARAM_INT);
  // クエリの実行
  $stmt->execute();
  // PHP用の配列に調整
  $question = $stmt->fetch(PDO::FETCH_ASSOC);

  // 回答内容を取得（プリペアドステートメントを作成）
  $stmt = $db->prepare("
        SELECT
            answer.id,
            answer.answer,
            answer.date,
            user.name
        FROM answer
        INNER JOIN user
        ON answer.userId = user.id
        WHERE answer.questionId = :questionId
        AND answer.deleteFlg = 0
        ORDER BY answer.date ASC
    ");
  // 質問内容のidを基準に紐づけ
  $stmt->bindParam(':questionId', $id, PDO::PARAM_INT);
  // クエリの実行
  $stmt->execute();
  $answer = $stmt->fetchAll(PDO::FETCH_ASSOC);  //count関数で0の場合、正常に 0 を返すようにfetchAllを使用
} catch (PDOException $e) {
  exit("エラー：" . $e->getMessage());
}

?>

<!DOCTYPE html>
<html>

<head>
  <?php $page_title = '質問詳細画面'; ?><!--ここにページのタイトルを入れてください-->
  <?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
</head>

<body>
  <?php include __DIR__ . '/../parts/parts_header.php'; ?><!--ヘッダーを参照しています-->

  <main>
    <!--質問内容-->
    <label for="question" class="item">質問</label><br>
    <ul class="frame">
      <!--質問者氏名-->
      <p class="QA-name">
        <?= $question['name'] ?>
      </p>
      <!--質問内容-->
      <p class="QA-content">
        <?= $question['question'] ?>
      </p>
      <!--投稿時間-->
      <p class="QA-time">
        <?= $question['date'] ?>
      </p>
      <!--回答ボタン-->
      <button type="submit" value="return"><a class="nav-link" href="answer.php?id=<?= htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8') ?>">回答</a></button>
      <?php if (count($answer) === 0): ?>
        <!--編集ボタン-->
        <button type="submit" value="return"><a class="nav-link" href="questionEdit.php?id=<?= htmlspecialchars($question['id'], ENT_QUOTES, 'UTF-8') ?>">編集</a></button>
      <?php endif; ?><br>
    </ul><br>


    <!--回答内容-->
    <label for="answer" class="item">回答</lavel><br>

      <?php if (count($answer) > 0): ?>
        <?php foreach ($answer as $ans): ?>

          <ul class="frame">
            <p class="QA-name"><!--回答者氏名-->
              <?= $ans['name'] ?>
            </p>
            <p class="QA-content"><!--回答内容-->
              <?= $ans['answer'] ?>
            </p>
            <p class="QA-time"><!--投稿時間-->
              <?= $ans['date'] ?>
            </p>

            <!--削除ボタン-->
            <button type="button" onclick="location.href='../parts/parts_delete.php?id=<?= $ans['id'] ?>&question_id=<?= $question['id'] ?>'">削除</button><br>
          </ul>
        <?php endforeach; ?>
        <!--未回答の場合の表示-->
      <?php else: ?>
        <p class="QA-name">まだ回答はありません。</p>
      <?php endif; ?>

  </main>
  <!--戻るボタン-->
  <button type="submit" value="return"><a class="nav-link" href="questions.php">戻る</a></button>
  <!--フッターを参照しています-->
  <?php include __DIR__ . '/../parts/parts_footer.php'; ?>
</body>

</html>