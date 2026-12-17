<?php
// h() 関数（XSS対策）を用意する
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES);
}

// ファイルの内容を読み込む（file_get_contents）
$data = file_get_contents('data/data.txt');

// h() を通してから、改行を<br>に変換して出力（nl2br）
echo nl2br(h($data));

// explodeで1行を分割してみる（コマ3の最後）
$items = explode(".", $data);
echo "<pre>";
    var_dump($items);
echo "</pre>";

?>