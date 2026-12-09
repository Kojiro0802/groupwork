<?php
  session_start();  // セッション開始
?>
<?php include __DIR__ . '/../parts/parts_instance.php'; ?><!--データベースログインを参照しています-->
<?php
  if (isset($_SESSION['id'])){
    // セッションにユーザIDがある=ログインしている
    // ログイン済みならトップページに遷移する
    header('Location: question.php');
    exit();
  } else if (isset($_POST['viewName']) && isset($_POST['pass']) && isset($_POST['loginId'])){

    $loginId = $_POST['loginId'];
    $pass = $_POST['pass'];
    $name = $_POST['viewName'];

    // 空白を入力した際の判定
    if($name == '' || $pass == '' || $loginId == ''){
        $_SESSION['err'] = "入力してください。";
        header("Location: userAdd.php");
        exit();
    }

    // ログインIDの文字数のチェック
    if(!preg_match("/^.{6,}$/u", $loginId)){
        $_SESSION['err'] = "利用者IDは6文字以上を入力してください。";
        header("Location: userAdd.php");
        exit();
    }

    // パスワードの文字数のチェック
    if(!preg_match("/^.{8,}$/u", $pass)){
        $_SESSION['err'] = "パスワードは8文字以上を入力してください。";
        header("Location: userAdd.php");
        exit();
    }

    // データベース接続の情報
    $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
    $user = 'root';
    $password = 'Kojiro0802';

    try{
        $db = new PDO($dsn, $user, $password);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        $stmt = $db->prepare("
            INSERT INTO user(loginId, password, name)
            VALUES(:loginId, :pass, :name)"
        );

        $stmt->bindParam(':loginId', $loginId, PDO::PARAM_STR);
        $stmt->bindParam(':pass', $pass, PDO::PARAM_STR);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);

        $stmt->execute();

        header('Location: index.php');
        exit();
    } catch (PDOException $e){
        exit('エラー：' . $e->getMessage());
    }
  }

?>
<!DOCTYPE html>
<html lang="ja">
    <?php $page_title = '登録ページ';?><!--ここにページのタイトルを入れてください-->
    <?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
    <link rel="stylesheet" href="../../css/userAdd.css">
<body>
    <?php include __DIR__ . '/../parts/parts_header.php'; ?><!--ヘッダーを参照しています-->
    <div class="userAdd_input_area">
    <form action="userAdd.php" method="post" class="form">
        <div class="form-row">
            <?php
                if(isset($_SESSION['err'])){
                    echo '<p class="e-massage">' . $_SESSION['err'] . "</p>";
                    unset($_SESSION['err']);
                }
            ?>
        </div>
        <div class="form-row">
            <label class="form-label" for="viewName">表示名</label>
            <input class="form-input" type="text" name="viewName" value="">
        </div>
        <div class="form-row">
            <label class="form-label" for="loginId">利用者ID</label>
            <input class="form-input" type="text" name="loginId" value="">
        </div>
        <div class="form-row">
            <label class="form-label" for="pass">パスワード</label>
            <input class="form-input" type="text" name="pass" value="">
        </div>
        <div class="form-row">
            <input type="submit" value="登録">
        </div>
        <div class="form-row">
          <p class="back"><a href="index.php">戻る</a></p>
        </div>
    </form>
    </div>
    <?php include __DIR__ . '/../parts/parts_footer.php'; ?><!--フッターを参照しています-->
</body>
</html>