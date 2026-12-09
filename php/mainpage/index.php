<?php
//セッションの開始、保持
session_start();
  if (isset($_SESSION['id'])){
    // ログイン済みで遷移先を各ページに振り分け
    //うまくページ遷移しなければsessionをpostに変えたりしてみる。
    if($_SESSION['page'] == "question"){
          header('Location: questionInput.php');
          exit();
    } else if($_SESSION['page'] == "detail"){
          header('Location: answer.php');
          exit();
    }
    // 直接アクセスでログインならquestionページに遷移する
    //header('Location: question.php');
    header('Location: questions.php');
    exit();
  } else if (isset($_POST['loginId']) && isset($_POST['password'])){

    $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
    $user = 'root';
    $password = 'Kojiro0802';

    try {
      $db = new PDO($dsn, $user, $password);
      $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
      // プリペアドステートメントを作成
      $stmt = $db->prepare("SELECT * FROM user WHERE loginId=:loginId AND password=:pass");

      // パラメータ割り当て
      $stmt->bindParam(':loginId', $_POST['loginId'], PDO::PARAM_STR);
      $stmt->bindValue(':pass', $_POST['password'], PDO::PARAM_STR);
      // クエリ実行
      $stmt->execute();

      if ($row = $stmt->fetch()){
        // ユーザが存在していたら、セッションにユーザIDをセット
        $_SESSION['id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        header('Location: index.php');
        exit();
      } else {
        // 1レコードも取得できなかったとき
        // ユーザ名・パスワードが間違っている場合はエラーを表示
        // もう一度ログインフォームを表示
        $_SESSION['err'] = "ログインできませんでした。";
        header('Location: index.php');
        exit();
      }
    } catch (PDOException $e){
      exit('エラー：' . $e->getMessage());
    }
  }

?>

<!DOCTYPE html>
<html>
<?php $page_title = 'ログインページ';?><!--ここにページのタイトルを入れてください-->
<?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
<link rel="stylesheet" href="../../css/index.css">
<body>
<?php include __DIR__ . '/../parts/parts_header.php'; ?><!--ヘッダーを参照しています-->

<!--適当な文字を置きました-->
<h1><font size='5'>ログインページ</font></h1>

<!--ログイン中(id)-->
<?php if (isset($_SESSION['id'])) : ?>

<p>
<font size='5'>ようこそ</font>
</p>
<p><?php echo $_SESSION['name']; ?>さん</p>
<p><a href='logout.php'>ログアウト</a></p>

<?php else : ?>



<div class="login_input_area">
  <form action="index.php" method="post" class="form">
    <div class="form-row">
      <?php
        if(isset($_SESSION['err'])){
          echo '<p class="e-massage">' . $_SESSION['err'] . "</p>";
          unset($_SESSION['err']);
        }
      ?>
  </div>
    <div class="form-row">
      <label class="form-label" for="loginId">ID</label>
      <input class="form-input" type="text" name="loginId" value="">
    </div>
    <div class="form-row">
      <label class="form-label" for="password">パスワード</label>
      <input class="form-input" type="password" name="password" value="">
    </div>
    <div class="form-row">
      <input class="btn" type='submit' value='ログイン'>
    </div>
    <div class="form-row">
      <p class="newRegister"><a href="userAdd.php">新規登録</a></p>
    </div>
  </form>
</div>

<a href="userAdd.php">新規登録</a>
<?php endif; ?>
    <?php include __DIR__ . '/../parts/parts_footer.php'; ?><!--フッターを参照しています-->
</body>
</html>