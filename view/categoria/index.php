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
    $categoriasMaisUsadas = $tarefaModel->listarCategoriasMaisUsadas($cliente_id);
?>

    <div class="dashboard-wrapper">
        <div class="header-content-wrapper">
            <div class="welcome-message">
                <span class="welcome-subtitle">Organização</span>
                <h1>Categorias Mais Utilizadas</h1>
                <p>Gerencie suas categorias e acompanhe quais áreas concentram mais tarefas.</p>
            </div>

            <div class="dashboard-actions">
                <a href="<?= BASE_URL ?>/index.php" class="btn-action btn-secondary-action">
                    <i class="fas fa-arrow-left"></i> Voltar ao Painel
                </a>
                <button type="button" class="btn-action btn-primary-action" id="openCategoryModalBtn">
                    <i class="fas fa-folder-plus"></i> Nova Categoria
                </button>
            </div>
        </div>

        <div class="main-container" id="category-main-container">
            <div class="card-column tarefas">
                <div class="column-header">
                    <div class="column-title-group">
                        <span class="column-icon pending"><i class="fas fa-tags"></i></span>
                        <h2 class="column-title">Ranking de Categorias</h2>
                    </div>
                    <span class="column-badge pending"><?= count($categoriasMaisUsadas) ?></span>
                </div>

                <div class="task-list">
                    <?php foreach ($categoriasMaisUsadas as $categoria): ?>
                        <div class="task-item">
                            <div class="task-info">
                                <span class="task-status-circle"></span>
                                <div class="task-details">
                                    <p class="task-title">
                                        <?= htmlspecialchars(ucwords($categoria['CATE_DESCRICAO'])) ?>
                                    </p>
                                </div>

                                <span class="category-count">
                                    <?php 
                                        $total_usos = (int) $categoria['total_usos'];
                                        echo $total_usos === 1 ? '1 tarefa' : $total_usos . ' tarefas';
                                    ?>
                                </span>
                            </div>

                            <div class="task-actions category-actions">
                                <button type="button"
                                    class="action-icon-btn edit-btn-wrapper edit-category-btn"
                                    data-id="<?= $categoria['CATE_ID'] ?>"
                                    data-descricao="<?= htmlspecialchars($categoria['CATE_DESCRICAO']) ?>"
                                    title="Editar Categoria">
                                    <i class="fas fa-pen edit-icon"></i>
                                </button>
                                
                                <form action="<?= BASE_URL ?>/controller/CategoriaController.php" method="POST" class="delete-category-form" onsubmit="return confirm('Tem certeza que deseja excluir a categoria: <?= addslashes($categoria['CATE_DESCRICAO']) ?>? Todas as tarefas associadas a ela ficarão sem categoria.');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="categoria_id" value="<?= $categoria['CATE_ID'] ?>">
                                    <button type="submit" class="action-icon-btn delete-btn-submit" title="Excluir Categoria">
                                        <i class="fas fa-trash-alt delete-icon"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php if (empty($categoriasMaisUsadas)): ?>
                        <div class="empty-list-message">
                            <i class="fas fa-folder-open"></i>
                            <p>Nenhuma categoria encontrada.</p>
                            <span>Clique em <strong>Nova Categoria</strong> acima para cadastrar a primeira.</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php
    require_once __DIR__ . '/../../view/partials/modal/modalCategoria.php';
    require_once __DIR__ . '/../partials/footer.php';
?>