<?php
$label_option = $_POST["label_option"];
$memo = $_POST["memo"];
$date = $_POST["date"];
$duration = $_POST["duration"];
$label_color = $_POST["label_color"];


$writeData = "{$date},{$label_option},{$label_color},{$duration},{$memo}\n";

// 該当ファイルを開く a=書き込み
$file = fopen('data/kiroku.text','a');
// 開いたファイルを他の人がいじれないようにする
flock($file, LOCK_EX);
// 該当ファイルに上書き
fwrite($file,$writeData);
// 該当ファイルのロックを外す
flock($file, LOCK_UN);
// ファイルを閉じる
fclose($file);

// データ入力画面に移動する
header("Location:main.php");
exit();