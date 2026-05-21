<?php
require 'config.php';
verificarLogin();
verificarAdmin();

$mensagem = '';
$tipoMsg = '';

// CADASTRAR USUÁRIO
if (isset($_POST['cadastrar_usuario'])) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $nivel = $_POST['nivel'];

    if (empty($nome) || empty($email) || empty($senha)) {
        $mensagem = "Preencha todos os campos!";
        $tipoMsg = "danger";
    } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, nivel) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $hash, $nivel]);
            $mensagem = "Usuário cadastrado com sucesso!";
            $tipoMsg = "success";
        } catch (PDOException $e) {
            $mensagem = "E-mail já cadastrado!";
            $tipoMsg = "danger";
        }
    }
}

// REMOVER USUÁRIO
if (isset($_GET['remover'])) {
    $id = intval($_GET['remover']);
    if ($id != $_SESSION['usuario_id']) {
        $pdo->prepare("DELETE FROM usuarios WHERE id = ?")->execute([$id]);
        $mensagem = "Usuário removido!";
        $tipoMsg = "success";
    }
}

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários - ConectaFácil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon"></div>
            <div><h2>ConectaFácil</h2><small>Sistema de Locações</small></div>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><span class="icon"></span> Dashboard</a>
            <a href="dispositivos.php"><span class="icon"></span> Dispositivos</a>
            <a href="locacoes.php"><span class="icon"></span> Locações</a>
            <a href="devolucoes.php"><span class="icon"></span> Devoluções</a>
            <div class="sidebar-divider"></div>
            <a href="usuarios.php" class="active"><span class="icon"></span> Usuários</a>
            <div class="sidebar-divider"></div>
            <a href="logout.php"><span class="icon"></span> Sair</a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <h1>👥 Gestão de Usuários</h1>
            <div class="date"></div>
        </div>
        <div class="page-content">

            <?php if ($mensagem): ?>
                <div class="alert alert-<?= $tipoMsg ?>"><?= $mensagem ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>Cadastrar Novo Usuário</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nome</label>
                                <input type="text" name="nome" placeholder="Nome completo" required>
                            </div>
                            <div class="form-group">
                                <label>E-mail</label>
                                <input type="email" name="email" placeholder="email@exemplo.com" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Senha</label>
                                <input type="password" name="senha" placeholder="Mínimo 6 caracteres" required>
                            </div>
                            <div class="form-group">
                                <label>Nível de Acesso</label>
                                <select name="nivel" required>
                                    <option value="operador">Operador</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" name="cadastrar_usuario" class="btn btn-primary" style="max-width:250px;">Cadastrar Usuário</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h2>Usuários Cadastrados</h2></div>
                <div class="card-body no-padding">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Nível</th><th>Ações</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $u): ?>
                                <tr>
                                    <td>#<?= $u['id'] ?></td>
                                    <td><?= htmlspecialchars($u['nome']) ?></td>
                                    <td><?= htmlspecialchars($u['email']) ?></td>
                                    <td>
                                        <span class="badge <?= $u['nivel'] === 'admin' ? 'badge-danger' : 'badge-info' ?>">
                                            <?= $u['nivel'] === 'admin' ? ' Admin' : ' Operador' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($u['id'] != $_SESSION['usuario_id']): ?>
                                            <a href="?remover=<?= $u['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmar('Remover este usuário?')">🗑️</a>
                                        <?php else: ?>
                                            <span style="color:#aaa; font-size:12px;">(você)</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>