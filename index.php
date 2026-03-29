<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<section class="app-container">
    <h2>Gerenciar Tarefas</h2>
    <div id="alert-message" class="alert"></div>

    <form action="Process.php" method="POST" class="js-form task-form">
        <input type="hidden" name="type" value="create">
        <div>
            <label for="task_name">Nome da Tarefa</label>
            <input type="text" name="task_name" id="task_name">
        </div>
        <div>
            <label for="task_description">Descrição da Tarefa (Opcional)</label>
            <textarea name="task_description" id="task_description"></textarea>
        </div>
        <div>
            <label for="priority">Prioridade</label>
            <select name="priority" id="priority">
                <option value="Alta">Alta</option>
                <option value="Média">Média</option>
                <option value="Baixa">Baixa</option>
            </select>
        </div>
        <button type="submit" class="btn-add">Adicionar Tarefa</button>
        <button type="reset" class="btn-reset">Limpar</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Tarefa</th>
                <th>Prioridade</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody id="task-list">
            <!-- the task list will be populated here by JavaScript -->
        </tbody>
    </table>

    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-content">
            <h3 id="modalTaskName"></h3>
            <p id="modalTaskDescription"></p>
            <p>O que deseja fazer com esta tarefa?</p>
            
            <div class="modal-actions">
                <form action="Process.php" method="POST" class="js-form">
                    <input type="hidden" name="type" value="update">
                    <input type="hidden" name="task_id">
                    <button class="btn-action btn-finish">Finalizar</button>
                </form>
                <form action="Process.php" method="POST" class="js-form">
                    <input type="hidden" name="type" value="delete">
                    <input type="hidden" name="task_id">
                    <button class="btn-action btn-delete-modal">Excluir</button>
                </form>
                <button class="btn-action btn-cancel" onclick="closeModal()">Voltar</button>
            </div>
        </div>
    </div>

</section>
    <script src="js/script.js"></script>
</body>
</html>