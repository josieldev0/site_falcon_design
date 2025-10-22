<?php
require_once("conexao.php");

$mensagemErro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $telefone = isset($_POST['telefone']) ? trim($_POST['telefone']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : '';
    $data_nascimento = isset($_POST['data_nascimento']) ? $_POST['data_nascimento'] : NULL;

    if (empty($nome) || empty($email) || empty($senha)) {
        $mensagemErro = "Por favor, preencha todos os campos obrigatórios!";
    } else {
        $senha_hashed = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome, email, telefone, senha, data_nascimento) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conexao, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssss", $nome, $email, $telefone, $senha_hashed, $data_nascimento);

            try {
                mysqli_stmt_execute($stmt);
                header("Location: login.php?sucesso=1");
                exit;
            } catch (mysqli_sql_exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    $mensagemErro = "Erro: email ou telefone já cadastrado!";
                } else {
                    $mensagemErro = "Erro ao cadastrar: " . $e->getMessage();
                }
            }

            mysqli_stmt_close($stmt);
        } else {
            $mensagemErro = "Erro de preparação: " . mysqli_error($conexao);
        }
    }
}

mysqli_close($conexao);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Cadastro de Usuário</h2>

    <div class="mb-3">
        <a href="index.html" class="btn btn-outline-danger btn-sm">Voltar</a>
    </div>

    <?php if (!empty($mensagemErro)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($mensagemErro) ?>
        </div>
    <?php endif; ?>

    <form action="cadastro.php" method="POST">
        <div class="mb-3">
            <label>Nome *</label>
            <input type="text" name="nome" class="form-control"
                   value="<?= isset($nome) ? htmlspecialchars($nome) : '' ?>" required>
        </div>

        <div class="mb-3">
            <label>Email *</label>
            <input type="email" name="email" class="form-control"
                   value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
        </div>

        <div class="mb-3">
            <label>Telefone</label>
            <input type="text" name="telefone" class="form-control"
                   value="<?= isset($telefone) ? htmlspecialchars($telefone) : '' ?>">
        </div>

        <div class="mb-3">
            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento" class="form-control"
                   value="<?= isset($data_nascimento) ? htmlspecialchars($data_nascimento) : '' ?>">
        </div>

        <div class="mb-3">
            <label>Senha *</label>
            <input type="password" name="senha" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-dark">Cadastrar</button>
    </form>
</div>

</body>
</html>
