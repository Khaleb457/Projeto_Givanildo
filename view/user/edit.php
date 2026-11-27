<?php
    require_once __DIR__ . '/../../view/partials/header.php';
    require_once __DIR__ . '/../../view/partials/sidebar.php';
    require_once __DIR__ . '/../../utils/SecurityGuard.php';
    require_once __DIR__ . '/../../model/UserModel.php';

    $idUsuario = SessionController::getIdUsuario();
    $userModel = new UserModel();
    $UserID = $userModel->buscarPorId($idUsuario);

    $alerts = SessionController::getAlerts();
    $alert_config = [
        'error'   => ['bg' => 'var(--color-danger-soft)',  'border' => 'var(--color-danger)',  'text' => '#b91c1c', 'icon' => 'fas fa-times-circle'],
        'warning' => ['bg' => 'var(--color-warning-soft)', 'border' => 'var(--color-warning)', 'text' => '#b45309', 'icon' => 'fas fa-exclamation-triangle'],
        'success' => ['bg' => 'var(--color-success-soft)', 'border' => 'var(--color-success)', 'text' => '#047857', 'icon' => 'fas fa-check-circle'],
    ];
?>

    <div class="dashboard-wrapper">
        <div class="header-content-wrapper">
            <div class="welcome-message">
                <span class="welcome-subtitle">Configurações</span>
                <h1>Minha Conta</h1>
                <p>Atualize seu nome de exibição e endereço de e-mail cadastrado.</p>
            </div>

            <div class="dashboard-actions">
                <a href="<?= BASE_URL ?>/index.php" class="btn-action btn-secondary-action">
                    <i class="fas fa-arrow-left"></i> Voltar ao Painel
                </a>
            </div>
        </div>

        <div class="container" style="margin-top: 8px; max-width: 520px;">
            <?php if (!empty($alerts)): ?>
                <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px;">
                    <?php foreach ($alerts as $alert):
                        $cfg = $alert_config[$alert['type']] ?? $alert_config['warning'];
                    ?>
                        <div style="display: flex; align-items: center; gap: 10px; padding: 12px 14px; border-radius: 10px; background: <?= $cfg['bg'] ?>; border-left: 4px solid <?= $cfg['border'] ?>; color: <?= $cfg['text'] ?>; font-size: 0.88rem; font-weight: 500;">
                            <i class="<?= $cfg['icon'] ?>"></i>
                            <span><?= htmlspecialchars($alert['message']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/controller/UserController.php" method="post">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($UserID['CLI_ID'] ?? '') ?>">

                <div style="margin-bottom: 16px;">
                    <label for="edit-name" style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">Nome</label>
                    <div class="input-box" style="margin: 0;">
                        <input id="edit-name" placeholder="Nome" type="text" name="name" value="<?= htmlspecialchars($UserID['CLI_NOME'] ?? '') ?>" required>
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="edit-email" style="display: block; font-size: 0.84rem; font-weight: 600; color: var(--text-secondary); margin-bottom: 6px;">E-mail</label>
                    <div class="input-box" style="margin: 0;">
                        <input id="edit-email" placeholder="Email" type="email" name="email" value="<?= htmlspecialchars($UserID['CLI_LOGIN'] ?? '') ?>" required>
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <button type="submit" class="login">Salvar Alterações</button>
            </form>
        </div>
    </div>

<?php
    require_once __DIR__ . '/../partials/footer.php';
?>