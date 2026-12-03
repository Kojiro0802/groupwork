    <header class="site-header">
        <div class="header-container">
            <div class="site-logo">
                <a class="sitelogo" href="../mainpage/test.php">アイデア倉庫</a>
            </div>
            <nav class="site-nav">
                <ul>
                    <?php//適切なページへ飛ばす ?>
                    <li><a href="../mainpage/test.php">質問一覧画面</a></li>
                </ul>
            </nav>
            <?php if (isset($_SESSION['id'])) : ?>
            <form action='logout.php' method='post'>
            <input class="btn" type='submit' value='ログアウト'>
            </form>
            <?php else : ?>
            <form action='loginform.php' method='post'>
            <input class="btn" type='submit' value='ログイン'>
            </form>
           <?php endif ;?>
        </div>
    </header>