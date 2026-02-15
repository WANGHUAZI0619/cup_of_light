<?php
$host = 'localhost';
$user = 'root';
$pass = '';            // XAMPP 默认密码为空
$dbname = 'cup_of_light';

$mysqli = new mysqli($host, $user, $pass, $dbname);

if ($mysqli->connect_errno) {
    die("数据库连接失败：" . $mysqli->connect_error);
}

$mysqli->set_charset('utf8mb4');
?>
