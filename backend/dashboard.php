<?php
require 'config.php';
verificarLogin();

// Estatísticas
$totalDisp = $pdo->query("SELECT COUNT(*) FROM dispositivos")->fetchColumn();
$dispDisponiveis = $pdo->query("SELECT COUNT(*) FROM dispositivos WHERE status='disponivel'")->fetchColumn();
$dispAlugados = $pdo->query("SELECT COUNT(*) FROM dispositivos WHERE status='alugado'")->fetchColumn();
$locacoesAtivas = $pdo->query("SELECT COUNT(*) FROM locacoes WHERE status='ativa'")->fetchColumn();

// Locações ativas
$stmt = $pdo->query("
    SELECT l.id, l.cliente_nome, l.data_retirada, l.data_devolucao_prevista, d.marca, d.modelo,
           DATEDIFF(CURDATE(), l.data_devolucao_prevista) as dias_atraso
    FROM locacoes l
    JOIN dispositivos d ON l.dispositivo_id = d.id
    WHERE l.status = 'ativa'
    ORDER BY l.data_devolucao_prevista ASC
");
$locacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ConectaFácil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon"></div>
            <div>
                <h2>ConectaFácil</h2>
                <small>Sistema de Locações</small>
            </div>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="active"><span class="icon"></span> Dashboard</a>
            <a href="dispositivos.php"><span class="icon"></span> Dispositivos</a>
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
            <h1>Dashboard</h1>
            <div class="date"></div>
        </div>
        <div class="page-content">

            <?php if (isset($_SESSION['sucesso'])): ?>
                <div class="alert alert-success"><?= $_SESSION['sucesso']; unset($_SESSION['sucesso']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['erro'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['erro']; unset($_SESSION['erro']); ?></div>
            <?php endif; ?>

            <!-- CARDS -->
            <div class="cards-grid">
                <div class="card-stat">
                    <div class="card-icon blue"></div>
                    <div class="card-info">
                        <h3><?= $totalDisp ?></h3>
                        <p>Total de Dispositivos</p>
                    </div>
                </div>
                <div class="card-stat">
                    <div class="card-icon green"></div>
                    <div class="card-info">
                        <h3><?= $dispDisponiveis ?></h3>
                        <p>Disponíveis</p>
                    </div>
                </div>
                <div class="card-stat">
                    <div class="card-icon orange"></div>
                    <div class="card-info">
                        <h3><?= $dispAlugados ?></h3>
                        <p>Alugados</p>
                    </div>
                </div>
                <div class="card-stat">
                    <div class="card-icon purple"></div>
                    <div class="card-info">
                        <h3><?= $locacoesAtivas ?></h3>
                        <p>Locações Ativas</p>
                    </div>
                </div>
            </div>

            <!-- LOCAÇÕES ATIVAS -->
            <div class="card">
                <div class="card-header">
                    <h2>Locações Ativas</h2>
                    <div class="search-box">
                        <span class="search-icon"></span>
                        <input type="text" id="busca" placeholder="Buscar..." onkeyup="filtrarTabela('busca', 'tabela-locacoes')">
                    </div>
                </div>
                <div class="card-body no-padding">
                    <?php if (empty($locacoes)): ?>
                        <div class="empty-state">
                            <div class="icon"></div>
                            <p>Nenhuma locação ativa no momento</p>
                        </div>
                    <?php else: ?>
                        <table id="tabela-locacoes">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Aparelho</th>
                                    <th>Retirada</th>
                                    <th>Devolução</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($locacoes as $loc): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($loc['cliente_nome']) ?></td>
                                        <td><?= htmlspecialchars($loc['marca'] . ' ' . $loc['modelo']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($loc['data_retirada'])) ?></td>
                                        <td>
                                            <?= date('d/m/Y', strtotime($loc['data_devolucao_prevista'])) ?>
                                            <?php if ($loc['dias_atraso'] > 0): ?>
                                                <br><span class="badge badge-danger">Atrasado (<?= $loc['dias_atraso'] ?> dias)</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="devolucoes.php?locacao_id=<?= $loc['id'] ?>" class="btn btn-sm btn-success">Devolver</a>
                                        </td>
                                    </tr>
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