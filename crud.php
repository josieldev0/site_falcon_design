<?php
require_once "conexao.php";
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: login.php?erro=permissao");
    exit;
}

$mensagemErro = $_SESSION['mensagemErro'] ?? '';
$mensagemSucesso = $_SESSION['mensagemSucesso'] ?? '';
$valores = $_SESSION['valores'] ?? [];

unset($_SESSION['mensagemErro'], $_SESSION['mensagemSucesso'], $_SESSION['valores']);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Gerenciamento de Usuários</h2>

    <div class="mb-3">
        <a href="login.php" class="btn btn-outline-danger btn-sm">Sair</a>
    </div>

    <?php if (!empty($mensagemErro)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($mensagemErro) ?></div>
    <?php endif; ?>

    <?php if (!empty($mensagemSucesso)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($mensagemSucesso) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">Adicionar Usuário</div>
        <div class="card-body">
            <form action="acoes.php" method="POST">
                <input type="hidden" name="acao" value="criar">

                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="nome" class="form-control" placeholder="Nome"
                               value="<?= $valores['nome'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-3">
                        <input type="email" name="email" class="form-control" placeholder="Email"
                               value="<?= $valores['email'] ?? '' ?>" required>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="telefone" class="form-control" placeholder="Telefone"
                               value="<?= $valores['telefone'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="data_nascimento" class="form-control"
                               value="<?= $valores['data_nascimento'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <input type="password" name="senha" class="form-control" placeholder="Senha" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-dark w-100">Adicionar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Usuários Cadastrados</div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Email</th>
                        <th>Telefone</th>
                        <th>Data de Nascimento</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT id, nome, email, telefone, data_nascimento FROM usuarios";
                $stmt = mysqli_prepare($conexao, $sql);
                mysqli_stmt_execute($stmt);
                $resultado = mysqli_stmt_get_result($stmt);

                while ($row = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['nome']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['telefone']) ?></td>
                        <td><?= htmlspecialchars($row['data_nascimento']) ?></td>
                        <td>
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#editarModal<?= $row['id'] ?>">Editar</button>

                            <form action="acoes.php" method="POST" class="d-inline">
                                <input type="hidden" name="acao" value="deletar">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Deseja excluir este usuário?')">Excluir</button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editarModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="acoes.php" method="POST">
                                    <input type="hidden" name="acao" value="editar">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">

                                    <div class="modal-header">
                                        <h5 class="modal-title">Editar Usuário</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Nome</label>
                                            <input type="text" name="nome" class="form-control"
                                                   value="<?= htmlspecialchars($row['nome']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" class="form-control"
                                                   value="<?= htmlspecialchars($row['email']) ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Telefone</label>
                                            <input type="text" name="telefone" class="form-control"
                                                   value="<?= htmlspecialchars($row['telefone']) ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Data de Nascimento</label>
                                            <input type="date" name="data_nascimento" class="form-control"
                                                   value="<?= htmlspecialchars($row['data_nascimento']) ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Nova Senha (opcional)</label>
                                            <input type="password" name="senha" class="form-control">
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-primary">Salvar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
