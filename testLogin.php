<?php
require_once("conexao.php");
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email']);
$senha = $_POST['senha'];

$sql = "SELECT id, nome, email, senha, tipo FROM usuarios WHERE email=? LIMIT 1";
$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($result);

if ($usuario && password_verify($senha, $usuario['senha'])) {
    $_SESSION['id']    = $usuario['id'];
    $_SESSION['nome']  = $usuario['nome'];
    $_SESSION['email'] = $usuario['email'];
    $_SESSION['tipo']  = $usuario['tipo'];

    session_regenerate_id(true);

    if ($usuario['tipo'] === 'admin') {
        header("Location: crud.php");
        exit;
    } else {
        header("Location: sistema.php");
        exit;
    }
} else {
    header("Location: login.php?erro=login");
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($conexao);
