<?php
    require_once __DIR__ . '/../../config/db.php';
    require_once __DIR__ . '/../../utils/SessionController.php';

    if (SessionController::isLoggedIn()) {
        header("Location: " . BASE_URL . "/index.php");
        exit;
    }

    $alerts = SessionController::getAlerts();

    $alert_config = [
        'error'   => ['class' => 'error',   'icon' => 'fas fa-times-circle'],
        'warning' => ['class' => 'warning', 'icon' => 'fas fa-exclamation-triangle'],
        'success' => ['class' => 'success', 'icon' => 'fas fa-check-circle'],
    ];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaskFlow</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-page">
    <main class="container">
        <div class="auth-brand">
            <div class="brand-badge"><i class="fas fa-check-double"></i></div>
            <span class="auth-brand-name">TaskFlow</span>
            <h1>Bem-vindo de volta</h1>
            <p class="auth-subtitle">Acesse sua conta para gerenciar suas tarefas</p>
        </div>

        <?php if (!empty($alerts)): ?>
            <div class="alerts-stack">
                <?php foreach ($alerts as $alert):
                    $config = $alert_config[$alert['type']] ?? $alert_config['warning'];
                ?>
                    <div class="auth-alert <?= htmlspecialchars($config['class']); ?>" role="alert">
                        <i class="<?= htmlspecialchars($config['icon']); ?>"></i>
                        <span><?= htmlspecialchars($alert['message']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/controller/LoginController.php" method="POST">
            <div class="form-group">
                <label class="form-label" for="login">E-mail</label>
                <div class="input-box">
                    <input id="login" placeholder="seuemail@exemplo.com" type="text" name="login" required>
                    <i class="fas fa-envelope"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="senha">Senha</label>
                <div class="input-box">
                    <input id="senha" placeholder="Digite sua senha" type="password" name="senha" required>
                    <i class="fas fa-lock"></i>
                </div>
            </div>

            <button type="submit" class="login">Entrar</button>

            <div class="register-link">
                <p>Não tem uma conta?<a href="<?= BASE_URL ?>/view/user/new.php">Cadastre-se</a></p>
            </div>
        </form>
    </main>

<?php
    require_once __DIR__ . '/../partials/footer.php';
?>