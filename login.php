<?php
session_start();
$mensagemErro = '';
$mensagemSucesso = '';

if (isset($_GET['erro']) && $_GET['erro'] === 'login') {
    $mensagemErro = "Email ou senha incorretos!";
}

if (isset($_GET['sucesso']) && $_GET['sucesso'] === '1') {
    $mensagemSucesso = "Cadastro realizado com sucesso! Faça login.";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="mb-4 text-center">Login</h2>

                        <?php if (!empty($mensagemErro)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($mensagemErro) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($mensagemSucesso)): ?>
                            <div class="alert alert-success">
                                <?= htmlspecialchars($mensagemSucesso) ?>
                            </div>
                        <?php endif; ?>

                        <form action="testLogin.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Senha</label>
                                <input type="password" name="senha" class="form-control" placeholder="Senha" required>
                            </div>

                            <button type="submit" class="btn btn-dark w-100">Entrar</button>
                        </form>

                        <div class="mt-3 text-center">
                            <a href="cadastro.php" class="btn btn-outline-dark w-5">Cadastre-se</a>
                            <a href="index.html" class="btn btn-outline-danger w-5">Voltar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
