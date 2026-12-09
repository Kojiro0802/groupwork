<?php
//PDOインスタンスの生成
function Connect(): PDO
{
    $dsn = 'mysql:host=localhost;dbname=ideastock;charset=utf8';
    $user = 'root';
    $password = 'Kojiro0802';

    try {
        $db = new PDO($dsn, $user, $password);
        $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        return $db;
    } catch (PDOException $err) {
        exit("エラー:" . $err->getMessage());
    }
}

//DBから質問表示に必要な情報を２次元連想配列で取得
function getQuestion(): array | false
{
    try{
    $db = Connect();
    $sql = "SELECT question.id AS questionId,
                   user.name,
                   question.question,
                   question.date,
                   user.id AS userId
            FROM user
            INNER JOIN question ON user.id = question.userId
            WHERE question.deleteFlg = 0
            ORDER BY question.date DESC, question.id DESC";

    $stmt = $db->prepare($sql);

    if (!$stmt->execute()) {
        return false;
    }

    //２次元連想配列として返す
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $err) {
        exit("ページの読み込みに失敗しました" . $err->getMessage());
    }
}

// 質問と質問IDに紐つく回答もDBから論理削除
function deleteQuestion(int $questionId): bool
{
    try {
        $db = Connect();

        // 質問の論理削除
        $sql = "UPDATE question SET deleteFlg = 1 WHERE id = :questionId";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':questionId', $questionId, PDO::PARAM_INT);
        $delQuestion = $stmt->execute();

        // 質問に紐づく回答の論理削除
        $sqlA = "UPDATE answer SET deleteFlg = 1 WHERE questionId = :questionId";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':questionId', $questionId, PDO::PARAM_INT);
        $delAnswer = $stmt->execute();

        // 質問と回答の削除true:削除成功
        return $delQuestion && $delAnswer;
    } catch (PDOException $err) {
        return false;
    }
}
?>