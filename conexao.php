<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$host = "localhost";
$user = "root";
$password = "";
$database = "bd_comunidade_pinhal";

$con = new mysqli($host, $user, $password, $database) or die('Erro ao conectar com BD');
