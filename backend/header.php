<?php
require 'config.php';
verificarLogin();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConectaFácil - Sistema de Locações</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon"></div>
                <div>
                    <h2>ConectaFácil</h2>
                    <small>Sistema de Locações</small>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <span class="icon"></span> Dashboard
                </a>
                <a href="dispositivos.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dispositivos.php' ? 'active' : '' ?>">
                    <span class="icon"></span> Dispositivos
                </a>
                <a href="locacoes.php" class="<?= basename($_SERVER['PHP_SELF']) == 'locacoes.php' ? 'active' : '' ?>">
                    <span class="icon"></span> Locações
                </a>
                <a href="devolucoes.php" class="<?= basename($_SERVER['PHP_SELF']) == 'devolucoes.php' ? 'active' : '' ?>">
                    <span class="icon"></span> Devoluções
                </a>

                <div class="sidebar-divider"></div>

                <?php if ($_SESSION['usuario_nivel'] === 'admin'): ?>
                    <a href="usuarios.php" class="<?= basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : '' ?>">
                        <span class="icon"></span> Usuários
                    </a>
                <?php endif; ?>

                <a href="logout.php">
                    <span class="icon"></span> Sair do Sistema
                </a>
            </nav>

            <div class="sidebar-user">
                <div class="user-info">
                    <div class="user-avatar"><?= strtoupper(substr($_SESSION['usuario_nome'], 0, 1)) ?></div>
                    <div>
                        <div class="user-name"><?= htmlspecialchars($_SESSION['usuario_nome']) ?></div>
                        <div class="user-role"><?= $_SESSION['usuario_nivel'] === 'admin' ? 'Administrador' : 'Operador' ?></div>
                    </div>
                </div>
                <a href="logout.php" class="btn-logout">Sair</a>
            </div>
        </aside>

        <div class="main-content">
            <div class="topbar">
                <div>
                    <button onclick="toggleSidebar()" style="display:none; background:none; border:none; font-size:24px; cursor:pointer; margin-right:10px;" id="menu-btn">☰</button>
                    <h1 id="page-title">Dashboard</h1>
                </div>
                <div class="date" id="current-date"></div>
            </div>

            <div class="page-content">