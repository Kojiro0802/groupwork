<?php
$questionid = (int)($_POST['questionid']?? 0);//入力した回答の受取
$userid = (int)($_POST['userid'] ?? 1);//セッションが決まるまで仮の１
$answer = trim($_POST['answer']??''); 
$date = date('Y-m-d H:i:s');

if ($answer === ''){
header("Location: answer.php"); //回答欄が空白の場合answerに戻る
exit();
}

//DBに接続
$dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8'; //dbnameはどのデータベースを使うかの指定
$user = 'root'; 
$password = 'pass';

//エラー（例外）処理
try{
  //DBへの接続（PDOインスタンスの作成　）
  $db = new PDO($dsn, $user, $password); //どこのDB,どのユーザー、どのパスワードで
  //DBを操作する上での設定
  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
   //プリペアドステートメントの作成
   //実行するSQL文を用意

  $stmt = $db->prepare("
  INSERT INTO answer (questionid, userid, answer, date)
  VALUES (:questionid, :userid, :answer, :date)"); 

  //「：名前」の書き方をプレースホルダーという実行するSQLの情報を格納したものbindParamの機能を使用して値の埋め込み

$stmt->bindParam(':questionid', $questionid, PDO::PARAM_INT); 
$stmt->bindParam(':userid', $userid, PDO::PARAM_INT);
$stmt->bindParam(':answer', $answer, PDO::PARAM_STR);
$stmt->bindParam(':date', $date, PDO::PARAM_STR);
$stmt->execute();
 //execute でprepareの引数（INSERT　INTOのところ）を実行する

header('Location: detail.php?id=' . $questionid);
exit();
}catch (PDOException $e){
  exit('エラー:' . $e->getMessage());
}
?>

