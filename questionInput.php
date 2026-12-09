<?php
session_start();
// ログインチェック
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}
// ページタイトル
$page_title = '質問入力画面';
// ページ固有のCSS
$extra_css = [
    '../../css/questionInput.css'
];
?>
<!DOCTYPE html>
<html lang="ja">
<?php require __DIR__ . '/../parts/parts_metahead.php'; ?>
<body>
    <!-- ヘッダー -->
    <?php require __DIR__ . '/../parts/parts_header.php'; ?>
    <main>
        <!-- エラーメッセージ表示欄 -->
        <p id="errorMessage" role="alert"></p>
        <form
            action="../parts/parts_write.php"
            method="post"
            onsubmit="return checkQuestion()"
            novalidate
        >
            <div class="form-group">
                <label for="question">
                    質問を投稿する
                </label>
                <br>
                <!-- 質問内容記入欄 -->
                <textarea
                    id="question"
                    name="question"
                    class="form-control"
                    maxlength="512"
                    rows="5"
                    placeholder="質問内容を256文字以内で入力してください"
                    required
                ></textarea>
            </div>
            <div class="form-bottom">
                <!-- ボタン配置 -->
                <div class="button-group">
                    <!-- 登録ボタン -->
                    <input
                        type="submit"
                        class="btn"
                        value="登録"
                    >
                    <!-- 戻るボタン -->
                    <input
                        type="button"
                        class="btn"
                        value="戻る"
                        onclick="location.href='./questions.php'"
                    >
                </div>
                <!-- 文字数カウント -->
                <p class="char-counter">
                    <span id="charCount">0</span> / 256
                </p>
            </div>
        </form>
    </main>
    <!-- フッター -->
    <?php require __DIR__ . '/../parts/parts_footer.php'; ?>
    <script>
        // 質問内容の入力チェック
        function checkQuestion() {
            const question = document.getElementById('question').value;
            const errorMessage = document.getElementById('errorMessage');
            // 空欄・スペースのみの場合
            if (question.trim() === '') {
                errorMessage.textContent ='質問内容を入力してください。';
                return false;
            }
            // 入力文字数が256文字を超えた場合
            if(question.length > 256){
                errorMessage.textContent = '質問内容は256文字以内で入力してください。';
                return false;
            }
            // エラーメッセージ削除
            errorMessage.textContent = '';
            return true;
        }
        // 文字数カウンター
        const question = document.getElementById('question');
        const charCount = document.getElementById('charCount');
        question.addEventListener('input', function() {
            const count = Array.from(question.value).length;
            charCount.textContent = count;
            // 256文字を超えた場合は赤文字にする
            if (count > 256) {
                charCount.style.color = 'red';
            } else {
                charCount.style.color = '';
            }
        });
    </script>
</body>
</html>