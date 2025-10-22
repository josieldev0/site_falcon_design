<?php
require_once "conexao.php";
session_start();

if (isset($_POST['acao'])) {
    $acao = $_POST['acao'];
    $erro = '';
    $valores = $_POST;

    if ($acao === 'criar') {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
        $data_nascimento = $_POST['data_nascimento'];

        $sql = "INSERT INTO usuarios (nome, email, telefone, senha, data_nascimento) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $nome, $email, $telefone, $senha, $data_nascimento);

        try {
            mysqli_stmt_execute($stmt);
            $_SESSION['mensagemSucesso'] = "Usuário adicionado com sucesso!";
            header("Location: crud.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $_SESSION['mensagemErro'] = "Erro: email ou telefone já cadastrado!";
            } else {
                $_SESSION['mensagemErro'] = "Erro ao cadastrar: " . $e->getMessage();
            }
            $_SESSION['valores'] = $valores;
            header("Location: crud.php");
            exit;
        }
    }

    if ($acao === 'editar') {
        $id = $_POST['id'];
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $data_nascimento = $_POST['data_nascimento'];

        if (!empty($_POST['senha'])) {
            $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios 
                    SET nome=?, email=?, telefone=?, senha=?, data_nascimento=? 
                    WHERE id=?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "sssssi", $nome, $email, $telefone, $senha, $data_nascimento, $id);
        } else {
            $sql = "UPDATE usuarios 
                    SET nome=?, email=?, telefone=?, data_nascimento=? 
                    WHERE id=?";
            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "ssssi", $nome, $email, $telefone, $data_nascimento, $id);
        }

        try {
            mysqli_stmt_execute($stmt);
            $_SESSION['mensagemSucesso'] = "Usuário editado com sucesso!";
            header("Location: crud.php");
            exit;
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $_SESSION['mensagemErro'] = "Erro: email ou telefone já cadastrado!";
            } else {
                $_SESSION['mensagemErro'] = "Erro ao editar: " . $e->getMessage();
            }
            $_SESSION['valores'] = $valores;
            header("Location: crud.php");
            exit;
        }
    }

    if ($acao === 'deletar') {
        $id = $_POST['id'];

        $sql = "DELETE FROM usuarios WHERE id=?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $_SESSION['mensagemSucesso'] = "Usuário excluído com sucesso!";
        header("Location: crud.php");
        exit;
    }
}
?>
