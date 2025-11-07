<?php
session_start();
$erro = "";


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['logar'])) {
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    if (($usuario == "admin" && $senha == "1234") || ($usuario == "superAdmin" && $senha == "devOnly") || 
        ($usuario == "Lury" && $senha == "01102019") || 
        ($usuario == "Luiz" && $senha == "12345")) {
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuario; 
        header("Location: inicio.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos!";
    }
}
?>