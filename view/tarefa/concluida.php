<?php
    require_once __DIR__ . '/../../view/partials/header.php';
    require_once __DIR__ . '/../../view/partials/sidebar.php';
    require_once __DIR__ . '/../../utils/SecurityGuard.php';
    require_once __DIR__ . '/../../model/CategoriaModel.php';
    require_once __DIR__ . '/../../model/TarefaModel.php';

    $categoriaModel = new CategoriaModel();
    $listaCategorias = $categoriaModel->listarTodos();

    $cliente_id = SessionController::getIdUsuario();

    $tarefaModel = new TarefaModel();
    $todasAsTarefas = $tarefaModel->listarPorCliente($cliente_id);

    $tarefas_finalizadas = [];
    foreach ($todasAsTarefas as $tarefa) {
        if ($tarefa['TAREFA_STATUS'] === 'F') {
            $tarefas_finalizadas[] = $tarefa;
        }
    }
?>

    <div class="dashboard-wrapper">
        <div class="header-content-wrapper">
            <div class="welcome-message">
                <span class="welcome-subtitle">Histórico de Produtividade</span>
                <h1>Tarefas Finalizadas</h1>
                <p>Parabéns pelas entregas concluídas! Acompanhe aqui tudo o que você já realizou.</p>
            </div>

            <div class="dashboard-actions">
                <a href="<?= BASE_URL ?>/index.php" class="btn-action btn-primary-action">
                    <i class="fas fa-arrow-left"></i> Voltar ao Painel
                </a>
            </div>
        </div>
        
        <div class="main-container">
            <div class="card-column tarefas">
                <div class="column-header">
                    <div class="column-title-group">
                        <span class="column-icon" style="background-color: var(--color-success-soft); color: var(--color-success);">
                            <i class="fas fa-check-double"></i>
                        </span>
                        <h2 class="column-title">Concluídas</h2>
                    </div>
                    <span class="column-badge" style="background-color: var(--color-success-soft); color: var(--color-success);">
                        <?= count($tarefas_finalizadas) ?>
                    </span>
                </div>

                <div class="task-list">
                    <?php foreach ($tarefas_finalizadas as $tarefa): ?>
                        <div class="task-item">
                            <div class="task-info">
                                <span class="task-status-circle finished"></span>
                                <div class="task-details">
                                    <p class="task-title"><?= htmlspecialchars($tarefa['TAREFA_TITULO']) ?></p>
                                    <div class="task-meta">
                                        <span class="task-category">
                                            <i class="fas fa-tag"></i>
                                            <?= htmlspecialchars($tarefa['CATE_DESCRICAO'] ?? 'Sem Categoria') ?>
                                        </span>
                                        <?php if (!empty($tarefa['TAREFA_DATA_FINALIZADA'])): ?>
                                            <span class="task-date" style="background-color: var(--color-success-soft); border-color: #a7f3d0; color: var(--color-success-hover);">
                                                <i class="far fa-calendar-check"></i>
                                                Finalizada em <?= (new DateTime($tarefa['TAREFA_DATA_FINALIZADA']))->format('d/m/Y') ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (empty($tarefas_finalizadas)): ?>
                        <div class="empty-list-message">
                            <i class="fas fa-clipboard-check"></i>
                            <p>Nenhuma tarefa finalizada ainda.</p>
                            <span>Quando você concluir tarefas no painel inicial, elas aparecerão aqui.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php
    require_once __DIR__ . '/../../view/partials/modal/modalCategoria.php';
    require_once __DIR__ . '/../../view/partials/modal/modalTarefa.php';
    require_once __DIR__ . '/../partials/footer.php';
?>