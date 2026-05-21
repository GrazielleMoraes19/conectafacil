<?php
require 'config.php';
verificarLogin();

$mensagem = '';
$tipoMsg = '';

// PROCESSAR DEVOLUÇÃO
if (isset($_POST['processar_devolucao'])) {
    $locacaoId = intval($_POST['locacao_id']);
    $dano = $_POST['dano'];
    $dataReal = $_POST['data_devolucao_real'];

    // Buscar locação
    $stmt = $pdo->prepare("
        SELECT l.*, d.valor_diaria
        FROM locacoes l
        JOIN dispositivos d ON l.dispositivo_id = d.id
        WHERE l.id = ? AND l.status = 'ativa'
    ");
    $stmt->execute([$locacaoId]);
    $locacao = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($locacao) {
        $prevista = new DateTime($locacao['data_devolucao_prevista']);
        $real = new DateTime($dataReal);
        $diasAtraso = max(0, $prevista->diff($real)->days);

        // Calcular dias reais
        $retirada = new DateTime($locacao['data_retirada']);
        $diasTotais = $retirada->diff($real)->days;
        if ($diasTotais < 1) $diasTotais = 1;

        // Valor total
        $valorBase = $diasTotais * $locacao['valor_diaria'];

        // Multa por atraso (50% do valor da diária por dia)
        $multa = $diasAtraso * ($locacao['valor_diaria'] * 0.5);

        // Taxa de dano
        $taxaDano = $dano === 'sim' ? ($locacao['valor_diaria'] * 3) : 0;

        $valorFinal = $valorBase + $multa + $taxaDano;

        $pdo->beginTransaction();
        try {
            $pdo->prepare("
                UPDATE locacoes
                SET data_devolucao_real = ?, status = 'finalizada', dano = ?,
                    taxa_dano = ?, multa_atraso = ?, valor_total = ?
                WHERE id = ?
            ")->execute([$dataReal, $dano, $taxaDano, $multa, $valorFinal, $locacaoId]);

            $pdo->prepare("UPDATE dispositivos SET status = 'disponivel' WHERE id = ?")
                ->execute([$locacao['dispositivo_id']]);

            $pdo->commit();
            $mensagem = "Devolução registrada com sucesso! Valor total: R$ " . number_format($valorFinal, 2, ',', '.');
            $tipoMsg = "success";
        } catch (Exception $e) {
            $pdo->rollBack();
            $mensagem = "Erro ao processar devolução!";
            $tipoMsg = "danger";
        }
    } else {
        $mensagem = "Locação não encontrada ou já finalizada!";
        $tipoMsg = "danger";
    }
}

// Verificar se veio do dashboard com ID
$locacaoSelecionada = null;
if (isset($_GET['locacao_id'])) {
    $id = intval($_GET['locacao_id']);
    $stmt = $pdo->prepare("
        SELECT l.*, d.marca, d.modelo, d.valor_diaria
        FROM locacoes l
        JOIN dispositivos d ON l.dispositivo_id = d.id
        WHERE l.id = ? AND l.status = 'ativa'
    ");
    $stmt->execute([$id]);
    $locacaoSelecionada = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Listar locações ativas
$locacoesAtivas = $pdo->query("
    SELECT l.*, d.marca, d.modelo, d.valor_diaria,
           DATEDIFF(CURDATE(), l.data_devolucao_prevista) as dias_atraso
    FROM locacoes l
    JOIN dispositivos d ON l.dispositivo_id = d.id
    WHERE l.status = 'ativa'
    ORDER BY l.data_devolucao_prevista ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devoluções - ConectaFácil</title>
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
            <a href="devolucoes.php" class="active"><span class="icon"></span> Devoluções</a>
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
            <h1>Devoluções</h1>
            <div class="date"></div>
        </div>
        <div class="page-content">

            <?php if ($mensagem): ?>
                <div class="alert alert-<?= $tipoMsg ?>"><?= $mensagem ?></div>
            <?php endif; ?>

            <!-- LOCAÇÃO SELECIONADA -->
            <?php if ($locacaoSelecionada): ?>
            <div class="card" style="border: 2px solid #667eea;">
                <div class="card-header">
                    <h2>Registrar Devolução - #<?= $locacaoSelecionada['id'] ?></h2>
                    <a href="devolucoes.php" class="btn btn-sm btn-info">← Voltar</a>
                </div>
                <div class="card-body">
                    <div style="background:#f8f9fa; padding:16px; border-radius:10px; margin-bottom:20px;">
                        <strong>Cliente:</strong> <?= htmlspecialchars($locacaoSelecionada['cliente_nome']) ?><br>
                        <strong>Aparelho:</strong> <?= htmlspecialchars($locacaoSelecionada['marca'] . ' ' . $locacaoSelecionada['modelo']) ?><br>
                        <strong>Retirada:</strong> <?= date('d/m/Y', strtotime($locacaoSelecionada['data_retirada'])) ?><br>
                        <strong>Devolução Prevista:</strong> <?= date('d/m/Y', strtotime($locacaoSelecionada['data_devolucao_prevista'])) ?>
                        <?php if ($locacaoSelecionada['dias_atraso'] > 0): ?>
                            <br><span class="badge badge-danger">Atrasado em <?= $locacaoSelecionada['dias_atraso'] ?> dia(s)</span>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="">
                        <input type="hidden" name="locacao_id" value="<?= $locacaoSelecionada['id'] ?>">
                        <div class="form-group">
                            <label>Data Real de Devolução</label>
                            <input type="date" name="data_devolucao_real" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Houve dano ao aparelho?</label>
                            <select name="dano" required>
                                <option value="nao">Não</option>
                                <option value="sim">Sim - Taxa adicional aplicada</option>
                            </select>
                        </div>
                        <button type="submit" name="processar_devolucao" class="btn btn-success">Confirmar Devolução</button>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- LOCAÇÕES ATIVAS -->
            <div class="card">
                <div class="card-header">
                    <h2>Locações Ativas para Devolução</h2>
                </div>
                <div class="card-body no-padding">
                    <?php if (empty($locacoesAtivas)): ?>
                        <div class="empty-state"><div class="icon"></div><p>Nenhuma locação ativa</p></div>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Aparelho</th>
                                    <th>Retirada</th>
                                    <th>Devolução</th>
                                    <th>Atraso</th>
                                    <th>Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($locacoesAtivas as $loc): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($loc['cliente_nome']) ?></td>
                                        <td><?= htmlspecialchars($loc['marca'] . ' ' . $loc['modelo']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($loc['data_retirada'])) ?></td>
                                        <td><?= date('d/m/Y', strtotime($loc['data_devolucao_prevista'])) ?></td>
                                        <td>
                                            <?php if ($loc['dias_atraso'] > 0): ?>
                                                <span class="badge badge-danger"><?= $loc['dias_atraso'] ?> dia(s)</span>
                                            <?php else: ?>
                                                <span class="badge badge-success">No prazo</span>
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