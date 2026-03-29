<?php

require_once("Utill.php");
require_once("Db.php");

$typeGet = filter_input(INPUT_GET, 'type');
$typePost = filter_input(INPUT_POST, 'type');

if ($typeGet) {
    switch ($typeGet) {
    case "list":
        listTasks();
    break;
    default:
        Utill::respMessage(400, ['message' => 'Ação inválida', 'type' => "danger", 'success' => false]);
    break;
    }
} else if ($typePost) {
    switch ($typePost) {
    case "create":
        createTaskt();
    break;
    case "update":
        updateTask();
    break;
    case "delete":
        deleteTask();
    break;
    default:
        Utill::respMessage(400, ['message' => 'Ação inválida', 'type' => "danger", 'success' => false]);
    break;
    }
}

// function method get
function listTasks() {
    try {
        $conn = Db::getConnection();

        $stmt = $conn->prepare("SELECT * FROM tasks ORDER BY id DESC");

        $stmt->execute();

        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

        Utill::respMessage(200, ['data' => $tasks]);

    } catch (Throwable $e) {
        Utill::logError("Process listTasks: ".$e->getMessage());
        Utill::respMessage(500, ['message' => 'Erro no servidor', 'type' => "danger", "success" => false]);  
    }
}

// function method post
function createTaskt() {
    try {
        $conn = Db::getConnection();

        $tastName = filter_input(INPUT_POST, 'task_name');
        $priority = filter_input(INPUT_POST, 'priority');
        $description = filter_input(INPUT_POST, 'task_description');
        
        if (!$tastName || !$priority) {
            Utill::respMessage(400, ['message' => 'Dados incompletos', 'type' => "danger", "success" => false]);
        }

        $stmt = $conn->prepare("INSERT INTO tasks (task_name, task_description, priority, status) VALUES (:task_name, :task_description, :priority, :status)");

        $status = "Pendente";

        $stmt->bindParam(":task_name", $tastName);
        $stmt->bindParam(":task_description", $description);
        $stmt->bindParam(":priority", $priority);
        $stmt->bindParam(":status", $status);

        if ($stmt->execute()) {
            Utill::respMessage(201, ['message' => 'Tarefa criada com sucesso', 'type' => "info", "success" => true]);
        } else {
            Utill::respMessage(500, ['message' => 'Erro ao criar tarefa', 'type' => "danger", "success" => false]);
        }
    } catch (Throwable $e) {
        Utill::logError("Process createTaskt: ".$e->getMessage());
        Utill::respMessage(500, ['message' => 'Erro no servidor', 'type' => "danger", "success" => false]);  
    }
}

function updateTask() {
    try {
        $conn = Db::getConnection();

        $taskId = filter_input(INPUT_POST, 'task_id');

        if (!$taskId) {
            Utill::respMessage(400, ['message' => 'ID da tarefa é obrigatório', 'type' => "danger", "success" => false]);
        }

        $stmt = $conn->prepare("UPDATE tasks SET status = 'Finalizada' WHERE id = :id");

        $stmt->bindParam(":id", $taskId);

        if ($stmt->execute()) {
            Utill::respMessage(200, ['message' => 'Tarefa finalizada com sucesso', 'type' => "info", "success" => true]);
        } else {
            Utill::respMessage(500, ['message' => 'Erro ao finalizar tarefa', 'type' => "danger", "success" => false]);
        }
    } catch (Throwable $e) {
        Utill::logError("Process updateTask: ".$e->getMessage());
        Utill::respMessage(500, ['message' => 'Erro no servidor', 'type' => "danger", "success" => false]);  
    }
}

function deleteTask() {
    try {
        $conn = Db::getConnection();

        $taskId = filter_input(INPUT_POST, 'task_id');

        if (!$taskId) {
            Utill::respMessage(400, ['message' => 'ID da tarefa é obrigatório', 'type' => "danger", "success" => false]);
        }

        $stmt = $conn->prepare("DELETE FROM tasks WHERE id = :id");

        $stmt->bindParam(":id", $taskId);

        if ($stmt->execute()) {
            Utill::respMessage(200, ['message' => 'Tarefa deletada com sucesso', 'type' => "info", "success" => true]);
        } else {
            Utill::respMessage(500, ['message' => 'Erro ao deletar tarefa', 'type' => "danger", "success" => false]);
        }
    } catch (Throwable $e) {
        Utill::logError("Process deleteTask: ".$e->getMessage());
        Utill::respMessage(500, ['message' => 'Erro no servidor', 'type' => "danger", "success" => false]);  
    }
}