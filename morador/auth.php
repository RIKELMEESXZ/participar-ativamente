<?php
session_start();

if (!isset($_SESSION['id_morador'])) {
    header("Location: loginMorador.php");
    exit;
}

$idMorador = $_SESSION['id_morador'];
$nome = $_SESSION['nome'];
$cpf = $_SESSION['cpf'];
