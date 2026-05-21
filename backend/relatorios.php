<?php
require 'config.php';
verificarLogin();

// Estatísticas financeiras
$stmt = $pdo->query("
    SELECT
        COUNT(*) as total_locacoes,
        SUM(valor_total) as faturamento_total,
        AVG(valor_total) as media_valor
    FROM locacoes
    WHERE status = 'finalizada'
");
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

// Locações finalizadas
$stmt2 = $pdo->query("
    SELECT l.*, d.marca, d.modelo
    FROM locacoes l
    JOIN dispositivos d ON l.dispositivo_id = d.id
    WHERE l.status = 'finalizada'
    ORDER BY l.data_devolucao_real DESC
");
$finalizadas = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatórios - ConectaFácil</title>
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
            <a href="dispositivos.php"><span class="icon"></span> Dispositivos</a>
            <a href="locacoes.php"><span class="icon"></span> Locações</a>
            <a href="devolucoes.php"><span class="icon"></span> Devoluções</a>
            <div class="sidebar-divider"></div>
            <a href="logout.php"><span class="icon"></span> Sair</a>
        </nav>
    </aside>

    <div class="main-content">
        <div class="topbar">
            <h1>Relatórios</h1>
            <div class="date"></div>
        </div>
        <div class="page-content">

            <div class="cards-grid">
                <div class="card-stat">
                    <div class="card-icon green"></div>
                    <div class="card-info">
                        <h3>R$ <?= number_format($stats['faturamento_total'] ?? 0, 2, ',', '.') ?></h3>
                        <p>Faturamento Total</p>
                    </div>
                </div>
                <div class="card-stat">
                    <div class="card-icon blue"></div>
                    <div class="card-info">
                        <h3><?= $stats['total_locacoes'] ?? 0 ?></h3>
                        <p>Locações Finalizadas</p>
                    </div>
                </div>
                <div class="card-stat">
                    <div class="card-icon purple"></div>
                    <div class="card-info">
                        <h3>R$ <?= number_format($stats['media_valor'] ?? 0, 2, ',', '.') ?></h3>
                        <p>Média por Locação</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Histórico de Locações Finalizadas</h2>
                    <button onclick="window.print()" class="btn btn-sm btn-info">Imprimir</button>
                </div>
                <div class="card-body no-padding">
                    <?php if (empty($finalizadas)): ?>
                        <div class="empty-state"><div class="icon">📭</div><p>Nenhuma locação finalizada</p></div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Aparelho</th>
                                    <th>Período</th>
                                    <th>Dano</th>
                                    <th>Multa</th>
                                    <th>Taxa Dano</th>
                                    <th>Valor Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($finalizadas as $f): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($f['cliente_nome']) ?></td>
                                        <td><?= htmlspecialchars($f['marca'] . ' ' . $f['modelo']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($f['data_retirada'])) ?> até <?= date('d/m/Y', strtotime($f['data_devolucao_real'] ?: $f['data_devolucao_prevista'])) ?></td>
                                        <td>
                                            <span class="badge <?= $f['dano'] === 'sim' ? 'badge-danger' : 'badge-success' ?>">
                                                <?= $f['dano'] === 'sim' ? ' Sim' : ' Não' ?>
                                            </span>
                                        </td>
                                        <td>R$ <?= number_format($f['multa_atraso'], 2, ',', '.') ?></td>
                                        <td>R$ <?= number_format($f['taxa_dano'], 2, ',', '.') ?></td>
                                        <td><strong>R$ <?= number_format($f['valor_total'], 2, ',', '.') ?></strong></td>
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