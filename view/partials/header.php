<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../utils/SessionController.php';

$nomeHeader =$_SESSION['usuario']['CLI_NOME'] ?? 'Usuário';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>  
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/style1.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-left">
            <button type="button" class="menu-mobile" id="openMenuBtn" aria-label="Abrir menu">
                <i class="fas fa-bars"></i>
            </button>
            <a href="<?= BASE_URL ?>/index.php" class="topbar-brand">
                <span class="brand-icon"><i class="fas fa-check-double"></i></span>
                <span class="brand-text">TaskFlow</span>
            </a>
        </div>

        <div class="topbar-right">
            <div class="user-pill">
                <i class="fas fa-user-circle"></i>
                <span><?= htmlspecialchars(ucwords($nomeHeader)) ?></span>
            </div>
            <a href="<?= BASE_URL ?>/controller/LogoutController.php" class="topbar-logout" title="Sair do sistema">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </header>

    <div class="main-content" id="mainContent">