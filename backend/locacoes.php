<?php
require 'config.php';
verificarLogin();

$mensagem = '';
$tipoMsg = '';

// REGISTRAR LOCAÇÃO
if (isset($_POST['registrar_locacao'])) {
    $cliente = trim($_POST['cliente_nome']);
    $dispId = intval($_POST['dispositivo_id']);
    $retirada = $_POST['data_retirada'];
    $devolucao = $_POST['data_devolucao_prevista'];

    if (empty($cliente) || empty($dispId) || empty($retirada) || empty($devolucao)) {
        $mensagem = "Preencha todos os campos!";
        $tipoMsg = "danger";
    } elseif ($retirada >= $devolucao) {
        $mensagem = "A data de devolução deve ser posterior à data de retirada!";
        $tipoMsg = "danger";
    } else {
        // Verificar se dispositivo está disponível
        $stmt = $pdo->prepare("SELECT status FROM dispositivos WHERE id = ?");
        $stmt->execute([$dispId]);
        $disp = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($disp && $disp['status'] === 'disponivel') {
            // Calcular dias
            $d1 = new DateTime($retirada);
            $d2 = new DateTime($devolucao);
            $dias = $d1->diff($d2)->days;

            // Buscar valor diária
            $stmt2 = $pdo->prepare("SELECT valor_diaria FROM dispositivos WHERE id = ?");
            $stmt2->execute([$dispId]);
            $diaria = $stmt2->fetchColumn();
            $valorTotal = $dias * $diaria;

            $pdo->beginTransaction();
            try {
                $stmt3 = $pdo->prepare("INSERT INTO locacoes (cliente_nome, dispositivo_id, data_retirada, data_devolucao_prevista, status, valor_total) VALUES (?, ?, ?, ?, 'ativa', ?)");
                $stmt3->execute([$cliente, $dispId, $retirada, $devolucao, $valorTotal]);

                $pdo->prepare("UPDATE dispositivos SET status = 'alugado' WHERE id = ?")->execute([$dispId]);
                $pdo->commit();

                $mensagem = "Locação registrada com sucesso!";
                $tipoMsg = "success";
            } catch (Exception $e) {
                $pdo->rollBack();
                $mensagem = "Erro ao registrar locação!";
                $tipoMsg = "danger";
            }
        } else {
            $mensagem = "Este aparelho não está disponível para locação!";
            $tipoMsg = "danger";
        }
    }
}

// Buscar dispositivos disponíveis
$dispDisponiveis = $pdo->query("SELECT * FROM dispositivos WHERE status = 'disponivel'")->fetchAll(PDO::FETCH_ASSOC);

// Listar todas as locações
$locacoes = $pdo->query("
    SELECT l.*, d.marca, d.modelo, d.valor_diaria
    FROM locacoes l
    JOIN dispositivos d ON l.dispositivo_id = d.id
    ORDER BY l.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locações - ConectaFácil</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="logo-icon">📱</div>
            <div><h2>ConectaFácil</h2><small>Sistema de Locações</small></div>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php"><span class="icon"></span> Dashboard</a>
            <a href="dispositivos.php"><span class="icon"></span> Dispositivos</a>
            <a href="locacoes.php" class="active"><span class="icon"></span> Locações</a>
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
            <h1>Locações</h1>
            <div class="date"></div>
        </div>
        <div class="page-content">

            <?php if ($mensagem): ?>
                <div class="alert alert-<?= $tipoMsg ?>"><?= $mensagem ?></div>
            <?php endif; ?>

            <!-- FORMULÁRIO DE LOCAÇÃO -->
            <div class="card">
                <div class="card-header">
                    <h2>Registrar Nova Locação</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Nome do Cliente</label>
                            <input type="text" name="cliente_nome" placeholder="Nome completo do cliente" required>
                        </div>
                        <div class="form-group">
                            <label>Aparelho</label>
                            <select name="dispositivo_id" required>
                                <option value="">Selecione um aparelho disponível</option>
                                <?php foreach ($dispDisponiveis as $d): ?>
                                    <option value="<?= $d['id'] ?>" data-valor="<?= $d['valor_diaria'] ?>">
                                        <?= htmlspecialchars($d['marca'] . ' ' . $d['modelo']) ?> - R$ <?= number_format($d['valor_diaria'], 2, ',', '.') ?>/dia
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Data de Retirada</label>
                                <input type="date" id="data_retirada" name="data_retirada" onchange="calcularDias()" required>
                            </div>
                            <div class="form-group">
                                <label>Devolução Prevista</label>
                                <input type="date" id="data_devolucao_prevista" name="data_devolucao_prevista" onchange="calcularDias()" required>
                            </div>
                        </div>
                        <div style="display:flex; gap:20px; margin-bottom:20px; flex-wrap:wrap;">
                            <div style="background:#f8f9fa; padding:12px 20px; border-radius:10px;">
                                <strong>Total de dias:</strong> <span id="total_dias">-</span>
                            </div>
                            <div style="background:#f8f9fa; padding:12px 20px; border-radius:10px;">
                                <strong>Valor total:</strong> <span id="valor_total">-</span>
                            </div>
                        </div>
                        <button type="submit" name="registrar_locacao" class="btn btn-primary" style="max-width:250px;">Registrar Locação</button>
                    </form>
                </div>
            </div>

            <!-- LISTA DE LOCAÇÕES -->
            <div class="card">
                <div class="card-header">
                    <h2>Todas as Locações</h2>
                    <div class="search-box">
                        <span class="search-icon"></span>
                        <input type="text" id="busca" placeholder="Buscar..." onkeyup="filtrarTabela('busca', 'tabela-loc')">
                    </div>
                </div>
                <div class="card-body no-padding">
                    <?php if (empty($locacoes)): ?>
                        <div class="empty-state"><div class="icon">📭</div><p>Nenhuma locação registrada</p></div>
                    <?php else: ?>
                        <table id="tabela-loc">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Aparelho</th>
                                    <th>Retirada</th>
                                    <th>Devolução</th>
                                    <th>Valor Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($locacoes as $loc):
                                    $d1 = new DateTime($loc['data_retirada']);
                                    $d2 = new DateTime($loc['status'] === 'ativa' ? $loc['data_devolucao_prevista'] : ($loc['data_devolucao_real'] ?: $loc['data_devolucao_prevista']));
                                    $dias = $d1->diff($d2)->days;
                                ?>
                                    <tr>
                                        <td>#<?= $loc['id'] ?></td>
                                        <td><?= htmlspecialchars($loc['cliente_nome']) ?></td>
                                        <td><?= htmlspecialchars($loc['marca'] . ' ' . $loc['modelo']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($loc['data_retirada'])) ?></td>
                                        <td><?= date('d/m/Y', strtotime($loc['data_devolucao_prevista'])) ?></td>
                                        <td>R$ <?= number_format($loc['valor_total'], 2, ',', '.') ?></td>
                                        <td>
                                            <span class="badge <?= $loc['status'] === 'ativa' ? 'badge-warning' : 'badge-success' ?>">
                                                <?= $loc['status'] === 'ativa' ? 'Ativa' : ' Finalizada' ?>
                                            </span>
                                            <?php if ($loc['dano'] === 'sim'): ?>
                                                <span class="badge badge-danger">Dano</span>
                                            <?php endif; ?>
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