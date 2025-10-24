<?php
$connect = new mysqli("localhost", "root", "", "newsdb");
if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

?>