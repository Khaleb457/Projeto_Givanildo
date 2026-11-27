<?php
require_once __DIR__ . '/../../config/db.php';
?>

<div id="sidebarOverlay" class="sidebar-overlay">
    <aside class="sidebar-menu" id="sidebarMenu">
        <div class="sidebar-header">
            <div class="sidebar-brand">
                <span class="brand-icon"><i class="fas fa-check-double"></i></span>
                <span>TaskFlow</span>
            </div>
            <button type="button" class="close-btn" id="closeMenuBtn" aria-label="Fechar menu">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= BASE_URL ?>/index.php" class="sidebar-link">
                <div class="menu-item">
                    <span class="menu-icon-box indigo"><i class="fas fa-home home-icon"></i></span>
                    <span>Página Inicial</span>
                </div>
            </a>
        
            <a href="<?= BASE_URL ?>/view/tarefa/concluida.php" class="sidebar-link">
                <div class="menu-item">
                    <span class="menu-icon-box green"><i class="fas fa-check-circle finished-icon"></i></span>
                    <span>Tarefas Finalizadas</span>
                </div>
            </a>

            <a href="<?= BASE_URL ?>/view/categoria/index.php" class="sidebar-link">
                <div class="menu-item">
                    <span class="menu-icon-box blue"><i class="fas fa-tags category-icon"></i></span>
                    <span>Categorias</span>
                </div>
            </a>

            <a href="<?= BASE_URL ?>/view/user/edit.php" class="sidebar-link">
                <div class="menu-item">
                    <span class="menu-icon-box slate"><i class="fas fa-user-cog"></i></span>
                    <span>Minha Conta</span>
                </div>
            </a>
        </nav>

        <div class="logout-container">
            <a href="<?= BASE_URL ?>/controller/LogoutController.php" class="logout-link">
                <i class="fas fa-sign-out-alt logout-icon"></i>
                <span>Sair da conta</span>
            </a>
        </div>
    </aside>
</div>