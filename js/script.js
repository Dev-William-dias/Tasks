const taskList = document.getElementById('task-list');

document.addEventListener("DOMContentLoaded", function () {

    if (taskList) {
        loadTasks();
    }

    document.addEventListener('submit', function(event) {
        const form = event.target.closest('form');
        if (form && form.classList.contains('js-form')) {
            sendForm(event, form);
        }
    });

});

async function loadTasks() {

    const params = new URLSearchParams({
        type: 'list'
    });

    fetch(`Process.php?${params.toString()}`)
    .then(res => res.json())
    .then(response => {
        if (Array.isArray(response.data) && response.data.length > 0) {
            taskList.innerHTML = '';

            response.data.forEach(task => {

                const html = `
                    <tr onclick="openModal('${task.id}', '${task.task_name}', '${task.task_description}')">
                        <td data-label="Tarefa">${task.task_name}</td>
                        <td data-label="Prioridade">${task.priority}</td>
                        <td data-label="Status"><span class="badge">${task.status}</span></td>
                    </tr>
                `;
                
                taskList.insertAdjacentHTML('beforeend', html);
            });
        }
    })
    .catch(() => {
        showAlert("Ocorreu um erro inesperado", "danger");
    });
}

function sendForm(event, formEl) {
    event.preventDefault();

    showAlert("Processando...", "info");

    const btn = formEl.querySelector('input[type="submit"]');

    if (btn) {
        btn.disabled = true;
        showAlert("Processando...", "info");
    }

    const formData = new FormData(formEl);

    fetch(formEl.action, {
        method: formEl.method || 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showAlert(data.message, data.type);
            loadTasks();
            closeModal();
        } else {
            showAlert(data.message, data.type);
        }
    })
    .catch(() => {
        showAlert("Ocorreu um erro inesperado", "danger");
    });
}

function showAlert(message, type) {
    const alertMessage = document.getElementById('alert-message');

    function updateAlert(alertElement, message, type) {
        alertElement.textContent = message;
        alertElement.classList.remove('alert-info', 'alert-danger');
        alertElement.classList.add(`alert-${type}`);
        alertElement.style.display = 'block';
    }

    updateAlert(alertMessage, message, type);
}

function openModal(id, taskName, description = '') {
    document.querySelectorAll('.js-form input[name="task_id"]').forEach(input => {
        input.value = id;
    });
    document.getElementById('modalTaskName').innerText = taskName;
    document.getElementById('modalTaskDescription').innerText = description;
    document.getElementById('modalOverlay').classList.add('active');
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('active');
}

window.onclick = function(event) {
    const overlay = document.getElementById('modalOverlay');
    if (event.target == overlay) {
        closeModal();
    }
}