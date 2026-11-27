<div class="modal-overlay" id="taskModalOverlay">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="modal-save-btn" id="saveTaskIcon">
                <i class="fas fa-save save-icon"></i>
                <span class="save-text">Salvar</span>
            </button>
            
            <h2 class="modal-title" id="taskModalTitle">Nova Tarefa</h2>
            
            <button type="button" class="modal-close-btn" id="closeTaskModal">
                <span class="close-text">Sair</span>
                <i class="fas fa-sign-out-alt close-icon"></i>
            </button>
        </div>

        <form id="taskForm" action="<?= BASE_URL ?>/controller/TarefaController.php" method="POST">
            <input type="hidden" name="action" id="taskAction" value="create">
            <input type="hidden" name="tarefa_id" id="taskID" value="">

            <div class="modal-body task-modal-body">
                <div class="input-full-width">
                    <input type="text" name="titulo" placeholder="Título da tarefa" required>
                </div>
                
                <div class="input-select-group">
                    <select name="categoria_id" required>
                        <option value="" disabled selected>Selecione uma categoria</option>
                        <?php 
                        if (isset($listaCategorias) && !empty($listaCategorias)) {
                            foreach ($listaCategorias as $categoria) {
                                echo "<option value=\"{$categoria['CATE_ID']}\">" 
                                . htmlspecialchars(ucwords($categoria['CATE_DESCRICAO'])) 
                                . "</option>";
                            }
                        } else {
                            echo "<option value=\"\" disabled>Nenhuma categoria encontrada</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <div class="input-row">
                    <div class="input-date-group">
                        <label for="data_inicio">Início:</label>
                        <input type="date" name="data_inicio" id="data_inicio" required>
                    </div>

                    <div class="input-date-group">
                        <label for="data_fim">Fim:</label>
                        <input type="date" name="data_fim" id="data_fim" required>
                    </div>
                </div>

                <div class="input-full-width description-area">
                    <textarea name="descricao" placeholder="Descrição (opcional)"></textarea>
                </div>
            </div>
            
            <button type="submit" style="display: none;" id="submitTaskBtn"></button>
        </form>
    </div>
</div>