<?php
//セッションの開始、保持
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<?php $page_title = 'ログインページ';?><!--ここにページのタイトルを入れてください-->
<?php include __DIR__ . '/../parts/parts_metahead.php'; ?><!--cssの読み込みとかをまとめてあります-->
</head>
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

<form action='result.php' method='post'>
<p>ID</p>
<input type='text' name='loginId'>
<p>パスワード</p>
<input type='text' name='password'>
</br>
<input class="btn" type='submit' value='ログイン'>
</form>

<?php endif; ?>
    <?php include __DIR__ . '/../parts/parts_footer.php'; ?><!--フッターを参照しています-->
</body>
</html>