create database ideastock;

use ideastock;

create table user(
    id int auto_increment primary key
    ,loginId varchar(10) unique not null
    ,password varchar(10) unique not null
    ,name varchar(10) not null
);

create table question(
    id int auto_increment primary key
    ,userId int not null
    ,foreign key(userId) references user(id)
    ,question varchar(256) not null
    ,date DateTime not null
    ,deleteFlg tinyint(1) not null default'0'
);

create table answer(
    id BigINT auto_increment primary key
    ,questionId int not null
    ,foreign key(questionId) references question(id)
    ,userId int not null
    ,foreign key(userId) references user(id)
    ,answer varchar(256) not null
    ,date DateTime not null
    ,deleteFlg tinyint(1) not null default'0'
);

INSERT INTO user (id, loginId, password, name) VALUES
(1, 'user01', 'pass01', '佐藤 健'),
(2, 'user02', 'pass02', '鈴木 一郎'),
(3, 'user03', 'pass03', '高橋 誠'),
(4, 'user04', 'pass04', '田中 結衣'),
(5, 'user05', 'pass05', '伊藤 拓海'),
(6, 'user06', 'pass06', '渡辺 直樹'),
(7, 'user07', 'pass07', '山本 薫'),
(8, 'user08', 'pass08', '中村 葵'),
(9, 'user09', 'pass09', '小林 翼'),
(10, 'user10', 'pass10', '加藤 蓮'),
(11, 'user11', 'pass11', '吉田 杏'),
(12, 'user12', 'pass12', '山田 太郎'),
(13, 'user13', 'pass13', '佐々木 凛'),
(14, 'user14', 'pass14', '山口 翔'),
(15, 'user15', 'pass15', '斎藤 陽菜');

INSERT INTO question (id, userId, question, date, deleteFlg) VALUES
(1, 1, 'おすすめのプログラミング言語は何ですか？', '2026-11-01 11:00:00', 0),
(2, 2, 'MySQLで日付の比較をする方法は？', '2026-11-02 13:00:00', 0),
(3, 3, 'PythonとJavaの違いを教えてください。', '2026-11-03 15:00:00', 0),
(4, 4, 'Gitのコミットメッセージの書き方のコツは？', '2026-11-04 15:00:00', 0),
(5, 5, '初心者向けのWeb開発チュートリアルはありますか？', '2026-11-05 13:00:00', 0),
(6, 6, 'データベースのインデックスとは何ですか？', '2026-11-06 15:00:00', 0),
(7, 7, 'HTMLとCSSの基本を学ぶのに良いサイトは？', '2026-11-07 11:00:00', 0),
(8, 8, 'JavaScriptの非同期処理について教えてください。', '2026-11-08 12:00:00', 0),
(9, 9, 'APIとは何ですか？簡単に説明してほしいです。', '2026-11-09 11:00:00', 0),
(10, 10, 'Linuxの基本コマンドでよく使うものは？', '2026-11-10 14:00:00', 0),
(11, 11, 'SQLのJOINの使い分けが分かりません。', '2026-11-11 14:00:00', 0),
(12, 12, 'Dockerを使うメリットは何ですか？', '2026-11-12 11:00:00', 0),
(13, 13, 'VS Codeのおすすめ拡張機能は？', '2026-11-13 15:00:00', 0),
(14, 14, '正規表現の基本的な使い方を知りたいです。', '2026-11-14 13:00:00', 0),
(15, 15, 'オブジェクト指向プログラミングとは？', '2026-11-15 15:00:00', 0);

INSERT INTO answer (id, questionId, userId, answer, date, deleteFlg) VALUES
(1, 1, 4, '用途によりますが、初心者にはPythonやJavaScriptが人気です！', '2026-11-01 21:00:00', 0),
(2, 2, 5, 'WHERE date_column >= \'2026-01-01\' のように文字列で比較できますよ。', '2026-11-02 22:00:00', 0),
(3, 3, 6, 'Pythonはシンプルで、Javaは堅牢なシステム開発に向いています。', '2026-11-03 17:00:00', 0),
(4, 4, 7, '「何を」「なぜ」変更したかを簡潔に書くのがポイントです。', '2026-11-04 20:00:00', 0),
(5, 5, 8, '公式ドキュメントや、Progate、MDNなどが分かりやすくておすすめです。', '2026-11-05 18:00:00', 0),
(6, 6, 9, '本でいう「目次」のようなもので、データ検索を高速化する仕組みです。', '2026-11-06 16:00:00', 0),
(7, 7, 10, 'まずはMDN Web Docsを一通り読んで手を動かすのが一番です！', '2026-11-07 21:00:00', 0),
(8, 8, 11, 'async/awaitを使うと、同期処理のようにすっきり書けます。', '2026-11-08 22:00:00', 0),
(9, 9, 12, 'ソフトウェア同士が情報をやり取りするための窓口のようなものです。', '2026-11-09 18:00:00', 0),
(10, 10, 13, 'ls, cd, pwd, mkdir あたりは毎日必ず使いますね。', '2026-11-10 19:00:00', 0),
(11, 11, 14, '基本はINNER JOIN（一致するデータ）とLEFT JOIN（左側全件）です。', '2026-11-11 16:00:00', 0),
(12, 12, 15, 'どの環境でも全く同じようにアプリを動かせるのが最大の利点です。', '2026-11-12 20:00:00', 0),
(13, 13, 1, 'Prettier（整形）とGitLens（Git履歴確認）は必須級だと思います。', '2026-11-13 17:00:00', 0),
(14, 14, 2, 'まずは文字の完全一致や、[0-9]などの数字の表現から始めると良いです。', '2026-11-14 21:00:00', 0),
(15, 15, 3, 'データと処理を「モノ（オブジェクト）」としてまとめて扱う考え方です。', '2026-11-15 16:00:00', 0);