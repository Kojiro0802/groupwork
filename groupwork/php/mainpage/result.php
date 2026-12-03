<?php
//セッションの開始、保持
session_start();
//SQLの場所の定義(SQLの場所によって変更してください)
$mysql    = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
//SQLユーザーの定義(SQLユーザーによって変更してください)
$user     = 'root';
//SQLユーザーのパスワードの定義(SQLユーザーによって変更してください)
$password = 'Kojiro0802';

//loginform.phpから送られてきた値の保持
$loginId = $_POST['loginId'];
//loginform.phpから送られてきた値の保持
$pass = $_POST['password'];

//どちらかの値が入力していないときの処理
if (empty($loginId) || empty($pass)) {
	$output = '入力してください';
} 
//ID、パスワード両方入力されているときの処理
else {
	//せーたベースへの接続
	try {
		//PDOインスタンスの作成
		$db     = new PDO($mysql,$user,$password);
		//データベースの参照
		$select = "SELECT * FROM user WHERE loginId = '$loginId' AND password = '$pass'";
		//クエリを設定
		$res    = $db->query($select);
		//クエリの実行
		$res->execute();
	} 
	//接続できなかった時のエラーメッセージ
	catch (PDOException $e) {	
		echo '接続エラー: ' . $e->getMessage();
	}
	//ID、パスワードどちらかが間違っていたらログインさせない
	if ($res->rowCount() < 1) {
		$output = 'ログインできませんでした';
	} 
	//ID、パスワード両方あっていた時の処理
	else {
		//実行結果の抜き出しとログインできた通知
		$row = $res->fetch();
		$_SESSION['id']   = $row['id'];
		$_SESSION['name'] = $row['name'];
		$_SESSION['loginId'] = $row['loginId'];
		$output = 'ログインできました';
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<!--ページタイトル(変更して大丈夫です)-->
<title>ログイン</title>
</head>
<body>
<!--適当な文字を置きました-->
<h1><font size='5'>ログイン情報確認</font></h1>
<!--入力条件にによって変更-->
<p><?php echo $output; ?></p>
<p><a href='loginform.php'>ログインページへ戻る</a></p>
</body>
</html>