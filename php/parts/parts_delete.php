    <?php
    //データの受け取り
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    $question_id = isset($_GET['question_id']) ? intval($_GET['question_id']) : 0;
    //必須項目チェック
    if ($id <= 0) {
      header('Location: ../detail.php?id=' . $question_id);
      exit();
    }

    // DBに接続
    $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
    $user = 'root';
    $password = 'Kojiro0802';
    
    try {
      // PDOインスタンスの生成
      $db = new PDO($dsn, $user, $password);
      $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
      // プリペアドステートメントを作成
      $stmt = $db->prepare("DELETE FROM answer WHERE id = :id");
      $stmt->bindValue(':id', $id, PDO::PARAM_INT);
      //クエリの実行
      $stmt->execute();
    } catch (PDOException $e) {
      exit('エラー:' . $e->getMessage());
    }
      //削除後、質問詳細画面へ移動
    header('Location: ../mainpage/detail.php?id=' . $question_id);
    exit();
    ?>