<?php
    require_once __DIR__ . '/view/partials/header.php';
    require_once __DIR__ . '/view/partials/sidebar.php';
    require_once __DIR__ . '/utils/SecurityGuard.php';
    require_once __DIR__ . '/model/CategoriaModel.php';
    require_once __DIR__ . '/model/TarefaModel.php';

    $usuarioLogado = $_SESSION['usuario'] ?? [];
    $nomeUsuario = $usuarioLogado['CLI_NOME'] ?? 'Usuário';

    $categoriaModel = new CategoriaModel();
    $listaCategorias = $categoriaModel->listarTodos();

    $cliente_id = SessionController::getIdUsuario();

    $tarefaModel = new TarefaModel();
    $todasAsTarefas = $tarefaModel->listarPorCliente($cliente_id);

    $tarefas_pendentes = [];
    $tarefas_atrasadas = [];
    $hoje = new DateTime('today');

    foreach ($todasAsTarefas as $tarefa) {
        if ($tarefa['TAREFA_FINALIZADA'] == 1) {
            continue;
        }

        $dataFim = new DateTime($tarefa['TAREFA_DATA_FIM']);

        if ($dataFim < $hoje) {
            $tarefas_atrasadas[] = $tarefa;
        } else {
            if ($dataFim->format('Y-m-d') === $hoje->format('Y-m-d')) {
                $tarefa['hoje'] = true;
            }
            $tarefas_pendentes[] = $tarefa;
        }
    }

    $qtdPendentes = count($tarefas_pendentes);
    $qtdAtrasadas = count($tarefas_atrasadas);
    $qtdTotal = $qtdPendentes + $qtdAtrasadas;
