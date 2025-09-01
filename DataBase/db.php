<?php
session_start();
$host = "localhost";
$username = "root";
$password = "";
$db = "engislam";
$charset = "utf8mb4";
$connect = mysqli_connect($host, $username, $password, $db);