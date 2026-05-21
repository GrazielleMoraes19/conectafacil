<?php
require 'config.php';
verificarLogin();

$mensagem = '';
$tipoMsg = '';

// CADASTRAR DISPOSITIVO
if (isset($_POST['cadastrar_dispositivo'])) {
    verificarAdmin();

    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $valor = floatval($_POST['valor_diaria']);

    if (empty($marca) || empty($modelo) || $valor <= 0) {
        $mensagem = "Preencha todos os campos corretamente!";
        $tipoMsg = "danger";
    } else {
        $stmt = $pdo->prepare("INSERT INTO dispositivos (marca, modelo, valor_diaria, status) VALUES (?, ?, ?, 'disponivel')");
        $stmt->execute([$marca, $modelo, $valor]);
        $mensagem = "Dispositivo cadastrado com sucesso!";
        $tipoMsg = "success";
    }
}

// EDITAR DISPOSITIVO
if (isset($_POST['editar_dispositivo'])) {
    verificarAdmin();

    $id = intval($_POST['id']);
    $marca = trim($_POST['marca']);
    $modelo = trim($_POST['modelo']);
    $valor = floatval($_POST['valor_diaria']);

    if (!empty($marca) && !empty($modelo) && $valor > 0) {
        $stmt = $pdo->prepare("UPDATE dispositivos SET marca=?, modelo=?, valor_diaria=? WHERE id=?");
        $stmt->execute([$marca, $modelo, $valor, $id]);
        $mensagem = "Dispositivo atualizado com sucesso!";
        $tipoMsg = "success";
    }
}

// REMOVER DISPOSITIVO
if (isset($_GET['remover']) && $_SESSION['usuario_nivel'] === 'admin') {
    $id = intval($_GET['remover']);
    $pdo->prepare("DELETE FROM dispositivos WHERE id = ?")->execute([$id]);
    $mensagem = "Dispositivo removido com sucesso!";
    $tipoMsg = "success";
}

// LISTAR DISPOSITIVOS
$dispositivos = $pdo->query("SELECT * FROM dispositivos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispositivos - ConectaFácil</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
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
            <a href="dispositivos.php" class="active"><span class="icon"></span> Dispositivos</a>
            <a href="locacoes.php"><span class="icon"></span> Locações</a>
            <a href="devolucoes.php"><span class="icon"></span> Devoluções</a>
            <?php if ($_SESSION['usuario_nivel'] === 'admin'): ?>
                <div class="sidebar-divider"></div>
                <a href="usuarios.php"><span class="icon"></span> Usuários</a>
            <?php endif; ?>
            <div class="sidebar-divider"></div>
            <a href="logout.php"><span class="icon"></span> Sair</a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <h1>📱 Dispositivos</h1>
            <div class="date"></div>
        </div>
        <div class="page-content">

            <?php if ($mensagem): ?>
                <div class="alert alert-<?= $tipoMsg ?>"><?= $mensagem ?></div>
            <?php endif; ?>

            <div class="cards-grid">
                <div class="card-stat">
                    <div class="card-icon blue"></div>
                    <div class="card-info"><h3><?= count($dispositivos) ?></h3><p>Total</p></div>
                </div>
                <div class="card-stat">
                    <div class="card-icon green"></div>
                    <div class="card-info"><h3><?= array_sum(array_map(fn($d) => $d['status']=='disponivel', $dispositivos)) ?></h3><p>Disponíveis</p></div>
                </div>
                <div class="card-stat">
                    <div class="card-icon orange"></div>
                    <div class="card-info"><h3><?= array_sum(array_map(fn($d) => $d['status']=='alugado', $dispositivos)) ?></h3><p>Alugados</p></div>
                </div>
            </div>

            <?php if ($_SESSION['usuario_nivel'] === 'admin'): ?>
            <div class="card">
                <div class="card-header">
                    <h2>Cadastrar Dispositivo</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Marca</label>
                                <input type="text" name="marca" placeholder="Ex: Samsung, Apple, Motorola" required>
                            </div>
                            <div class="form-group">
                                <label>Modelo</label>
                                <input type="text" name="modelo" placeholder="Ex: Galaxy S24, iPhone 15" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Valor da Diária (R$)</label>
                            <input type="number" name="valor_diaria" step="0.01" min="0.01" placeholder="0.00" required>
                        </div>
                        <button type="submit" name="cadastrar_dispositivo" class="btn btn-primary" style="max-width:250px;">Cadastrar Dispositivo</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>Todos os Dispositivos</h2>
                    <div class="search-box">
                        <span class="search-icon">🔍</span>
                        <input type="text" id="busca" placeholder="Buscar dispositivo..." onkeyup="filtrarTabela('busca', 'tabela-disp')">
                    </div>
                </div>
                <div class="card-body no-padding">
                    <?php if (empty($dispositivos)): ?>
                        <div class="empty-state"><div class="icon">📭</div><p>Nenhum dispositivo cadastrado</p></div>
                    <?php else: ?>
                        <table id="tabela-disp">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Marca</th>
                                    <th>Modelo</th>
                                    <th>Diária</th>
                                    <th>Status</th>
                                    <?php if ($_SESSION['usuario_nivel'] === 'admin'): ?>
                                        <th>Ações</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dispositivos as $disp): ?>
                                    <tr>
                                        <td>#<?= $disp['id'] ?></td>
                                        <td><?= htmlspecialchars($disp['marca']) ?></td>
                                        <td><?= htmlspecialchars($disp['modelo']) ?></td>
                                        <td>R$ <?= number_format($disp['valor_diaria'], 2, ',', '.') ?></td>
                                        <td>
                                            <span class="badge <?= $disp['status'] === 'disponivel' ? 'badge-success' : 'badge-danger' ?>">
                                                <?= $disp['status'] === 'disponivel' ? 'Disponível' : 'Alugado' ?>
                                            </span>
                                        </td>
                                        <?php if ($_SESSION['usuario_nivel'] === 'admin'): ?>
                                            <td>
                                                <button class="btn btn-sm btn-warning" onclick="abrirModal('edit-<?= $disp['id'] ?>')">Editar</button>
                                                <a href="?remover=<?= $disp['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirmar('Tem certeza que deseja remover?')"></a>
                                            </td>
                                        <?php endif; ?>
                                    </tr>

                                    <!-- MODAL EDIÇÃO -->
                                    <div class="modal-overlay" id="edit-<?= $disp['id'] ?>">
                                        <div class="modal">
                                            <div class="modal-header">
                                                <h3>Editar Dispositivo</h3>
                                                <button class="modal-close" onclick="fecharModal('edit-<?= $disp['id'] ?>')">✕</button>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST">
                                                    <input type="hidden" name="id" value="<?= $disp['id'] ?>">
                                                    <div class="form-group">
                                                        <label>Marca</label>
                                                        <input type="text" name="marca" value="<?= htmlspecialchars($disp['marca']) ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Modelo</label>
                                                        <input type="text" name="modelo" value="<?= htmlspecialchars($disp['modelo']) ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Valor da Diária (R$)</label>
                                                        <input type="number" name="valor_diaria" step="0.01" value="<?= $disp['valor_diaria'] ?>" required>
                                                    </div>
                                                    <div class="form-actions">
                                                        <button type="submit" name="editar_dispositivo" class="btn btn-primary">Salvar</button>
                                                        <button type="button" class="btn btn-danger" onclick="fecharModal('edit-<?= $disp['id'] ?>')">Cancelar</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>