?>

    <div class="dashboard-wrapper">
        <div class="header-content-wrapper">
            <div class="welcome-message">
                <span class="welcome-subtitle">Painel de Produtividade</span>
                <h1>Olá, <?= htmlspecialchars(ucwords($nomeUsuario)) ?>!</h1>
                <p>Organize suas entregas, acompanhe prazos e mantenha suas tarefas em dia.</p>
            </div>

            <div class="dashboard-actions">
                <button type="button" class="btn-action btn-secondary-action" id="openCategoryModalBtn">
                    <i class="fas fa-folder-plus"></i> Nova Categoria
                </button>
                <button type="button" class="btn-action btn-primary-action" id="openTaskModalBtn">
                    <i class="fas fa-plus"></i> Nova Tarefa
                </button>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon indigo"><i class="fas fa-list-check"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $qtdPendentes ?></span>
                    <span class="stat-label">Tarefas Pendentes</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $qtdAtrasadas ?></span>
                    <span class="stat-label">Em Atraso</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon emerald"><i class="fas fa-layer-group"></i></div>
                <div class="stat-info">
                    <span class="stat-value"><?= $qtdTotal ?></span>
                    <span class="stat-label">Total Ativas</span>
                </div>
            </div>
        </div>

        <div class="main-container">
            <!-- COLUNA: TAREFAS PENDENTES -->
            <div class="card-column tarefas">
                <div class="column-header">
                    <div class="column-title-group">
                        <span class="column-icon pending"><i class="fas fa-clock"></i></span>
                        <h2 class="column-title">Tarefas Pendentes</h2>
                    </div>
                    <span class="column-badge pending"><?= $qtdPendentes ?></span>
                </div>

                <div class="task-list">
                    <?php foreach ($tarefas_pendentes as $tarefa): ?>
                        <div class="task-item">
                            <div class="task-info">
                                <span class="task-status-circle <?= !empty($tarefa['hoje']) ? 'today' : '' ?>"></span>
                                <div class="task-details">
                                    <p class="task-title"><?= htmlspecialchars($tarefa['TAREFA_TITULO']) ?></p>
                                    <div class="task-meta">
                                        <span class="task-category">
                                            <i class="fas fa-tag"></i>
                                            <?= htmlspecialchars($tarefa['CATE_DESCRICAO'] ?? 'Sem Categoria') ?>
                                        </span>
                                        <span class="task-date <?= !empty($tarefa['hoje']) ? 'is-today' : '' ?>">
                                            <i class="far fa-calendar-alt"></i>
                                            <?= !empty($tarefa['hoje']) ? 'Hoje' : (new DateTime($tarefa['TAREFA_DATA_FIM']))->format('d/m/Y') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="task-actions">
                                <form action="<?= BASE_URL ?>/controller/TarefaController.php" method="POST" class="complete-form">
                                    <input type="hidden" name="action" value="complete">
                                    <input type="hidden" name="tarefa_id" value="<?= $tarefa['TAREFA_ID'] ?>">
                                    <button type="submit" class="action-icon-btn complete-btn-submit" title="Finalizar Tarefa">
                                        <i class="fas fa-check complete-icon"></i>
                                    </button>
                                </form>

                                <button type="button" class="action-icon-btn edit-btn-wrapper edit-task-btn"
                                    title="Editar Tarefa"
                                    data-id="<?= $tarefa['TAREFA_ID'] ?>"
                                    data-titulo="<?= htmlspecialchars($tarefa['TAREFA_TITULO']) ?>"
                                    data-descricao="<?= htmlspecialchars($tarefa['TAREFA_DESCRICAO']) ?>"
                                    data-categoria="<?= $tarefa['TAREFA_CATEGORIA'] ?>"
                                    data-datainicio="<?= substr($tarefa['TAREFA_DATA_INICIO'], 0, 10) ?>"
                                    data-datafim="<?= substr($tarefa['TAREFA_DATA_FIM'], 0, 10) ?>">
                                    <i class="fas fa-pen edit-icon"></i>
                                </button>

                                <form action="<?= BASE_URL ?>/controller/TarefaController.php" method="POST" class="delete-form">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="tarefa_id" value="<?= $tarefa['TAREFA_ID'] ?>">
                                    <button type="submit" class="action-icon-btn delete-btn-submit" title="Excluir Tarefa">
                                        <i class="fas fa-trash-alt delete-icon"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (empty($tarefas_pendentes)): ?>
                        <div class="empty-list-message">
                            <i class="far fa-smile-beam"></i>
                            <p>Nenhuma tarefa pendente por aqui.</p>
                            <span>Clique em <strong>Nova Tarefa</strong> acima para começar.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- COLUNA: TAREFAS ATRASADAS -->
            <div class="card-column atrasados">
                <div class="column-header">
                    <div class="column-title-group">
                        <span class="column-icon overdue"><i class="fas fa-exclamation-circle"></i></span>
                        <h2 class="column-title">Atrasadas</h2>
                    </div>
                    <span class="column-badge overdue"><?= $qtdAtrasadas ?></span>
                </div>

                <div class="task-list">
                    <?php foreach ($tarefas_atrasadas as $tarefa): ?>
                        <div class="task-item overdue-item">
                            <div class="task-info">
                                <span class="task-status-circle overdue"></span>
                                <div class="task-details">
                                    <p class="task-title"><?= htmlspecialchars($tarefa['TAREFA_TITULO']) ?></p>
                                    <div class="task-meta">
                                        <span class="task-category">
                                            <i class="fas fa-tag"></i>
                                            <?= htmlspecialchars($tarefa['CATE_DESCRICAO'] ?? 'Sem Categoria') ?>
                                        </span>
                                        <span class="task-date is-overdue">
                                            <i class="far fa-calendar-times"></i>
                                            <?= (new DateTime($tarefa['TAREFA_DATA_FIM']))->format('d/m/Y') ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="task-actions">
                                <form action="<?= BASE_URL ?>/controller/TarefaController.php" method="POST" class="complete-form">
                                    <input type="hidden" name="action" value="complete">
                                    <input type="hidden" name="tarefa_id" value="<?= $tarefa['TAREFA_ID'] ?>">
                                    <button type="submit" class="action-icon-btn complete-btn-submit" title="Finalizar Tarefa">
                                        <i class="fas fa-check complete-icon"></i>
                                    </button>
                                </form>

                                <button type="button" class="action-icon-btn edit-btn-wrapper edit-task-btn"
                                    title="Editar Tarefa"
                                    data-id="<?= $tarefa['TAREFA_ID'] ?>"
                                    data-titulo="<?= htmlspecialchars($tarefa['TAREFA_TITULO']) ?>"
                                    data-descricao="<?= htmlspecialchars($tarefa['TAREFA_DESCRICAO']) ?>"
                                    data-categoria="<?= $tarefa['TAREFA_CATEGORIA'] ?>"
                                    data-datainicio="<?= substr($tarefa['TAREFA_DATA_INICIO'], 0, 10) ?>"
                                    data-datafim="<?= substr($tarefa['TAREFA_DATA_FIM'], 0, 10) ?>">
                                    <i class="fas fa-pen edit-icon"></i>
                                </button>

                                <form action="<?= BASE_URL ?>/controller/TarefaController.php" method="POST" class="delete-form">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="tarefa_id" value="<?= $tarefa['TAREFA_ID'] ?>">
                                    <button type="submit" class="action-icon-btn delete-btn-submit" title="Excluir Tarefa">
                                        <i class="fas fa-trash-alt delete-icon"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if (empty($tarefas_atrasadas)): ?>
                        <div class="empty-list-message">
                            <i class="fas fa-check-circle"></i>
                            <p>Tudo em dia!</p>
                            <span>Nenhuma tarefa atrasada no momento.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php
    require_once __DIR__ . '/view/partials/modal/modalCategoria.php';
    require_once __DIR__ . '/view/partials/modal/modalTarefa.php';
    require_once __DIR__ . '/view/partials/footer.php';
?>