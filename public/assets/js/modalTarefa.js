const taskModal = document.getElementById('taskModalOverlay');
const taskForm = document.getElementById('taskForm');
const taskModalTitle = document.getElementById('taskModalTitle');
const openTaskBtn = document.getElementById('openTaskModalBtn') || document.querySelector('.add-options .add-item:nth-child(2)');
const closeTaskModalBtn = document.getElementById('closeTaskModal');
const saveTaskIcon = document.getElementById('saveTaskIcon');
const submitTaskForm = document.getElementById('submitTaskBtn');
const dataInicioField = document.getElementById('data_inicio');
const dataFimField = document.getElementById('data_fim');

function getTodayDateString() {
    const today = new Date();
    return today.toISOString().slice(0, 10);
}

const editButtons = document.querySelectorAll('.edit-task-btn');

function prepareAndOpenTaskModal(mode) {
    if (!taskForm || !taskModal) return;

    taskForm.reset();
    document.getElementById('taskID').value = '';
    document.getElementById('taskAction').value = mode;

    if (taskModalTitle) {
        taskModalTitle.textContent = (mode === 'create') ? 'Nova Tarefa' : 'Editar Tarefa';
    }

    if (mode === 'create') {
        const today = getTodayDateString();
        if (dataInicioField) dataInicioField.value = today;
        if (dataFimField) dataFimField.value = today;
    }

    taskModal.classList.add('visible');
}

function closeTaskModal() {
    if (taskModal) {
        taskModal.classList.remove('visible');
    }
}

if (openTaskBtn && taskModal) {
    openTaskBtn.addEventListener('click', () => {
        prepareAndOpenTaskModal('create');
    });
}

editButtons.forEach(button => {
    button.addEventListener('click', () => {
        const id = button.dataset.id;
        const titulo = button.dataset.titulo;
        const categoria = button.dataset.categoria;
        const descricao = button.dataset.descricao;
        const dataInicio = button.dataset.datainicio;
        const dataFim = button.dataset.datafim;

        prepareAndOpenTaskModal('update');

        document.getElementById('taskID').value = id;
        document.querySelector('#taskForm input[name="titulo"]').value = titulo;
        document.querySelector('#taskForm select[name="categoria_id"]').value = categoria;
        document.querySelector('#taskForm textarea[name="descricao"]').value = descricao;
        document.querySelector('#taskForm input[name="data_inicio"]').value = dataInicio;
        document.querySelector('#taskForm input[name="data_fim"]').value = dataFim;
    });
});

if (closeTaskModalBtn) {
    closeTaskModalBtn.addEventListener('click', (e) => {
        e.preventDefault();
        closeTaskModal();
    });
}

if (taskModal) {
    taskModal.addEventListener('click', (e) => {
        if (e.target === taskModal) {
            closeTaskModal();
        }
    });
}

if (saveTaskIcon && submitTaskForm) {
    saveTaskIcon.addEventListener('click', (event) => {
        event.preventDefault();
        submitTaskForm.click();
    });
}